<?php

namespace App\Http\Controllers;

use App\Models\UserPreference;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;

class PreferenceController extends Controller
{
    // Fetch dropdown options and current user preferences
    public function getPreferences(Request $request)
    {
        $user = $request->user();
        
        // Get user's existing preference (assuming 1 preference per user for now, 
        // though your DB allows multiple unique categories per user)
        $preference = UserPreference::where('UserId', $user->Id)->first();

        // Convert the 0-1 DB weight back to a 1-10 scale for the UI slider
        $displayWeight = $preference ? ($preference->Weight * 10) : 5; // Default to 5

        return response()->json([
            'preference' => $preference,
            'uiWeight' => $displayWeight,
            'categories' => Category::all(['Id', 'Name']),
            'locations' => Location::all(['Id', 'Name'])
        ]);
    }

    // Save or update preferences
    public function savePreferences(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'categoryId' => 'required|exists:Categories,Id',
            'locationId' => 'required|exists:Locations,Id',
            'weight' => 'required|numeric|min:1|max:10' // UI sends 1-10
        ]);

        // Convert 1-10 to 0.1-1.0 for the database
        $dbWeight = $validated['weight'] / 10.0;

        // Update existing preference or create a new one
        $preference = UserPreference::updateOrCreate(
            ['UserId' => $user->Id], // Find by User (Update)
            [
                'PreferredCategoryId' => $validated['categoryId'],
                'PreferredLocationId' => $validated['locationId'],
                'Weight' => $dbWeight
            ] // Or Create with these values
        );

        return response()->json(['message' => 'Preferences updated!', 'preference' => $preference]);
    }
}