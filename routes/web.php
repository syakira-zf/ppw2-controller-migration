<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about', [
        'name' => 'Syakira Zahratul Firdaus',
        'email' => 'syakirazahra@gmail.com'
    ]);
});

Route::get('/', function () {
    return view('services');
})->name('services');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/posts', [PostController::class, 'index']);