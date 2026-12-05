<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\V2\LessonController;
use App\Http\Controllers\Api\V2\NoteController;
use App\Http\Controllers\Api\V2\GradeController;

Route::get('/lessons', [LessonController::class, 'index']);
Route::get('/notes', [NoteController::class, 'index']);
Route::get('/grade', [GradeController::class, 'index']);
Route::get('/notes/{id}', [NoteController::class, 'show']);

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::prefix('admin')->group(function () {
        Route::post('/lessons', [LessonController::class, 'store']);

        Route::post('/notes', [NoteController::class, 'store']);
        Route::delete('/notes{id}', [NoteController::class, 'destroy']);
        Route::put('/notes{id}', [NoteController::class, 'update']);
    });
});