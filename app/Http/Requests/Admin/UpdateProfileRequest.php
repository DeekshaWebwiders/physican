<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        return [
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],

            'name' => ['required', 'string', 'max:255'],

            'email'       => ['required', 'email', 'max:255'],

            'phone' => ['nullable', 'string', 'max:20'],

            'alternate_phone' => ['nullable', 'string', 'max:20'],

            'contact_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'sales_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'address' => ['nullable', 'string', 'max:1000'],

            'monday_thursday_hours' => ['nullable', 'string', 'max:100'],
            'friday_hours'          => ['nullable', 'string', 'max:100'],
            'saturday_hours'        => ['nullable', 'string', 'max:100'],
            'sunday_hours'          => ['nullable', 'string', 'max:100'],

            'facebook'  => ['nullable', 'url', 'max:255'],
            'linkedin'  => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'youtube'   => ['nullable', 'url', 'max:255'],

            'doctor_email_unique_check'  => ['nullable', 'boolean'],
            'patient_email_unique_check' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'doctor_email_unique_check'  => $this->has('doctor_email_unique_check'),
            'patient_email_unique_check' => $this->has('patient_email_unique_check'),
        ]);
    }

    public function messages(): array
    {
        return [
            'profile_image.image' => 'Profile image must be an image.',
            'profile_image.mimes' => 'Profile image must be a JPG, JPEG, or PNG file.',

            'email.unique' => 'This email is already in use.',

            'facebook.url'  => 'Please enter a valid Facebook URL.',
            'linkedin.url'  => 'Please enter a valid LinkedIn URL.',
            'instagram.url' => 'Please enter a valid Instagram URL.',
            'youtube.url'   => 'Please enter a valid YouTube URL.',
        ];
    }
}