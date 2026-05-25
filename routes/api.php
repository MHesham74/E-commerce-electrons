<?php

use App\Http\Controllers\Api\Dashboard\AdminAuthController;
use App\Http\Controllers\Api\Dashboard\AdminController as AdminProductController;
use App\Http\Controllers\Api\Dashboard\CategoryController;
use App\Http\Controllers\Api\Dashboard\UserController;
use App\Http\Controllers\Api\eccom\CartController;
use App\Http\Controllers\Api\eccom\ProductController;
use App\Http\Controllers\Api\eccom\UserAuthController;
use Illuminate\Support\Facades\Route;



Route::prefix('admin')->group(function () {


    // admin auth
    Route::post('login', [AdminAuthController::class, 'login']);

    Route::middleware('auth:admin-api')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
        Route::get('me', [AdminAuthController::class, 'me']);
        Route::apiResource('products', ProductController::class);
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('users', UserController::class);
        Route::apiResource('admins', AdminProductController::class);
    });
});


Route::prefix('eccom')->group(function () {
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/search', [ProductController::class, 'search']);
    Route::get('products/{id}', [ProductController::class, 'show']);


    Route::post('login', [UserAuthController::class, 'login']);
    Route::post('register', [UserAuthController::class, 'register']);


    Route::middleware('auth:user-api')->group(function () {
        Route::get('me', [UserAuthController::class, 'me']);
        Route::post('logout', [UserAuthController::class, 'logout']);
        Route::apiResource('cart', CartController::class);
    });
});
