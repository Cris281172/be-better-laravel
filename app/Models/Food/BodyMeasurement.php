<?php

namespace App\Models\Food;

use Illuminate\Database\Eloquent\Model;

class BodyMeasurement extends Model
{
    protected $fillable = ['user_id', 'weight', 'height', 'date'];
}
