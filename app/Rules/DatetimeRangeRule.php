<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;

/**
 * Validate datetime range, valid format: "Y-m-d H:m:i, Y-m-d H:m" or array<Y-m-d H:m:i>.
 *
 * @example "2023-06-20,2023-06-30" or ["2023-06-20", "2023-06-30"]
 */
class DatetimeRangeRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        $dates = is_string($value) ? explode(',', $value) : $value;

        try {
            $from = Carbon::parse(\Arr::first($dates));
            $to   = Carbon::parse(\Arr::last($dates));

            if (!$from->isValid() || !$to->isValid() || $from->gt($to)) {
                $fail(__('validation.date_or_datetime', ['attribute' => $attribute]));
            }
        } catch (\Throwable $e) {
            $fail(__('validation.date_or_datetime', ['attribute' => $attribute]));
        }
    }
}
