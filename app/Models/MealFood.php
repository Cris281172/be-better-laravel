<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealFood extends Model
{
    protected $fillable = ['meal_id', 'food_id', 'amount_g'];
    public function meal()
    {
        return $this->belongsTo(Meal::class);
    }
}
