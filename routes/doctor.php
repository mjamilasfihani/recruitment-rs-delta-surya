<?php

use App\Http\Controllers\Doctor\PatientController;
use App\Http\Controllers\Doctor\PatientVitalityController;
use Illuminate\Support\Facades\Route;

// Doctors Routes
Route::name('doctor.')->prefix('doctor')->group(function () {

    // Doctor > Patient Routes
    Route::resource('patients', PatientController::class);

    // Doctor > Patients > {Patient} > Vitalities Routes
    Route::resource('patients.vitalities', PatientVitalityController::class);

});
