<?php

use App\Http\Controllers\Dashboard\AdminAuth\AuthenticatedSessionController;
use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\UserController;
use Illuminate\Support\Facades\Route;


Route::get('admin-login', [AuthenticatedSessionController::class, 'create'])->name('admin.login');
Route::post('admin-login', [AuthenticatedSessionController::class, 'store'])->name('admin.login.submit');


Route::middleware(['authadmin'])->group(function () {
    Route::get('/', function () {
        return view('dashboard.layout.main');
    });
    Route::post('admin-logout', [AuthenticatedSessionController::class, 'destroy'])->name('admin.logout');


    Route::resource('admin', AdminController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('product', ProductController::class);
    Route::resource('user', UserController::class);
});
