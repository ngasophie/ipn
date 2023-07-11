<?php

namespace Module\Recruitment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Module\Recruitment\Repositories\CandidateRepository;

class CandidateDetailRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'id'     => 'array',
            'id.*'   => 'int',
            'with'   => 'array',
            'with.*' => Rule::in(CandidateRepository::ALLOWED_EAGER_LOAD_OPTIONS),
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if ($this->has('with') && is_string($this->input('with'))) {
            $this->merge([
                'with' => explode(',', $this->input('with')),
            ]);
        }
    }
}
