<?php

namespace App\Http\Controllers\Pharmacist;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInvoice;
use App\Models\Patient;
use App\Repositories\InvoiceRepository;
use App\ThirdParties\RsDeltaSurya\ApiConnector;
use App\ThirdParties\RsDeltaSurya\Middleware\TokenRegistry;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class PatientInvoiceController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware([TokenRegistry::class]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Patient $patient, InvoiceRepository $invoices): RedirectResponse
    {
        abort_unless($patient->invoice()->doesntExist(), code: Response::HTTP_NOT_FOUND);

        $invoices->store(['patient_id' => $patient->id]);

        return redirect()->route('pharmacist.patients.invoices.show', [$patient]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        abort_unless($patient->invoice()->exists(), code: Response::HTTP_NOT_FOUND);

        return $this->render('pharmacist.patients.invoices.show', ['patient' => $patient]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Patient $patient, ApiConnector $services)
    {
        ProcessInvoice::dispatchSync($patient);

        return redirect()->route('pharmacist.patients.invoices.show', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Generate & save current patient's invoice into app.
     */
    public function generate(Patient $patient): Response
    {
        $pdf = Pdf::loadView('misc.bill', ['patient' => $patient]);

        $patient->invoice?->update(['is_archived' => true]);

        return $pdf->download();
    }
}
