<?php

namespace App\Services\User;

use App\Models\Task;
use App\Models\User;


class UserService
{
    public function __construct(protected User $model){}


    public function getByPosition($position) : User
    {
        return $this->model->query()
            ->where('position','=', $position)
            ->first();
    }


}
