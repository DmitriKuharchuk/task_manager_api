<?php

namespace App\Http\Resources\TaskComment;

use App\Http\Resources\User\UserResource;
use App\Http\Resources\Task\TaskIndexResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskCommentShowResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'       => $this->id,
            'task_id'  => $this->task_id,
            'user'     => new UserResource($this->whenLoaded('user')),
            'comment'  => $this->comment,
        ];
    }
}
