<?php

namespace App\Services;

use App\Attributes\ProvideUploader;
use App\Contracts\UploadServiceContract;
use App\Support\File;
use Illuminate\Http\UploadedFile;

class UploadService implements UploadServiceContract
{
    /**
     * Create a new upload service instance.
     *
     * @param  array<string, \App\Contracts\MediaUploader>  $providers
     * @return void
     */
    public function __construct(
        #[ProvideUploader([
            'ordinary' => MediaUploader\OrdinaryUploader::class,
            'image' => MediaUploader\ImageUploader::class,
        ])]
        protected array $providers,
    ) {
        // nothing todo...
    }

    /**
     * Handle an ordinary uploading process.
     */
    public function ordinary(UploadedFile $file): File
    {
        return $this->providers['ordinary']->handle($file);
    }

    /**
     * Handle an image uploading process.
     */
    public function image(UploadedFile $file): File
    {
        return $this->providers['image']->handle($file);
    }
}
