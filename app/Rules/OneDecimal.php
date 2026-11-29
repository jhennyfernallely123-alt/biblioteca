<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OneDecimal implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (abs(round((float) $value, 1) - (float) $value) > 0.00001) {
            $fail(__('ui.rating_decimal'));
        }
    }
}
