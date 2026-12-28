<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SiteHeaders
{
    public function handle(Request $request, Closure $next)
    {
        // Send the other domains (and plain http) to the one canonical address.
        if (app()->isProduction()) {
            $canonical = rtrim(config('app.url'), '/');
            // Only act on http when the proxy says so: guessing wrong would loop forever.
            if ($request->getHost() !== parse_url($canonical, PHP_URL_HOST) || $request->header('X-Forwarded-Proto') === 'http') {
                return redirect()->away($canonical.$request->getRequestUri(), 301);
            }
        }

        $response = $next($request);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }
}
