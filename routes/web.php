<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TopupController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'user.role'])->group(function () {
    Route::resource('customers', userController::class);
    Route::resource('topups', TopupController::class);
    Route::resource('game', GameController::class);
});

route::get('/landing', [LandingController::class, 'index'])->name('landing.index');
route::post('/order/make', [OrderController::class, 'makeOrder'])->name('orders.make')->middleware('auth');
