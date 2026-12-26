<?php

namespace App\Http\Middleware;

use App\Services\CitizenActivationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * CitizenActivationService::getNextRoute() was only ever checked once, at
 * login (AuthenticatedSessionController::store) - nothing stopped a student
 * from then clicking any sidebar link (City Mailbox, City, EFD, PISA,
 * Calendar, ...) or typing a URL to skip straight past the onboarding
 * wizard (Bank Account / Salary Authorization / Auto Debit / Consumer
 * Profile) before finishing it. Re-checked here on every request instead.
 */
class EnsureCitizenActivation
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user || (int) $user->role !== 4) {
            return $next($request);
        }

        // The wizard itself, logging out and what Zedville does with the student's data must stay reachable.
        if ($request->routeIs('CitizenActivation.*', 'logout', 'legal.*', 'privacy-policy', 'terms-conditions', 'profile.data')) {
            return $next($request);
        }

        // Only gate full page loads (what sidebar navigation actually does).
        // Widgets baked into the shared layout - the mood meter, cart,
        // notifications - also render on the wizard pages themselves and
        // fire their own AJAX POSTs there; redirecting those breaks them,
        // since the frontend expects JSON back, not a redirect to an HTML
        // page (see bugs.md, 2026-10-19 - "Server error, please try again"
        // on the mood meter while mid-onboarding).
        if (!$request->isMethod('GET')) {
            return $next($request);
        }

        // Background data calls aren't page loads either: the Consumer
        // Profile survey (wizard step 5) loads its grocery list from
        // /api/groceries/{diet}. Redirecting that sent the wizard page back
        // as the "list" - the grocery step stayed empty and a student could
        // never finish the survey (Daniel, 2026-10-23).
        if ($request->is('api/*') || $request->expectsJson()) {
            return $next($request);
        }

        $nextRoute = app(CitizenActivationService::class)->getNextRoute($user);

        if ($nextRoute) {
            return redirect($nextRoute);
        }

        return $next($request);
    }
}
