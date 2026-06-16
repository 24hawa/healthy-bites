<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

Route::view('/', 'home')->name('home');
Route::view('/meals', 'meals')->name('meals');
Route::view('/about', 'about')->name('about');
Route::view('/cart', 'cart')->name('cart');
Route::view('/nutrition', 'nutrition')->name('nutrition');
Route::view('/plans', 'plans')->name('plans');
Route::view('/signin', 'signin')->name('signin');

Route::post('/chatbot', [ChatbotController::class, 'chat']);