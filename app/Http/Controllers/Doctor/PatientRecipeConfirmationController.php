<?php

namespace App\Http\Controllers\Doctor;

use App\Enums\RecipeStatus;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Repositories\RecipeRepository;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PatientRecipeConfirmationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Patient $patient, RecipeRepository $recipes): RedirectResponse
    {
        abort_if($patient->doctor()->isNot(Auth::user()) ?: $patient->recipe->wasReady(), 404);

        $recipes->update($patient->recipe, ['status' => RecipeStatus::Ready]);

        $patient->invoice()->create();

        return redirect()->route('doctor.patients.show', [$patient])->with(['message' => __('Saved.')]);
    }
}
