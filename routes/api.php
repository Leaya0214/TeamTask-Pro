<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TeamController;

// Protected API routes - require authentication and tenant context
Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    
    // User info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Tasks
    Route::apiResource('tasks', TaskController::class);

    // Projects
    Route::apiResource('projects', ProjectController::class);

    // Teams
    Route::apiResource('teams', TeamController::class);
    Route::post('/teams/{team}/members', [TeamController::class, 'addMember']);
    Route::delete('/teams/{team}/members/{userId}', [TeamController::class, 'removeMember']);
});
