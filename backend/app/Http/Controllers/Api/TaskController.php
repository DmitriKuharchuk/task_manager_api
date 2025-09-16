<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\TaskIndexRequest;
use App\Http\Requests\Task\TaskRequest;
use App\Http\Requests\Task\TaskUpdateRequest;
use App\Http\Resources\Task\TaskIndexResource;
use App\Http\Resources\Task\TaskShowResource;
use App\Jobs\SendTaskNotificationJob;
use App\Models\Task;
use App\Models\User;
use App\Services\Task\TaskService;
use App\Services\TaskComment\TaskCommentService;
use App\Services\User\UserService;
use Illuminate\Support\Facades\Request;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{

    public function __construct(protected TaskService $service,protected UserService $userService,protected TaskCommentService $taskCommentService)
    {

    }

    public function index(TaskIndexRequest $request)
    {
        return TaskIndexResource::collection($this->service->index($request));
    }

    public function store(TaskRequest $request)
    {
        $data = $request->validated();
        if (!isset($data['user_id'])){
            $user = $this->userService->getByPosition(User::POSITION_MANAGER);
            !empty($user->id) ?  $data['user_id'] = $user->id
                : throw ValidationException::withMessages(['message' => "Нет пользователя/менеджера для привязки задачи"]);
        }

        if (!isset($data['priority'])){
            $data['priority'] = Task::PRIORITY_NORMAL;
        }
        $data['status'] = Task::STATUS_NEW;

        $task = $this->service->create($data);

        return new TaskShowResource($task->load(['user','task_comments','task_notifications']));
    }

    public function show(Task $task)
    {
        return new TaskShowResource($this->service->getById($task->id));
    }

    public function update(TaskUpdateRequest $request, Task $task)
    {
        $data = $request->validated();
        $oldStatus = $task->status;
        $this->service->update($data,$task->id);
        $task = $this->service->getById($task->id);

        if ($task->status === Task::STATUS_COMPLETE){
            $user = User::where('id','=',$task->user_id)
                ->first();

            $dataComment = [
                'task_id' => $task->id,
                'user_id' => $user->id,
                'comment' => "Task completed by {$user->name}",
            ];

            $this->taskCommentService->create($dataComment);
        }

        if ($oldStatus != $task->status){
            SendTaskNotificationJob::dispatch($task->id, 'status_changed');
        }


        return new TaskShowResource($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(
            [
                'message' => 'Task deleted successfully',
            ]
        );
    }

}
