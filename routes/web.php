<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpinController;

Route::get('/', function () {
    if (!auth()->check() && !session()->has('demo_balance')) {
        session(['demo_balance' => 10000]);
    }

    return view('game');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/history', [AuthController::class, 'history'])->name('history');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::post('/spin', [SpinController::class, 'play'])->name('spin');

Route::middleware('auth')->get('/admin', [
    \App\Http\Controllers\AdminController::class,
    'index'
])->name('admin.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/admin/players', [
        \App\Http\Controllers\PlayerManagementController::class,
        'index'
    ])->name('admin.players');

    Route::post('/admin/players/{id}/toggle', [
        \App\Http\Controllers\PlayerManagementController::class,
        'toggleSuspension'
    ])->name('admin.players.toggle');
});


// PLAYER PROFILE ROUTES
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});


// LUCKY SPIN UGX PUBLIC HOMEPAGE
\Illuminate\Support\Facades\Route::view('/', 'home')->name('public.home');


// LUCKY SPIN GAME PAGE
\Illuminate\Support\Facades\Route::get('/spin', function () {
    return view('spin');
})->middleware('auth')->name('spin.page');
