<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();

            // Admin Info
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('profile_image')->nullable();

            // Contact Details
            $table->text('address')->nullable();

            $table->string('phone')->nullable();
            $table->string('alternate_phone')->nullable();

            $table->string('contact_email')->nullable();
            $table->string('sales_email')->nullable();

            // Working Hours
            $table->string('working_days')->nullable();
            $table->string('working_hours')->nullable();
            $table->string('saturday_hours')->nullable();

            // Social Links
            $table->string('facebook')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();
            $table->string('youtube')->nullable();

            $table->boolean('doctor_email_unique_check')->default(true);
            $table->boolean('patient_email_unique_check')->default(true);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};