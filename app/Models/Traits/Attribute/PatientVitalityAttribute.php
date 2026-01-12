<?php

namespace App\Models\Traits\Attribute;

use App\Casts\BloodPreassureCast;
use App\Casts\BodyCountCast;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

/**
 * @property-read int|string $id
 * @property-read int|string $patient_id
 * @property-read string $temperature
 * @property-read \App\Support\BloodPreassure $blood_preassure
 * @property-read string $heart_rate
 * @property-read string $respiration_rate
 * @property-read \App\Support\BodyCount $body_count
 * @property-read string|null $notes
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 */
trait PatientVitalityAttribute
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, class-string|string>
     */
    protected function casts(): array
    {
        return [
            'blood_preassure' => BloodPreassureCast::class,
            'body_count' => BodyCountCast::class,
        ];
    }

    /**
     * Set the patient vitality's notes.
     */
    protected function notes(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => when($value, fn ($notes) => Str::squish($notes)),
        );
    }
}
