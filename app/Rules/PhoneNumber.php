<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if ('ASCII' != mb_detect_encoding($value)) {
            $value = iconv(mb_detect_encoding($value), 'ASCII//IGNORE//TRANSLIT', $value);
        }

        if (!preg_match("/^((08|09|03|07|05|04|02[0123456789]|06)|(([\+]{0,1}84)(8|9|3|7|5|4|2[0123456789]|6)))[0-9]{8}$/", $value)) {
            $fail(__('validation.phone_number', ['attribute' => $attribute]));
        }
    }
}
