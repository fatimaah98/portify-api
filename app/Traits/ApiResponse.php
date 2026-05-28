<?php

namespace App\Traits;

use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

trait ApiResponse
{
    /**
     * Success response with data
     */
    protected function success(
        $data = null,
        string $message = 'Operation successful',
        int $code = 200
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ], $code);
    }

    /**
     * Created response (201)
     */
    protected function created(
        $data = null,
        string $message = 'Resource created successfully'
    ): JsonResponse
    {
        return $this->success($data, $message, 201);
    }

    /**
     * No content response (204)
     */
    protected function noContent(
        string $message = 'No content'
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'timestamp' => now()->toISOString(),
        ], 204);
    }

    /**
     * Error response
     */
    protected function error(
        string $message = 'An error occurred',
        int    $code = 400,
               $errors = null
    ): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => [
                "exception" => [$message],
            ],
            'timestamp' => now()->toISOString(),
        ];

        if ($errors) {
            $response['errors'] = (object)[
                "exception" => [$errors],
            ];
        }

        return response()->json($response, $code);
    }

    /**
     * Validation error response (422)
     */
    protected function validationError(
        $errors,
        string $message = 'Validation failed',
        int $code = 422,
    ): JsonResponse
    {
        return $this->error($message, $code, $errors);
    }

    /**
     * Not found response (404)
     */
    public function notFound(
        string $message = 'Resource not found'
    ): JsonResponse
    {
        return $this->validationError($message, $message, 404);
    }

    /**
     * Unauthorized response (401)
     */
    public function unauthorized(
        string $message = 'Unauthorized'
    ): JsonResponse
    {
        return $this->validationError($message, $message, 401);
    }

    /**
     * Forbidden response (403)
     */
    public function forbidden(
        string $message = 'Forbidden'
    ): JsonResponse
    {
        return $this->validationError($message, $message, 403);
    }

    /**
     * Server error response (500)
     */
    protected function serverError(
        string $message = 'Internal server error'
    ): JsonResponse
    {
        return $this->error($message, 500);
    }

    /**
     * Response with pagination
     */
    protected function successWithPagination(
        LengthAwarePaginator $paginator,
        string               $message = 'Data retrieved successfully',
        array                $statistics = [],
        string               $extraDataKey = "statistics"
    ): JsonResponse
    {
        $currentPage = $paginator->currentPage();
        $totalPages = $paginator->lastPage();
        $links = [];
        $links[] = [
            'url' => $paginator->previousPageUrl(),
            'label' => 'pagination.previous',
            'active' => false
        ];
        $links = array_merge($links, $this->generateSmartPaginationLinks($paginator, $currentPage, $totalPages));
        $links[] = [
            'url' => $paginator->nextPageUrl(),
            'label' => 'pagination.next',
            'active' => false
        ];
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginator->items(),
            "pagination" => [
                "total" => $paginator->total(),
                "count" => $paginator->count(),
                "per_page" => $paginator->perPage(),
                "current_page" => $paginator->currentPage(),
                "total_pages" => $paginator->lastPage(),
                "from" => $paginator->firstItem(),
                "to" => $paginator->lastItem(),
                "next_page_url" => $paginator->nextPageUrl(),
                "prev_page_url" => $paginator->previousPageUrl(),
                "path" => $paginator->path(),
                "links" => $links,
                "has_more_page" => $paginator->hasMorePages(),
                "on_last_page" => $paginator->onLastPage(),
            ],
            $extraDataKey => $statistics,
            'timestamp' => now()->toISOString(),
        ], 200);
    }

    /**
     * Response with collection
     */
    protected function successWithCollection(
        Collection $collection,
        string     $message = 'Data retrieved successfully'
    ): JsonResponse
    {
        return $this->success([
            'items' => $collection,
            'count' => $collection->count(),
        ], $message);
    }

    /**
     * Response with token (for authentication)
     */
    protected function successWithToken(
        string $token,
               $user = null,
        string $message = 'Authentication successful'
    ): JsonResponse
    {
        $data = [
            'token' => $token,
            'token_type' => 'Bearer',
        ];

        if ($user) {
            $data['user'] = $user;
        }

        return $this->success($data, $message);
    }

    /**
     * Custom response with meta data
     */
    protected function successWithMeta(
        $data,
        array $meta,
        string $message = 'Operation successful'
    ): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $meta,
            'timestamp' => now()->toISOString(),
        ], 200);
    }

    private function generateSmartPaginationLinks($data, $currentPage, $totalPages): array
    {
        $links = [];
        if ($totalPages <= 7) {
            for ($i = 1; $i <= $totalPages; $i++) {
                $links[] = [
                    'url' => $data->url($i),
                    'label' => (string)$i,
                    'active' => $i == $currentPage
                ];
            }
            return $links;
        }
        $startRange = max(1, $currentPage - 2);
        $endRange = min($totalPages, $currentPage + 2);
        $firstTwo = [1, 2];
        $lastTwo = [$totalPages - 1, $totalPages];
        $allPages = array_unique(array_merge($firstTwo, range($startRange, $endRange), $lastTwo));
        sort($allPages);
        $prevPage = 0;
        foreach ($allPages as $page) {
            if ($page > $prevPage + 1) {
                $links[] = [
                    'url' => null,
                    'label' => '...',
                    'active' => false
                ];
            }
            $links[] = [
                'url' => $data->url($page),
                'label' => (string)$page,
                'active' => $page == $currentPage
            ];
            $prevPage = $page;
        }
        return $links;
    }

    protected function handleSuccessPayment(Invoice $invoice): RedirectResponse
    {
        return redirect()->away(config('app.frontend.panel') .
            "/payment/status?status=1&invoice_code={$invoice->code}&price={$invoice->final_price}");
    }
}
