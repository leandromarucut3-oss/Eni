<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Prevent clickjacking attacks (Clickjacking/UI Redressing)
        $response->header('X-Frame-Options', 'SAMEORIGIN');

        // Prevent MIME type sniffing
        $response->header('X-Content-Type-Options', 'nosniff');

        // Enable browser XSS protection
        $response->header('X-XSS-Protection', '1; mode=block');

        // Enforce HTTPS (HSTS - HTTP Strict Transport Security)
        // max-age: 1 year, includeSubDomains: applies to all subdomains
        $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

        // Referrer Policy - don't send referrer on cross-origin requests
        $response->header('Referrer-Policy', 'no-referrer-when-downgrade');

        // Permissions Policy (formerly Feature Policy)
        // Disable potentially dangerous features
        $response->header('Permissions-Policy', 'geolocation=(), microphone=(), camera=(), payment=()');

        // Content Security Policy - prevent inline scripts and limit resource loading
        $response->header('Content-Security-Policy',
            "default-src 'self'; " .
            "script-src 'self' 'unsafe-inline' cdn.jsdelivr.net cdnjs.cloudflare.com cdn.tailwindcss.com; " .
            "style-src 'self' 'unsafe-inline' cdn.jsdelivr.net cdnjs.cloudflare.com fonts.googleapis.com cdn.tailwindcss.com; " .
            "font-src 'self' fonts.gstatic.com cdnjs.cloudflare.com; " .
            "img-src 'self' data: https:; " .
            "connect-src 'self' https:; " .
            "frame-ancestors 'self'; " .
            "base-uri 'self'; " .
            "form-action 'self';"
        );        // Prevent access to origin of document from other origins
        $response->header('Cross-Origin-Opener-Policy', 'same-origin');

        // Control when a page's `embedder` can load cross-origin resources
        $response->header('Cross-Origin-Embedder-Policy', 'require-corp');

        return $response;
    }
}
