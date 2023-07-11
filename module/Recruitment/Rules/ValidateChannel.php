<?php

namespace Module\Recruitment\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Module\Recruitment\Models\Candidate;

class ValidateChannel implements ValidationRule
{
    protected $source;

    public function __construct($source)
    {
        $this->source = $source;
    }

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (Candidate::STATUS_EMPLOYEE == $this->source && !is_numeric($value)) { //chua chuan
            $fail('Nguồn tuyển dụng phải là kiểu số nguyên dương');
        }

        if (
            Candidate::STATUS_WEB == $this->source && !in_array($value, Candidate::STATUS_CHANNEL_RECRUITMENT_WITH_SOURCE_WEB)
            || Candidate::STATUS_SOCIAL_NETWORK == $this->source && !in_array($value, Candidate::STATUS_CHANNEL_RECRUITMENT_WITH_SOURCE_SOCIAL_NETWORK)
        ) {
            $fail('Kênh tuyển dụng không hợp lệ với nguồn tuyển dụng');
        }
    }
}
