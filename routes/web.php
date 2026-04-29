<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\CollectionController;
use App\Http\Controllers\User\BuyController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ConsultationController;
use App\Http\Controllers\ContactController;

Route::post('/contact-submit', [ContactController::class, 'store'])->name('contact.store');
/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('/')->group(function () {
    Route::get('/', [\App\Http\Controllers\User\ProductController::class, 'home'])->name('home');

    Route::view('/home', 'user.home')->name('user.home');
    Route::view('/company', 'user.company')->name('company');
    Route::view('/contact', 'user.contact')->name('contact');
    Route::view('/legal', 'user.legal')->name('legal');
    Route::view('/support', 'user.support')->name('support');

    Route::get('/collection', [CollectionController::class, 'index'])->name('collection');
    

   
    Route::view('/customization', 'user.customization')->name('user.customization');
    Route::get('/gourmet', [ProductController::class, 'gourmetFood'])->name('user.gourmet');

    Route::get('/buy/{id}', [BuyController::class, 'index'])->name('buy.now');
    Route::post('/place-order', [BuyController::class, 'store'])->name('place.order');
});

Route::get('/product/{id}', [App\Http\Controllers\User\ProductController::class, 'show'])->name('product.show');

/*
|--------------------------------------------------------------------------
| QUOTE ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('quote')->group(function () {
    Route::get('/', [QuoteController::class, 'create'])->name('user.quote');
    Route::post('/', [QuoteController::class, 'store'])->name('quote.store');
});

/*
|--------------------------------------------------------------------------
| CONSULTATION ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('consultation')->group(function () {
    Route::get('/', fn () => view('user.consultation'))->name('user.consultation');
    Route::post('/', [ConsultationController::class, 'store'])->name('consultation.store');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $products = Product::latest()->get();
        return view('user.home', compact('products'));
    })->name('dashboard');

    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | CART ROUTES  ✅ now protected
    |--------------------------------------------------------------------------
    */
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart.index');
        Route::get('/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::get('/increase/{item}', [CartController::class, 'increase'])->name('cart.increase');
        Route::get('/decrease/{item}', [CartController::class, 'decrease'])->name('cart.decrease');
        Route::get('/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
    });

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT ROUTES  ✅ now protected
    |--------------------------------------------------------------------------
    */
    Route::prefix('checkout')->group(function () {
        Route::get('/', [CheckoutController::class, 'checkout'])->name('checkout.index');
        Route::post('/', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::post('/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('coupon.apply');
    });

    Route::match(['get', 'post'], '/payment-success', [CheckoutController::class, 'paymentSuccess'])->name('payment.success');

    Route::get('/orders', function () {
        return view('user.orders');
    })->name('user.orders');

});

/*
|--------------------------------------------------------------------------
| LOAD EXTERNAL ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';