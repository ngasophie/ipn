<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class PhoneNumberRule implements Rule
{
    public function passes($attribute, $value)
    {
        if ('ASCII' != mb_detect_encoding($value)) {
            $value = iconv(mb_detect_encoding($value), 'ASCII//IGNORE//TRANSLIT', $value);
        }

        return preg_match("/^((08|09|03|07|05|04|02[0123456789]|06)|(([\+]{0,1}84)(8|9|3|7|5|4|2[0123456789]|6)))[0-9]{8}$/", $value);
    }

    public function message()
    {
        return 'Trường :attribute không đúng định dạng';
    }
}
