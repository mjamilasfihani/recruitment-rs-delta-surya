<?php

namespace App\Models\Traits\Attribute;

// use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property-read int|string $id
 * @property-read string $model_type
 * @property-read int|string $model_id
 * @property-read string $name
 * @property-read string $file_name
 * @property-read string $mime_type
 * @property-read string $path
 * @property-read string $disk
 * @property-read string $file_hash
 * @property-read string|null $collection
 * @property-read int $size
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 */
trait MediaAttribute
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
