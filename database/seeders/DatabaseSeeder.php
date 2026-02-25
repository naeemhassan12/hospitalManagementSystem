<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@hospital.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Doctor
        $doctorUser = User::create([
            'name' => 'Dr. House',
            'email' => 'house@hospital.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);
        Doctor::create([
            'user_id' => $doctorUser->id,
            'specialization' => 'Diagnostician',
            'bio' => 'Expert in diagnostic medicine.',
        ]);

        // Patient
        $patientUser = User::create([
            'name' => 'John Doe',
            'email' => 'john@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);
        Patient::create([
            'user_id' => $patientUser->id,
            'phone' => '1234567890',
            'address' => '123 Main St',
            'date_of_birth' => '1990-01-01',
            'gender' => 'Male',
        ]);
    }
}
