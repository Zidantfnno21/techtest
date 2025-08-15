<?php

use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn() => response()->json(['ok' => true]));

Route::middleware('auth:api')->group(function () {
    Route::get('/products', [ProductApiController::class, 'index']);   
    Route::get('/products/{id}', [ProductApiController::class, 'show']); 
});
