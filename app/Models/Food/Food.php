<?php

namespace App\Models\Food;

use App\Models\Meal;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $fillable = ['name', 'description', 'kcal_per_100g', 'protein_per_100g', 'fat_per_100g', 'carbs_per_100g', 'is_public', 'user_id', 'category_id'];
    public function meals()
    {
        return $this->belongsToMany(Meal::class, 'meal_food')
            ->withPivot('amount_g');
    }
    public function scopeSearch($query, $search){
        if(!$search){
            return $query;
        }
        return $query->where('name', 'like', '%' . $search . '%');
    }
}
