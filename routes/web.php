<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/experience', [PageController::class, 'experience'])->name('experience');
Route::get('/book', [PageController::class, 'booking'])->name('booking');
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
Route::get('/events', [PageController::class, 'events'])->name('events');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
