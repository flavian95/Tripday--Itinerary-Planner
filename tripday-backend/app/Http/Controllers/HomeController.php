<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;

class HomeController extends Controller
{
    public function getTopDestinations()
{
    $destinations = Destination::orderBy('PopularityScore', 'desc')
                               ->limit(15)
                               ->get();

    return response()->json($destinations);
}
}