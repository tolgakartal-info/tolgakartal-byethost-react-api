<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\V1\LessonController;
use App\Http\Controllers\Api\V1\NoteController;
use App\Http\Controllers\Api\V1\GradeController;
use App\Http\Controllers\Api\V1\AnnouncementController;
use App\Http\Controllers\Api\V1\PriorityController;
use App\Http\Controllers\Api\V1\TermController;
use App\Http\Controllers\Api\V1\DownloadController;

Route::get('/lessons', [LessonController::class, 'index']);
Route::get('/downloads', [DownloadController::class, 'index']);
Route::get('/priorities', [PriorityController::class, 'index']);
Route::get('/priorities/{priority}', [PriorityController::class, 'show']);
Route::get('/announcements', [AnnouncementController::class, 'index']);
Route::get('/announcements/{id}', [AnnouncementController::class, 'show'])
    ->whereNumber('id');
Route::get('/announcements/{slug}', [AnnouncementController::class, 'bySlug'])
    ->where('slug', '[a-z0-9-]+');
Route::get('/lessons/{lesson}', [LessonController::class, 'show']);
Route::get('/notes', [NoteController::class, 'index']);
Route::get('/grade', [GradeController::class, 'index']);
Route::get('/notes/{id}', [NoteController::class, 'show']);
Route::get('/terms', [TermController::class, 'index']);

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::prefix('admin')->group(function () {
        Route::post('/lessons', [LessonController::class, 'store']);

        Route::post('/notes', [NoteController::class, 'store']);
        Route::delete('/notes/{note}', [NoteController::class, 'destroy']); // Slash eklendi
        Route::put('/notes/{note}', [NoteController::class, 'update']);
    });
});
