<?php

namespace App\Models\Traits\Attribute;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property-read int|string $id
 * @property-read int|string $medicine_id
 * @property-read array{id:string, unit_price:int, start_date:array{value:string, formatted:string}, end_date:array{value:string|null, formatted:string|null}} $data
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 */
trait MedicinePriceAttribute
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
                    'unit_price' => $attributes['data_unit_price'],
                    'start_date' => [
                        'value' => $attributes['data_start_date_value'],
                        'formatted' => $attributes['data_start_date_formatted'],
                    ],
                    'end_date' => [
                        'value' => $attributes['data_end_date_value'] ?? null,
                        'formatted' => $attributes['data_end_date_formatted'] ?? null,
                    ],
                ];
            },
            set: function (array $value) {
                return [
                    'data_id' => $value['id'],
                    'data_unit_price' => $value['unit_price'],
                    'data_start_date_value' => $value['start_date']['value'],
                    'data_start_date_formatted' => $value['start_date']['formatted'],
                    'data_end_date_value' => $value['end_date']['value'] ?? null,
                    'data_end_date_formatted' => $value['end_date']['formatted'] ?? null,
                ];
            },
        );
    }
}
