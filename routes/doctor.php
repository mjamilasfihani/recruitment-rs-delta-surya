<?php

use App\Http\Controllers\Doctor\PatientController;
use App\Http\Controllers\Doctor\PatientRecipeConfirmationController;
use App\Http\Controllers\Doctor\PatientRecipeController;
use App\Http\Controllers\Doctor\PatientVitalityController;
use Illuminate\Support\Facades\Route;

// Doctors Routes
Route::name('doctor.')->prefix('doctor')->group(function () {

    // Doctor > Patient Routes
    Route::resource('patients', PatientController::class);

    // Doctor > Patients > {Patient} > Vitality Routes
    Route::singleton('patients.vitality', PatientVitalityController::class)->creatable();

    // Doctor > Patients > {Patient} > Recipe Confirmation
    Route::post('/patients/{patient}/recipes/confirm', PatientRecipeConfirmationController::class)->name('patients.recipes.confirm');

    // Doctor > Patients > {Patient} > Recipe Routes
    Route::resource('patients.recipes', PatientRecipeController::class)->parameters(['recipes' => 'medicine'])->only(['index', 'store', 'destroy']);

});
