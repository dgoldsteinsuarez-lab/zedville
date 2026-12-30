<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Admin\SuperAdminController;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Support\Reach;
use Closure;
use Illuminate\Http\Request;

/**
 * A Super Admin can't name another one's school, class, grade or person, in an address or in a form (Daniel, 2026-12-30: "he will
 * only see his schools"): to them it doesn't exist. It is asked before the page, and the page's own questions have the same limit
 * (App\Support\Reach). Before anything else, they promise once to keep the students' data secret. With the rest of the staff it does
 * nothing: each page already says what is theirs.
 */
class WithinReach
{
    /** What each name of a field, or of a piece of an address, stands for. */
    private const NAMES = [
        'school' => ['sid', 'school', 'school_id', 'scope_school_id'],
        'class' => ['cid', 'class', 'class_id', 'classId', 'class_ids', 'classes'],
        'grade' => ['grade_id', 'scope_grade_id'],
        'person' => ['student', 'studentId', 'student_id', 'user', 'user_id', 'user_ids'],
    ];

    private const MODELS = [SchoolDomain::class => 'school', SchoolClass::class => 'class', Grade::class => 'grade', User::class => 'person'];

    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->isLimited()) {
            // the Owner in their account has nothing to promise: the contract with each school is the Owner's
            if (!$request->user()->promised_at && !session()->has(SuperAdminController::OWNER) && !$request->routeIs('admin.promise', 'admin.promise.store')) {
                abort_if($request->expectsJson(), 403);

                return redirect()->route('admin.promise');
            }
            $this->school();
            foreach ([$request->route()->parameters(), $request->all()] as $named) {
                foreach ($named as $name => $value) {
                    abort_unless($this->theirs((string) $name, $value), 404);
                }
            }
        }

        return $next($request);
    }

    /** The school being managed is one of theirs; with only one, there is nothing to choose. */
    private function school(): void
    {
        $schools = Reach::schools();
        if (count($schools) === 1) {
            session(['selected_school' => $schools[0]]);
        } elseif (session('selected_school') !== null && !Reach::has(session('selected_school'))) {
            session()->forget('selected_school');
        }
    }

    private function theirs(string $name, $value): bool
    {
        if (is_object($value)) {
            return !isset(self::MODELS[$value::class]) || Reach::holds(self::MODELS[$value::class], $value->getKey());
        }
        if (is_array($value)) {
            // a list of them; a form inside another (the classes of a new school) is of nobody yet
            return collect($value)->every(fn ($one) => is_array($one) || $this->theirs($name, $one));
        }
        // "grade:12", "class-6", "school:3": the kind is in the value
        if (preg_match('/^(school|class|grade)[:-](\d+)$/', (string) $value, $said)) {
            return Reach::holds($said[1], $said[2]);
        }
        if (!ctype_digit((string) $value)) {
            return true;
        }
        foreach (self::NAMES as $kind => $names) {
            if (in_array($name, $names, true)) {
                return Reach::holds($kind, $value);
            }
        }

        return true;
    }
}
