<?php

namespace App\Console\Commands\Task;

use App\Jobs\SendTaskNotificationJob;
use App\Models\Task;
use App\Models\TaskComment;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckOverdueCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:check-overdue {--dry-run : Show what would be done without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $trashTimer = Carbon::now()->subDays(7);
        $tasks = Task::query()
            ->where('status', Task::STATUS_IN_PROGRESS)
            ->where('created_at', '<', $trashTimer);

        $count = (clone $tasks)->count();

        if ($dryRun) {
            $this->info("DRY-RUN: overdue tasks found: {$count}. No changes will be made.");
            return self::SUCCESS;
        }

        $tasks->get();

        foreach ($tasks as $task) {
            TaskComment::query()->create([
                'task_id' => $task->id,
                'user_id' => $task->user_id,
                'comment' => "Task is overdue! Created {$task->created_at}",
            ]);
            SendTaskNotificationJob::dispatch($task, 'overdue');
        }

        return self::SUCCESS;
    }
}
