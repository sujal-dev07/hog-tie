<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminQuoteController;

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');




Route::middleware(['admin'])->group(function () {
    Route::get('/admin/quotes', [AdminQuoteController::class, 'index'])->name('admin.quotes');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/coupons', [CouponController::class, 'index'])
        ->name('admin.coupons.index');

    Route::get('/admin/coupons/create', [CouponController::class, 'create'])
        ->name('admin.coupons.create');

    Route::post('/admin/coupons', [CouponController::class, 'store'])
        ->name('admin.coupons.store');

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class);

        

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

        Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

    });

});




