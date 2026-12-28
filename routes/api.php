<?php

use App\Http\Controllers\Api\ApplicationRequestApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->name('api.')
    ->group(function (): void {
        Route::apiResource(
            'application-requests',
            ApplicationRequestApiController::class
        );
    });
