<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Index
Route::get('/', [WelcomeController::class, 'show'])->name('index');

// Auth Routes
require __DIR__.'/auth.php';

// Session Routes
Route::middleware('auth')->group(function () {

    // Verified Routes
    Route::middleware('verified')->group(function () {

        // Dashboard
        Route::get(RouteServiceProvider::HOME, [DashboardController::class, 'show'])->name('dashboard');

        // Doctors Routes
        Route::middleware('user_type:doctor')->group(base_path('routes/doctor.php'));

        // Pharmacist Routes
        Route::middleware('user_type:pharmacist')->group(base_path('routes/pharmacist.php'));

    });

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::match(['PUT', 'PATCH'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});
