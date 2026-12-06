<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/rooms/{slug}', [PageController::class, 'room'])->name('room');
Route::get('/book', [PageController::class, 'book'])->name('book');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');