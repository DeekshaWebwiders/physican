<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HomeCmsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            // BANNER SECTION
            'banner_title'       => ['required', 'string', 'max:255'],
            'banner_description' => ['required', 'string'],
            'banner_image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // ABOUT US
            'about_subtitle'        => ['required', 'string', 'max:255'],
            'about_title'           => ['required', 'string', 'max:255'],
            'about_description'     => ['required', 'string'],
            'about_experience_years'=> ['required', 'string', 'max:10'],
            'about_contact_number'  => ['required', 'string', 'max:20'],
            'about_image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // WHY CHOOSE SECTION
            'why_choose_subtitle'   => ['required', 'string', 'max:255'],
            'why_choose_title'      => ['required', 'string', 'max:255'],
            'why_choose_description'=> ['required', 'string'],

            'why_choose_point_one'  => ['required', 'string', 'max:255'],
            'why_choose_point_two'  => ['required', 'string', 'max:255'],
            'why_choose_point_three'=> ['required', 'string', 'max:255'],

            'why_choose_image_one'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'why_choose_image_two'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [

            // BANNER
            'banner_title.required' => 'Banner title is required.',
            'banner_description.required' => 'Banner description is required.',
            'banner_image.image' => 'Banner image must be a valid image file.',

            // ABOUT
            'about_subtitle.required' => 'About subtitle is required.',
            'about_title.required' => 'About title is required.',
            'about_description.required' => 'About description is required.',
            'about_experience_years.required' => 'Experience year is required.',
            'about_contact_number.required' => 'Contact number is required.',

            'about_image.image' => 'About image must be a valid image file.',

            // WHY CHOOSE
            'why_choose_subtitle.required' => 'Subtitle is required.',
            'why_choose_title.required' => 'Title is required.',
            'why_choose_description.required' => 'Description is required.',

            'why_choose_point_one.required' => 'Feature 1 is required.',
            'why_choose_point_two.required' => 'Feature 2 is required.',
            'why_choose_point_three.required' => 'Feature 3 is required.',

            'why_choose_image_one.image' => 'Image 1 must be a valid image.',
            'why_choose_image_two.image' => 'Image 2 must be a valid image.',
        ];
    }
}