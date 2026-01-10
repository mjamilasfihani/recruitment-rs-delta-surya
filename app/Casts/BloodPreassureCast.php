<?php

namespace App\Casts;

use App\Support\BloodPreassure;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * @implements CastsAttributes<BloodPreassure, BloodPreassure>
 */
class BloodPreassureCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes)
    {
        return new BloodPreassure(
            $attributes['blood_preassure_systole'],
            $attributes['blood_preassure_diastole'],
        );
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes)
    {
        if (! $value instanceof BloodPreassure) {
            throw new InvalidArgumentException('The given value is not a Blood Preasure instance.');
        }

        return [
            'blood_preassure_systole' => $value->systole,
            'blood_preassure_diastole' => $value->diastole,
        ];
    }
}
