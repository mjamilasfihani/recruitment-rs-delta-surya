<?php

namespace App\Models\Traits\Attribute;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property-read int|string $id
 * @property-read array{id:string, name:string} $data
 * @property-read int $quantity
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Support\Carbon|null $deleted_at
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

    /**
     * Interact with medicine's data.
     */
    protected function data(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                return [
                    'id' => $attributes['data_id'],
                    'name' => $attributes['data_name'],
                ];
            },
            set: function (array $value) {
                return [
                    'data_id' => $value['id'],
                    'data_name' => $value['name'],
                ];
            },
        );
    }
}
