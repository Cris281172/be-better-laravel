<?php

namespace App\Http\Controllers;

use App\Models\ExerciseSet;
use http\Env\Response;
use Illuminate\Http\Request;

class ExerciseSetController extends Controller
{
    public function updateSets(Request $request)
    {
        foreach ($request->all() as $item) {
            $exerciseSet = ExerciseSet::findOrFail($item['setID']);

            if ($item['field'] === 'count') {
                $exerciseSet->count = $item['newValue'];
            } elseif ($item['field'] === 'weight') {
                $exerciseSet->weight = $item['newValue'];
            }

            $exerciseSet->save();
        }

        return response()->json(['success' => true]);
    }
}
