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
            'Phone'     => $validated['phone'] ?? null,
        ]);

        return response()->json(['message' => 'User created!', 'user' => $user], 201);
    }
}