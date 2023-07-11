<?php

namespace Module\Recruitment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Module\Recruitment\Supports\Enums\AppointmentTypeEnum;

class AddCandidateScheduleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'candidate_id'     => ['required', 'integer'],
            'type'             => ['required', 'string', 'in:' . implode(',', AppointmentTypeEnum::values())],
            'station_id'       => ['required_if:type,' . implode(',', AppointmentTypeEnum::getCanValidateDay()), 'integer'],
            'appointment_time' => ['required', 'date', 'date_format:Y-m-d H:i'],
            'send_message'     => ['required_if:type,' . implode(',', AppointmentTypeEnum::getCanValidateDay()), 'boolean'],
        ];
    }
}
