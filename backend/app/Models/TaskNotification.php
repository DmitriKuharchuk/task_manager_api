<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TaskNotification
 *
 * @property int $id
 * @property int $task_id
 * @property int $user_id
 * @property string $message
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Task $task
 * @property User $user
 *
 * @package App\Models
 */
class TaskNotification extends Model
{
    use HasFactory;

	protected $table = 'task_notifications';

	protected $casts = [
		'task_id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'task_id',
		'user_id',
		'message'
	];

	public function task()
	{
		return $this->belongsTo(Task::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
