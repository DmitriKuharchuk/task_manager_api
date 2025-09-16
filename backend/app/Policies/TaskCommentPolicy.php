<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;
class TaskCommentPolicy
{

    public function create(User $user, Task $task)
    {
        return $task->status !== Task::STATUS_CANCEL
            ? Response::allow()
            : Response::deny('Comments are not allowed for cancelled tasks.');
    }

}
