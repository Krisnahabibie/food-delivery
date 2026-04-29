<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('restaurants', RestaurantController::class);
Route::get('restaurants/{id}/menus', [MenuController::class, 'index']);
Route::apiResource('menus', MenuController::class);
