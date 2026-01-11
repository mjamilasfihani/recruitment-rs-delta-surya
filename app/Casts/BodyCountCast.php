<?php

namespace App\Casts;

use App\Support\BodyCount;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * @implements CastsAttributes<BodyCount, BodyCount>
 */
class BodyCountCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes)
    {
        return new BodyCount(
            $attributes['body_count_height'],
            $attributes['body_count_weight'],
        );
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes)
    {
        if (! $value instanceof BodyCount) {
            throw new InvalidArgumentException('The given value is not a Body Count instance.');
        }

        return [
            'body_count_height' => $value->height,
            'body_count_weight' => $value->weight,
        ];
    }
}
