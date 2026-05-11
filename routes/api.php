<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController; // Pastikan Controller di-import
use App\Http\Controllers\ItemController;

// Route untuk Resource API
Route::apiResource('categories', CategoryController::class);
Route::apiResource('items', ItemController::class);

// Route User (biasanya bawaan Laravel)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
