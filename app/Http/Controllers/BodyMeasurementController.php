<?php

namespace App\Http\Controllers;

use App\Http\Requests\Dashboard\BodyMeasurementCreateRequest;
use App\Models\Food\BodyMeasurement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BodyMeasurementController extends Controller
{
    public function index(){
        $bodyMeasurement = BodyMeasurement::where('user_id', auth()->id())->latest()->first();

        return response()->json(['success' => true, 'data' => $bodyMeasurement]);
    }
    public function store(BodyMeasurementCreateRequest $request){
        BodyMeasurement::create([
            "user_id" => auth()->id(),
            "weight" => $request->weight,
            'height' => $request->height,
            "date" => Carbon::now()
        ]);
        return response()->json(['success' => true]);
    }
}
