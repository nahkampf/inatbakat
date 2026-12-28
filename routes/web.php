<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SiteController;
use App\Support\Captcha;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/artists', 'artists')->name('artists');
    Route::get('/artists/{artist:slug}', 'artist')->name('artist');
    Route::get('/shop', 'shop')->name('shop');
    Route::get('/events', 'events')->name('events');
    Route::get('/about', 'text')->defaults('slug', 'about')->name('about');
    Route::get('/contact', 'text')->defaults('slug', 'contact')->name('contact');
    Route::get('/sitemap.xml', 'sitemap');
    Route::get('/robots.txt', 'robots');
});

Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'show')->name('cart');
    Route::post('/cart', 'add')->name('cart.add');
    Route::patch('/cart', 'update')->name('cart.update');
    Route::post('/checkout', 'send')->middleware('throttle:10,10,checkout')->name('checkout');
});

Route::get('/altcha', fn () => response()->json(Captcha::challenge())->header('Cache-Control', 'no-store'))
    ->middleware('throttle:30,1,altcha');

Route::prefix('admin')->controller(AdminController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::view('/login', 'admin.login')->name('login');
        Route::post('/login', 'login')->middleware('throttle:5,1,login');
    });

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::get('/', 'home')->name('home');
        Route::post('/logout', 'logout')->name('logout');
        Route::delete('/orders/{order}', 'destroyOrder')->name('orders.destroy');
        Route::get('/{type}', 'index')->name('index');
        Route::get('/{type}/create', 'edit')->name('create');
        Route::post('/{type}', 'save')->name('store');
        Route::get('/{type}/{id}', 'edit')->whereNumber('id')->name('edit');
        Route::put('/{type}/{id}', 'save')->whereNumber('id')->name('update');
        Route::delete('/{type}/{id}', 'destroy')->whereNumber('id')->name('destroy');
    });
});
