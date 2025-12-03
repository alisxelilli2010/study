<?php

use App\Http\Controllers\front\AboutController;
use App\Http\Controllers\front\ContactController;
use App\Http\Controllers\front\CoursesController;
use App\Http\Controllers\front\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('front.home');

Route::get('/haqqimizda', action: [AboutController::class, 'about'])
    ->name('front.about');

Route::get('/kurslar', action: [CoursesController::class, 'courses'])
    ->name('front.courses');

Route::get('/contact', action: [ContactController::class, 'contact'])
    ->name('front.contact');
