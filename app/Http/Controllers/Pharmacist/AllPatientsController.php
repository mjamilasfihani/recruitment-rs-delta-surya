<?php

namespace App\Http\Controllers\Pharmacist;

use App\Enums\RecipeStatus;
use App\Http\Controllers\Controller;
use App\Repositories\PatientRepository;
use Illuminate\Contracts\View\View as ViewContract;

class AllPatientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PatientRepository $patients): ViewContract
    {
        $paginator = $patients->recipeWas(RecipeStatus::Ready)->latest('checkup_date')->paginate(perPage: 10, pageName: 'tab');

        return $this->render('pharmacist.all-patients', ['paginator' => $paginator]);
    }
}
