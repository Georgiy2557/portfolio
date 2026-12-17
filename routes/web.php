<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

Route::get('/', [PageController::class, 'home'])
    ->name('home');

Route::get('/about', [PageController::class, 'about'])
    ->name('about');

Route::get('/portfolio', [PageController::class, 'portfolio'])
    ->name('portfolio');

Route::get('/contact', [PageController::class, 'contact'])
    ->name('contact');

Route::get('/services', [PageController::class, 'services'])
    ->name('services');

Route::post('/contact/send', [ContactController::class, 'send'])
    ->name('contact.send');

Route::fallback(function(){
    return view('pages.404');
});