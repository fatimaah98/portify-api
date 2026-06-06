<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class DetectUserDomainMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sourceUrl = $request->headers->get('origin') ?? $request->headers->get('referer');
        if ($sourceUrl) {
            $domain = parse_url($sourceUrl, PHP_URL_HOST);
            if (!$domain) {
                $domain = preg_replace('/^https?:\/\//i', '', $sourceUrl);
                $domain = explode('/', $domain)[0];
            }
            if ($domain) {
                Log::error($domain);
                if (in_array($domain, ['localhost', '127.0.0.1', '::1', parse_url(env("APP_URL"), PHP_URL_HOST)])) {
                    $user = User::firstWhere("phone", "09050690417");
                } else {
                    $user = User::firstWhere("domain", $domain);
                }
                if (!$user) {
                    abort(404, "Domain not registered.");
                }
                $request->merge(["domainUser" => $user]);
            }
        }
        return $next($request);
    }
}
