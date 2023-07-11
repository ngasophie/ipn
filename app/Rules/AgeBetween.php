<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Carbon;

class AgeBetween implements Rule
{
    protected $ageMax;
    protected $ageMin;

    /**
     * Create a new rule instance.
     *
     * @param mixed $ageMin
     * @param mixed $ageMax
     *
     * @return void
     */
    public function __construct($ageMin, $ageMax)
    {
        $this->ageMin = $ageMin;
        $this->ageMax = $ageMax;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param mixed $value
     *
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $allowBirthdayGuardianEnd   = (new Carbon())->subYears($this->ageMin);
        $allowBirthdayGuardianStart = (new Carbon())->subYears($this->ageMax);

        $date = Carbon::createFromFormat('Y-m-d', $value);

        return $date->gt($allowBirthdayGuardianStart) && $date->lt($allowBirthdayGuardianEnd);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Trường :attribute nằm trong độ tuổi từ ' . $this->ageMin . ' tới ' . $this->ageMax . '.';
    }
}
