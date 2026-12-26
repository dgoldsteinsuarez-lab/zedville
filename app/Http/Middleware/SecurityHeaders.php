<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * What a browser may do with Zedville's pages (Daniel, 2026-12-26: "céntrate en hacerlo bien"). They load nothing from
 * other companies, as the privacy page promises; no other website can show them inside its own; and the camera, the
 * microphone and the place stay closed. Only a video of the Wellbeing Room comes from outside, once somebody opens it.
 *
 * Something new from outside is refused in silence: the pages have all they need in public/ (public/libs/LICENSES.txt).
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        @header_remove('X-Powered-By');

        $headers = [
            'Content-Security-Policy' => self::policy(),
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'same-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), browsing-topics=()',
        ] + ($request->isSecure() ? ['Strict-Transport-Security' => 'max-age=31536000'] : []);
        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value, false);
        }

        return $response;
    }

    public static function policy(): string
    {
        // its address with and without www is the same website
        $host = preg_replace('/^www\./', '', (string) parse_url((string) config('app.url'), PHP_URL_HOST));
        $own = "'self'" . (str_contains($host, '.') ? " $host www.$host" : '');

        return implode('; ', [
            "default-src $own",
            "script-src $own 'unsafe-inline' 'unsafe-eval'", // the pages have their scripts inside, and Alpine reads its own from the page
            "style-src $own 'unsafe-inline'",
            "img-src $own data: blob:",
            "font-src $own data:",
            "media-src $own data: blob:",
            "connect-src $own",
            "frame-src $own https://www.youtube-nocookie.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action $own",
            "frame-ancestors 'self'",
        ]);
    }
}
