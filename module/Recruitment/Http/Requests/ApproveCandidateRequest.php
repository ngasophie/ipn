<?php

namespace Module\Recruitment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApproveCandidateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'onboard_date'      => 'date_format:Y-m-d',
            'position_job'      => 'int',
            'work_type_id'      => 'int',
            'duty_id'           => 'int',
            'module_id'         => 'alpha_dash',
            'permanent_address' => 'string',
            'current_address'   => 'string',
            'identify_id'       => 'string|max:12',
            'station_id'        => 'int',
            'leaders_id'        => 'array',
            'leaders_id.*'      => 'int',
            'note'              => 'string|max:255',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if ($this->has('leaders_id') && is_string($this->input('leaders_id'))) {
            $this->merge([
                'leaders_id' => explode(',', $this->input('leaders_id')),
            ]);
        }
    }
}
