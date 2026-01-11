<?php

namespace App\Models\Traits\Scope;

use Illuminate\Database\Eloquent\Builder;

/**
 * @method static Builder<static>|static byDoctor(int|string $id) Scope a query to only include patients of a given doctor's ID.
 */
trait PatientScope
{
    /**
     * Scope a query to only include patients of a given doctor's ID.
     */
    protected function scopeByDoctor(Builder $query, int|string $id): void
    {
        $query->where('doctor_id', $id);
    }
}
