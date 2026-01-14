<?php

namespace App\Http\Controllers\Pharmacist;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class PatientInvoiceGenerateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Patient $patient): Response
    {
        abort_if($patient->invoice->isNotArchived(), 404);

        return Pdf::loadView('misc.bill', ['patient' => $patient])->download();
    }
}
