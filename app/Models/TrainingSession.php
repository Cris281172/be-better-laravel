<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    protected $fillable = ['training_id', 'user_id', 'started_at', 'finished_at'];

    public function training(){
        return $this->belongsTo(Training::class)->withTrashed();
    }
    public function exerciseCompletions()
    {
        return $this->hasMany(ExerciseCompletion::class);
    }
}
