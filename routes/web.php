<?php

use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/trainings', [PageController::class, 'trainings'])->name('trainings');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/disclaimer', [PageController::class, 'disclaimer'])->name('disclaimer');

Route::get('/captcha/image', [CaptchaController::class, 'image'])
    ->middleware('throttle:captcha')
    ->name('captcha.image');

Route::post('/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:enquiry')
    ->name('enquiries.store');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:enquiry')
    ->name('contact.store');
