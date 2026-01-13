<?php

use App\Http\Controllers\Pharmacist\PatientController;
use App\Http\Controllers\Pharmacist\PatientInvoiceController;
use Illuminate\Support\Facades\Route;

// Pharmacist Routes
Route::name('pharmacist.')->prefix('pharmacist')->group(function () {

    // Pharmacist > Patients
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');

    // Pharmacist > Patients > {Patient} > Invoice Routes
    Route::singleton('patients.invoices', PatientInvoiceController::class)->creatable()->except(['create', 'edit', 'destroy']);

    // Pharmacist > Patients > {Patient} > Generate
    Route::post('/patients/{patient}/generate', [PatientInvoiceController::class, 'generate'])->name('patients.invoices.generate');

});
