<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeadController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Login does NOT require JWT authentication.
Route::post('/login', [AuthController::class, 'login']);

// Leads: JWT protected (all endpoints except /login)
Route::middleware(['jwt.auth'])->group(function () {
    // Per-IP rate limit for list endpoint
    Route::middleware(['throttle:leads-per-ip'])->get('/leads', [LeadController::class, 'index']);

    // Per-user rate limit for write operations + single resource
    Route::middleware(['throttle:leads-per-user'])->group(function () {
        Route::post('/leads', [LeadController::class, 'store']);
        Route::get('/leads/{id}', [LeadController::class, 'show']);
        Route::put('/leads/{id}', [LeadController::class, 'update']);
        Route::delete('/leads/{id}', [LeadController::class, 'destroy']);
    });
});
