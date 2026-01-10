<?php

namespace App\Support;

class BodyCount
{
    /**
     * Create a new body count instance.
     *
     * @return void
     */
    public function __construct(
        public string $weight,
        public string $height,
    ) {
        // nothing todo...
    }
}
