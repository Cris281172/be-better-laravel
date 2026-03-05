<?php

namespace App\Http\Controllers;

use App\Http\Requests\Dashboard\FoodCreateRequest;
use App\Models\Food\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index(){
        $foods = Food::search(request()->query('search'))->paginate(50);
        return response()->json(['success' => true, 'data' => $foods]);
    }
    public function store(FoodCreateRequest $request){
        Food::create([
            "name" => $request['name'],
            "description" => $request['description'],
            "kcal_per_100g" => $request['kcalPer100g'],
            "protein_per_100g" => $request['proteinPer100g'],
            "fat_per_100g" => $request['fatPer100g'],
            "carbs_per_100g" => $request['carbsPer100g'],
            "is_public" => $request['isPublic'],
            "user_id" => auth()->id(),
            "category_id" => $request['categoryID'],
        ]);

        return response()->json(['success' => true]);
    }
}
