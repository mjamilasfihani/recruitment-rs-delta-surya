<?php

namespace App\Models\Traits\Attribute;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property-read int|string $id
 * @property-read int|string $medicine_id
 * @property-read int $unit_price
 * @property-read array{value:string, formatted:string} $start_date
 * @property-read array{value:string|null, formatted:string|null} $end_date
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
     * Interact with medicine price's start date.
     */
    protected function startDate(): Attribute
    {
        return Attribute::make(
            get: function (mixed $timestamp, array $attributes) {
                return [
                    'value' => $attributes['start_date_value'],
                    'formatted' => $attributes['start_date_formatted'],
                ];
            },
            set: function (array $timestamp) {
                return [
                    'start_date_value' => $timestamp['value'],
                    'start_date_formatted' => $timestamp['formatted'],
                ];
            }
        );
    }

    /**
     * Interact with medicine end's start date.
     */
    protected function endDate(): Attribute
    {
        return Attribute::make(
            get: function (mixed $timestamp, array $attributes) {
                return [
                    'value' => $attributes['end_date_value'] ?? null,
                    'formatted' => $attributes['end_date_formatted'] ?? null,
                ];
            },
            set: function (array $timestamp) {
                return [
                    'end_date_value' => $timestamp['value'] ?? null,
                    'end_date_formatted' => $timestamp['formatted'] ?? null,
                ];
            }
        );
    }
}
