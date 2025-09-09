<?php

use App\Http\Controllers\Auth\DashboardController;
<<<<<<< HEAD
use App\Http\Controllers\Auth\PostController;
=======
use App\Http\Controllers\Auth\HomeController;
>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome'); 
});
Route::get('/logout', function () {
    auth()->logout();
<<<<<<< HEAD
=======
    // return view('welcome');
>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d
});
// Route::view('/dashboard', 'auth.dashboard');

Auth::routes([
    'register' => false
]);
<<<<<<< HEAD
=======

Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d

Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

Route::resource('auth/posts', PostController::class);
