<?php

namespace App\Models\Traits\Attribute;

use App\Casts\BloodPreasureCast;
use App\Casts\BodyCountCast;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

/**
 * @property-read int|string $id
 * @property-read int|string $patient_id
 * @property-read \Illuminate\Support\Carbon $checkup_date
 * @property-read string $temperature
 * @property-read \App\Support\BloodPreasure $blood_preasure
 * @property-read string $heart_rate
 * @property-read string $respiration_rate
 * @property-read \App\Support\BodyCount $body_count
 * @property-read string|null $notes
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 */
trait VitalityAttribute
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, class-string|string>
     */
    protected function casts(): array
    {
        return [
            'checkup_date' => 'date',
            'blood_preasure' => BloodPreasureCast::class,
            'body_count' => BodyCountCast::class,
        ];
    }

    /**
     * Set the vitality's notes.
     */
    protected function notes(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => when($value, fn ($notes) => Str::squish($notes)),
        );
    }
}
