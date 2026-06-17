<?php

namespace App\Http\Controllers\API\V1\General\Media;

use App\Http\Controllers\Controller;
use App\Models\MediaLibrary;
use App\Services\V1\General\Media\ViewMediaService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Intervention\Image\Exceptions\InvalidArgumentException;

class ViewMediaController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request          $request,
        ViewMediaService $service,
        MediaLibrary     $media,
    )
    {
        try {
            return $service->execute($media, $request);
        } catch (InvalidArgumentException $e) {
            return $this->validationError($e->getMessage());
        }
    }
}
