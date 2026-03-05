<?php

namespace App\Observers;

use App\Models\User;
//use App\Models\UserPoint;

class UserObserver
{
    public function created(User $user)
    {
//        UserPoint::create([
//            'user_id' => $user->id,
//            'points' => 0,
//        ]);
    }
}
