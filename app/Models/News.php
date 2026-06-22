<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [

        'title',

        'description',

        'doctor_name',

        'doctor_designation',

        'doctor_email',

        'doctor_image',

        'status'

    ];
}