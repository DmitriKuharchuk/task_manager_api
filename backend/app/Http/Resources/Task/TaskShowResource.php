<?php

namespace App\Http\Resources\Task;

use App\Http\Resources\TaskComment\TaskCommentIndexResource;
use App\Http\Resources\TaskNotification\TaskNotificationIndexResource;
use App\Http\Resources\User\UserResource;
use App\Models\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskShowResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            'status'         => $this->status,
            'status_text'    => Task::STATUS_TEXTS[$this->status] ?? null,
            'priority'       => $this->priority,
            'priority_text'  => Task::PRIORITY_TEXTS[$this->priority] ?? null,
            'user'           => new UserResource($this->whenLoaded('user')),
            'comments'       => TaskCommentIndexResource::collection($this->whenLoaded('task_comments')),
            'notifications'  => TaskNotificationIndexResource::collection($this->whenLoaded('task_notifications')),
        ];
    }
}
