<?php

namespace App\ThirdParties\RsDeltaSurya\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\ItemNotFoundException;

/**
 * @template TValue of array{id:string, unit_price:int, start_date:array{value:string, formatted:string}, end_date:array{value:string|null, formatted:string|null}}
 */
class ActualPrice
{
    /**
     * Instance of fallback price lists.
     *
     * @var array<int, TValue>
     */
    protected $fallback = [];

    /**
     * Instance of filtered price lists.
     *
     * @var array<int, TValue>
     */
    protected $filtered = [];

    /**
     * Create a fixed price instance.
     *
     * @param  Collection<int, TValue>  $prices
     * @return void
     */
    public function __construct(Collection $prices)
    {
        $this->fallback = $prices->filter(
            fn ($price) => is_null($price['end_date']['value'])
        )->all();

        $this->filtered = $prices->filter(
            fn ($price) => is_string($price['end_date']['value'])
        )->all();
    }

    /**
     * Get the price of current medicine
     *
     * @return TValue
     */
    public function getPriceByCheckupDate(Carbon $checkup_date): array
    {
        if ($default = Arr::first($this->filtered, fn ($price) => $checkup_date->isBetween(
            date1: $price['start_date']['value'],
            date2: (string) $price['end_date']['value'],
        ))) {
            return $default;
        }

        $fallback = Arr::first($this->fallback, fn ($price) => $checkup_date->lessThanOrEqualTo($price['start_date']['value']));

        if (is_null($fallback)) {
            throw new ItemNotFoundException; // --> the medicine price seem doesn't exist?
        }

        return $fallback;
    }
}
