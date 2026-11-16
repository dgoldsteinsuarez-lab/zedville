<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Where an activity's Finish button takes the student (Daniel, 2026-11-10:
 * "add the finish button once done and be back to the previous page when
 * clicked"): the Zedville page they came from - the calendar, the Education
 * Finance Department, the Money Factory... It is remembered for the page, so
 * reloading it or changing the language (which brings the page back to
 * itself) keeps it. Pages of the same place ($skip, a path such as
 * '/education/money-factory') and the login pages don't count as "where they
 * came from"; without one it is $fallback.
 */
class CameFrom
{
    private const NOT_A_PAGE = ['/login', '/logout'];

    public static function url(Request $request, string $fallback, array $skip = []): string
    {
        $key = 'came_from.' . $request->path();
        $referer = (string) $request->headers->get('referer');
        // the same site by its name: behind a proxy the page may be https while Laravel sees http
        $ours = in_array(parse_url($referer, PHP_URL_SCHEME), ['http', 'https'], true)
            && strcasecmp((string) parse_url($referer, PHP_URL_HOST), $request->getHost()) === 0;

        if ($ours) {
            $path = '/' . trim((string) parse_url($referer, PHP_URL_PATH), '/');
            $own = $path === '/' . trim($request->path(), '/');
            $skipped = collect(array_merge($skip, self::NOT_A_PAGE))
                ->contains(fn ($prefix) => $path === $prefix || str_starts_with($path, rtrim($prefix, '/') . '/'));

            if (!$own && !$skipped) {
                $request->session()->put($key, $referer);

                return $referer;
            }
        }

        return $request->session()->get($key, $fallback);
    }
}
