<?php

namespace Module\Recruitment\Http\Requests;

use App\Rules\DatetimeRangeRule;
use App\Rules\IdentityCardNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Module\Recruitment\Supports\Enums\CandidateStatus;

class GetCandidatesRequest extends FormRequest
{
    public function rules(): array
    {
        $datetimeRangeRule = resolve(DatetimeRangeRule::class);

        return [
            'id'                       => 'nullable|array',
            'id.*'                     => 'int',
            'user_id'                  => 'nullable|array',
            'user_id.*'                => 'int',
            'name'                     => 'nullable|string|max:50',
            'email_or_phone'           => 'nullable|string|max:50',
            'email'                    => 'nullable|email',
            'phone'                    => 'nullable|numeric|max:12',
            'card_id'                  => ['nullable', new IdentityCardNumber()],
            'regions'                  => 'nullable|array',
            'regions.*'                => 'nullable|string',
            'provinces'                => 'nullable|array',
            'provinces.*'              => 'int',
            'districts'                => 'nullable|array',
            'districts.*'              => 'int',
            'stations'                 => 'nullable|array',
            'stations.*'               => 'int',
            'appointment_type'         => 'nullable|array',
            'appointment_type.*'       => 'string',
            'appointment_date'         => ['nullable', $datetimeRangeRule],
            'job_id'                   => 'nullable|array',
            'job_id.*'                 => 'int',
            'departments'              => 'nullable|array',
            'departments.*'            => 'int',
            'positions'                => 'nullable|array',
            'positions.*'              => 'int',
            'apply_date'               => ['nullable', $datetimeRangeRule],
            'created_at'               => ['nullable', $datetimeRangeRule],
            'created_by'               => 'nullable|array',
            'created_by.*'             => 'int',
            'source'                   => 'nullable|array',
            'source.*'                 => 'string|max:50',
            'channel'                  => 'nullable|array',
            'channel.*'                => 'string|max:50',
            'status'                   => 'nullable|array',
            'status.*'                 => Rule::enum(CandidateStatus::class),
            'ekyc_id'                  => 'nullable|array',
            'ekyc_id.*'                => 'string|max:30',
            'gchat_channel_id'         => 'nullable|array',
            'gchat_channel_id.*'       => 'int',
            'master_profile_id'        => 'nullable|array',
            'master_profile_id.*'      => 'int',
            'tags'                     => 'nullable|array',
            'tags.*'                   => 'int',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if ($this->has('appointment_station')) {
            $this->mergeIfMissing(['stations' => $this->input('appointment_station')]);
        }

        $datetimeRangeRules = array_filter($this->rules(), function ($rule) {
            if (is_array($rule)) {
                return !empty(array_filter($rule, fn ($item) => $item instanceof DatetimeRangeRule));
            }

            return $rule instanceof DatetimeRangeRule;
        });

        $datetimeRangeData = $this->only(array_keys($datetimeRangeRules));

        foreach ($datetimeRangeData as &$data) {
            if (is_string($data)) {
                $data = explode(',', $data);
                $data = array_map(fn ($item) => trim($item), $data);
            }
        }

        $this->merge($datetimeRangeData);
    }
}
