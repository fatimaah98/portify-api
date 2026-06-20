<?php

namespace App\Services\V1\Panel\Media;

use App\Models\MediaLibrary;

class DeleteMediaService
{
    public function execute(MediaLibrary $mediaLibrary): void
    {
        $mediaLibrary->delete();
    }
}
