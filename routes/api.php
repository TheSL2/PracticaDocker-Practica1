<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('throttle:api')->group(function () {
    Route::apiResource('productos', ProductoController::class);
});

Route::middleware('throttle:sensible')->post('/password/reset', [PasswordController::class, 'reset']);