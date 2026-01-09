<?php

namespace App\Support;

use Illuminate\Contracts\Support\Arrayable;

/**
 * @implements Arrayable<string, mixed>
 */
class File implements Arrayable
{
    /**
     * Create a new file instance.
     *
     * @return void
     */
    public function __construct(
        public string $name,
        public string $originalName,
        public string $mime,
        public string $path,
        public string $disk,
        public string $hash,
        public ?string $collection,
        public int $size,
    ) {
        // nothing todo...
    }

    /**
     * Get the instance as an array.
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'file_name' => $this->originalName,
            'mime_type' => $this->mime,
            'path' => $this->path,
            'disk' => $this->disk,
            'file_hash' => $this->hash,
            'collection' => $this->collection,
            'size' => $this->size,
        ];
    }
}
