<?php

namespace App\Http\Requests\Dashboard;

use App\Enums\ActivityLevel;
use App\Enums\FitnessGoal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class FitnessGoalCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'activityLevel' => ['required', new Enum(ActivityLevel::class)],
            'goal' => ['required', new Enum(FitnessGoal::class)],
            'dailyCaloriesTarget' => 'nullable|integer|min:1000',
        ];
    }
}
