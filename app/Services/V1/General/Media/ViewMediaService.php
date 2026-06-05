<?php

namespace App\Services\V1\General\Media;

use App\Models\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Exceptions\InvalidArgumentException;

class ViewMediaService
{
    /**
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
        $cleanTitle = pathinfo($mediaLibrary->title, PATHINFO_FILENAME);
        return $this->serveStaticFile($realPath, $mediaLibrary->mime_type, "{$cleanTitle}.{$mediaLibrary->extension}", $request);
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
        $response = new Response();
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
