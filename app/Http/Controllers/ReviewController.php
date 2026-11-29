<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Review;
use App\Models\User;
use App\Services\CoverService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReviewController extends Controller
{
    public function __construct(private CoverService $covers)
    {
    }

    public function index(Request $request): Response
    {
        $userId = $request->user()->id;
        $tab = in_array($request->input('tab'), ['all', 'mine', 'community'], true) ? $request->string('tab')->value() : 'all';

        $query = Review::with('user:id,nickname,name')
            ->when($request->filled('genre'), fn ($q) => $q->where('book_genre', $request->input('genre')))
            ->when($tab === 'mine', fn ($q) => $q->where('user_id', $userId))
            ->when($tab === 'community', fn ($q) => $q->where('user_id', '!=', $userId))
            ->when($request->input('sort') === 'top', fn ($q) => $q->topRated(), fn ($q) => $q->latestFirst())
            ->when($request->filled('q'), function ($q) use ($request) {
                $search = '%'.$request->string('q').'%';
                $q->where('book_title', 'like', $search)->orWhere('book_author', 'like', $search);
            });

        $readers = Review::selectRaw('user_id, count(*) as total, avg(rating) as avg_rating')
            ->groupBy('user_id')->orderByDesc('total')->limit(5)->get()
            ->map(fn ($row) => [
                'name' => User::find($row->user_id)?->nickname ?? User::find($row->user_id)?->name,
                'total' => (int) $row->total,
                'avg' => round((float) $row->avg_rating, 1),
            ])->values();

        $trending = Review::selectRaw('book_title, count(*) as total, avg(rating) as avg_rating')
            ->groupBy('book_title')->orderByDesc('avg_rating')->orderByDesc('total')->limit(5)->get()
            ->map(fn ($row) => [
                'title' => $row->book_title,
                'total' => (int) $row->total,
                'avg' => round((float) $row->avg_rating, 1),
            ])->values();

        $activity = Review::with('user:id,nickname,name')->latestFirst()->limit(5)->get()
            ->map(fn (Review $review) => [
                'name' => $review->authorName(),
                'book' => $review->book_title,
                'rating' => (float) $review->rating,
                'created_at' => $review->created_at?->toISOString(),
            ])->values();

        return Inertia::render('Reviews/Index', [
            'reviews' => $query->get()->map(fn (Review $review) => [
                'id' => $review->id,
                'user_id' => $review->user_id,
                'author_name' => $review->authorName(),
                'book_title' => $review->book_title,
                'book_author' => $review->book_author,
                'book_genre' => $review->book_genre,
                'rating' => (float) $review->rating,
                'body' => $review->body,
                'created_at' => $review->created_at?->toISOString(),
                'cover_url' => $review->cover_path ? route('reviews.cover', $review, false) : null,
            ]),
            'books' => $request->user()->books()
                ->where('is_universe_only', false)
                ->orderBy('title')
                ->get(['id', 'title', 'author']),
            'genres' => array_keys(config('genres')),
            'filters' => [
                'q' => (string) $request->input('q', ''),
                'sort' => $request->input('sort') === 'top' ? 'top' : 'recent',
                'genre' => (string) $request->input('genre', ''),
                'tab' => $tab,
            ],
            'sidebar' => [
                'active_readers' => $readers,
                'trending' => $trending,
                'activity' => $activity,
            ],
        ]);
    }

    public function store(StoreReviewRequest $request): RedirectResponse
    {
        $book = $request->user()->books()
            ->where('is_universe_only', false)
            ->findOrFail($request->integer('book_id'));

        if (Review::where('user_id', $request->user()->id)->where('book_id', $book->id)->exists()) {
            return back()->withErrors(['book_id' => __('ui.reviews_duplicate')])->withInput();
        }

        $request->user()->reviews()->create([
            'book_id' => $book->id,
            'book_title' => $book->title,
            'book_author' => $book->author ?? '',
            'book_genre' => $book->genre,
            'cover_path' => $this->covers->copy($book->cover_path),
            'rating' => $request->input('rating'),
            'body' => $request->input('body'),
        ]);

        return back()->with('success', __('ui.reviews_saved'));
    }

    public function update(UpdateReviewRequest $request, Review $review): RedirectResponse
    {
        $this->authorize('update', $review);

        $book = $request->user()->books()
            ->where('is_universe_only', false)
            ->findOrFail($request->integer('book_id'));

        $coverPath = $review->cover_path;
        if ($book->id !== $review->book_id) {
            $this->covers->delete($coverPath);
            $coverPath = $this->covers->copy($book->cover_path);
        }

        $review->update([
            'book_id' => $book->id,
            'book_title' => $book->title,
            'book_author' => $book->author ?? '',
            'book_genre' => $book->genre,
            'cover_path' => $coverPath,
            'rating' => $request->input('rating'),
            'body' => $request->input('body'),
        ]);

        return back()->with('success', __('ui.reviews_saved'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);

        $this->covers->delete($review->cover_path);
        $review->delete();

        return back()->with('success', __('ui.reviews_deleted'));
    }

    public function cover(Review $review): StreamedResponse
    {
        abort_unless($review->cover_path, 404);
        abort_unless(Storage::disk('public')->exists($review->cover_path), 404);

        return Storage::disk('public')->response($review->cover_path);
    }
}
