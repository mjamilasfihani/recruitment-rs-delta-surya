<?php

namespace App\Listeners\RecycleBin;

use App\Events\Media\Deleted;
use Illuminate\Support\Facades\Storage;

class FileDeletion
{
    /**
     * Handle the event.
     */
    public function handle(Deleted $event): void
    {
        if (($media = $event->media)
            ->file()
            ->missing()
        ) {
            return;
        }

        Storage::disk("{$media->disk}")->delete("{$media->path}/{$media->name}");
    }
}
