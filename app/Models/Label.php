<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Label extends Model
{
    use HasFactory, BelongsToTenant;

    protected $guarded = ['id'];

    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'task_labels');//Many Label has many task
    }
}
