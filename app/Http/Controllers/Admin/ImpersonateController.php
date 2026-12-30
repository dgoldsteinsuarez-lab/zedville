<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Daniel, 2026-10-20: "I also would like to be able to switch from my
 * superadmin to all other roles without having to sign in and out...
 * being able to see the rights of School Admin, tutor or student."
 *
 * Real-user impersonation, not a generic role preview - every role check
 * in this app (User::isSuperAdmin()/isSchoolAdmin()/isTutor()/isStudent())
 * reads $this->role straight off the authenticated user row, so actually
 * logging in as a real user of that role shows its exact real rights with
 * no separate permission layer to build or keep in sync.
 *
 * Who may look as whom is in may(): the Owner as anyone; a Super Admin as the people of
 * their schools (2026-12-30; nobody as a Super Admin: the Owner enters their account,
 * Admin\SuperAdminController); since 2026-12-22 the
 * School Admin (Daniel: "tener acceso a la plataforma de Tutor y Estudiante") as the
 * tutors and students of their own school; since 2026-12-26 a tutor ("el tutor es
 * importante y él ve todo") as the students of their own classes. Read-only for all
 * (BlockWritesWhileImpersonating); a student's votes stay secret, and their mood
 * when the school doesn't show it to its tutors. stop() deliberately is NOT in that group - while
 * impersonating a Student, the active session's role genuinely is a
 * Student, so the IsAdmin middleware would 403 it before this controller
 * ever ran. stop() is registered in routes/web.php under plain auth
 * middleware instead; its authorization is "does session('impersonator_id')
 * exist," not a role check.
 */
class ImpersonateController extends Controller
{
    public function start(User $user)
    {
        $viewer = Auth::user();
        abort_unless(self::may($viewer, $user), 403);
        abort_if(session()->has('impersonator_id'), 403, 'Already viewing as someone else - return to your own account first.');
        abort_if($user->isSuperAdmin(), 403, 'Cannot view as a Super Admin.');

        $impersonatorId = Auth::id();

        DB::table('impersonation_logs')->insert([
            'impersonator_id' => $impersonatorId,
            'impersonated_id' => $user->id,
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session(['impersonator_id' => $impersonatorId]);
        Auth::login($user);

        return $user->isStudent() ? redirect('/dashboard') : redirect('/admin/dashboard');
    }

    /** Whether someone from the staff may look at Zedville as this person. */
    public static function may(User $viewer, User $user): bool
    {
        if ($viewer->isTutor()) {
            return $user->isStudent() && $viewer->canManageStudent($user->id);
        }

        if ($viewer->isSuperAdmin()) {
            return $viewer->isOwner() || $viewer->schools()->whereKey((int) $user->sid)->exists();
        }

        return $viewer->isSchoolAdmin()
            && ($user->isTutor() || $user->isStudent())
            && (string) $viewer->sid !== '' && (string) $user->sid === (string) $viewer->sid;
    }

    public function stop()
    {
        $impersonatorId = session('impersonator_id');
        abort_unless($impersonatorId, 403);

        DB::table('impersonation_logs')
            ->where('impersonator_id', $impersonatorId)
            ->where('impersonated_id', Auth::id())
            ->whereNull('ended_at')
            ->orderByDesc('id')
            ->limit(1)
            ->update(['ended_at' => now()]);

        $seen = Auth::id();
        session()->forget('impersonator_id');
        $viewer = Auth::loginUsingId($impersonatorId);

        // a tutor goes on where they were: the student's page
        return redirect($viewer && $viewer->isTutor() ? route('admin.tutor.my-students.show', $seen) : '/admin/dashboard');
    }
}
