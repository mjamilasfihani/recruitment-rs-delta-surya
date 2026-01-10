<?php

namespace App\Support;

class BloodPreasure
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
