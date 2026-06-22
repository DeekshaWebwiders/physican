<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePasswordRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'old_password' => ['required', 'current_password:admin'],
            'new_password' => [
                'required',
                'string',
                'min:6',
                'max:128',
            ],
            'new_password_confirmation' => ['required', 'same:new_password'],
        ];
    }

    public function messages(): array
    {
        return [
            'old_password.current_password' => 'Your current password is incorrect.',
            'new_password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
            'new_password.min' => 'Password must be at least 8 characters.',
            'new_password.max' => 'Password may not exceed 128 characters.',
            'new_password_confirmation.same' => 'Confirm password must match the new password.',
            'new_password_confirmation.required' => 'Please confirm your new password.',
        ];
    }
}
