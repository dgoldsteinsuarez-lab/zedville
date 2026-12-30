<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Services\StudentRegistration;
use Illuminate\Http\Request;

/** Admin > Register students: the three ways for a class to get its accounts, and what to send (App\Services\StudentRegistration). */
class StudentRegistrationController extends Controller
{
    private const LOCALES = ['en', 'es', 'fr', 'de'];

    public function index(Request $request)
    {
        $viewer = $request->user();
        // from another page's «Message to send», the class says the school; a Super Admin with no school chosen chooses it here
        if ($viewer->isSuperAdmin()) {
            $sid = $request->filled('class') ? SchoolClass::whereKey($request->query('class'))->value('sid') : SchoolDomain::whereKey($request->query('school'))->value('id');
            if ($sid) {
                session(['selected_school' => $sid]);
            }
        }
        $school = SchoolDomain::find(session('selected_school'));
        $classes = $school ? StudentRegistration::classes($viewer) : collect();
        $class = $classes->firstWhere('id', (int) $request->query('class')) ?? ($classes->count() === 1 ? $classes->first() : null);

        $messages = [];
        foreach ($class ? self::LOCALES : [] as $locale) {
            foreach (['link', 'code'] as $way) {
                $messages[$way][$locale] = StudentRegistration::forStudents($school, $class, $way, $locale);
            }
            $messages['school'][$locale] = StudentRegistration::forSchool($school, $classes, $locale);
        }

        return view('admin.registration.index', [
            'school' => $school, 'classes' => $classes, 'class' => $class, 'messages' => $messages,
            'schools' => $school ? collect() : SchoolDomain::orderBy('school_name')->get(['id', 'school_name']),
            'counts' => \App\Models\User::where('role', 4)->whereIn('grade', $classes->pluck('id'))->selectRaw('grade, count(*) as n')->groupBy('grade')->pluck('n', 'grade'),
            'students' => $class ? $class->students()->orderBy('name')->get(['id', 'name', 'nickname', 'email', 'loginTime', 'created_at']) : collect(),
            'makes' => !$viewer->isTutor(),
        ]);
    }

    /** One big page for the classroom's board, or to print. */
    public function sheet(Request $request, int $class)
    {
        $class = $this->class($request, $class);

        return view('admin.registration.sheet', StudentRegistration::sheet($class, SchoolDomain::findOrFail($class->sid)));
    }

    /** The school makes the accounts from a list. The passwords are shown once. */
    public function store(Request $request, int $class)
    {
        $class = $this->class($request, $class);
        $request->validate(['students' => ['required', 'string', 'max:20000']], ['students.required' => 'Write at least one student.']);
        $made = StudentRegistration::make($class, SchoolDomain::findOrFail($class->sid), $request->input('students'));

        return redirect()->route('admin.registration.index', ['class' => $class->id])->with('made', $made);
    }

    private function class(Request $request, int $id): SchoolClass
    {
        $viewer = $request->user();
        $class = SchoolClass::findOrFail($id);
        abort_unless($viewer->isSuperAdmin() || ($viewer->isTutor() ? $viewer->tutoredClasses()->whereKey($id)->exists() : (string) $class->sid === (string) $viewer->sid), 403);

        return $class;
    }
}
