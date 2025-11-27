<?php

namespace Database\Seeders;

use App\Models\Classes;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample classes
        $class1 = Classes::create(['name' => 'XII RPL A']);
        $class2 = Classes::create(['name' => 'XII RPL B']);

        // Create sample students
        Student::create([
            'nis' => '1234567890',
            'name' => 'Ahmad Rifai',
            'class_id' => $class1->id,
            'password' => Hash::make('password123'),
        ]);

        Student::create([
            'nis' => '1234567891',
            'name' => 'Budi Santoso',
            'class_id' => $class1->id,
            'password' => Hash::make('password123'),
        ]);

        Student::create([
            'nis' => '1234567892',
            'name' => 'Citra Dewi',
            'class_id' => $class2->id,
            'password' => Hash::make('password123'),
        ]);

        // Create sample teachers/admins
        User::create([
            'name' => 'Dr. Supriyanto',
            'email' => 'supriyanto@school.edu',
            'password' => Hash::make('password123'),
            'role' => 'guru',
        ]);

        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@school.edu',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}
