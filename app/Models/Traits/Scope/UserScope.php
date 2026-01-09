<?php

namespace App\Models\Traits\Scope;

use Illuminate\Database\Eloquent\Builder;

/**
 * @method static Builder<static>|static typeOf(string $type) Scope a query to only include users of a given type.
 * @method static Builder<static>|static ofAdmin() Scope a query to only include admin's type users.
 * @method static Builder<static>|static ofDoctor() Scope a query to only include doctor's type users.
 * @method static Builder<static>|static ofPharmacist() Scope a query to only include pharmacist's type users.
 * @method static Builder<static>|static ofPatient() Scope a query to only include patient's type users.
 */
trait UserScope
{
    /**
     * Scope a query to only include users of a given type.
     */
    protected function scopeTypeOf(Builder $query, string $type): void
    {
        $query->where('type', $type);
    }

    /**
     * Scope a query to only include admin's type users.
     */
    protected function scopeOfAdmin(Builder $query): void
    {
        $this->scopeTypeOf($query, static::TYPE_ADMIN);
    }

    /**
     * Scope a query to only include doctor's type users.
     */
    protected function scopeOfDoctor(Builder $query): void
    {
        $this->scopeTypeOf($query, static::TYPE_DOCTOR);
    }

    /**
     * Scope a query to only include pharmacist's type users.
     */
    protected function scopeOfPharmacist(Builder $query): void
    {
        $this->scopeTypeOf($query, static::TYPE_PHARMACIST);
    }

    /**
     * Scope a query to only include patient's type users.
     */
    protected function scopeOfPatient(Builder $query): void
    {
        $this->scopeTypeOf($query, static::TYPE_PATIENT);
    }
}
