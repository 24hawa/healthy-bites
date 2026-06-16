<?php

use App\Http\Controllers\PlanController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/meals', 'meals')->name('meals');
Route::view('/about', 'about')->name('about');
Route::view('/cart', 'cart')->name('cart');
Route::view('/nutrition', 'nutrition')->name('nutrition');
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
Route::get('/plans/{id}', [PlanController::class, 'show'])->name('plans.show');
Route::view('/signin', 'signin')->name('signin');