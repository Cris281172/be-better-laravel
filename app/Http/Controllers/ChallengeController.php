<?php

namespace App\Http\Controllers;

use App\Models\Challenge\Challenge;
use App\Models\Challenge\UserChallenge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChallengeController extends Controller
{
    public function index(){
        $challenges = auth()->user()->challenges()->where('completed_at', null)
            ->get()
            ->map(function ($challenge) {
                $completedDays = $challenge->completions->pluck('day');
                $totalCompleted = $completedDays->count();
                $progressPercent = $totalCompleted / $challenge->duration * 100;

                $challenge->progress = $progressPercent;
                $challenge->day = $totalCompleted;
                $challenge->remaining_days = $challenge->duration - $totalCompleted;

                $challenge->is_today_completed = $challenge->isTodayCompleted();

                $challenge->makeHidden('completions');

                return $challenge;
            });
        return response()->json(['success' => true, 'data' => $challenges]);
    }
    public function store(Request $request)
    {
        $data = Challenge::create([
            "title" => $request->title,
            "description" => $request->description,
            "user_id" => auth()->id(),
            "category" => $request->category,
            "duration" => $request->duration,
            'is_public' => $request->isPublic,
        ]);

        UserChallenge::create([
            "user_id" => auth()->id(),
            'challenge_id' => $data->id,
            'is_active' => true,
        ]);

        return response()->json(["success" => true, 'data' => $data]);
    }
    public function completed(){
        $completedChallenges = Challenge::whereNotNull('completed_at')->paginate(3);
        return response()->json(['success' => true, "data" => $completedChallenges]);
    }
    public function suggestion(Request $request){
        $query = $request->input('search');

        $suggestionChallenges = Challenge::where('is_public', true)
            ->withExists([
                'userChallenges as isActive' => function ($query) {
                    $query->where('user_id', auth()->id())
                        ->whereNull('completed_at');
                }
            ])
            ->orderBy('created_at', 'desc')
            ->with(['user:id,name'])
            ->search($query)
            ->paginate(4);

        return response()->json([
            "success" => true,
            "data" => $suggestionChallenges
        ]);
    }

}
