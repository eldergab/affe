<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskRun extends Model
{
    protected $fillable = [
        'task_id', 'user_id', 'provider', 'model', 'status',
        'input_tokens', 'output_tokens', 'response', 'error',
    ];
}