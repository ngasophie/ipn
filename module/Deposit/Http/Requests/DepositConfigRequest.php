<?php

namespace Module\Deposit\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepositConfigRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        switch ($this->method()) {
            case 'GET':
                return [
                    'region'         => 'nullable|string',
                    'province_ids'           => 'nullable|array',
                    'station_ids'   => 'nullable|array',
                    'department_id'         => 'nullable|integer',
                    'position_ids' => 'nullable|array|' . Rule::requiredIf(fn () => !empty($this->work_type_ids)),
                    'work_type_ids' => 'nullable|array',
                    'page' => 'nullable|integer|min:0',
                    'limit' => 'nullable|integer|min:0|max:100',
                ];
            case 'DELETE':
            case 'POST':
            case 'PUT':
            default:break;
        }
    }
}
