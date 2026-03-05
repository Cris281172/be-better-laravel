<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseCompletion extends Model
{
    protected $fillable = ['training_session_id', 'exercise_id'];
    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function sets()
    {
        return $this->hasMany(ExerciseSetCompletion::class);
    }
}
