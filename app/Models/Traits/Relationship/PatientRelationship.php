<?php

namespace App\Models\Traits\Relationship;

use App\Models\User;
use App\Models\Vitality;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 * @property-read User $doctor Get the doctor of the patient.
 * @property-read Vitality $vitality Get the vitality associated with the patient.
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
     * Get the vitality associated with the patient.
     *
     * @return HasOne<Vitality, $this>
     */
    public function vitality(): HasOne
    {
        return $this->hasOne(Vitality::class);
    }
}
