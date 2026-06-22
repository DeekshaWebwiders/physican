<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNewsRequest extends FormRequest
{
    /**
     * Authorize
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Rules
     */
    public function rules(): array
    {
        return [

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'required',
                'string'
            ],

            'doctor_name' => [
                'required',
                'string',
                'max:255'
            ],

            'doctor_designation' => [
                'required',
                'string',
                'max:255'
            ],

            'doctor_email' => [
                'required',
                'email',
                'max:255'
            ],

            'doctor_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'status' => [
                'nullable',
                'boolean'
            ]

        ];
    }

    /**
     * Messages
     */
    public function messages(): array
    {
        return [

            'title.required' => 'Title is required.',

            'description.required' => 'Description is required.',

            'doctor_email.email' => 'Please enter a valid email address.',

            'doctor_image.image' => 'Please upload a valid image.',

            'doctor_image.mimes' => 'Image must be jpg, jpeg, png, or webp.',

            'doctor_image.max' => 'Image size should be less than 2MB.'

        ];
    }
}