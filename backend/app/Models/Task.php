<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Task
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $user_id
 * @property int $status
 * @property int $priority
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User $user
 * @property Collection|TaskComment[] $task_comments
 * @property Collection|TaskNotification[] $task_notifications
 *
 * @package App\Models
 */
class Task extends Model
{
    use HasFactory;

	protected $table = 'tasks';

    public const STATUS_NEW = 0;

    public const STATUS_IN_PROGRESS = 1;
    public const STATUS_COMPLETE = 2;
    public const STATUS_CANCEL = 3;

    public const PRIORITY_LOW = 0;
    public const PRIORITY_NORMAL = 1;
    public const PRIORITY_HIGH = 2;

    public const PRIORITY_TEXTS = [
        self::PRIORITY_LOW       => 'low',
        self::PRIORITY_NORMAL    => 'normal',
        self::PRIORITY_HIGH      => 'high',
    ];

    public const STATUS_TEXTS = [
        self::STATUS_NEW         => 'new',
        self::STATUS_IN_PROGRESS => 'in_progress',
        self::STATUS_COMPLETE    => 'complete',
        self::STATUS_CANCEL      => 'cancel',
    ];


	protected $casts = [
		'user_id' => 'int',
		'status' => 'int',
		'priority' => 'int'
	];

	protected $fillable = [
		'title',
		'description',
		'user_id',
		'status',
		'priority'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function task_comments()
	{
		return $this->hasMany(TaskComment::class);
	}

	public function task_notifications()
	{
		return $this->hasMany(TaskNotification::class);
	}
}
