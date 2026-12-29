<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => 'admin@mail.com',
            'dob' => '1975-02-11',
            'school_name' => 'Kurmitola',
            'class' => '8',
            'profession' => 'student',
            'district' => 'dhaka',
            'sub_district' => 'dhaka',
            'type' => 'admin',
            'gender' => 'male',
            'phone_no' => '0123456789',
            'password' => bcrypt('0123456789'),
            'present_address' => 'dhaka',
            'division' => 'dhaka',
            'is_club_member' => 'yes',
        ]);
    }
}