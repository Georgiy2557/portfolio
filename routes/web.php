<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home', ['page_title' => 'Домашня']);
});

Route::get('/about', function () {
    return view('pages.about', ['page_title' => 'Про мене']);
});

Route::get('/portfolio', function () {
    return view('pages.portfolio');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/services', function () {
    return view('pages.services');
});
Route::fallback(function(){
    return view('pages.404');
});