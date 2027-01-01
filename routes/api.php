<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', 'logout');
        Route::post('register', 'register');
    });
    Route::post('login', 'login');
});

Route::get('products', [ProductController::class, 'index']);
Route::get('products/{product}', [ProductController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class)->middleware('role:user');

    Route::apiResource('roles', RoleController::class)->middleware('role:role');

    Route::apiResource('products', ProductController::class)
        ->except(['index', 'show'])
        ->middleware('role:product');

    Route::apiResource('orders', OrderController::class)->middleware('role:order');
});