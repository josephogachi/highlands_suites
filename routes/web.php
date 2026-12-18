<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TrackingController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/amenities/{slug}', [PageController::class, 'amenity'])->name('amenity');
Route::post('/amenities/{slug}/request', [FacilityController::class, 'store'])->middleware('throttle:10,1')->name('amenity.request');
Route::get('/rooms/{slug}', [PageController::class, 'room'])->name('room');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

// Guest feedback, reached by scanning the QR code.
Route::get('/feedback', [ReviewController::class, 'form'])->name('feedback');
Route::post('/feedback', [ReviewController::class, 'store'])->middleware('throttle:20,1')->name('feedback.store');

// Accounts
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.post');
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::get('/forgot-password', [AuthController::class, 'forgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Availability can be checked without an account. Booking and paying need one.
Route::get('/book', [BookingController::class, 'search'])->name('book.search');

Route::middleware('auth')->group(function () {
    Route::get('/confirm-password', [AuthController::class, 'confirmForm'])->name('password.confirm');
    Route::post('/confirm-password', [AuthController::class, 'confirm'])->middleware('throttle:6,1')->name('password.confirm.post');
    Route::get('/account', [AuthController::class, 'account'])->name('account');
    Route::get('/staff/feedback-qr', [ReviewController::class, 'qr'])->name('feedback.qr');

    Route::get('/book/{room:slug}', [BookingController::class, 'create'])->name('book.create');
    Route::post('/book/{room:slug}', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('book.store');
    Route::get('/booking/{reference}', [BookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{reference}/cancel', [BookingController::class, 'cancel'])->middleware('throttle:10,1')->name('booking.cancel');

    Route::post('/booking/{reference}/pay/stripe', [PaymentController::class, 'stripe'])->middleware('throttle:10,1')->name('pay.stripe');
    Route::post('/booking/{reference}/pay/mpesa', [MpesaController::class, 'pay'])->middleware('throttle:6,1')->name('pay.mpesa');
    Route::get('/booking/{reference}/status', [MpesaController::class, 'status'])->middleware('throttle:60,1')->name('mpesa.status');
    Route::post('/booking/{reference}/pay/paypal', [PayPalController::class, 'pay'])->middleware('throttle:10,1')->name('pay.paypal');
    Route::get('/booking/{reference}/paypal/return', [PayPalController::class, 'return'])->name('paypal.return');
});

// Called by Stripe's and Safaricom's servers, so they have no CSRF token or login.
// Stripe's signature and the secret in the M-Pesa URL protect them instead.
Route::post('/webhooks/stripe', [PaymentController::class, 'stripeWebhook'])->withoutMiddleware([PreventRequestForgery::class])->name('webhooks.stripe');
Route::post('/webhooks/mpesa/{token}', [MpesaController::class, 'callback'])->withoutMiddleware([PreventRequestForgery::class])->name('webhooks.mpesa');

// Email marketing: open and click tracking, unsubscribe, and the web trigger for the sender.
Route::get('/o/{token}.gif', [TrackingController::class, 'open'])->name('track.open');
Route::get('/c/{token}', [TrackingController::class, 'click'])->name('track.click');
Route::get('/unsubscribe/{token}', [TrackingController::class, 'unsubscribeForm'])->name('unsubscribe');
Route::post('/unsubscribe/{token}', [TrackingController::class, 'unsubscribe'])->withoutMiddleware([PreventRequestForgery::class])->name('unsubscribe.post');
Route::get('/marketing/run/{token}', [TrackingController::class, 'run'])->name('marketing.run');