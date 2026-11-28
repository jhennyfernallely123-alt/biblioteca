<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class BookPolicy
{
    public function view(User $user, Book $book): bool
    {
        if ($user->id === $book->user_id) {
            return true;
        }

        if (! $book->is_universe_only) {
            return false;
        }

        return $book->literaryUniverses()
            ->whereHas('user', fn (Builder $query) => $query->where('is_master', true))
            ->exists();
    }

    public function update(User $user, Book $book): bool
    {
        return $user->id === $book->user_id;
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->id === $book->user_id;
    }
}
