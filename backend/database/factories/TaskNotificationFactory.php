<?php

namespace Database\Factories;

use App\Models\TaskNotification;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskNotificationFactory extends Factory
{
    protected $model = TaskNotification::class;

    public function definition(): array
    {
        return [
            'task_id' => fn() => 1,
            'user_id' => fn() => 1,
            'message' => $this->faker->asciify('********'),
        ];
    }
}
