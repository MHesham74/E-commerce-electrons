<?php

// use App\Http\Controllers\ProfileController;
use App\Http\Controllers\eccom\HomeController;
use App\Http\Controllers\eccom\ProductController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\eccom\CartController;
use App\Http\Controllers\eccom\LoginController;
use App\Http\Controllers\eccom\RegisterController;

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__ . '/auth.php';


Route::get('login', [LoginController::class, 'create'])->name('user.login');
Route::post('login', [LoginController::class, 'store'])->name('user.login.submit');
Route::get('logout', [LoginController::class, 'logout'])->name('user.logout');
Route::get('/password-recovery', [LoginController::class, 'passwordRecovery'])->name('password-recovery');


Route::get('register', [RegisterController::class, 'create'])->name('user.register');
Route::post('register', [RegisterController::class, 'store'])->name('user.register.submit');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// cart
Route::post('/add_to_cart', [CartController::class, 'add_to_cart'])->name('add_to_cart');
Route::get('/view_cart', [CartController::class, 'view_cart'])->name('view_cart');
Route::get('/delete_cart_item/{id}', [CartController::class, 'delete_cart_item'])->name('delete_cart_item');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

Route::get('/about-us', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/mail-success', [HomeController::class, 'mailSuccess'])->name('mail-success');
Route::get('/404-preview', [HomeController::class, 'notFound'])->name('404-preview');


Route::get('/product-details/{id}', [ProductController::class, 'showProduct'])->name('product-details');
Route::get('/products/grid', [ProductController::class, 'productGrids'])->name('product-grids');
Route::get('/products/list', [ProductController::class, 'productList'])->name('product-list');


Route::get('/blog', [HomeController::class, 'gridSidebar'])->name('blog-grid-sidebar');
Route::get('/blog/single', [HomeController::class, 'single'])->name('blog-single');
Route::get('/blog/single-sidebar', [HomeController::class, 'singleSidebar'])->name('blog-single-sidebar');
