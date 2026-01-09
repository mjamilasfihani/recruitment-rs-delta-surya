<?php

namespace App\Contracts;

use Illuminate\Http\UploadedFile;

interface UploadServiceContract
{
    /**
     * Handle an ordinary uploading process.
     *
     * @return \App\Support\File
     */
    public function ordinary(UploadedFile $file);

    /**
     * Handle an image uploading process.
     *
     * @return \App\Support\File
     */
    public function image(UploadedFile $file);
}
