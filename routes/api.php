<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/v1/login', [AuthController::class, 'loginHandler']);
Route::post('/v1/logout', [AuthController::class, 'logoutHandler'])->middleware('auth:sanctum');