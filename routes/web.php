<?php

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/meals', 'meals')->name('meals');
Route::view('/about', 'about')->name('about');
Route::view('/nutrition', 'nutrition')->name('nutrition');
Route::view('/plans', 'plans')->name('plans');
Route::view('/signin', 'signin')->name('signin');

// Cart routes (replaces Route::view('/cart', 'cart'))
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');