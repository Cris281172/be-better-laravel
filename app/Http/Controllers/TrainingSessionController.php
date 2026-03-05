<?php

namespace App\Http\Controllers;

use App\Models\ExerciseCompletion;
use App\Models\ExerciseSetCompletion;
use App\Models\Training;
use App\Models\TrainingSession;
use Illuminate\Http\Request;

class TrainingSessionController extends Controller
{
    private function calculateStats(TrainingSession $session): TrainingSession
    {
        $totalSets = 0;
        $totalWeight = 0;
        $totalReps = 0;

        foreach ($session->exerciseCompletions as $exerciseCompletion) {
            $exerciseTotalWeight = 0;
            $exerciseTotalReps = 0;
            $exerciseMaxWeight = 0;

            foreach ($exerciseCompletion->sets as $set) {
                if ($set->completed) {
                    $weight = $set->weight ?? 0;
                    $reps = $set->count ?? 0;

                    $totalSets++;
                    $totalWeight += $weight * $reps;
                    $totalReps += $reps;

                    $exerciseTotalWeight += $weight * $reps;
                    $exerciseTotalReps += $reps;
                    $exerciseMaxWeight = max($exerciseMaxWeight, $weight);
                }
            }

            $exerciseCompletion->totalWeight = $exerciseTotalWeight;
            $exerciseCompletion->totalReps = $exerciseTotalReps;
            $exerciseCompletion->maxWeight = $exerciseMaxWeight;
        }

        $session->totalSets = $totalSets;
        $session->totalWeight = $totalWeight;
        $session->totalReps = $totalReps;

        return $session;
    }
    public function index() {
        $trainings = TrainingSession::with('exerciseCompletions.sets', 'exerciseCompletions.exercise', 'training')
            ->where('user_id', auth()->id())
            ->whereNotNull('finished_at')
            ->orderBy('finished_at', 'desc')
            ->paginate(10);

        $trainings->getCollection()->transform(function($session) {
            $totalSets = 0;
            $totalWeight = 0;
            $totalReps = 0;

            foreach ($session->exerciseCompletions as $exerciseCompletion) {
                $exerciseTotalWeight = 0;
                $exerciseTotalReps = 0;
                $exerciseMaxWeight = 0;

                foreach ($exerciseCompletion->sets as $set) {
                    if($set->completed){
                        $setWeight = $set->weight ?? 0;
                        $setReps = $set->count ?? 0;

                        $totalSets++;
                        $totalWeight += $setWeight * $setReps;
                        $totalReps += $setReps;

                        $exerciseTotalWeight += $setWeight * $setReps;
                        $exerciseTotalReps += $setReps;
                        if ($setWeight > $exerciseMaxWeight) {
                            $exerciseMaxWeight = $setWeight;
                        }
                    }
                }

                $exerciseCompletion->totalWeight = $exerciseTotalWeight;
                $exerciseCompletion->totalReps = $exerciseTotalReps;
                $exerciseCompletion->maxWeight = $exerciseMaxWeight;
            }

            $session->totalSets = $totalSets;
            $session->totalWeight = $totalWeight;
            $session->totalReps = $totalReps;

            return $session;
        });

        return response()->json(['success' => true, 'data' => $trainings]);
    }

    public function show(string $id){
        $trainingSession = TrainingSession::with('exerciseCompletions.sets', 'exerciseCompletions.exercise', 'training')->find($id);

        if (!$trainingSession) {
            return response()->json([
                'success' => false,
                'message' => 'Training session not found.'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $trainingSession
        ]);
    }
    public function store(Request $request){
        $session = TrainingSession::create([
            'training_id' => $request->trainingID,
            'user_id' => auth()->id(),
            'started_at' => now(),
            'finished_at' => null,
        ]);

        $training = Training::with('exercises.sets')->where('id', $request->trainingID)->firstOrFail();

        foreach ($training->exercises as $exercise) {
            $exerciseCompletion = ExerciseCompletion::create([
                "exercise_id" => $exercise->id,
                "training_session_id" => $session->id,
            ]);
            foreach ($exercise->sets as $set) {
                ExerciseSetCompletion::create([
                   "exercise_completion_id" => $exerciseCompletion->id,
                   "order" => $set->order,
                   "count" => $set->count,
                   "weight" => $set->weight,
                   "completed" => false
                ]);
            }
        }
        $sessionWithRelations = TrainingSession::with('exerciseCompletions.sets', 'exerciseCompletions.exercise', 'training')->find($session->id);

        return response()->json(["success" => true, "data" => $sessionWithRelations]);
    }
    public function finish(string $id)
    {
        $session = TrainingSession::with(
            'exerciseCompletions.sets',
            'exerciseCompletions.exercise',
            'training'
        )->findOrFail($id);

        if ($session->finished_at) {
            return response()->json([
                'success' => false,
                'message' => 'Session already finished.'
            ], 400);
        }

        $session->update([
            'finished_at' => now()
        ]);

        $originalTraining = Training::where('id', $session->training_id)->with('exercises', 'exercises.sets')->first();

        $session = $this->calculateStats($session);

        return response()->json([
            'success' => true,
            'data' => [
                'session' => $session,
                'originalTraining' => $originalTraining
            ],
        ]);
    }

    public function destroy(string $id){
        TrainingSession::destroy($id);
        return response()->json(["success" => true]);
    }
}
