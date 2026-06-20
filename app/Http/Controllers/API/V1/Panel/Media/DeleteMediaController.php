<?php

namespace App\Http\Controllers\API\V1\Panel\Media;

use App\Http\Controllers\Controller;
use App\Models\MediaLibrary;
use App\Services\V1\Panel\Media\DeleteMediaService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class DeleteMediaController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    #[Authorize("delete", 'mediaLibrary')]
    public function __invoke(
        Request            $request,
        DeleteMediaService $service,
        MediaLibrary       $mediaLibrary
    )
    {
        try {
            $result = $service->execute($mediaLibrary);
            return $this->success();
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
