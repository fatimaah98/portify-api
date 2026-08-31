<?php

namespace App\Jobs;

use App\Enum\MediaLibraryStatusEnum;
use App\Models\MediaLibrary;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ProcessImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public MediaLibrary $mediaLibrary)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->mediaLibrary->extension === "webp" || !str_starts_with($this->mediaLibrary->mime_type, 'image')) {
            $this->mediaLibrary->update([
                "status" => MediaLibraryStatusEnum::COMPLETED,
            ]);
            return;
        };
        try {
            $disk = Storage::disk('public');
            $originalPath = $this->mediaLibrary->path;
            $absolutePath = $disk->path($originalPath);
            $newRelativePath = preg_replace('/\.[^.]+$/', '.webp', $originalPath);
            $manager = new ImageManager(new GdDriver());
            $image = $manager->decodePath($absolutePath);
            $encoded = $image->encode(new WebpEncoder(50));
            $disk->put($newRelativePath, $encoded);
            $this->mediaLibrary->update([
                "path" => $newRelativePath,
                "extension" => "webp",
                "mime_type" => "image/webp",
                "size" => Storage::disk('public')->size($newRelativePath),
                "width" => $image->width(),
                "height" => $image->height(),
                "status" => MediaLibraryStatusEnum::COMPLETED->value,
            ]);
            if ($originalPath !== $newRelativePath) {
                $disk->delete($originalPath);
            }
        } catch (\Throwable $exception) {
            $this->mediaLibrary->update([
                "error_message" => $exception->getMessage(),
                "status" => MediaLibraryStatusEnum::FAILED->value,
            ]);
            $this->fail($exception);
            throw $exception;
        }
    }
}
