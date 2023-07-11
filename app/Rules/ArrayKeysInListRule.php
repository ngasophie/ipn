<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\ValidationRule;

class ArrayKeysInListRule implements ValidationRule
{
    protected array $allowedKeys;

    protected array $invalidKeys;

    private bool $showInvalidKeys;

    public function __construct(array|string $allowedKeys, $showInvalidKeys = false)
    {
        $this->allowedKeys     = is_string($allowedKeys) ? explode(',', $allowedKeys) : $allowedKeys;
        $this->showInvalidKeys = $showInvalidKeys;
    }

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        $this->invalidKeys = array_diff(array_keys($value), $this->allowedKeys);

        if (!empty($this->invalidKeys)) {
            $fail(__('validation.array_keys_in_list', [
                'attribute' => $attribute,
                'list'      => implode(', ', $this->allowedKeys),
            ]));

            if ($this->showInvalidKeys) {
                $fail(__('validation.array_keys_invalid', [
                    'attribute' => $attribute,
                    'list'      => implode(', ', $this->invalidKeys),
                ]));
            }
        }
    }
}
