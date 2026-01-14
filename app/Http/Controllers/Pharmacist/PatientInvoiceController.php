<?php

namespace App\Http\Controllers\Pharmacist;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInvoice;
use App\Models\Patient;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PatientInvoiceController extends Controller
{
    /**
     * Show the form for creating the resource.
     */
    public function create(): never
    {
        abort(404);
    }

    /**
     * Store the newly created resource in storage.
     */
    public function store(Request $request): never
    {
        abort(404);
    }

    /**
     * Display the resource.
     */
    public function show(Patient $patient): ViewContract
    {
        return $this->render('pharmacist.patients.invoice.show', ['patient' => $patient]);
    }

    /**
     * Show the form for editing the resource.
     */
    public function edit(): never
    {
        abort(404);
    }

    /**
     * Update the resource in storage.
     */
    public function update(Request $request, Patient $patient): RedirectResponse
    {
        ProcessInvoice::dispatchSync($patient);

        return redirect()->route('pharmacist.patients.invoice.show', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Remove the resource from storage.
     */
    public function destroy(): never
    {
        abort(404);
    }
}
