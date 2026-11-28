<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = ['name', 'provider', 'model', 'role', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}