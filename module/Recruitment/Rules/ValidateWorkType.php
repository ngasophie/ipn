<?php

namespace Module\Recruitment\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Models\Job;
use Module\Recruitment\Services\JobService;

class ValidateWorkType implements ValidationRule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    protected $jobId;

    public function __construct($jobId)
    {
        $this->jobId =  $jobId;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @return bool
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (!empty($value)) {
            $jobService   = resolve(JobService::class);
            $jobDriverCar = $jobService->getJobByName(Job::JOB_TRUCK_DRIVER);
            if (isset($jobDriverCar) && $jobDriverCar->id == $this->jobId) {
                if (!in_array($value, Candidate::WORK_TYPE_WITH_JOB_TRUCK_DRIVER)) {
                    $fail('Hình thức làm việc không thỏa mãn với vị trí làm việc');
                }
            } else {
                if (!in_array($value, Candidate::WORK_TYPE_WITH_REMAINING_JOB)) {
                    $fail('Hình thức làm việc không thỏa mãn với ví trị làm việc');
                }
            }
        }
    }

    /*
     * Get the validation error message.
     *
     * @return string
     */
}
