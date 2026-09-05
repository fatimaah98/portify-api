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
     * The front matches on this text to show the renew page, so it is kept in one place.
     */
    public const EXPIRED_MESSAGE = "اشتراک این سایت به پایان رسیده است.";

    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->domainUser;
        /* no domain behind the request at all, so there is nothing to say about a subscription */
        if (!$user)
            return $this->notFound("Domain not registered.");
        /* the domain exists, so the visitor is told the site is paused and not that it never existed.
           403 is what the front lets the owner see the renew page on. */
        if (!$user->activePackage)
            return $this->forbidden(self::EXPIRED_MESSAGE);
        /* expired_at is nullable, so it is checked before reading the date */
        if (!$user->activePackage->expired_at || $user->activePackage->expired_at->isPast())
            return $this->forbidden(self::EXPIRED_MESSAGE);
        return $next($request);
    }
}
