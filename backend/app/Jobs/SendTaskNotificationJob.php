<?php

namespace App\Jobs;

use App\Models\Task;
use App\Models\TaskNotification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendTaskNotificationJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $taskId, public string $message)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $task = Task::query()->find($this->taskId);
        if (!$task) {
            Log::warning("SendTaskNotificationJob: task {$this->taskId} not found, message={$this->message}");
            return;
        }

        $managers = User::query()
            ->where('position','=','manager')
            ->get();

        if (count($managers) === 0) {
            Log::warning("SendTaskNotificationJob: task {$this->taskId} not found, message={$this->message}");
            return;
        }

        foreach ($managers as $manager) {
            TaskNotification::query()->create([
                'task_id' => $task->id,
                'user_id' => $manager->id,
                'message' => "Task:".$this->taskId." message:".$this->message,
            ]);
            Log::warning("SendTaskNotificationJob: task {$this->taskId} not found, message={$this->message}");
        }
    }
}
