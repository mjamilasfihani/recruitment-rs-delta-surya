<?php

namespace App\Http\Controllers\Pharmacist;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Repositories\InvoiceRepository;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PatientInvoiceFinishController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Patient $patient, InvoiceRepository $invoices): RedirectResponse
    {
        abort_if($patient->invoice->isArchived(), 404);

        $invoices->update($patient->invoice, ['is_archived' => true]);

        return back()->with(['message' => __('Saved.')]);
    }
}
