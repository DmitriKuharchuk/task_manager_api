<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0) {
            User::factory()->count(10)->create();
        }

        Task::factory()
            ->count(50)
            ->for(User::inRandomOrder()->first()) // или через фабрику
            ->create();
    }
}
