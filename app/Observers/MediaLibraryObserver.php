<?php

namespace App\Observers;

use App\Models\MediaLibrary;
use Hidehalo\Nanoid\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MediaLibraryObserver
{
    public function creating(MediaLibrary $mediaLibrary): void
    {
        Log::info("Creating media library with id {$mediaLibrary->id}");
        $client = new Client();
        $alphabet = 'abcdefghijklmnopqrstuvwxyz0123456789';
        $mediaLibrary->slug = $client->formattedId($alphabet, 6);
    }

    public function deleting(MediaLibrary $mediaLibrary): void
    {
        if ($mediaLibrary->path && Storage::disk('public')->exists($mediaLibrary->path)) {
            Storage::disk('s3')->delete($mediaLibrary->path);
        }
        if ($mediaLibrary->preview_path) {
            Storage::disk('s3')->delete($mediaLibrary->preview_path);
        }
        $directory = dirname($mediaLibrary->path);
        if (Storage::disk('s3')->exists($directory) &&
            count(Storage::disk('s3')->files($directory)) === 0) {
            Storage::disk('s3')->deleteDirectory($directory);
        }
    }

}
