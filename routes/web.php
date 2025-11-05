<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Route::get('/hi', function () {
//     return view('welcome');
// });

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', [AuthController::class, "register"])->name("register.account");

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [AuthController::class, 'login'])->name('login.account');

Route::get('/dashboard', function () {
    return view('dashboard');
});



// Route::get('/registertest', function() {
//     return view('register');

// });