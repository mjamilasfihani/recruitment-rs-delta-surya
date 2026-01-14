<?php

use App\Http\Controllers\Pharmacist\AllPatientsController;
use App\Http\Controllers\Pharmacist\PatientInvoiceController;
use App\Http\Controllers\Pharmacist\PatientInvoiceFinishController;
use App\Http\Controllers\Pharmacist\PatientInvoiceGenerateController;
use Illuminate\Support\Facades\Route;

// Pharmacist Routes
Route::name('pharmacist.')->prefix('pharmacist')->group(function () {

    // Pharmacist > All Patients
    Route::get('/all-patients', [AllPatientsController::class, 'index'])->name('all-patients');

    // Pharmacist > Patient Invoice Routes
    Route::singleton('patients.invoice', PatientInvoiceController::class)->except(['edit']);

    // Pharmacist > Patients > {Patient} > Invoice > Generate
    Route::get('/patients/{patient}/invoice/generate', PatientInvoiceGenerateController::class)->name('patients.invoice.generate');

    // Pharmacist > Patients > {Patient} > Invoice > Finish
    Route::post('/patients/{patient}/invoice/finish', PatientInvoiceFinishController::class)->name('patients.invoice.finish');

});
