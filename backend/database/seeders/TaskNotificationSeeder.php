<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;
use App\Models\TaskNotification;

class TaskNotificationSeeder extends Seeder
{
    public function run(): void
    {
        if (Task::count() === 0) {
            $this->call(TaskSeeder::class);
        }
        if (User::count() === 0) {
            $this->call(UserSeeder::class);
        }

        TaskNotification::factory()
            ->count(50)
            ->for(Task::inRandomOrder()->first())
            ->for(User::inRandomOrder()->first())
            ->create();
    }
}
