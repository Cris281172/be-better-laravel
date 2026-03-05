<?php

namespace App\Http\Controllers;

use App\Http\Requests\Dashboard\ExerciseCreateRequest;
use App\Models\Exercise;
use App\Models\ExerciseSet;
use App\Models\TrainingExercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function store(ExerciseCreateRequest $request) {
        $exercise = Exercise::create([
            "name" => $request->name,
            "break_time" => $request->breakTime,
            "type" => $request->type,
            "muscle_group" => $request->muscleGroup,
            "tips" => $request->tips,
            "notes" => $request->notes,
            "owner_id" => auth()->id()
        ]);

        foreach ($request->sets as $index => $set) {
            ExerciseSet::create([
                'exercise_id' => $exercise->id,
                'order' => $index + 1,
                'weight' => $set['weight'],
                'count' => $set['count'],
            ]);
        }
        TrainingExercise::create([
            "exercise_id" => $exercise->id,
            "training_id" => $request->trainingID,
        ]);

        return response()->json(["success" => true, "data" => $exercise]);
    }
}
