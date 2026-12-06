<?php

namespace App\Http\Controllers;

use App\Models\Decoration;
use App\Services\DecorationSeasonService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class DecorationController extends Controller
{
    public function index(Request $request, DecorationSeasonService $seasons): Response
    {
        return Inertia::render('Decorations/Index', [
            'decorations' => $request->user()->decorations()->with('shelf:id,name')->get(),
            'activeSeasonKeys' => $seasons->activeKeys(),
            'seasonalKinds' => $seasons->seasonalKinds(),
            'inactiveSeasonalKinds' => $seasons->inactiveSeasonalKinds(),
            'secondsUntilSeasonChange' => $seasons->secondsUntilNextChange(),
        ]);
    }

    public function store(Request $request, DecorationSeasonService $seasons): RedirectResponse
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(Decoration::KINDS)],
            'color' => ['required', Rule::in(Decoration::COLORS)],
        ]);

        return DB::transaction(function () use ($request, $seasons, $data) {
            $user = $request->user();
            $decoration = $user->decorations()
                ->inInventory()
                ->where('kind', $data['kind'])
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if ($decoration === null && ! $seasons->isAvailable($data['kind'])) {
                throw ValidationException::withMessages([
                    'kind' => __('ui.decoration_season_unavailable'),
                ]);
            }

            $userShelves = $user->shelves();
            $books = $userShelves
                ->with(['books' => fn ($query) => $query->library()])
                ->get()
                ->flatMap->books;
            $decorations = $user->decorations()->placed()->get();
            $band = max((int) ($books->max('band') ?? 0), (int) ($decorations->max('band') ?? 0));
            $booksInBand = $books
                ->filter(fn ($book) => (int) ($book->band ?? 0) === $band)
                ->sort(fn ($a, $b) => [($a->band_position ?? 0), $a->id] <=> [($b->band_position ?? 0), $b->id]);
            $lastBook = $booksInBand->last();
            $decorationsInBand = $decorations
                ->filter(fn ($item) => (int) ($item->band ?? 0) === $band);

            if ($lastBook) {
                $afterBookId = $lastBook->id;
                $shelf = $userShelves->findOrFail($lastBook->shelf_id);
            } else {
                $lastDecoration = $decorationsInBand
                    ->sort(fn ($a, $b) => [($a->sort ?? 0), $a->id] <=> [($b->sort ?? 0), $b->id])
                    ->last();
                $afterBookId = $lastDecoration?->after_book_id;
                $shelf = $lastDecoration
                    ? $userShelves->findOrFail($lastDecoration->shelf_id)
                    : $userShelves->orderBy('position')->orderBy('id')->firstOrFail();
            }

            $sort = $decorationsInBand
                ->where('after_book_id', $afterBookId)
                ->count();

            $placement = [
                'shelf_id' => $shelf->id,
                'after_book_id' => $afterBookId,
                'sort' => $sort,
                'band' => $band,
                'x' => 50,
                'z_index' => (int) ($decorations->max('z_index') ?? 0) + 1,
            ];

            if ($decoration === null) {
                $user->decorations()->create($placement + [
                    'kind' => $data['kind'],
                    'color' => $data['color'],
                    'scale' => 1,
                ]);
            } else {
                $decoration->update($placement);
            }

            return back()->with('success', __('ui.decoration_added', [
                'name' => __('ui.decoration_'.$data['kind']),
                'shelf' => $shelf->name,
            ]));
        });
    }

    public function update(Request $request, Decoration $decoration): RedirectResponse
    {
        $this->authorize('update', $decoration);

        $data = $request->validate([
            'shelf_id' => ['sometimes', 'integer'],
            'after_book_id' => ['sometimes', 'nullable', 'integer'],
            'sort' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'band' => ['sometimes', 'integer', 'min:0'],
            'x' => ['sometimes', 'numeric', 'between:0,100'],
            'scale' => ['sometimes', 'numeric', 'between:0.5,2.5'],
            'z_index' => ['sometimes', 'integer', 'min:0'],
        ]);

        $position = array_intersect_key($data, array_flip(['band', 'x', 'scale', 'z_index']));

        if ($position !== [] && ! array_key_exists('after_book_id', $data) && ! array_key_exists('sort', $data)) {
            $decoration->update($position);

            return back()->with('success', __('ui.decoration_position_saved'));
        }

        $shelf = $request->user()->shelves()->findOrFail($data['shelf_id'] ?? $decoration->shelf_id);
        $afterBookId = $data['after_book_id'] ?? null;

        if ($afterBookId !== null) {
            abort_unless(
                $shelf->books()->whereKey($afterBookId)->exists(),
                422,
                'El libro ancla no pertenece a esa estantería.'
            );
        }

        DB::transaction(function () use ($decoration, $shelf, $afterBookId, $data, $position) {
            $oldShelfId = (int) $decoration->shelf_id;
            $oldAnchor = $decoration->after_book_id;

            $this->place($decoration, (int) $shelf->id, $afterBookId, (int) ($data['sort'] ?? 0));
            if ($position !== []) {
                $decoration->update($position);
            }

            $this->resequence($oldShelfId, $oldAnchor);
        });

        return back()->with('success', __('ui.decoration_moved', [
            'name' => __('ui.decoration_'.$decoration->kind),
            'shelf' => $shelf->name,
        ]));
    }

    public function destroy(Decoration $decoration): RedirectResponse
    {
        $this->authorize('delete', $decoration);

        $name = __('ui.decoration_'.$decoration->kind);

        $decoration->delete();

        return back()->with('success', __('ui.decoration_permanently_deleted', ['name' => $name]));
    }

    public function unplace(Decoration $decoration): RedirectResponse
    {
        $this->authorize('unplace', $decoration);
        abort_if($decoration->shelf_id === null, 404);

        $decoration->update([
            'shelf_id' => null,
            'after_book_id' => null,
            'sort' => 0,
        ]);

        return back()->with('success', __('ui.decoration_unplaced', [
            'name' => __('ui.decoration_'.$decoration->kind),
        ]));
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->user()->decorations()->placed()->update([
            'shelf_id' => null,
            'after_book_id' => null,
            'sort' => 0,
        ]);

        return back()->with('success', __('ui.decorations_cleared'));
    }

    private function place(Decoration $decoration, int $shelfId, ?int $afterBookId, int $index): void
    {
        $siblings = Decoration::query()
            ->where('shelf_id', $shelfId)
            ->where('after_book_id', $afterBookId)
            ->whereKeyNot($decoration->id)
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->all();

        $index = max(0, min($index, count($siblings)));

        array_splice($siblings, $index, 0, [$decoration]);

        $decoration->update([
            'shelf_id' => $shelfId,
            'after_book_id' => $afterBookId,
        ]);

        foreach ($siblings as $position => $item) {
            $item->update(['sort' => $position]);
        }
    }

    private function resequence(int $shelfId, ?int $afterBookId): void
    {
        Decoration::query()
            ->where('shelf_id', $shelfId)
            ->where('after_book_id', $afterBookId)
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->each(fn (Decoration $item, int $position) => $item->update(['sort' => $position]));
    }
}
