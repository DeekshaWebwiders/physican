<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {

            // Remove old columns
            $table->dropColumn([
                'working_days',
                'working_hours',
            ]);

            // Add new columns
            $table->string('monday_thursday_hours')->nullable();
            $table->string('friday_hours')->nullable();
            $table->string('sunday_hours')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            // Restore old columns
            $table->string('working_days')->nullable();
            $table->string('working_hours')->nullable();

            // Remove new columns
            $table->dropColumn([
                'monday_thursday_hours',
                'friday_hours',
                'sunday_hours',
            ]);
        });
    }
};
