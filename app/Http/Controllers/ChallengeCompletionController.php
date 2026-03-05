<?php

namespace App\Http\Controllers;

use App\Http\Services\UserChallengeService;
use App\Models\Challenge\Challenge;
use App\Models\Challenge\ChallengeCompletion;
use App\Models\Challenge\UserChallenge;
use Illuminate\Http\Request;

class ChallengeCompletionController extends Controller
{
    public function store(Request $request){
        $alreadyCompletedToday = ChallengeCompletion::where('user_challenge_id', $request->challengeID)
            ->whereDate('date', today())
            ->exists();

        if ($alreadyCompletedToday) {
            return response()->json([
                'success' => false,
                'message' => 'Challenge na dziś został już wykonany'
            ], 409);
        }

        $lastCompletion = ChallengeCompletion::where('user_challenge_id', $request->challengeID)
            ->orderBy('day', 'desc')
            ->first();

        $day = $lastCompletion ? $lastCompletion->day + 1 : 1;

        ChallengeCompletion::create([
            "user_challenge_id" => $request->challengeID,
            "day" => $day,
            "date" => today(),
        ]);

        $challenge = UserChallenge::where('id', $request->challengeID)->first();
        $isCompleted = $day >= $challenge->challenge->duration;
        if($isCompleted){
            $challenge->completed_at = now();
            $challenge->save();
        }

        return response()->json(['success' => true, "data" => ['completed' => $isCompleted]]);
    }
    public function destroy(string $id){
        ChallengeCompletion::where('user_challenge_id', $id)->whereDate('date', now()->toDateString())->delete();

        return response()->json(['success' => true]);
    }

}
