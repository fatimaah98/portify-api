<?php

namespace App\Http\Middleware;

use App\Enum\RoleEnum;
use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    use ApiResponse;

    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== RoleEnum::ADMIN) {
            return $this->forbidden("شما اجازه دسترسی به این بخش را ندارید.");
        }

        return $next($request);
    }
}
