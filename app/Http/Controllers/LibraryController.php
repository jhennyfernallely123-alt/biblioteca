<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LibraryController extends Controller
{
    public function index(Request $request): Response
    {
        $books = $request->user()
            ->shelves()
            ->orderBy('position')
            ->orderBy('id')
            ->with(['books' => fn ($query) => $query->withCount('readingSessions')])
            ->get()
            ->flatMap->books
            ->values();

        $stats = [
            'total' => $books->count(),
            'pending' => $books->filter(fn ($book) => $book->readingStatus() === 'none')->count(),
            'reading' => $books->filter(fn ($book) => $book->readingStatus() === 'reading')->count(),
            'finished' => $books->filter(fn ($book) => $book->readingStatus() === 'finished')->count(),
        ];

        return Inertia::render('Library/Index', [
            'books' => $books,
            'decorations' => $request->user()->decorations()->placed()->get(),
            'stats' => $stats,
        ]);
    }
}
