<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin LateMate',
            'email' => 'admin@latemate.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create student affairs user
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@latemate.com',
            'password' => bcrypt('password'),
            'role' => 'student_affairs',
        ]);

        // Create sample students
        Student::create([
            'name' => 'Ahmad Rizki',
            'class' => 'X IPA 1',
            'major' => 'IPA',
            'homeroom_teacher' => 'Bu Sari',
        ]);

        Student::create([
            'name' => 'Siti Nurhaliza',
            'class' => 'XII IPS 2',
            'major' => 'IPS',
            'homeroom_teacher' => 'Pak Budi',
        ]);

        Student::create([
            'name' => 'Maya Sari',
            'class' => 'XI Bahasa',
            'major' => 'Bahasa',
            'homeroom_teacher' => 'Bu Dewi',
        ]);
    }
}