<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds standard security headers to every web response:
 *  - X-Frame-Options: the site cannot be shown inside another site's frame (clickjacking)
 *  - X-Content-Type-Options: browsers must not guess file types (e.g. run an image as script)
 *  - Referrer-Policy: other sites only see our domain, never full URLs with record IDs
 *  - Permissions-Policy: camera, microphone and location are never used
 *  - Strict-Transport-Security: once on HTTPS, always use HTTPS (live site only)
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}
