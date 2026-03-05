<?php

namespace App\Models;

use App\Models\Food\Food;
use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = ['name', 'user_id', 'consumed_at'];
    public function foods()
    {
        return $this->belongsToMany(Food::class, 'meal_food')
            ->withPivot('amount_g');
    }
}
