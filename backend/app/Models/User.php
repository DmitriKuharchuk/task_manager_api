<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property int $position
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|TaskComment[] $task_comments
 * @property Collection|TaskNotification[] $task_notifications
 * @property Collection|Task[] $tasks
 *
 * @package App\Models
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const POSITION_MANAGER = 0;

    public const POSITION_DEVELOPER = 1;
    public const POSITION_TESTER = 2;


    public const POSITION_TEXTS = [
        self::POSITION_MANAGER      => 'manager',
        self::POSITION_DEVELOPER    => 'developer',
        self::POSITION_TESTER       => 'tester',
    ];

	protected $table = 'users';

	protected $casts = [
		'position' => 'int',
		'email_verified_at' => 'datetime'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'email',
		'position',
		'email_verified_at',
		'password',
		'remember_token'
	];

	public function task_comments()
	{
		return $this->hasMany(TaskComment::class);
	}

	public function task_notifications()
	{
		return $this->hasMany(TaskNotification::class);
	}

	public function tasks()
	{
		return $this->hasMany(Task::class);
	}
}
