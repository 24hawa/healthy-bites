<?php

use App\Http\Controllers\AdminMealController;
use App\Http\Controllers\AdminPlanController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

// --- Public Customer Pages ---
Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/meals', function () {
    return view('meals');
})->name('meals.index');
Route::get('/nutrition', function () {
    return view('nutrition');
})->name('nutrition');
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/cart', function () {
    return view('cart');
})->name('cart');
Route::get('/signin', function () {
    return view('signin');
})->name('signin');

// Customer Subscription View Endpoints
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
Route::get('/plans/{id}', [PlanController::class, 'show'])->name('plans.show');

// Chatbot API Endpoint
Route::post('/chatbot', [ChatbotController::class, 'chat']);


// --- Logged-In Customer Dashboard & Profile ---
Route::get('/dashboard', [CustomerController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// --- ADMIN AREA (Fully Locked Down) ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // 🌟 Clean, functional routing logic wrapper
    Route::group([], function () {

        // Proper fallback redirect if a non-admin tries to sneak into /admin/* URLs
        Route::any('{any}', function () {
            if (!auth()->user()->is_admin) {
                return redirect('/')->with('error', 'Unauthorized access.');
            }
            // If they are an admin, let them pass through to their intended route
            return app('router')->respondToRoute(request());
        })->where('any', 'admin/.*');

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Admin Meals Management
        Route::get('/meals', [AdminMealController::class, 'index'])->name('meals.index');
        Route::get('/meals/create', [AdminMealController::class, 'create'])->name('meals.create');
        Route::post('/meals', [AdminMealController::class, 'store'])->name('meals.store');
        Route::get('/meals/{id}/edit', [AdminMealController::class, 'edit'])->name('meals.edit');
        Route::put('/meals/{id}', [AdminMealController::class, 'update'])->name('meals.update');
        Route::delete('/meals/{id}', [AdminMealController::class, 'destroy'])->name('meals.destroy');

        // Admin Plans Management
        Route::get('/plans', [AdminPlanController::class, 'index'])->name('plans.index');
        Route::get('/plans/create', [AdminPlanController::class, 'create'])->name('plans.create');
        Route::post('/plans', [AdminPlanController::class, 'store'])->name('plans.store');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::post('/meals/ai-analyze-plan', [AdminMealController::class, 'analyzePlan'])->name('meals.ai-analyze');
    });
});

// Load Laravel Breeze/Jetstream Authentication Routes
require __DIR__ . '/auth.php';
