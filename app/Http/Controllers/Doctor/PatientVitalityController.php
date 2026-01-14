<?php

namespace App\Http\Controllers\Doctor;

use App\Contracts\UploadServiceContract;
use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\PatientVitalities\VitalityStoreRequest;
use App\Http\Requests\Doctor\PatientVitalities\VitalityUpdateRequest;
use App\Models\Patient;
use App\Repositories\PatientVitalityRepository;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PatientVitalityController extends Controller
{
    /**
     * Show the form for creating the resource.
     */
    public function create(Patient $patient): ViewContract
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: $patient->vitality()->exists(), 404);

        return $this->render('doctor.patients.vitality.create', ['patient' => $patient]);
    }

    /**
     * Store the newly created resource in storage.
     */
    public function store(VitalityStoreRequest $request, Patient $patient, PatientVitalityRepository $vitalities, UploadServiceContract $services): RedirectResponse
    {
        $vitality = $vitalities->store($input = $request->validated());

        when($input['attachments'], fn ($attachment) => $vitality->attachments()->create($services->ordinary($attachment)->toArray()));

        return redirect()->route('doctor.patients.show', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Display the resource.
     */
    public function show(Patient $patient): ViewContract
    {
        abort_if($patient->doctor()->isNot(Auth::user()), 404);

        return $this->render('doctor.patients.vitality.show', ['patient' => $patient]);
    }

    /**
     * Show the form for editing the resource.
     */
    public function edit(Patient $patient): ViewContract
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: ($patient->recipe->wasReady() ?: $patient->vitality()->exists()), 404);

        return $this->render('doctor.patients.vitality.edit', ['patient' => $patient]);
    }

    /**
     * Update the resource in storage.
     */
    public function update(VitalityUpdateRequest $request, Patient $patient, PatientVitalityRepository $vitalities, UploadServiceContract $services): RedirectResponse
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: ($patient->recipe->wasReady() ?: $patient->vitality()->exists()), 404);

        $vitalities->update($vitality = $patient->vitality, $input = $request->validated());

        when($request->hasFile('attachments'), fn () => $vitality->attachments->each(fn ($attachment) => $attachment->delete()));

        when($input['attachments'], fn ($attachment) => $vitality->attachments()->create($services->ordinary($attachment)->toArray()));

        return redirect()->route('doctor.patients.vitality.show', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Remove the resource from storage.
     */
    public function destroy(Patient $patient, PatientVitalityRepository $vitalities): RedirectResponse
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: ($patient->recipe->wasReady() ?: $patient->vitality()->exists()), 404);

        ($vitality = $patient->vitality)->attachments->each(fn ($attachment) => $attachment->delete());

        $vitalities->destroy($vitality);

        return redirect()->route('doctor.patients.show', [$patient])->with(['message' => __('Deleted.')]);
    }
}
