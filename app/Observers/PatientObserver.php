<?php

namespace App\Observers;

use App\Models\Patient;
use App\Repositories\RecipeRepository;

class PatientObserver
{
    /**
     * Create an observer instance.
     *
     * @return void
     */
    public function __construct(
        protected RecipeRepository $recipes,
    ) {
        // nothing todo...
    }

    /**
     * Handle the Patient "created" event.
     */
    public function created(Patient $patient): void
    {
        $this->recipes->store(['patient_id' => $patient->id]);
    }

    /**
     * Handle the Patient "updated" event.
     */
    public function updated(Patient $patient): void
    {
        //
    }

    /**
     * Handle the Patient "deleted" event.
     */
    public function deleted(Patient $patient): void
    {
        //
    }

    /**
     * Handle the Patient "restored" event.
     */
    public function restored(Patient $patient): never
    {
        abort(500);
    }

    /**
     * Handle the Patient "force deleted" event.
     */
    public function forceDeleted(Patient $patient): never
    {
        abort(500);
    }
}
