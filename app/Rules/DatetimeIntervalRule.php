<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\ValidationRule;

class DatetimeIntervalRule implements ValidationRule
{
    protected array $timeUnits = [
        'years',
        'months',
        'weeks',
        'days',
        'hours',
        'minutes',
        'seconds',
        'milliseconds',
        'year',
        'month',
        'week',
        'day',
        'hour',
        'minute',
        'second',
        'millisecond',
        'y',
        'mo',
        'w',
        'd',
        'h',
        'm',
        's',
        'ms',
    ];

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (!is_string($value)) {
            $fail(__('validation.time_interval', ['attribute' => $attribute]));
        }

        $value = strtolower(trim($value));

        $explodeValue = explode(' ', $value);

        [$number, $unit] = $explodeValue;

        if (2 !== count($explodeValue)
            || !in_array($unit, $this->timeUnits)
            || !is_numeric($number)
            || !\DateInterval::createFromDateString($value)) {
            $fail(__('validation.time_interval', ['attribute' => $attribute]));
        }
    }
}
