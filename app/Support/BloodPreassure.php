<?php

namespace App\Support;

class BloodPreassure
{
    /**
     * Create a new blood preasure instance.
     *
     * @return void
     */
    public function __construct(
        public string $systole,
        public string $diastole,
    ) {
        // nothing todo...
    }
}
