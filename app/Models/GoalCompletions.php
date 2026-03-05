<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoalCompletions extends Model
{
    protected $fillable = ['goal_id', 'date', 'completed'];
}
