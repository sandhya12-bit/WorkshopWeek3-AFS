<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $levels = ['Easy', 'Medium', 'Hard'];

        for ($i = 1; $i <= 12; $i++) {
            // user_id is set by the relationship, so old data stays untouched
            $user->courses()->create([
                'name'        => "Sample Course $i",
                'description' => $i % 4 === 0
                    ? 'This is a longer description to check that the course card keeps long text readable and does not take too much space on the page.'
                    : "Short description for course $i.",
                'duration'    => 4 + $i,
                'fee'         => 10000 + ($i * 1500),
                'difficulty'  => $levels[$i % 3],
                'is_active'   => $i % 3 !== 0,
            ]);
        }
    }
}