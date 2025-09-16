<?php

namespace App\Services\TaskNotification;

use App\Models\TaskNotification;
use Illuminate\Database\Eloquent\Collection;

class TaskNotificationService
{
    public function __construct(protected TaskNotification $model){}

    private function find($id) : object
    {
        $item = $this->model->query()->find($id);

        if (!$item)
        {
            throw new \Exception('Записи с таким ID не существует');
        }

        return $item;
    }

    public function create($attributes) : ?TaskNotification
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
            ->where('user_id','=', auth()->id())
            ->get();

        return $items;
    }

    public function getById($id) : TaskNotification
    {
        return $this->model->query()
            ->where('id','=', $id)
            ->first();
    }

    public function delete($id) : bool
    {
        $item = $this->find($id);
        return $item->delete();
    }

}
