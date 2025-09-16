<?php

namespace App\Http\Resources\Task;

use App\Http\Resources\User\UserResource;
use App\Models\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskIndexResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'title'      => $this->title,
            'description'    => $this->description,
            'status'    => $this->status,
            'status_text' => Task::STATUS_TEXTS[$this->status],
            'priority'    => $this->priority,
            'priority_text' => Task::PRIORITY_TEXTS[$this->priority],
            'user'      => new UserResource($this->whenLoaded('user')),
        ];
    }
}
