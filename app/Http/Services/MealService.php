<?php

namespace App\Http\Services;

use App\Models\MealFood;

class MealService
{
    public function getDailyStats(int $userId, string $date)
    {
        return MealFood::join('meals', 'meal_food.meal_id', '=', 'meals.id')
            ->join('food', 'meal_food.food_id', '=', 'food.id')
            ->where('meals.user_id', $userId)
            ->whereDate('meals.consumed_at', $date)
            ->selectRaw('
                SUM(food.kcal_per_100g * meal_food.amount_g / 100) as kcal,
                SUM(food.protein_per_100g * meal_food.amount_g / 100) as protein,
                SUM(food.fat_per_100g * meal_food.amount_g / 100) as fat,
                SUM(food.carbs_per_100g * meal_food.amount_g / 100) as carbs
            ')
            ->first();
    }
}
