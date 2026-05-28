<?php

namespace App\Services\General\Media;

use App\Models\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Exceptions\InvalidArgumentException;
use Intervention\Image\ImageManager;
use Laravel\Octane\Exceptions\TaskException;
use Laravel\Octane\Exceptions\TaskTimeoutException;
use Laravel\Octane\Facades\Octane;
use Symfony\Component\Process\Process;

class ViewMediaService
{
    /**
     * @throws TaskTimeoutException
     * @throws TaskException
     * @throws InvalidArgumentException
     */
    public function execute(MediaLibrary $mediaLibrary, Request $request)
    {
        $disk = Storage::disk("public");
        $path = $disk->path($mediaLibrary->path);
        $realPath = realpath($path);

        if (!$realPath || !file_exists($realPath)) {
            abort(404, "File not found");
        }

        $isVideo = str_starts_with($mediaLibrary->mime_type, 'video/') || $mediaLibrary->extension === 'mkv';
        if ($isVideo) {
            $targetQuality = $request->query('quality');
            $filename = pathinfo($mediaLibrary->path, PATHINFO_FILENAME);
            if ($targetQuality) {
                $cachePath = "cache/videos/{$filename}_{$targetQuality}p.mp4";
                $cmd = $this->buildTranscodeCommand($realPath, $disk->path($cachePath), $targetQuality);
            } elseif (strtolower($mediaLibrary->extension) === 'mkv' && !$request->has('download')) {
                $cachePath = "cache/videos/{$filename}_native.mp4";
                $cmd = $this->buildRemuxCommand($realPath, $disk->path($cachePath));
            } else {
                $cachePath = null;
            }
            if ($cachePath && !$disk->exists($cachePath)) {
                Octane::concurrently([
                    function () use ($cmd, $disk, $cachePath) {
                        @mkdir(dirname($disk->path($cachePath)), 0755, true);
                        $process = new Process($cmd);
                        $process->setTimeout(null);
                        $process->run();
                    }
                ]);
                return response()->json([
                    'status' => 'processing',
                    'message' => 'Video is being optimized for streaming. Please retry in a few seconds.'
                ], 202);
            }
            if ($cachePath && $disk->exists($cachePath)) {
                $cleanTitle = pathinfo($mediaLibrary->title, PATHINFO_FILENAME);
                $suffix = $targetQuality ? "_{$targetQuality}p" : "";
                return $this->serveStaticFile($disk->path($cachePath), 'video/mp4', "{$cleanTitle}{$suffix}.mp4", $request);
            }
        }
        if (!$isVideo && $request->has("size") && $request->query("format")) {
            [$width, $height] = explode(',', $request->query("size", '0,0'));
            $cachePath = "cache/images/{$width}x{$height}/" . basename($mediaLibrary->path);

            if (!$disk->exists($cachePath)) {
                $manager = ImageManager::usingDriver(Driver::class);
                $image = $manager->decodePath($realPath);
                $image->scale((int)$width, (int)$height);
                $encoded = $image->encode(new WebpEncoder(85));
                $disk->put($cachePath, (string)$encoded);
            }

            return $this->serveStaticFile($disk->path($cachePath), "image/webp", "{$mediaLibrary->title}.webp", $request);
        }

        // Default Raw Fallback
        $cleanTitle = pathinfo($mediaLibrary->title, PATHINFO_FILENAME);
        return $this->serveStaticFile($realPath, $mediaLibrary->mime_type, "{$cleanTitle}.{$mediaLibrary->extension}", $request);
    }

    private function buildTranscodeCommand(string $input, string $output, string $quality): array
    {
        $resolutions = [
            '4k' => '3840:2160',  // Ultra HD (UHD)
            '2k' => '2560:1440',  // Quad HD (QHD)
            '1080' => '1920:1080',  // Full HD
            '720' => '1280:720',   // HD
            '480' => '854:480',    // SD
            '360' => '640:360'     // Low Res
        ];
        $scale = $resolutions[$quality] ?? '1280:720';

        return [
            'ffmpeg', '-i', $input, '-vf', "scale={$scale}",
            '-c:v', 'libx264', '-preset', 'ultrafast',
            '-c:a', 'aac', '-b:a', '128k', $output
        ];
    }

    private function buildRemuxCommand(string $input, string $output): array
    {
        return [
            'ffmpeg', '-i', $input, '-c:v', 'copy',
            '-c:a', 'aac', '-b:a', '160k', $output
        ];
    }

    private function serveStaticFile(string $realPath, string $mimeType, string $filename, Request $request)
    {
        $isDownload = $request->has('download');
        $disposition = $isDownload ? 'attachment' : 'inline';
        if (app()->environment("local") || !$this->supportsXAccelRedirect($request)) {
            return response()->file($realPath, [
                "Content-Type" => $mimeType,
                "Content-Disposition" => "{$disposition}; filename=\"{$filename}\"",
                "Cache-Control" => "public, max-age=31536000",
            ]);
        }
        $response = new \Illuminate\Http\Response();
        $relativeStoragePath = str_replace(Storage::disk('public')->path(''), '', $realPath);
        $internalUri = "/protected-file/" . ltrim($relativeStoragePath, '/');
        $response->headers->set("X-Accel-Redirect", $internalUri);
        $response->headers->set("Content-Type", $mimeType);
        $response->headers->set("Content-Disposition", "{$disposition}; filename=\"{$filename}\"");
        $response->headers->set("Accept-Ranges", "bytes");
        return $response;
    }

    private function supportsXAccelRedirect(Request $request): bool
    {
        return str_contains(strtolower($request->server->get('SERVER_SOFTWARE', '')), 'nginx');
    }
}
