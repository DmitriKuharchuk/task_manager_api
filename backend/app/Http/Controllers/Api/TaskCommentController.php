<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskComment\TaskCommentRequest;
use App\Http\Resources\TaskComment\TaskCommentShowResource;
use App\Models\Task;
use App\Models\TaskComment;
use App\Services\Task\TaskService;
use App\Services\TaskComment\TaskCommentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TaskCommentController extends Controller
{
    use AuthorizesRequests;

    public function __construct(protected TaskCommentService $taskCommentService, protected TaskService $taskService)
    {
    }

    public function store(TaskCommentRequest $request, Task $task)
    {
        $this->authorize('create',[TaskComment::class, $task]);
        $data = $request->validated();
        $data['task_id'] = $task->id;
        $data['user_id'] = auth()->id();
        $comment = $this->taskCommentService->create($data);
        return (new TaskCommentShowResource($comment->load(['user', 'task'])));
    }


}
