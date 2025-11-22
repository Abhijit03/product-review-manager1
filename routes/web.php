<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminAuthController;

// Home: redirect to products
Route::get('/', function(){ return redirect()->route('products.index'); });

// Product resource routes
Route::resource('products', ProductController::class);

// Reviews (store only)
Route::post('reviews', [ReviewController::class,'store'])->name('reviews.store')->middleware('spam.filter');

// Admin routes
Route::prefix('admin')->middleware([])->group(function(){
    Route::get('/', [DashboardController::class,'index'])->name('admin.dashboard');
    Route::get('reviews', [AdminReviewController::class,'index'])->name('admin.reviews.index');
    Route::post('reviews/{review}/moderate', [AdminReviewController::class,'moderate'])->name('admin.reviews.moderate');
});
// ----------------------
// Admin Authentication
// ----------------------

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::get('/admin/login', function () {
    return view('admin.auth.login');
})->name('admin.login');

Route::post('/admin/login', function (\Illuminate\Http\Request $request) {
    // TODO: replace this stub with real authentication logic
    $request->session()->put('is_admin', true);
    return redirect()->route('admin.dashboard');
})->name('admin.login.submit');

Route::get('/admin/logout', function (\Illuminate\Http\Request $request) {
    $request->session()->forget('is_admin');
    return redirect()->route('admin.login');
})->name('admin.logout');
// ----------------------
// Admin Protected Pages
// ----------------------
use App\Http\Middleware\AdminAuth;

Route::middleware([AdminAuth::class])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});
