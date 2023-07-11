<?php

namespace Module\Recruitment\Rules;

use Illuminate\Contracts\Validation\Rule;
use Module\Recruitment\Models\Candidate;

class ValidateWorkShift implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    protected $workType;

    public function __construct($workType)
    {
        $this->workType = $workType;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     *
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if (!empty($value)) {
            if (Candidate::WORK_TYPE_PART_TIME == $this->workType && !in_array($value, Candidate::WORK_SHIFT_WITH_WORK_TYPE_PART_TIME)) {
                return false;
            }
            if (Candidate::WORK_TYPE_PART_TIME != $this->workType && !in_array($value, Candidate::WORK_SHIFT_WITH_REMAINING_WORK_TYPE)) {
                return false;
            }

            return true;
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Ca làm việc không thỏa mãn với hình thức làm việc.';
    }
}
