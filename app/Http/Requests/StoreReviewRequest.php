<?php

namespace App\Http\Requests;

use App\Rules\OneDecimal;
use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5', new OneDecimal()],
            'body' => ['required', 'string', 'max:2000'],
        ];
    }
}
