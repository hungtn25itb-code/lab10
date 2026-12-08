<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/trang-chu', [HomeController::class, 'index'])->name('home.index');
Route::get('/danh-muc/{category}', [HomeController::class, 'category'])->name('category.show');
Route::get('/thuong-hieu/{brand}', [HomeController::class, 'brand'])->name('brand.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::patch('/categories/{category}/status', [AdminCategoryController::class, 'toggleStatus'])
            ->name('categories.status');
        Route::resource('categories', AdminCategoryController::class)
            ->except(['show'])
            ->parameters(['categories' => 'category']);

        Route::patch('/brands/{brand}/status', [AdminBrandController::class, 'toggleStatus'])
            ->name('brands.status');
        Route::resource('brands', AdminBrandController::class)
            ->except(['show'])
            ->parameters(['brands' => 'brand']);
    });
});
