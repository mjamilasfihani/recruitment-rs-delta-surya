<?php

namespace App\Contracts;

use Illuminate\Http\UploadedFile;

interface MediaUploader
{
    /**
     * Handle the uploading process.
     *
     * @return \App\Support\File
     */
    public function handle(UploadedFile $file);
}
