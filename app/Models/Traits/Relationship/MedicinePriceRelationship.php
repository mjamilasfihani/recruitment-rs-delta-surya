<?php

namespace App\Models\Traits\Relationship;

use App\Models\Medicine;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 * @property-read Medicine $medicine Get the medicine of the medicine price.
 */
trait MedicinePriceRelationship
{
    /**
     * Get the medicine of the medicine price.
     *
     * @return BelongsTo<Medicine, $this>
     */
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }
}
