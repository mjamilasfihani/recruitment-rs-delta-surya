<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\PatientVitalities\VitalityStoreRequest;
use App\Http\Requests\Doctor\PatientVitalities\VitalityUpdateRequest;
use App\Models\Patient;
use App\Models\Vitality;
use App\Repositories\VitalityRepository;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class PatientVitalityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Patient $patient): ViewContract
    {
        Session::reflash();

        return $this->render('doctor.patient-vitalities.index', ['patient' => $patient]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Patient $patient): ViewContract
    {
        abort_unless($patient->vitality()->doesntExist(), code: Response::HTTP_NOT_FOUND);

        return $this->render('doctor.patient-vitalities.create', ['patient' => $patient]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Patient $patient, VitalityStoreRequest $request, VitalityRepository $vitalities): RedirectResponse
    {
        $vitality = $vitalities->store($request->validated());

        return redirect()->route('doctor.patients.vitalities.show', [$patient, $vitality])->with(['message' => __('Saved.')]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient, Vitality $vitality): ViewContract
    {
        abort_if($patient->vitality()->isNot($vitality), code: Response::HTTP_NOT_FOUND);

        return $this->render('doctor.patient-vitalities.show', ['patient' => $patient, 'vitality' => $vitality]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient, Vitality $vitality): ViewContract
    {
        abort_if($patient->vitality()->isNot($vitality), code: Response::HTTP_NOT_FOUND);

        return $this->render('doctor.patient-vitalities.edit', ['patient' => $patient, 'vitality' => $vitality]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Patient $patient, VitalityUpdateRequest $request, Vitality $vitality, VitalityRepository $vitalities): RedirectResponse
    {
        $vitalities->update($vitality, $request->validated());

        return redirect()->route('doctor.patients.vitalities.show', [$patient, $vitality])->with(['message' => __('Saved.')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient, Vitality $vitality, VitalityRepository $vitalities): RedirectResponse
    {
        $vitalities->destroy($vitality);

        return redirect()->route('doctor.patients.index', [$patient])->with(['message' => __('Deleted.')]);
    }
}
