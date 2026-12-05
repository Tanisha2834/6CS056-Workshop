<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/hello', function () {
    return 'Hello, Laravel!';
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/greet/{name}', function (string $name) {
    return 'Hello, ' . $name . '!';
});
