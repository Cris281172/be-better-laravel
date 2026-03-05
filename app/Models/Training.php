<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Training extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'type', 'level', 'duration', 'owner_id'];

    public function exercises()
    {
        return $this->belongsToMany(
            Exercise::class,
            'training_exercises',
            'training_id',
            'exercise_id'
        );
    }

}
