<?php

namespace Database\Factories;

use App\Models\TaskComment;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskCommentFactory extends Factory
{
    protected $model = TaskComment::class;

    public function definition(): array
    {
        return [
            'task_id' => fn() => 1,
            'user_id' => fn() => 1,
            'comment' => $this->faker->asciify('********'),
        ];
    }
}
