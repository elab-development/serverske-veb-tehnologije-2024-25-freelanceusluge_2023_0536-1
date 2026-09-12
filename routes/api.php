<?php

use App\Http\Controllers\BidController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillController;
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

Route::middleware(['auth:sanctum', 'role:client,admin'])->group(function () {
    Route::apiResource('projects', ProjectController::class)->except(['index', 'show']);
});

Route::get('/projects/{id}/bids', [BidController::class, 'indexByProject']);

Route::middleware(['auth:sanctum', 'role:freelancer,admin'])->group(function () {
    Route::post('/projects/{id}/bids', [BidController::class, 'store']);
});

Route::middleware(['auth:sanctum', 'role:client,admin'])->group(function () {
    Route::patch('/bids/{id}/accept', [BidController::class, 'accept']);
});

Route::apiResource('skills', SkillController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('skills', SkillController::class)->except(['index', 'show']);
});

Route::apiResource('profiles', ProfileController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/profiles', [ProfileController::class, 'store']);
    Route::patch('/profiles', [ProfileController::class, 'update']);
    Route::post('/profiles/skills', [ProfileController::class, 'attachSkills']);
    Route::post('/profiles/cv', [ProfileController::class, 'uploadCv']);
});

Route::get('/profiles/{id}/github-repos', [ProfileController::class, 'githubRepos']);
Route::get('/projects/{id}/convert-budget', [ProjectController::class, 'convertBudget']);

Route::post('/forgot-password', [AuthController::class, 'resetPassword']);