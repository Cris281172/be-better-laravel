<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseSetCompletion extends Model
{
    protected $fillable = ['exercise_completion_id', 'order', 'count', 'weight', 'completed'];

    public function exerciseCompletion()
    {
        return $this->belongsTo(ExerciseCompletion::class);
    }
}
