<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // 25 test students (3 pages of 10)
        for ($i = 1; $i <= 25; $i++) {
            Student::updateOrCreate(
                ['email' => "student{$i}@example.com"],
                [
                    'name' => "Test Student {$i}",
                    'phone' => '98000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                    'address' => 'Kathmandu',
                    'date_of_birth' => '2000-01-01',
                ]
            );
        }

        // Extra students to test searching
        Student::updateOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Smith',
                'phone' => '9800000101',
                'address' => 'Pokhara',
                'date_of_birth' => '1999-05-05',
            ]
        );

        Student::updateOrCreate(
            ['email' => 'johnny@example.com'],
            [
                'name' => 'Johnny Walker',
                'phone' => '9800000102',
                'address' => 'Lalitpur',
                'date_of_birth' => '1998-03-12',
            ]
        );
    }
}