<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;
use Carbon\Carbon;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::now('Europe/Bucharest')->dayOfWeek;

        $query = Destination::with(['openingHours' => function ($q) use ($today) {
            $q->where('DayOfWeek', $today);
        }])->orderBy('PopularityScore', 'desc');

        if ($request->has('limit')) {
            $query->limit($request->query('limit'));
        }

        return response()->json($query->get());
    }
    
    public function getLocations() {
    return response()->json(\App\Models\Location::all(['Id', 'Name', 'Latitude', 'Longitude']));
}
}