<?php

namespace App\Services\MediaUploader;

use App\Contracts\MediaUploader as MediaUploaderContract;
use App\Support\File;
use Illuminate\Container\Attributes\Storage;
use Illuminate\Contracts\Filesystem\Filesystem as FilesystemContract;
use Illuminate\Http\UploadedFile;

class ImageUploader implements MediaUploaderContract
{
    /**
     * Create the service instance.
     *
     * @return void
     */
    public function __construct(
        #[Storage('public')]
        protected FilesystemContract $disk,
    ) {
        // nothing todo...
    }

    /**
     * Handle the uploading process.
     */
    public function handle(UploadedFile $file): File
    {
        $config = [

            // remember : the disk's value is same
            // with storage initiator.
            //
            'disk' => 'public',

            // note : that value of `null` is supposed
            // to be generic uploading only.
            //
            'collection' => 'image',

        ];

        $this->disk->putFileAs(
            path: $path = 'images', // <-- sometimes it could be `plural` of collection's value
            file: $file,
            name: $name = $file->hashName(),
        );

        return new File(
            name: "{$name}",
            originalName: $file->getClientOriginalName(),
            mime: $file->getClientMimeType(),
            path: "{$path}",
            disk: $config['disk'],
            hash: hash_file('sha256', $this->disk->path("{$path}/{$name}")),
            collection: $config['collection'],
            size: $file->getSize(),
        );
    }
}
