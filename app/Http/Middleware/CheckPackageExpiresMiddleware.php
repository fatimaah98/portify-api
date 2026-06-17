<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPackageExpiresMiddleware
{
    use ApiResponse;

    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->domainUser;
        if (!$user)
            return $this->success(code: 404);
        if (!$user->activePackage)
            return $this->success(code: 404);
        if ($user->activePackage->expired_at->isPast())
            return $this->success(code: 404);
        return $next($request);
    }
}
