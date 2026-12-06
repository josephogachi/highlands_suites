<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/rooms/{slug}', [PageController::class, 'room'])->name('room');
Route::get('/book', [BookingController::class, 'search'])->name('book.search');
Route::get('/book/{room:slug}', [BookingController::class, 'create'])->name('book.create');
Route::post('/book/{room:slug}', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('book.store');
Route::get('/booking/{reference}', [BookingController::class, 'show'])->name('booking.show');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::post('/booking/{reference}/pay/stripe', [PaymentController::class, 'stripe'])->middleware('throttle:10,1')->name('pay.stripe');
// Called by Stripe's servers, so it has no CSRF token. The signature check protects it instead.
Route::post('/webhooks/stripe', [PaymentController::class, 'stripeWebhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class])->name('webhooks.stripe');
Route::post('/booking/{reference}/pay/mpesa', [MpesaController::class, 'pay'])->middleware('throttle:6,1')->name('pay.mpesa');
Route::get('/booking/{reference}/status', [MpesaController::class, 'status'])->middleware('throttle:60,1')->name('mpesa.status');
// Called by Safaricom's servers, so it has no CSRF token. The secret in the URL protects it instead.
Route::post('/webhooks/mpesa/{token}', [MpesaController::class, 'callback'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class])->name('webhooks.mpesa');
Route::post('/booking/{reference}/pay/paypal', [PayPalController::class, 'pay'])->middleware('throttle:10,1')->name('pay.paypal');
Route::get('/booking/{reference}/paypal/return', [PayPalController::class, 'return'])->name('paypal.return');