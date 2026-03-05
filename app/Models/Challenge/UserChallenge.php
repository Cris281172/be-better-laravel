<?php

namespace App\Models\Challenge;

use Illuminate\Database\Eloquent\Model;

class UserChallenge extends Model
{
    protected $fillable = ['user_id', 'challenge_id', 'is_active', 'started_at', 'completed_at'];
    protected $appends = ['progress', 'day', 'remaining_days', 'is_today_completed'];

    public function challenge(){
        return $this->belongsTo(Challenge::class);
    }
    public function getProgressAttribute()
    {
        if ($this->challenge->duration === 0) {
            return 0;
        }

        return round(($this->day / $this->challenge->duration) * 100, 2);
    }

    public function getRemainingDaysAttribute()
    {
        return $this->challenge->duration - $this->day;
    }

    public function completions()
    {
        return $this->hasMany(
            ChallengeCompletion::class,
            'user_challenge_id'
        );
    }

    public function getDayAttribute()
    {
        return $this->completions()->count();
    }

    public function getIsTodayCompletedAttribute()
    {
        return $this->completions()
            ->whereDate('date', today())
            ->exists();
    }

}
