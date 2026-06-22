<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageContent extends Model
{
    protected $table = 'homepage_contents';

    protected $fillable = [
        'banner_title',
        'banner_description',
        'banner_image',

        'about_subtitle',
        'about_title',
        'about_description',
        'about_image',
        'about_experience_years',
        'about_contact_number',

        'why_choose_subtitle',
        'why_choose_title',
        'why_choose_description',
        'why_choose_point_one',
        'why_choose_point_two',
        'why_choose_point_three',
        'why_choose_image_one',
        'why_choose_image_two',
    ];
}