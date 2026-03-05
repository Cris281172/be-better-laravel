<?php

namespace App\Http\Controllers;

use App\Http\Requests\Dashboard\TrainingCreateRequest;
use App\Models\Training;
use App\Models\TrainingUser;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index(){
        $trainings = auth()->user()->trainings()->get();

        return response()->json(['success' => true, 'data' => $trainings]);
    }
    public function store(TrainingCreateRequest $request){
        $training = Training::create([
            "name" => $request->name,
            "description" => $request->description,
            "type" => $request->type,
            "level" => $request->level,
            "duration" => $request->duration,
            "owner_id" => auth()->id(),
        ]);
        TrainingUser::create([
            "training_id" => $training->id,
            "user_id" => auth()->id(),
        ]);
        return response()->json(['success' => true, 'data' => $training], 201);
    }
    public function show(string $id){
        $training = Training::where('id', $id)->with('exercises', 'exercises.sets')->first();

        return response()->json(['success' => true, 'data' => $training]);
    }
    public function destroy(string $id){
        Training::find($id)->delete();
        return response()->json(['success' => true]);
    }
}
