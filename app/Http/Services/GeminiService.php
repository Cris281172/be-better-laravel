<?php

namespace App\Http\Services;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    public function getNutritionData(string $userInput){
        $prompt = "Wyodrębnij informacje o wartościach odżywczych dla produktu: '$userInput'.
        Zwróć dane ZAWSZE dla 100g produktu.
        Odpowiedź musi być wyłącznie poprawnym obiektem JSON o strukturze:
        {
            \"product_name\": string,
            \"kcal\": number,
            \"protein\": number,
            \"fat\": number,
            \"carbs\": number,
            \"fiber\": number
        }
        Jeśli nie jesteś pewien produktu, podaj uśrednione wartości dla najbardziej pasującego produktu.";

        try{
            $result = Gemini::generativeModel(model: 'gemini-3-flash-preview')->generateContent($prompt);

            $cleanJson = preg_replace('/^```json\s*|```$/m', '', $result->text());

            return json_decode($cleanJson, true);
        }
        catch(\Exception $e){
            Log::error("Gemini Error: " . $e->getMessage());
            return null;
        }
    }
}
