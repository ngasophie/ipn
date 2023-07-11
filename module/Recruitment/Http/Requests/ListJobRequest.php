<?php

namespace Module\Recruitment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListJobRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status'      => ['required'],
            'name'        => ['required'],
            'short_desc'  => ['required'],
            'description' => ['required'],
        ];
    }
}
