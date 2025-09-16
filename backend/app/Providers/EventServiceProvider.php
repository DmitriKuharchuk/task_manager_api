<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\TaskComment;
use App\Observers\Task\TaskObserver;
use App\Policies\TaskCommentPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $policies = [
        TaskComment::class => TaskCommentPolicy::class,
    ];

    public function boot(): void
    {
        Task::observe(TaskObserver::class);
    }
}
