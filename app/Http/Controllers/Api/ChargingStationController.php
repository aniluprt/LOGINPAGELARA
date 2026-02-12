<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChargingStation;

class ChargingStationController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => ChargingStation::where('status', 'active')->get()
        ]);
    }
}
