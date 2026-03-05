<?php

namespace App\Http\Controllers;

use App\Models\ExerciseSetCompletion;
use App\Models\TrainingSession;
use Illuminate\Http\Request;

class ExerciseSetCompletionController extends Controller
{
    public function update(string $id, Request $request){
        $set = ExerciseSetCompletion::where('id', $id)->firstOrFail();
        $set->update([
            "completed" => $request->completed,
            "weight" => $request->weight,
            "count" => $request->count,
        ]);

        return response()->json(['success' => true, 'data' => ["completed" => $request->completed, "id" => $set->id, "weight" => $set->weight, "count" => $set->count]]);
    }
}
