<?php

namespace Module\Deposit\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Module\Deposit\Models\RegionDepositConfig;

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
                    'region'                 => 'nullable|string',
                    'province_ids'           => 'nullable|array',
                    'station_ids'            => 'nullable|array',
                    'department_id'          => 'nullable|integer',
                    'position_ids'           => 'nullable|array|' . Rule::requiredIf(fn () => !empty($this->work_type_ids)),
                    'work_type_ids'          => 'nullable|array',
                    'page'                   => 'nullable|integer|min:0',
                    'limit'                  => 'nullable|integer|min:0|max:100',
                ];
            case 'DELETE':
            case 'POST':
                return [
                    'id'                        => 'required|integer',
                    'department_id'             => 'required|integer',
                    'position_ids'              => 'required|array',
                    'position_ids.*'            => 'required|integer',
                    'work_type_ids'             => 'required|array',
                    'work_type_ids.*'           => 'required|integer',
                    'from'                      => 'nullable|date|date_format:' . config('config.date_format'),
                    'to'                        => 'nullable|date|after_or_equal:from|date_format:' . config('config.date_format'),
                    'payment_money'             => 'required|integer|min:0|gte:receivable_at_work',
                    'receivable_at_work'        => 'required|integer|min:0',
                    'province_ids'              => 'nullable|array',
                    'province_ids.*'            => 'nullable|integer',
                    'region'                    => 'nullable|string| ' . Rule::in(RegionDepositConfig::REGION_CODE),
                    'station_ids'               => 'nullable|array',
                    'station_ids.*'             => 'nullable|integer',
                ];
            case 'PUT':
            default:break;
        }
    }
}
