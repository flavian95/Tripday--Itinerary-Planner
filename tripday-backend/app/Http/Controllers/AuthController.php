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
          'firstName' => 'required|string|min:3|max:100',
           'lastName'  => 'required|string|min:3|max:100',
           'email'     => 'required|email|unique:users,Email',
           'password'  => [
              'required',
              'string',
              'min:8',
              'regex:/[A-Z]/',      // at least one uppercase letter
              'regex:/[a-zA-Z]/',   // at least one letter
              'regex:/[\W_]/',      // at least one special character
            ],
            'phone'     => [
              'nullable',
              'regex:/^[0-9]{10}$/'
            ],
        ]);

        $user = User::create([
            'FirstName' => $validated['firstName'],
            'LastName'  => $validated['lastName'],
            'Email'     => $validated['email'],
            'Password'  => $validated['password'],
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

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    $validated = $request->validate([
        'firstName' => 'nullable|string|min:3|max:100',
        'lastName'  => 'nullable|string|min:3|max:100',
        'email'     => 'nullable|email|unique:users,Email,' . $user->Id . ',Id',
        'phone'     => ['nullable', 'regex:/^[0-9]{10}$/'],
        'currentPassword' => 'required',

        'password'  => [
            'nullable',
            'string',
            'min:8',
            'regex:/[A-Z]/',
            'regex:/[a-zA-Z]/',
            'regex:/[\W_]/',
        ],
    ]);

    if (!Hash::check($validated['currentPassword'], $user->Password)) {
        return response()->json(['message' => 'Wrong password'], 401);
    }

    $user->FirstName = $validated['firstName'] ?? $user->FirstName;
    $user->LastName  = $validated['lastName'] ?? $user->LastName;
    $user->Email     = $validated['email'] ?? $user->Email;
    $user->Phone     = $validated['phone'] ?? $user->Phone;

    if (!empty($validated['password'])) {
        $user->Password = Hash::make($validated['password']);
    }

    $user->save();

    return response()->json([
        'message' => 'Updated',
        'user' => $user
    ]);
}

public function changePassword(Request $request)
{
    $user = $request->user();

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    $validated = $request->validate([
        'currentPassword' => 'required',
        'newPassword' => [
            'required',
            'string',
            'min:8',
            'regex:/[A-Z]/',
            'regex:/[a-zA-Z]/',
            'regex:/[\W_]/',
        ],
    ]);

    if (!Hash::check($validated['currentPassword'], $user->Password)) {
        return response()->json(['message' => 'Wrong current password'], 401);
    }

    $user->Password = Hash::make($validated['newPassword']);
    $user->save();

    return response()->json(['message' => 'Password updated']);
}

public function logout(Request $request) 
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}