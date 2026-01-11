<?php

namespace App\Models\Traits\Attribute;

use App\Enums\TypeGender;
use HosmelQ\NameOfPerson\PersonNameCast;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

/**
 * @property-read int|string $id
 * @property-read int|string $doctor_id
 * @property-read \Illuminate\Support\Carbon $checkup_date
 * @property-read \HosmelQ\NameOfPerson\PersonName $name
 * @property-read int $age
 * @property-read \App\Enums\TypeGender $gender
 * @property-read \Illuminate\Support\Carbon $date_of_birth
 * @property-read string|null $address
 * @property-read string|null $phone
 * @property-read string|null $email
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Support\Carbon|null $deleted_at
 */
trait PatientAttribute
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
            'name' => PersonNameCast::class,
            'gender' => TypeGender::class,
            'date_of_birth' => 'date',
        ];
    }

    /**
     * Set the patient's address.
     */
    protected function address(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => when($value, fn ($address) => Str::squish($address)),
        );
    }
}
