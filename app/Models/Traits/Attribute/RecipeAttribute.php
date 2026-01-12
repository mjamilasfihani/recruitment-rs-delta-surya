<?php

namespace App\Models\Traits\Attribute;

// use Illuminate\Database\Eloquent\Casts\Attribute;

use App\Enums\RecipeStatus;

/**
 * @property-read int|string $id
 * @property-read int|string $patient_id
 * @property-read \App\Enums\RecipeStatus $status
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 */
trait RecipeAttribute
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, class-string|string>
     */
    protected function casts(): array
    {
        return [
            'status' => RecipeStatus::class,
        ];
    }
}
