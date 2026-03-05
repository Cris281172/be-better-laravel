<?php

namespace App\Models\Challenge;

use Illuminate\Database\Eloquent\Model;

class ChallengeCompletion extends Model
{
    protected $fillable = ['user_challenge_id', 'day', 'date'];
}
