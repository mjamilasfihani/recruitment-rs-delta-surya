<?php

namespace App\Models\Traits\Relationship;

use App\Models\Invoice;
use App\Models\PatientVitality;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 * @property-read User $doctor Get the doctor of the patient.
 * @property-read PatientVitality|null $vitality Get the patient vitality associated with the patient.
 * @property-read Recipe $recipe Get the recipe associated with the patient.
 * @property-read Invoice|null $invoice Get the invoice associated with the patient.
 */
trait PatientRelationship
{
    /**
     * Get the doctor of the patient.
     *
     * @return BelongsTo<User, $this>
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault(['name' => 'Deleted User']);
    }

    /**
     * Get the patient vitality associated with the patient.
     *
     * @return HasOne<PatientVitality, $this>
     */
    public function vitality(): HasOne
    {
        return $this->hasOne(PatientVitality::class);
    }

    /**
     * Get the recipe associated with the patient.
     *
     * @return HasOne<Recipe, $this>
     */
    public function recipe(): HasOne
    {
        return $this->hasOne(Recipe::class)->with(['medicines']);
    }

    /**
     * Get the invoice associated with the patient.
     *
     * @return HasOne<Recipe, $this>
     */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class)->with(['prices']);
    }
}
