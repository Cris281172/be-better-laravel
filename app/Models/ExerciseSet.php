<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseSet extends Model
{
    protected $fillable = ['order', 'count', 'weight', 'exercise_id'];

    public function completion()
    {
        return $this->hasOne(ExerciseSetCompletion::class);
    }
}
