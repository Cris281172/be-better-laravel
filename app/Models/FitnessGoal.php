<?php

namespace App\Models;

use App\Enums\ActivityLevel;
use Illuminate\Database\Eloquent\Model;
use App\Enums\FitnessGoal as FitnessGoalEnum;
class FitnessGoal extends Model
{
    protected $fillable = ['activity_level', 'goal', 'daily_calories_target', 'user_id', 'protein_target', 'fat_target', 'carbs_target', 'start_date', 'end_date'];
    protected $casts = [
        'activity_level' => ActivityLevel::class,
        'goal' => FitnessGoalEnum::class,
    ];
}
