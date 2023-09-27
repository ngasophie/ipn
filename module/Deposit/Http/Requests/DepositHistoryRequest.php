<?php

namespace Module\Deposit\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepositHistoryRequest extends FormRequest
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
        return [
            'ref_bank_id'         => 'required|string',
            'user_id'             => 'required|integer',
            'deposited_money'     => 'required|integer|gt:0',
            'bill_id'             => 'required|integer',
        ];
    }
}
