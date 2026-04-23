<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TripViewController extends Controller
{
   public function index(Request $request)
{
    $userId = auth()->id();

    if (!$userId) {
        return response()->json([], 200);
    }

    return response()->json(
        \App\Models\Trip::where('UserId', $userId)->get()
    );
}
//     public function index(Request $request)
// {
//     $userId = auth()->id();

//     $trips = \App\Models\Trip::with([
//         'destination',
//         'startLocation'
//     ])
//     ->where('UserId', $userId)
//     ->orderBy('CreatedAt', 'desc')
//     ->get();

//     return response()->json($trips);
// }
}
