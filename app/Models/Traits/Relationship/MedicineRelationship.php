<?php

namespace App\Models\Traits\Relationship;

use App\Models\MedicinePrice;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 * @property-read MedicinePrice|null $price Get the medicine price associated with the medicine.
 */
trait MedicineRelationship
{
    /**
     * Get the medicine price associated with the medicine.
     *
     * @return HasOne<MedicinePrice, $this>
     */
    public function price(): HasOne
    {
        return $this->hasOne(MedicinePrice::class);
    }
}
