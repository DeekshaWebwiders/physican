<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            [
                'email' => 'admin@example.com'
            ],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Admin@123'),
                'profile_image' => null,

                'address' => '24/11 Robert Road, New York, USA',

                'phone' => '(+01) 789 854 856',
                'alternate_phone' => '(+02) 895 867 781',

                'contact_email' => 'info@domainname.com',
                'sales_email' => 'sales@domainname.com',

                // Working hours
                'monday_thursday_hours' => '10:00 AM To 6:00 PM',
                'friday_hours'          => '10:00 AM To 6:00 PM',
                'saturday_hours'        => '10:00 AM To 3:00 PM',
                'sunday_hours'          => 'By Appointment',

                'facebook'  => 'https://facebook.com',
                'linkedin'  => 'https://linkedin.com',
                'instagram' => 'https://instagram.com',
                'youtube'   => 'https://youtube.com',

                // Better DB consistency
                'doctor_email_unique_check'  => 1,
                'patient_email_unique_check' => 1,
            ]
        );
    }
}