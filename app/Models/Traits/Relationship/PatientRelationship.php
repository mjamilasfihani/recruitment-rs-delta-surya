<?php

namespace App\Models\Traits\Relationship;

use App\Models\Vitality;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 * @property-read Vitality $vitality Get the vitality associated with the patient.
 */
trait PatientRelationship
{
    /**
     * Get the vitality associated with the patient.
     *
     * @return HasOne<Vitality, $this>
     */
    public function vitality(): HasOne
    {
        return $this->hasOne(Vitality::class);
    }
}
