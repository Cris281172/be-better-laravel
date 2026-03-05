<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Goal extends Model
{
    protected $fillable = ['title', 'category', 'user_id'];

    public function completions()
    {
        return $this->hasMany(GoalCompletions::class);
    }
}
