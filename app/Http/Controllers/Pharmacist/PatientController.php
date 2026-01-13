<?php

namespace App\Http\Controllers\Pharmacist;

use App\Enums\RecipeStatus;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Contracts\View\View as ViewContract;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): ViewContract
    {
        $paginator = Patient::whereRelation('recipe', 'status', RecipeStatus::Ready)->latest()->paginate(perPage: 10, pageName: 'tab')->withQueryString();

        return $this->render('pharmacist.patients.index', ['paginator' => $paginator]);
    }
}
