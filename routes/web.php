<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/rooms/{slug}', [PageController::class, 'room'])->name('room');
Route::get('/book', [PageController::class, 'book'])->name('book');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');