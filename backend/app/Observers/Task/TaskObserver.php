<?php

namespace App\Observers\Task;

use App\Jobs\SendTaskNotificationJob;
use App\Models\Task;

class TaskObserver
{
    public function creating(Task $task): void
    {
        if ($task->priority === Task::PRIORITY_HIGH) {
            $task->status = Task::STATUS_IN_PROGRESS;
        }
    }

    public function created(Task $task): void
    {
        if ($task->priority === Task::PRIORITY_HIGH) {
            SendTaskNotificationJob::dispatch($task->id, 'task_assigned');
        }
    }

    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            SendTaskNotificationJob::dispatch($task->id, 'status_changed');
        }
    }

}
