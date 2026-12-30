<?php

namespace App\Http\Middleware;

use Closure;

class EnsureRole
{
    /**
     * Usage: ->middleware('role:super_admin') or ->middleware('role:super_admin,school_admin')
     * Maps to User::isOwner()/isSuperAdmin()/isSchoolAdmin()/isTutor()/isStudent(). `super_admin` lets the Owner in too;
     * `owner`, only the Owner: what is the same for every school (Daniel, 2026-12-30).
     * Runs after 'admin' (IsAdmin), which already confirmed the user is
     * authenticated and admin-tier — this narrows to specific role(s) within that.
     */
    public function handle($request, Closure $next, ...$roles)
    {
        $user = $request->user();
        $methodMap = [
            'owner' => 'isOwner',
            'super_admin' => 'isSuperAdmin',
            'school_admin' => 'isSchoolAdmin',
            'tutor' => 'isTutor',
            'student' => 'isStudent',
        ];

        foreach ($roles as $role) {
            $method = $methodMap[$role] ?? null;
            if ($method && $user && $user->$method()) {
                return $next($request);
            }
        }

        abort(403, 'You do not have permission to access this.');
    }
}
