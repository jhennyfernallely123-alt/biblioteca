<?php

namespace App\Http\Requests;

use App\Rules\OneDecimal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:20'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'published_year' => ['nullable', 'integer', 'min:0', 'max:2100'],
            'total_pages' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'shelf_id' => ['required', 'integer', 'exists:shelves,id'],
            'catalog_book_id' => ['nullable', 'integer', 'exists:catalog_books,id'],
            'genre' => ['nullable', 'string', Rule::in(array_keys(config('genres')))],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5', new OneDecimal],
            'spice_rating' => ['nullable', 'numeric', 'min:0', 'max:5', new OneDecimal],
            'heart_rating' => ['nullable', 'numeric', 'min:0', 'max:5', new OneDecimal],
            'drop_rating' => ['nullable', 'numeric', 'min:0', 'max:5', new OneDecimal],
            'crystal_rating' => ['nullable', 'numeric', 'min:0', 'max:5', new OneDecimal],
            'notes' => ['nullable', 'string', 'max:5000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_url' => ['nullable', 'url', 'max:2048'],
        ];
    }
}
