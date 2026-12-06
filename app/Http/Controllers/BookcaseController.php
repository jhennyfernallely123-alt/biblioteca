<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookcaseController extends Controller
{
    public function reorder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.type' => ['required', Rule::in(['book', 'decoration'])],
            'items.*.id' => ['required', 'integer', 'min:1'],
            'items.*.band' => ['required', 'integer', 'min:0'],
            'items.*.position' => ['required', 'integer', 'min:0'],
        ]);

        $user = $request->user();
        $items = collect($data['items']);
        $keys = $items->map(fn (array $item) => $item['type'].':'.$item['id']);

        if ($keys->unique()->count() !== $keys->count()) {
            throw ValidationException::withMessages([
                'items' => __('ui.bookcase_sequence_error'),
            ]);
        }

        $books = $user->shelves()
            ->with('books')
            ->get()
            ->flatMap->books
            ->keyBy('id');
        $decorations = $user->decorations()->placed()->get()->keyBy('id');

        foreach ($items as $item) {
            $exists = $item['type'] === 'book'
                ? $books->has((int) $item['id'])
                : $decorations->has((int) $item['id']);

            abort_unless($exists, 404);
        }

        $providedBookIds = $items->where('type', 'book')->pluck('id')->map(fn ($id) => (int) $id)->sort()->values();
        $providedDecorationIds = $items->where('type', 'decoration')->pluck('id')->map(fn ($id) => (int) $id)->sort()->values();

        if (
            $providedBookIds->all() !== $books->keys()->map(fn ($id) => (int) $id)->sort()->values()->all() ||
            $providedDecorationIds->all() !== $decorations->keys()->map(fn ($id) => (int) $id)->sort()->values()->all()
        ) {
            throw ValidationException::withMessages([
                'items' => __('ui.bookcase_sequence_error'),
            ]);
        }

        $bands = $items->groupBy('band');

        foreach ($bands as $bandItems) {
            $positions = $bandItems->pluck('position')->map(fn ($position) => (int) $position)->sort()->values()->all();

            if ($positions !== range(0, count($positions) - 1)) {
                throw ValidationException::withMessages([
                    'items' => __('ui.bookcase_sequence_error'),
                ]);
            }
        }

        DB::transaction(function () use ($bands, $books, $decorations) {
            foreach ($bands as $band => $bandItems) {
                $ordered = $bandItems->sortBy('position')->values();
                $bookPosition = 0;
                $afterBookId = null;
                $decorationSort = 0;
                $shelfId = $ordered->first(fn (array $item) => $item['type'] === 'book')
                    ? $books->get($ordered->first(fn (array $item) => $item['type'] === 'book')['id'])?->shelf_id
                    : $decorations->get($ordered->first()['id'])?->shelf_id;

                foreach ($ordered as $item) {
                    if ($item['type'] === 'book') {
                        $book = $books->get($item['id']);
                        $shelfId = $book->shelf_id ?? $shelfId;

                        DB::table('books')->where('id', $book->id)->update([
                            'band' => (int) $band,
                            'band_position' => $bookPosition++,
                        ]);

                        $afterBookId = $book->id;
                        $decorationSort = 0;

                        continue;
                    }

                    $decoration = $decorations->get($item['id']);

                    DB::table('decorations')->where('id', $decoration->id)->update([
                        'band' => (int) $band,
                        'shelf_id' => $shelfId ?? $decoration->shelf_id,
                        'after_book_id' => $afterBookId,
                        'sort' => $decorationSort++,
                    ]);
                }
            }
        });

        return back();
    }

    public function move(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer'],
            'band' => ['required', 'integer', 'min:0'],
            'position' => ['required', 'integer', 'min:0'],
        ]);

        $book = $request->user()->books()->findOrFail($data['book_id']);
        $bands = $this->bandsFor($request->user()->id);

        $this->remove($bands, $book->id);
        $this->insert($bands, $book, (int) $data['band'], (int) $data['position']);
        $this->cascade($bands, (int) $data['band']);

        DB::transaction(function () use ($bands) {
            foreach ($bands as $band => $group) {
                foreach ($group as $position => $item) {
                    DB::table('books')->where('id', $item->id)->update([
                        'band' => $band,
                        'band_position' => $position,
                    ]);
                }
            }
        });

        return back();
    }

    private function bandsFor(int $userId): array
    {
        $bands = [];

        foreach (Book::where('user_id', $userId)->get(['id', 'band', 'band_position']) as $book) {
            $bands[$book->band ?? 0][] = $book;
        }

        foreach ($bands as &$group) {
            usort($group, fn ($a, $b) => [$a->band_position, $a->id] <=> [$b->band_position, $b->id]);
        }

        unset($group);

        return $bands;
    }

    private function remove(array &$bands, int $bookId): void
    {
        foreach (array_keys($bands) as $band) {
            $bands[$band] = array_values(array_filter(
                $bands[$band],
                fn ($item) => $item->id !== $bookId
            ));

            if ($bands[$band] === []) {
                unset($bands[$band]);
            }
        }
    }

    private function insert(array &$bands, Book $book, int $band, int $position): void
    {
        $group = $bands[$band] ?? [];
        $position = max(0, min($position, count($group), Book::BOOKS_PER_BAND - 1));

        array_splice($group, $position, 0, [$book]);
        $bands[$band] = $group;
    }

    private function cascade(array &$bands, int $from): void
    {
        $max = max(array_keys($bands));

        for ($band = $from; $band <= $max; $band++) {
            if (! isset($bands[$band])) {
                continue;
            }

            while (count($bands[$band]) > Book::BOOKS_PER_BAND) {
                $overflow = array_pop($bands[$band]);
                $next = $band + 1;

                $bands[$next] = $bands[$next] ?? [];
                array_unshift($bands[$next], $overflow);
                $max = max($max, $next);
            }
        }
    }
}
