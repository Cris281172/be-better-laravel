<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = ['name', 'break_time', 'type', 'muscle_group', 'tips', 'notes', 'owner_id'];
    public function sets(){
        return $this->hasMany(ExerciseSet::class);
    }
}
