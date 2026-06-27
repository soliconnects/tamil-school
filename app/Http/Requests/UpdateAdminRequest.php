<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [

            'first_name' => 'required|string|max:100',

            'last_name' => 'nullable|string|max:100',

            'phone' => 'nullable|string|max:20',

            'designation' => 'nullable|string|max:100',

            'status' => 'required|boolean',

        ];
    }
}