<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PageController;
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
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');