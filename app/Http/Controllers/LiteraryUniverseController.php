<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLiteraryUniverseRequest;
use App\Http\Requests\UpdateLiteraryUniverseRequest;
use App\Models\Book;
use App\Models\LiteraryUniverse;
use App\Models\LiteraryUniverseBook;
use App\Models\User;
use App\Services\CoverService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class LiteraryUniverseController extends Controller
{
    public function __construct(private CoverService $covers) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', LiteraryUniverse::class);

        $masterIds = User::query()->where('is_master', true)->pluck('id');

        $libraryBooks = $request->user()
            ->libraryBooks()
            ->get(['id', 'source_book_id', 'title', 'author', 'isbn']);

        $sourceIds = $libraryBooks->pluck('source_book_id')->filter()->flip();
        $isbns = $libraryBooks->pluck('isbn')->filter()->flip();
        $libraryKeys = $libraryBooks
            ->mapWithKeys(fn (Book $book) => [$this->libraryKey($book->title, $book->author) => true]);

        return Inertia::render('LiteraryUniverses/Index', [
            'canManage' => $request->user()->isMaster(),
            'universes' => LiteraryUniverse::query()
                ->where(function ($query) use ($masterIds, $request) {
                    $query->whereIn('user_id', $masterIds)
                        ->orWhere('user_id', $request->user()->id);
                })
                ->withCount('books')
                ->with('books')
                ->orderBy('name')
                ->get()
                ->map(function (LiteraryUniverse $universe) use ($sourceIds, $isbns, $libraryKeys) {
                    $first = $universe->books->first();

                    return [
                        'id' => $universe->id,
                        'name' => $universe->name,
                        'description' => $universe->description,
                        'type' => $universe->type,
                        'type_label' => __($universe::TYPES[$universe->type] ?? 'ui.universe_type_other'),
                        'total_books' => $universe->books_count,
                        'cover_url' => $first?->cover_path ? route('covers.show', $first, false) : null,
                        'books' => $universe->books
                            ->map(function (Book $book) use ($sourceIds, $isbns, $libraryKeys) {
                                $inLibrary = $sourceIds->has($book->id)
                                    || ($book->isbn && $isbns->has($book->isbn))
                                    || $libraryKeys->has($this->libraryKey($book->title, $book->author));

                                return [
                                    'id' => $book->id,
                                    'reading_order' => $book->pivot->reading_order,
                                    'title' => $book->title,
                                    'author' => $book->author,
                                    'rating' => $book->rating,
                                    'in_library' => $inLibrary,
                                    'cover_url' => $book->cover_path
                                        ? route('covers.show', $book, false)
                                        : null,
                                ];
                            })
                            ->values()
                            ->all(),
                    ];
                }),
        ]);
    }

    public function show(LiteraryUniverse $universe): Response
    {
        $this->authorize('view', $universe);

        $universe->load('universeBooks.book');

        return Inertia::render('LiteraryUniverses/Show', [
            'universe' => [
                'id' => $universe->id,
                'name' => $universe->name,
                'description' => $universe->description,
                'type' => $universe->type,
                'type_label' => __($universe::TYPES[$universe->type] ?? 'ui.universe_type_other'),
                'total_books' => $universe->universeBooks->count(),
            ],
            'books' => $universe->universeBooks->map(fn (LiteraryUniverseBook $ub) => [
                'id' => $ub->book->id,
                'title' => $ub->book->title,
                'author' => $ub->book->author,
                'reading_order' => $ub->reading_order,
                'cover_url' => $ub->book->cover_path
                    ? route('covers.show', $ub->book)
                    : null,
                'isbn' => $ub->book->isbn,
                'publisher' => $ub->book->publisher,
                'published_year' => $ub->book->published_year,
            ])->sortBy('reading_order')->values()->all(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', LiteraryUniverse::class);

        return Inertia::render('LiteraryUniverses/Create', [
            'types' => collect(LiteraryUniverse::TYPES)->map(fn ($label, $key) => [
                'key' => $key,
                'label' => __($label),
            ])->values()->all(),
        ]);
    }

    public function store(StoreLiteraryUniverseRequest $request): RedirectResponse
    {
        $this->authorize('create', LiteraryUniverse::class);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $universe = LiteraryUniverse::create($data);

        if ($request->boolean('add')) {
            return redirect()->route('literary-universes.edit', $universe)
                ->with('openAdd', true)
                ->with('success', __('ui.universe_created'));
        }

        return redirect()->route('literary-universes.show', $universe)
            ->with('success', __('ui.universe_created'));
    }

    public function edit(Request $request, LiteraryUniverse $universe): Response
    {
        $this->authorize('update', $universe);

        $universe->load('universeBooks.book');

        return Inertia::render('LiteraryUniverses/Edit', [
            'openAdd' => (bool) $request->session()->pull('openAdd'),
            'universe' => [
                'id' => $universe->id,
                'name' => $universe->name,
                'description' => $universe->description,
                'type' => $universe->type,
            ],
            'books' => $universe->universeBooks
                ->sortBy('reading_order')
                ->values()
                ->map(fn (LiteraryUniverseBook $ub) => [
                    'id' => $ub->book->id,
                    'title' => $ub->book->title,
                    'author' => $ub->book->author,
                    'isbn' => $ub->book->isbn,
                    'reading_order' => $ub->reading_order,
                    'cover_url' => $ub->book->cover_path
                        ? route('covers.show', $ub->book, false)
                        : null,
                ])
                ->all(),
            'types' => collect(LiteraryUniverse::TYPES)->map(fn ($label, $key) => [
                'key' => $key,
                'label' => __($label),
            ])->values()->all(),
        ]);
    }

    public function update(UpdateLiteraryUniverseRequest $request, LiteraryUniverse $universe): RedirectResponse
    {
        $this->authorize('update', $universe);

        $universe->update($request->validated());

        return redirect()->route('literary-universes.index')
            ->with('success', __('ui.universe_updated'));
    }

    public function destroy(LiteraryUniverse $universe): RedirectResponse
    {
        $this->authorize('delete', $universe);

        $books = $universe->books()->get();

        DB::transaction(fn () => $universe->delete());

        foreach ($books as $book) {
            if ($book->is_universe_only && ! $book->literaryUniverses()->exists()) {
                $this->covers->delete($book->cover_path);
                $book->delete();
            }
        }

        return redirect()->route('literary-universes.index')
            ->with('success', __('ui.universe_deleted'));
    }

    private function libraryKey(?string $title, ?string $author): string
    {
        return Str::lower(trim((string) $title).'|'.trim((string) $author));
    }
}
