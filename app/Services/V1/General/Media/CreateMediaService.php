<?php

namespace App\Services\V1\General\Media;

use App\Data\V1\General\CreateMediaData;
use App\Jobs\ProcessImageJob;
use App\Models\MediaLibrary;
use Illuminate\Support\Facades\Storage;
use Morilog\Jalali\Jalalian;
use Ramsey\Uuid\Uuid;
use Spatie\LaravelData\Optional;

class CreateMediaService
{
    public function execute(CreateMediaData $data)
    {
        $file = $data->file;
        $datePath = Jalalian::now()->format('Y/m/d');
        $folderPath = "uploads/$datePath";
        $extension = $file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin';
        $fileName = Uuid::uuid4()->toString() . ".{$extension}";
        $targetPath = "$folderPath/$fileName";
        $fileStream = fopen($file->getRealPath(), 'r');
        try {
            Storage::disk('public')->put($targetPath, $fileStream);
        } finally {
            if (is_resource($fileStream)) {
                fclose($fileStream);
            }
        }
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $title = (!$data->title instanceof Optional && $data->title) ? $data->title : $originalName;
        $alt = (!$data->alt instanceof Optional && $data->alt) ? $data->alt : $originalName;
        $mediaLibrary = MediaLibrary::create([
            "title" => $title,
            "alt" => $alt,
            "user_id" => $data->user_id,
            "uploader_id" => $data->user_id,
            "size" => $file->getSize(),
            "extension" => $extension,
            "mime_type" => $file->getMimeType(),
            "path" => $targetPath,
            "preview_path" => $targetPath,
            "width" => 0,
            "height" => 0,
            "ip" => $data->ip,
        ]);
        if (str_starts_with($file->getMimeType(), 'image/')) {
            ProcessImageJob::dispatch($mediaLibrary);
        }
        return $mediaLibrary;
    }
}
