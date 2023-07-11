<?php

namespace Module\Recruitment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCandidateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:user_profiles'],
            'name' => ['required'],
            'job_id' => ['required', 'exists:jobs'],
            'district_register_id' => ['required', 'integer'],
            'province_register_id' => ['required', 'integer'],
            'source' => ['nullable'],
            'channel' => ['nullable'],
            'status' => ['required'],
            'ekyc_id' => ['nullable'],
            'gchat_channel_id' => ['nullable', 'integer'],
            'master_profile_id' => ['nullable', 'integer'],
            'apply_date' => ['nullable', 'date'],
            'reject_reason' => ['nullable'],
            'created_by' => ['required', 'integer'],
            'updated_by' => ['nullable', 'integer'],
        ];
    }
}
