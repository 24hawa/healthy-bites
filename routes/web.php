<?php

use App\Http\Controllers\PlanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

Route::view('/', 'home')->name('home');
Route::view('/meals', 'meals')->name('meals');
Route::view('/about', 'about')->name('about');
Route::view('/cart', 'cart')->name('cart');
Route::view('/nutrition', 'nutrition')->name('nutrition');
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
Route::get('/plans/{id}', [PlanController::class, 'show'])->name('plans.show');
Route::view('/signin', 'signin')->name('signin');

use App\Http\Controllers\ProfileController;


Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/meals', function () {
    return view('meals');
})->name('meals');

Route::get('/plans', function () {
    return view('plans');
})->name('plans');

Route::get('/nutrition', function () {
    return view('nutrition');
})->name('nutrition');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
Route::view('/plans', 'plans')->name('plans');
Route::view('/signin', 'signin')->name('signin');

Route::post('/chatbot', [ChatbotController::class, 'chat']);
