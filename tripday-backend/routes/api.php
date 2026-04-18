<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\LocationController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
     Route::post('/update-profile', [AuthController::class, 'updateProfile']);
     Route::post('/change-password', [AuthController::class, 'changePassword']);
     Route::post('/logout', [AuthController::class, 'logout']);

     Route::get('/preferences', [PreferenceController::class, 'getPreferences']);
     Route::post('/preferences', [PreferenceController::class, 'savePreferences']);
});

Route::get('/destinations', [DestinationController::class, 'index']);
Route::get('/locations', [LocationController::class, 'index']);