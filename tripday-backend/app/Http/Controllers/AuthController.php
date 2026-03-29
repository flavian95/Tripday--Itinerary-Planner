<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:100',
            'lastName'  => 'required|string|max:100',
            'email'     => 'required|email|unique:users,Email',
            'password'  => 'required|min:6',
            'phone'     => 'nullable|string'
        ]);

        $user = User::create([
            'FirstName' => $validated['firstName'],
            'LastName'  => $validated['lastName'],
            'Email'     => $validated['email'],
            'Password'  => $validated['password'],
            // 'Password'  => Hash::make($validated['password']),
            'Phone'     => $validated['phone'] ?? null,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
        'user' => $user,
        'token' => $token
        ]);
    }

    public function login(Request $request) {

    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('Email', $validated['email'])->first();

    if (!$user || !Hash::check($validated['password'], $user->Password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token
    ]);
}

public function updateProfile(Request $request)
{
    $user = $request->user();

    // $user = User::find($request->userId);

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    if (!Hash::check($request->currentPassword, $user->Password)) {
        return response()->json(['message' => 'Wrong password'], 401);
    }

    $user->FirstName = $request->firstName ?? $user->FirstName;
    $user->LastName  = $request->lastName ?? $user->LastName;
    $user->Email     = $request->email ?? $user->Email;
    $user->Phone     = $request->phone ?? $user->Phone;

    $user->save();

    return response()->json(['message' => 'Updated', 'user' => $user]);
}

public function changePassword(Request $request)
{
    $user = $request->user();
    
    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    if (!Hash::check($request->currentPassword, $user->Password)) {
        return response()->json(['message' => 'Wrong current password'], 401);
    }

    $user->Password = Hash::make($request->newPassword);
    $user->save();

    return response()->json(['message' => 'Password updated']);
}

public function logout(Request $request) 
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}