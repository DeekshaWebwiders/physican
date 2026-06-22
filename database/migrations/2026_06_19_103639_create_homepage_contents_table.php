<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_contents', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Banner Section
            |--------------------------------------------------------------------------
            */
            $table->string('banner_title')->nullable();
            $table->text('banner_description')->nullable();
            $table->string('banner_image')->nullable();

            /*
            |--------------------------------------------------------------------------
            | About Section
            |--------------------------------------------------------------------------
            */
            $table->string('about_subtitle')->nullable();
            $table->string('about_title')->nullable();
            $table->longText('about_description')->nullable();
            $table->string('about_image')->nullable();
            $table->integer('about_experience_years')->nullable();
            $table->string('about_contact_number')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Why Choose Us / Solution Section
            |--------------------------------------------------------------------------
            */
            $table->string('why_choose_subtitle')->nullable();
            $table->string('why_choose_title')->nullable();
            $table->longText('why_choose_description')->nullable();

            $table->string('why_choose_point_one')->nullable();
            $table->string('why_choose_point_two')->nullable();
            $table->string('why_choose_point_three')->nullable();

            $table->string('why_choose_image_one')->nullable();
            $table->string('why_choose_image_two')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_contents');
    }
};