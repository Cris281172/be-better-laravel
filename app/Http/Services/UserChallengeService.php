<?php

namespace App\Http\Services;

use App\Models\Challenge\UserChallenge;

class UserChallengeService
{
    public function active($userID, $perPage = 20)
    {
        return UserChallenge::where('user_id', $userID)
            ->whereNull('completed_at')
            ->orderBy('created_at', 'desc')
            ->with(['challenge', 'completions'])
            ->paginate($perPage);
    }
}
