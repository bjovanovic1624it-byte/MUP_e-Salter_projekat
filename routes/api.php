<?php

use App\Http\Controllers\Api\ApplicationRequestApiController;
use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApiController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.login');

Route::middleware('auth:sanctum')
    ->name('api.')
    ->group(function (): void {
        Route::get('/user', fn (Request $request) => $request->user())->name('user');
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');

        Route::apiResource(
            'application-requests',
            ApplicationRequestApiController::class
        );
    });
