<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'display_name' => ['required', 'string', 'min:2', 'max:80'],
            'phone_number' => [
                'required',
                'string',
                'max:30',
                'regex:/^(?:\+39|0039)?[\s.-]?(?:0\d{1,4}|3\d{2})(?:[\s.-]?\d){5,8}$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'display_name.required' => 'Enter your name before confirming the order.',
            'phone_number.required' => 'Enter an Italian phone number before confirming the order.',
            'phone_number.regex' => 'Enter a valid Italian phone number, for example +39 333 123 4567.',
        ];
    }
}
