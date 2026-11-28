<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Seed User',
            'email' => 'seed@example.com',
            'password' => 'secret123',
        ]);

        foreach (['Work', 'Personal', 'School'] as $name) {
            Category::create(['name' => $name]);
        }

        Task::create([
            'title' => 'Finish HW4 plan',
            'done' => false,
            'category_id' => 3,
            'user_id' => $user->id,
        ]);

        Task::create([
            'title' => 'Buy groceries',
            'done' => false,
            'category_id' => 2,
            'user_id' => $user->id,
        ]);
    }
}
