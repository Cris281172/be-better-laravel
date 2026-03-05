<?php

namespace App\Http\Controllers;

use App\Http\Services\UserChallengeService;
use App\Models\Challenge\Challenge;
use App\Models\Challenge\UserChallenge;
use Illuminate\Http\Request;

class UserChallengeController extends Controller
{
    public function index(UserChallengeService $service){

        return response()->json([
            'success' => true,
            'data' => $service->active(auth()->id())
        ]);
    }
    public function completed(){
        $completedChallenges = UserChallenge::where('user_id', auth()->id())->orderBy('id', 'desc')->whereNotNull('completed_at')->paginate(3);
        return response()->json(['success' => true, 'data' => $completedChallenges]);
    }
    public function destroy(string $id){
        UserChallenge::where('id', $id)->delete();

        return response()->json(['success' => true]);
    }
    public function store(Request $request)
    {
        if(!$request->id){
            $challenge = Challenge::create([
                "title" => $request->title,
                "description" => $request->description,
                "user_id" => auth()->id(),
                "category" => $request->category,
                "duration" => $request->duration,
                'is_public' => $request->isPublic,
            ]);
        }


        $userChallenge = UserChallenge::create([
            "user_id" => auth()->id(),
            'challenge_id' => $request->id ? $request->id : $challenge->id,
            'is_active' => true,
        ]);

        return response()->json(["success" => true, 'data' => $userChallenge]);
    }
}
