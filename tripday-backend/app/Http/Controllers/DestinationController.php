<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::now('Europe/Bucharest')->dayOfWeek;
        $userId = auth('sanctum')->id();
        
        // 1. Base Query with User Preferences (from our previous fix)
        $query = Destination::with(['openingHours' => function ($q) use ($today) {
            $q->where('DayOfWeek', $today);
        }]);

        if ($userId) {
            $query->leftJoin('UserPreferences', function($join) use ($userId) {
                $join->on('Destinations.CategoryId', '=', 'UserPreferences.PreferredCategoryId')
                     ->where('UserPreferences.UserId', '=', $userId);
            })
            ->select('Destinations.*')
            ->selectRaw('(Destinations.PopularityScore + (COALESCE(UserPreferences.Weight, 0) * 12)) as final_ranking_score')
            ->orderBy('final_ranking_score', 'desc');
        } else {
            $query->orderBy('PopularityScore', 'desc');
        }


        if ($request->filled('env')) {
            $env = $request->query('env');

        switch ($env) {
        case 'indoor':
            $query->where('Indoor', 1)->where('Outdoor', 0);
            break;

        case 'outdoor':
            $query->where('Indoor', 0)->where('Outdoor', 1);
            break;

        case 'both':
        default:
            break;
        }
        }

        $destinations = $query->get();

        // ==========================================
        // 2. OSRM TRAVEL TIME FILTERING
        // ==========================================
        // if ($request->has('location') && $request->has('hours')) 
        if ($request->filled('location') && $request->filled('hours'))
            {
            $maxSeconds = $request->query('hours') * 3600; // OSRM returns seconds
            $cityName = $request->query('location');
            
            // $origin = Location::where('Name', $cityName)->first();
            $origin = Location::whereRaw('LOWER(Name) = ?', [strtolower($cityName)])->first();

            if ($origin && $destinations->isNotEmpty()) {
                // OSRM format: lon,lat
                $coords = [$origin->Longitude . ',' . $origin->Latitude];
                
                foreach ($destinations as $dest) {
                    $coords[] = $dest->Longitude . ',' . $dest->Latitude;
                }

                // Combine coords into a semicolon-separated string
                $coordString = implode(';', $coords);

                // Call OSRM Table API
                // sources=0 means the FIRST coordinate (the city) is the origin
                $osrmUrl = "https://router.project-osrm.org/table/v1/driving/{$coordString}?sources=0";
                
                try {
                    $response = Http::timeout(5)->get($osrmUrl);

                    // $response = Http::withOptions([
                    //  'verify' => false
                    //  ])->timeout(5)->get($osrmUrl);
                    
                    if ($response->successful()) {
                        \Log::info('OSRM durations:', $response->json());

                        $durations = $response->json()['durations'][0]; 
                        // Array of times in seconds
                        // Filter the collection based on OSRM times
                        // Note: $durations[0] is distance from origin to itself (0).
                        // Destinations start at index 1.

                        $destinations = $destinations->values();

                        $filteredDestinations = collect();

                        foreach ($destinations as $index => $dest) {
                          $osrmIndex = $index + 1;

                        if (!isset($durations[$osrmIndex])) {
                             continue;
                        }

                        $travelTime = $durations[$osrmIndex];

                        if ($travelTime === null || $travelTime > $maxSeconds) {
                            continue;
                        }

                        $dest->calculatedTravelTime = round($travelTime / 3600, 1);
                        $filteredDestinations->push($dest);
                       }

                        $destinations = $filteredDestinations->values();

                        // $filteredDestinations = $destinations->filter(function ($dest, $key) use ($durations, $maxSeconds)
                        //  {
                        //     $osrmIndex = $key + 1; 
                        //     $travelTime = $durations[$osrmIndex];

                        //     // OSRM returns null if no route is possible (e.g. across an ocean)
                        //     if ($travelTime === null || $travelTime > $maxSeconds) {
                        //         return false; 
                        //     }

                        //     // Optional: Attach the accurate travel time to the model so Vue can display it!
                        //     $dest->calculatedTravelTime = round($travelTime / 3600, 1); 
                            
                        //     return true;
                        // })->values(); // Reset array keys

                        // $destinations = $filteredDestinations;
                    }
                } catch (\Exception $e) {
                    // Fallback to Haversine here if you want to be super safe when OSRM fails
                    \Log::error('OSRM API Failed: ' . $e->getMessage());
                }
            }
        }

        if ($request->has('limit')) {
            $destinations = $destinations->take($request->query('limit'));
        }

        return response()->json($destinations);
    }
}