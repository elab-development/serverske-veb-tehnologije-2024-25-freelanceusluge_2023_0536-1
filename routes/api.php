<?php

use App\Http\Controllers\BidController;
use App\Http\Controllers\ProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

Route::apiResource('projects', ProjectController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('projects', ProjectController::class)->except(['index', 'show']);
});

Route::get('/projects/{id}/bids', [BidController::class, 'indexByProject']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/projects/{id}/bids', [BidController::class, 'store']);
    Route::patch('/bids/{id}/accept', [BidController::class, 'accept']);
});