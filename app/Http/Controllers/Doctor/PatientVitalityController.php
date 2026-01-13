<?php

namespace App\Http\Controllers\Doctor;

use App\Contracts\UploadServiceContract;
use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\PatientVitalities\VitalityStoreRequest;
use App\Http\Requests\Doctor\PatientVitalities\VitalityUpdateRequest;
use App\Models\Patient;
use App\Models\PatientVitality;
use App\Repositories\PatientVitalityRepository;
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

        return $this->render('doctor.patients.vitalities.index', ['patient' => $patient]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Patient $patient): ViewContract
    {
        abort_if($patient->vitality()->exists(), code: Response::HTTP_NOT_FOUND);

        return $this->render('doctor.patients.vitalities.create', ['patient' => $patient]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Patient $patient, VitalityStoreRequest $request, PatientVitalityRepository $vitalities, UploadServiceContract $services): RedirectResponse
    {
        $vitality = $vitalities->store($input = $request->validated());

        when($input['attachments'], fn ($attachment) => $vitality->attachments()->create($services->ordinary($attachment)->toArray()));

        return redirect()->route('doctor.patients.show', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient, PatientVitality $vitality): ViewContract
    {
        abort_if($vitality->isNot($patient->vitality), code: Response::HTTP_NOT_FOUND);

        return $this->render('doctor.patients.vitalities.show', ['patient' => $patient, 'vitality' => $vitality]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient, PatientVitality $vitality): ViewContract
    {
        abort_if($vitality->isNot($patient->vitality) || $patient->recipe->wasReady(), code: Response::HTTP_NOT_FOUND);

        return $this->render('doctor.patients.vitalities.edit', ['patient' => $patient, 'vitality' => $vitality]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Patient $patient, VitalityUpdateRequest $request, PatientVitality $vitality, PatientVitalityRepository $vitalities, UploadServiceContract $services): RedirectResponse
    {
        $vitalities->update($vitality, $input = $request->validated());

        when($input['attachments'], fn () => $vitality->attachments->each(fn ($attachment) => $attachment->delete()));

        when($input['attachments'], fn ($attachment) => $vitality->attachments()->create($services->ordinary($attachment)->toArray()));

        return redirect()->route('doctor.patients.vitalities.show', [$patient, $vitality])->with(['message' => __('Saved.')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient, PatientVitality $vitality, PatientVitalityRepository $vitalities): RedirectResponse
    {
        $vitality->attachments->each(fn () => $vitality->attachments->each(fn ($attachment) => $attachment->delete()));

        $vitalities->destroy($vitality);

        return redirect()->route('doctor.patients.index', [$patient])->with(['message' => __('Deleted.')]);
    }
}
