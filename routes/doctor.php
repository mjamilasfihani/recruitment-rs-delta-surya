<?php

use App\Http\Controllers\Doctor\PatientController;
use App\Http\Controllers\Doctor\PatientRecipeController;
use App\Http\Controllers\Doctor\PatientVitalityController;
use Illuminate\Support\Facades\Route;

// Doctors Routes
Route::name('doctor.')->prefix('doctor')->group(function () {

    // Doctor > Patient Routes
    Route::resource('patients', PatientController::class);

    // Doctor > Patients > {Patient} > Vitality Routes
    Route::resource('patients.vitalities', PatientVitalityController::class);

    // Doctor > Patients > {Patient} > Recipe Routes
    Route::resource('patients.recipes', PatientRecipeController::class)->parameters(['recipes' => 'medicine'])->except(['create', 'edit', 'update']);

    // Doctor > Patients > {Patient} > Recipe Confirm
    Route::post('/patiens/{patient}/recipes/confirm', [PatientRecipeController::class, 'confirm'])->name('patiens.recipes.confirm');

});
