<?php

namespace App\Http\Controllers;

use App\Http\Requests\Dashboard\GoalCreateRequest;
use App\Models\Goal;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function index(){
        $today = today();

        $goals = auth()->user()->goals()
            ->withExists([
                'completions as completed' => function ($q) use ($today) {
                    $q->whereDate('date', $today);
                }
            ])
            ->get();
        return response()->json([
            'success' => true,
            'data' => $goals,
        ]);
    }
    public function store(GoalCreateRequest $request){
        $goal = Goal::create([
            'title' => $request->title,
            "category" => $request->category,
            "user_id" => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $goal
        ]);
    }
    public function destroy(string $id){
        $goal = Goal::find($id);
        $goal->completions()->whereDate('date', now()->toDateString())->delete();

        $goal->delete();
        return response()->json(['success' => true, 'deletedID' => $goal->id]);
    }
}
