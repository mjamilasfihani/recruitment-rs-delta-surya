<?php

namespace App\Models\Traits\Relationship;

use App\Models\MedicinePrice;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 * @property-read Collection<int, MedicinePrice> $prices Get the medicine prices for the invoice.
 */
trait InvoiceRelationship
{
    /**
     * Get the medicine prices for the invoice.
     *
     * @return BelongsToMany<MedicinePrice, $this, Pivot>
     */
    public function prices(): BelongsToMany
    {
        return $this->belongsToMany(MedicinePrice::class);
    }
}
