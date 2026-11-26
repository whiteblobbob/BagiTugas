<?php

use App\Http\Controllers\LinkProjectController;
use App\Http\Controllers\MilestoneCommentController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\MilestoneTaskCommentController;
use App\Http\Controllers\MilestoneTaskController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectUserController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('projects.workers', ProjectUserController::class)
        ->only(['index', 'store', 'destroy']);
    Route::apiResource('projects.links', LinkProjectController::class)
        ->only(['index', 'store', 'destroy']);
    Route::apiResource('projects.milestones', MilestoneController::class);
    Route::apiResource('projects.milestones.comments', MilestoneCommentController::class)
        ->only(['index', 'store', 'destroy']);
    Route::apiResource('projects.milestones.tasks', MilestoneTaskController::class);
    Route::apiResource('projects.milestones.tasks.comments', MilestoneTaskCommentController::class)
        ->only(['index', 'store', 'destroy']);
});
