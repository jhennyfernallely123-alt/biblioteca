<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'book_id', 'book_title', 'book_author', 'book_genre', 'cover_path', 'rating', 'body',
    ];

    protected function casts(): array
    {
        return ['rating' => 'float'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    public function scopeTopRated(Builder $query): Builder
    {
        return $query->orderByDesc('rating')->orderByDesc('created_at');
    }

    public function authorName(): string
    {
        return $this->user->nickname ?: $this->user->name;
    }
}
