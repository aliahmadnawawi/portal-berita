<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\ContentFeedController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/login', [AuthTokenController::class, 'login']);
    Route::post('/auth/logout', [AuthTokenController::class, 'logout'])->middleware('auth:sanctum');

    Route::get('/home', [ContentFeedController::class, 'home']);
    Route::get('/channels', [ContentFeedController::class, 'channels']);
    Route::get('/channels/{slug}', [ContentFeedController::class, 'channel']);
    Route::get('/search', [ContentFeedController::class, 'search']);
    Route::get('/posts/{username}/{slug}', [ContentFeedController::class, 'show']);
});
