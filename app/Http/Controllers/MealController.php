<?php

namespace App\Http\Controllers;

use App\Http\Resources\MealResource;
use App\Http\Services\GeminiService;
use App\Http\Services\MealService;
use App\Models\Meal;
use App\Models\MealFood;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MealController extends Controller
{
    public function index(Request $request, MealService $mealService) {
        $dateInput = $request->input('date');
        if (!$dateInput || $dateInput === 'null' || $dateInput === 'undefined') {
            $date = now()->toDateString();
        } else {
            $date = $dateInput;
        }
        $userId = auth()->id();

        $meals = Meal::with('foods')
            ->where('user_id', $userId)
            ->whereDate('consumed_at', $date)
            ->paginate(10);

        $dailyStats = $mealService->getDailyStats($userId, $date);

        return response()->json([
            'success' => true,
            'data' => [
              'meals' => MealResource::collection($meals)->response()->getData(true),
              'daily_stats' => [
                    'kcal' => round($dailyStats->kcal ?? 0, 1),
                    'protein' => round($dailyStats->protein ?? 0, 1),
                    'fat' => round($dailyStats->fat ?? 0, 1),
                    'carbs' => round($dailyStats->carbs ?? 0, 1),
                ],
            ],
        ]);
    }
    public function userMeals (){
        $meals = Meal::with('foods')
            ->where('user_id', auth()->id())
            ->paginate(10);

        return response()->json(["success" => true, "data" => MealResource::collection($meals)->response()->getData(true)]);
    }
    public function update(string $id, Request $request) {
        Meal::where('id', $id)->update([
            "name" => $request->name,
            "consumed_at" => $request->createdAt ? Carbon::parse($request->createdAt) : Carbon::now(),
        ]);

        MealFood::where('meal_id', $id)->delete();


        foreach ($request->data as $food) {
            MealFood::updateOrCreate([
                "meal_id" => $id,
                "food_id" => $food['id'],
                "amount_g" => $food['amount'],
            ]);
        }

        return response()->json(["success" => true]);
    }
    public function show(string $id){
        $meal = Meal::with('foods')->find($id);

        return response()->json(['success' => true, 'data' => $meal]);
    }
    public function store(Request $request){
        $meal = Meal::create([
            "name" => $request->name,
            'user_id' => auth()->id(),
            "consumed_at" => $request->createdAt ? Carbon::parse($request->createdAt) : Carbon::now(),
        ]);

        foreach($request->data as $food){
            $mealFoodAmount = $food['amount'] ?? $food['pivot']['amount_g'];
            MealFood::create([
                "meal_id" => $meal->id,
                "food_id" => $food['id'],
                "amount_g" => $mealFoodAmount,
            ]);
        }

        return response()->json(["success" => true]);
    }
    public function destroy(string $id){
        Meal::where('id', $id)->delete();
        return response()->json(["success" => true]);
    }
    public function storeQuickMeal(Request $request, GeminiService $gemini)
    {
        $data = $gemini->getNutritionData($request->input('query'));

        if (!$data) {
            return response()->json(['error' => 'Nie udało się przeanalizować produktu'], 422);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
