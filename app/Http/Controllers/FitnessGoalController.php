<?php

namespace App\Http\Controllers;

use App\Enums\ActivityLevel;
use App\Http\Requests\Dashboard\FitnessGoalCreateRequest;
use App\Http\Services\NutritionService;
use App\Models\FitnessGoal;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FitnessGoalController extends Controller
{
    public function index(Request $request){
        $date = $request->get("date", now()->toDateString()) ?? Carbon::now()->toDateString();
        $goal = auth()->user()->fitnessGoal()
            ->whereDate('start_date', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereDate('end_date', '>=', $date)
                    ->orWhereNull('end_date');
            })->latest()->first();

        return response()->json(['success' => true, 'data' => $goal]);
    }
    public function store(FitnessGoalCreateRequest $request, NutritionService $service){
        $user = auth()->user();

        $measurement = $user->bodyMeasurement()->latest()->first();

        $calories = $service->calculateTdee(
            $measurement->weight,
            $measurement->height,
            $user->birth_date,
            $user->gender,
            ActivityLevel::from($request->activityLevel),
            $request->goal
        );

        $macros = $service->calculateMacros($calories, $measurement->weight, $request->goal);

        $existGoal = $user->fitnessGoal()->latest()->first();

        if($existGoal){
            $existGoal->update([
                "end_date" => Carbon::now(),
            ]);
            $existGoal->save();
        }

        $goal = FitnessGoal::create([
            'activity_level' => $request->activityLevel,
            'goal' => $request->goal,
            "user_id" => $user->id,
            'daily_calories_target' => $calories,
            'protein_target' => $macros['protein'],
            'fat_target' => $macros['fat'],
            'carbs_target' => $macros['carbs'],
            'start_date' => Carbon::now(),
        ]);


        return response()->json(["success" => true, 'data' => $goal]);
    }
}
