<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\PatientRecipes\PatientRecipeStoreRequest;
use App\Models\Medicine;
use App\Models\Patient;
use App\Repositories\MedicineRepository;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PatientRecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Patient $patient): ViewContract
    {
        return $this->render('doctor.patients.recipes.index', ['patient' => $patient]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Patient $patient): never
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Patient $patient, PatientRecipeStoreRequest $request, MedicineRepository $medicines): RedirectResponse
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: $patient->recipe->wasReady(), 404);

        $medicine = $medicines->store($request->validated());

        $patient->recipe->medicines()->attach($medicine->id);

        return redirect()->route('doctor.patients.recipes.index', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient, Medicine $medicine): never
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient, Medicine $medicine): never
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Patient $patient, Request $request, Medicine $medicine): never
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient, Medicine $medicine, MedicineRepository $medicines): RedirectResponse
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: $patient->recipe->wasReady(), 404);

        $medicines->destroy($medicine);

        $patient->recipe->medicines()->detach($medicine->id);

        return redirect()->route('doctor.patients.recipes.index', [$patient])->with(['message' => __('Deleted.')]);
    }
}
