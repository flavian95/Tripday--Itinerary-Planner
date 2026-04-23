<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TripController extends Controller
{
public function store(Request $request)
{
    // $validated = $request->validate([
    //     'UserId'                => 'required|integer',
    //     'CreatedAt'             => 'required',
    //     'StartLocationId'       => 'required',
    //     'TotalEstimatedMinutes' => 'nullable',
    //     'TotalTravelTime'       => 'nullable',
    //     'DestinationId'         => 'required' 
    // ]);

    $validated = $request->validate([
        // 'UserId'                => 'required|integer',
        'CreatedAt'             => 'required|date',
        'StartLocationId'       => 'required|integer|exists:Locations,Id',
        'TotalEstimatedMinutes' => 'nullable|integer|min:0',
        'TotalTravelTime'       => 'nullable|integer|min:0',
        'DestinationId'         => 'required|integer|exists:Destinations,Id' 
    ]);

    $validated['UserId'] = auth()->id();

    $trip = Trip::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Trip saved successfully.',
        'data'    => $trip
    ], 201);
}
}