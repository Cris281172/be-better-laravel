<?php

namespace App\Http\Controllers;

use App\Models\FoodCategory;
use Illuminate\Http\Request;

class FoodCategoryController extends Controller
{
    public function index(){
        $foodCategories = FoodCategory::all();
        return response()->json(['success' => true, 'data' => $foodCategories]);
    }
}
