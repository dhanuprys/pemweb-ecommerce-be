<?php

use App\Http\Controllers\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// resource routes
Route::apiResource('products', Api\ProductController::class);
Route::apiResource('categories', Api\CategoryController::class)
    ->only(['index']);

// auth routes
Route::post('register', [Api\AuthController::class, 'register']);
Route::post('login', [Api\AuthController::class, 'login']);