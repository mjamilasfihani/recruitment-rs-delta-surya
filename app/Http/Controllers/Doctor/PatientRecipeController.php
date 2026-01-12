<?php

namespace App\Http\Controllers\Doctor;

use App\Enums\RecipeStatus;
use App\Http\Controllers\Controller;
use App\Http\Middleware\PatientMustHaveMedicalRecords;
use App\Http\Requests\Doctor\PatientRecipeStoreRequest;
use App\Models\Medicine;
use App\Models\Patient;
use App\Repositories\MedicineRepository;
use App\Repositories\RecipeRepository;
use App\ThirdParties\RsDeltaSurya\Middleware\TokenRegistry;
use Illuminate\Contracts\View\View as ViewContract;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class PatientRecipeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware([PatientMustHaveMedicalRecords::class, TokenRegistry::class]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Patient $patient): ViewContract
    {
        return $this->render('doctor.patients.recipes.index', ['patient' => $patient]);
    }

    /**
     * Display the specified resource.
     */
    public function show(): never
    {
        abort(code: Response::HTTP_NOT_FOUND);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Patient $patient, PatientRecipeStoreRequest $request, MedicineRepository $medicines): RedirectResponse
    {
        $medicine = $medicines->store($request->validated());

        $patient->recipe->medicines()->attach($medicine->id);

        return redirect()->route('doctor.patients.recipes.index', [$patient])->with(['message' => __('Saved.')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient, Medicine $medicine, MedicineRepository $medicines): RedirectResponse
    {
        $medicines->destroy($medicine);

        $patient->recipe->medicines()->detach($medicine->id);

        return redirect()->route('doctor.patients.recipes.index', [$patient])->with(['message' => __('Deleted.')]);
    }

    /**
     * Indicate that recipe is ready to send into pharmacy.
     */
    public function confirm(Patient $patient, RecipeRepository $recipes): RedirectResponse
    {
        $recipes->update($patient->recipe, ['status' => RecipeStatus::Ready]);

        return redirect()->route('doctor.patients.show', [$patient])->with(['message' => __('Saved.')]);
    }
}
