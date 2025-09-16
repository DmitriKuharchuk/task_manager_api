<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title'       => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'user_id'     => User::factory(),
            'status'      => $this->faker->randomElement([
                Task::STATUS_NEW,
                Task::STATUS_IN_PROGRESS,
                Task::STATUS_COMPLETE,
                Task::STATUS_CANCEL,
            ]),
            'priority'    => $this->faker->randomElement([
                Task::PRIORITY_LOW,
                Task::PRIORITY_NORMAL,
                Task::PRIORITY_HIGH,
            ]),
        ];
    }
}
