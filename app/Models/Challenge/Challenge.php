<?php

namespace App\Models\Challenge;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Challenge extends Model
{
    protected $fillable = ['title', 'category', 'description', 'duration', 'user_id', 'status', 'is_public'];

    public function userChallenges()
    {
        return $this->hasMany(UserChallenge::class, 'challenge_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function userName()
    {
        return $this->user ? $this->user->name : null;
    }
    public function scopeSearch($query, $term)
    {
        if ($term) {
            $query->where('title', 'like', '%' . $term . '%');
        }
        return $query;
    }
}
