<?php
namespace App\Http\Services;

use App\Enums\ActivityLevel;
use Carbon\Carbon;

class NutritionService
{
    public function calculateTdee($weight, $height, string $birthDate, $gender, ActivityLevel $activity, $goal)
    {
        $age = Carbon::parse($birthDate)->age;
        $bmr = ($gender === 1)
            ? (10 * $weight) + (6.25 * $height) - (5 * $age) + 5
            : (10 * $weight) + (6.25 * $height) - (5 * $age) - 161;

        $tdee = $bmr * $activity->multiplier();

        return match($goal) {
            'lose_weight' => round($tdee - 400),
            'build_muscle'      => round($tdee + 300),
            default     => round($tdee),
        };
    }

    public function calculateMacros(int $totalCalories, float $weight, string $goal): array
    {
        $proteinGrams = ($goal === 'lose_weight') ? $weight * 2.2 : $weight * 2.0;
        $proteinKcal = $proteinGrams * 4;

        $fatGrams = $weight * 0.9;
        $fatKcal = $fatGrams * 9;

        $remainingKcal = $totalCalories - ($proteinKcal + $fatKcal);
        $carbGrams = $remainingKcal / 4;

        return [
            'calories' => $totalCalories,
            'protein' => round($proteinGrams),
            'fat' => round($fatGrams),
            'carbs' => round($carbGrams),
        ];
    }
}
