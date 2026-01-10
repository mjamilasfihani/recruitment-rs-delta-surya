<?php

namespace App\Casts;

use App\Support\BloodPreasure;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * @implements CastsAttributes<BloodPreasure, BloodPreasure>
 */
class BloodPreasureCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes)
    {
        return new BloodPreasure(
            $attributes['blood_preasure_systole'],
            $attributes['blood_preasure_diastole'],
        );
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes)
    {
        if (! $value instanceof BloodPreasure) {
            throw new InvalidArgumentException('The given value is not a Blood Preasure instance.');
        }

        return [
            'blood_preasure_systole' => $value->systole,
            'blood_preasure_diastole' => $value->diastole,
        ];
    }
}
