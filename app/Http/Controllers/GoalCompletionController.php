<?php

namespace App\Http\Controllers;

use App\Models\GoalCompletions;
use App\Models\UserPoint;
use Illuminate\Http\Request;

class GoalCompletionController extends Controller
{
    public function store(Request $request){
        $completion = GoalCompletions::where('goal_id', $request->goal_id)->where('date', '>=', today())->first();
        if($completion && $completion->completed){
            $completion->delete();
        }
        else if(!$completion){
            GoalCompletions::create([
                "goal_id" => $request->goal_id,
                "date" => today(),
                "completed" => $request->completed,
            ]);
        }
        return response()->json(['completion' => $completion, 'success' => true]);
    }
}
