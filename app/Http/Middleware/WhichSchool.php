<?php

namespace App\Http\Middleware;

use App\Models\SchoolDomain;
use App\Support\AdminMap;
use Closure;
use Illuminate\Http\Request;

/**
 * With many schools, the pages with classes and students ask first which school (Daniel, 2026-12-30: "later, I might have 100"): all of
 * them in one list were thousands of lines that took up to a minute, where nobody finds a class. Up to five schools are still seen
 * together. What is given to a class can also be given in every school at once: whoever says so isn't asked again until they choose a
 * school. Which page asks is in App\Support\AdminMap::needsSchool(). The school's own people have only one.
 */
class WhichSchool
{
    /** Up to this many, the pages show them together. */
    public const TOGETHER = 5;

    /** Session key: they said «in every school at once». */
    public const EVERY = 'every_school';

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        // a page that names the school in its address (?school=3) already knows it
        if (!$request->isMethod('GET') || $request->expectsJson() || !$user?->isSuperAdmin() || session('selected_school') || $request->filled('school')) {
            return $next($request);
        }
        $page = AdminMap::here($user);
        $needs = $page?->own ? AdminMap::needsSchool($page->key) : null;
        if (!$needs || ($needs !== 'always' && SchoolDomain::count() <= self::TOGETHER)) {
            return $next($request);
        }
        if ($needs === 'give') {
            if ($request->query('schools') === 'every') {
                session([self::EVERY => true]);
            }
            if (session(self::EVERY)) {
                return $next($request);
            }
        }

        return response()->view('admin.which-school', [
            'page' => $page, 'every' => $needs === 'give',
            'schools' => SchoolDomain::inOrder(SchoolDomain::with('superAdmin:id,name')->get(['id', 'school_name', 'super_admin_id'])),
        ]);
    }
}
