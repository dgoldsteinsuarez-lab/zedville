<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, \Closure $next)
{
    // the Owner (1), a Super Admin (5), a School Admin (2) and a Tutor (3) — matches the
    // role set AuthenticatedSessionController already redirects to /admin/dashboard.
    if (auth()->check() && auth()->user()->isAdminOrTutor()) {
        // Only the Owner and a Super Admin may switch between schools (a Super Admin,
        // between theirs: WithinReach). School Admins and Tutors are pinned to their own
        // school on every request: the pages read this session value.
        if (!auth()->user()->isSuperAdmin()) {
            session(['selected_school' => auth()->user()->sid]);
        }
        // Accounts created with a temporary password must set their own first.
        if (auth()->user()->must_change_password
            && !$request->is('admin/profile', 'admin/profile/password', 'logout')) {
            return redirect('admin/profile')->with('error', 'Please change your temporary password to continue.');
        }
        return $next($request);
    }

    abort(403, 'Unauthorized');
}

}
