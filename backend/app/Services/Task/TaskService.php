<?php

namespace App\Services\Task;

use App\Http\Requests\Task\TaskIndexRequest;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class TaskService
{
    public function __construct(protected Task $model){}

    public function index(TaskIndexRequest $request)
    {
        $items = $this->model->query()->with(['user']);
        if ($request->filled('status')) {
            $items->where('status', '=', $request->integer('status'));
        }
        if ($request->filled('priority')) {
            $items->where('priority', '=', $request->integer('priority'));
        }
        if ($request->filled('user_id')) {
            $items->where('user_id', '=', $request->integer('user_id'));
        }

        return $items
            ->orderByDesc('created_at')
            ->get();
    }

    private function find($id) : object
    {
        $item = $this->model->query()->find($id);

        if (!$item)
        {
            throw new \Exception('Записи с таким ID не существует');
        }

        return $item;
    }

    public function create($attributes) : ?Task
    {
        $item = $this->model->query()->create($attributes);
        return $item;
    }
    public function update($attributes, $id) : bool
    {
        $item = $this->find($id);
        return $item->update($attributes);
    }

    public function getAll() : Collection
    {
        $items =  $this->model->query()
            ->with(['user'])
            ->get();

        return $items;
    }

    public function getById($id) : Task
    {
        return $this->model->query()
            ->with(['user', 'task_comments.user', 'task_notifications.user'])
            ->where('id','=', $id)
            ->first();
    }

    public function delete($id) : bool
    {
        $item = $this->find($id);
        return $item->delete();
    }

}
