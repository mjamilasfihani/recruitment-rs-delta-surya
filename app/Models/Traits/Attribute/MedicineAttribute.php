<?php

namespace App\Models\Traits\Attribute;

// use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property-read int|string $id
 * @property-read string $name
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 */
trait MedicineAttribute
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, class-string|string>
     */
    protected function casts(): array
    {
        return [];
    }
}
