<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\Patients\PatientStoreRequest;
use App\Http\Requests\Doctor\Patients\PatientUpdateRequest;
use App\Models\Patient;
use App\Repositories\PatientRepository;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PatientRepository $patients): ViewContract
    {
        $paginator = $patients->where('doctor_id', Auth::id())->latest('checkup_date')->paginate(perPage: 10, pageName: 'tab');

        return $this->render('doctor.patients.index', ['paginator' => $paginator]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): ViewContract
    {
        return $this->render('doctor.patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PatientStoreRequest $request, PatientRepository $patients): RedirectResponse
    {
        $patient = $patients->store($request->validated());

        return redirect()->route('doctor.patients.vitality.show', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient): ViewContract
    {
        abort_if($patient->doctor()->isNot(Auth::user()), 404);

        return $this->render('doctor.patients.show', ['patient' => $patient]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient): ViewContract
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: $patient->recipe->wasReady(), 404);

        return $this->render('doctor.patients.edit', ['patient' => $patient]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PatientUpdateRequest $request, Patient $patient, PatientRepository $patients): RedirectResponse
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: $patient->recipe->wasReady(), 404);

        $patients->update($patient, $request->validated());

        return redirect()->route('doctor.patients.show', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient, PatientRepository $patients): RedirectResponse
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: $patient->recipe->wasReady(), 404);

        $patients->destroy($patient);

        return redirect()->route('doctor.patients.index')->with(['message' => __('Deleted.')]);
    }
}
