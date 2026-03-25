<?php

namespace App\Models;
use App\Models\Task;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
    ];

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
