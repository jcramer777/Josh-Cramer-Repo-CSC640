<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'To-Do Task API (Stage 2: Laravel + Sanctum)',
        'endpoints' => [
            'POST /api/register', 'POST /api/login',
            'GET /api/categories', 'GET /api/categories/{id}', 'GET /api/categories/{id}/tasks',
            'GET /api/tasks', 'GET /api/tasks/{id}',
            'POST /api/tasks (bearer)', 'PUT /api/tasks/{id} (bearer)', 'DELETE /api/tasks/{id} (bearer)',
        ],
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::get('/categories/{id}/tasks', [CategoryController::class, 'tasks']);

Route::get('/tasks', [TaskController::class, 'index']);
Route::get('/tasks/{id}', [TaskController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::put('/tasks/{id}', [TaskController::class, 'update']);
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);
});
