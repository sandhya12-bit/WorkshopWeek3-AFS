<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::first()->id;
        $statuses = ['pending', 'in-progress', 'completed'];

        for ($i = 1; $i <= 12; $i++) {
            DB::table('tasks')->insert([
                'user_id'     => $userId,
                'title'       => "Sample Task $i",
                'description' => $i % 4 === 0
                    ? 'This is a longer description to check that the task card keeps long text readable and does not take too much space on the page.'
                    : "Short description for task $i.",
                'status'      => $statuses[$i % 3],
                'due_date'    => now()->addDays($i)->toDateString(),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}