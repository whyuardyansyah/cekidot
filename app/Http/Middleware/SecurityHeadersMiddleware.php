<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff', true);
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN', true);
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin', true);
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()', true);
        $response->headers->set('X-XSS-Protection', '1; mode=block', true);
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin', true);
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none', true);

        if (! $response->headers->has('Content-Security-Policy')) {
            $response->headers->set(
                'Content-Security-Policy',
                "frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'self';",
                true
            );
        }

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains', true);
        }

        if (
            (Auth::check() || $request->is('login'))
            && ! $request->is('storage/*')
            && ! $response->headers->has('Content-Disposition')
        ) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private', true);
            $response->headers->set('Pragma', 'no-cache', true);
        }

        return $response;
    }
}
