<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\ValidationRule;

class IdentityCardNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (!in_array(strlen($value), [9, 12])) {
            $fail(__('validation.identity_card_number', ['attribute' => $attribute]));
        }
    }
}
