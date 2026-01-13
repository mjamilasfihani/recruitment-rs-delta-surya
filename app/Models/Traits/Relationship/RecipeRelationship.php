<?php

namespace App\Models\Traits\Relationship;

use App\Models\Medicine;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 * @property-read Patient $patient Get the patient of the recipe.
 * @property-read Collection<int, Medicine> $medicines Get the medicines for the recipe.
 */
trait RecipeRelationship
{
    /**
     * Get the patient of the recipe.
     *
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withDefault(['name' => 'Deleted User']);
    }

    /**
     * Get the medicines for the recipe.
     *
     * @return BelongsToMany<Medicine, $this, Pivot>
     */
    public function medicines(): BelongsToMany
    {
        return $this->belongsToMany(Medicine::class);
    }
}
