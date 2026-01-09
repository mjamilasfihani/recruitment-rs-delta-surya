<?php

namespace App\Support;

use App\Support\File as Media;
use DateTimeInterface;
use Illuminate\Contracts\Filesystem\Filesystem as FilesystemContract;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Filesystem\FilesystemManager;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileManager
{
    /**
     * Create a new file manager instance.
     *
     * @return void
     */
    public function __construct(
        protected FilesystemAdapter|FilesystemManager|FilesystemContract $disk,
        protected Media $file,
    ) {
        // nothing todo...
    }

    /**
     * Get the URL for the file.
     */
    public function getUrl()
    {
        return $this->disk->url($this->file->name);
    }

    /**
     * Get a temporary URL for the file.
     */
    public function getTemporaryUrl(DateTimeInterface $expiration, array $options = []): string
    {
        return $this->disk->temporaryUrl($this->file->name, $expiration, $options);
    }

    /**
     * Determine if a file exists.
     */
    public function exists(): bool
    {
        return $this->disk->exists($this->file->name);
    }

    /**
     * Determine if a file is missing.
     */
    public function missing(): bool
    {
        return ! $this->exists();
    }

    /**
     * Create a streamed download response.
     */
    public function download(?string $name = null, array $headers = []): StreamedResponse
    {
        return $this->disk->download($this->file->name, $name, $headers);
    }
}
