<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\GradeLevel;
use App\Models\User;
use App\Models\SchoolDomain;
use App\Models\SchoolMonthSetting;
use App\Models\LoginQuestion;
use App\Models\LoginOption;
use App\Models\Month;
use App\Services\AdminHome;
use App\Support\ClassLabel;
use App\Support\Reach;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        // a link that opens a school: the search box, the names under each Super Admin
        if ($request->filled('school') && $user->isSuperAdmin()) {
            session(['selected_school' => (string) SchoolDomain::findOrFail((int) $request->query('school'))->id]);

            return redirect()->route('admin.dashboard');
        }

        // What the school still needs, what waits for this person and the school's grades with their classes (App\Services\AdminHome;
        // Daniel, 2026-12-30). $selectedSchool is always set for everybody but the Owner and the Super Admins (IsAdmin): theirs is
        // null until they choose one. Then a Super Admin sees their schools, and the Owner the Super Admins and nothing else ("my
        // Dashboard only shows the superadmin name and schools"), with the schools they look after themself.
        $grades = $steps = $allSchools = collect();
        $selectedSchool = SchoolDomain::find(session('selected_school'));
        if (!$selectedSchool && $user->isOwner()) {
            return view('admin.owner', ['admins' => AdminHome::superAdmins(), 'schools' => AdminHome::schools($user)]);
        }

        if ($selectedSchool) {
            // of a tutor, only their own classes (Daniel, 2026-12-22: "salen todas las clases y Jordan solo está en grade 8")
            $classes = AdminHome::classes((int) $selectedSchool->id, $user);
            $grades = Grade::with('level')->where('sid', $selectedSchool->id)
                ->when($user->isTutor(), fn ($q) => $q->whereIn('id', $classes->pluck('grade_id')))->get()
                ->each(fn ($grade) => $grade->setRelation('classes', $classes->where('grade_id', $grade->id)->values()))
                ->sortBy(fn ($grade) => sprintf('%03d %s', $grade->level->sort_order ?? 999, $grade->name), SORT_NATURAL)->values();
            $steps = $user->isTutor() ? $steps : AdminHome::steps($selectedSchool, $classes, $user);
        } elseif ($user->isSuperAdmin()) {
            $allSchools = AdminHome::schools($user);
        }
        $waiting = AdminHome::waiting($user);
        $tasks = AdminHome::tasks($user);

        // Whom a School Admin can see Zedville as (ImpersonateController, read-only)
        $viewTutors = $viewClasses = collect();
        if ($user->isSchoolAdmin()) {
            $viewTutors = User::where('role', 3)->where('sid', $user->sid)->orderBy('name')->get(['id', 'name']);
            $viewClasses = ClassLabel::inOrder(SchoolClass::with('grade:id,name')->where('sid', $user->sid)->get(['id', 'name', 'grade_id']))
                ->each(fn ($c) => $c->setRelation('students', User::where('role', 4)->where('grade', $c->id)->orderBy('name')->get(['id', 'name'])))
                ->filter(fn ($c) => $c->students->isNotEmpty())->values();
        }

        return view('admin.dashboard', compact('selectedSchool', 'grades', 'viewTutors', 'viewClasses', 'steps', 'allSchools', 'waiting', 'tasks'));
    }
    public function setSchool(Request $request)
{
    $request->validate([
        'school_id' => 'nullable|exists:school_domains,id',
    ]);

    // Only the Owner and a Super Admin may switch school (IsAdmin pins everyone else; a Super Admin, between theirs: WithinReach).
    if (!Auth::user()->isSuperAdmin()) {
        abort(403);
    }

    session(['selected_school' => $request->school_id]);
    session()->forget(\App\Http\Middleware\WhichSchool::EVERY);

    // the page that asked for the school (App\Http\Middleware\WhichSchool), only one of the Admin's; or the Dashboard
    $then = (string) $request->input('then');

    return redirect(preg_match('#^admin/[\w/-]+(\?[\w=&%.-]*)?\z#', $then) ? $then : 'admin/dashboard');
}


    public function updatePassword(Request $request)
    {
        // "only I can change the password of the superadmin" (Daniel, 2026-12-30: SuperAdminController::password)
        abort_if($request->user()->isLimited(), 403, 'Only the Owner of Zedville can change the password of a Super Admin.');

        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|different:current_password',
            'confirm_password' => 'required|same:password',
        ]);

        $user = Auth::user();
        $user->forceFill([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'must_change_password' => false,
        ])->save();

        return redirect('admin/profile')->with('success', 'Password changed.');
    }

    public function profile()
    {
        return view('admin.profile');
    }
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect('admin/profile')->with('success', 'Profile updated successfully!');
    }
    //For Role
    public function role(Request $request)
    {
        //$query = Role::orderByDesc('id');
        $query = Role::orderBy('id', 'asc');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
    // ✅ Apply SID filter (only if selected)
        /*if (session()->has('selected_school')) {
            $query->where('sid', session('selected_school'));
        }*/
        $roles = $query->get();

        return view('admin.role.index', compact('roles'));
    }
    public function addRole(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:roles,name',
    ]);

    $role = new Role();
    $role->sid  = session('selected_school'); // ✅ sid or NULL
    $role->name = $request->name;
    $role->save();

    return redirect()->back()->with('success', 'Role added successfully!');
}
public function deleteRole(Request $request, $id)
{
    if ($request->confirm_code != $request->delete_code) {
        return back()->with('error', 'Confirmation code does not match.');
    }

    $role = Role::findOrFail($id);
    $role->delete();

    return redirect()->back()->with('success', 'Role deleted successfully!');
}
public function roleDetails($id)
{
    //$query = Role::orderByDesc('id');
    $role = Role::findOrFail($id);

    return view('admin.role.details', compact('role'));
}
public function updateRole(Request $request, $id)
{
    // Validate incoming request
    $request->validate([
        'name' => 'required|string|max:255',  // Ensure 'name' is required and valid
    ]);

    // Get role by ID or fail with 404
    $role = Role::findOrFail($id);

    // Update the role's name
    $role->name = $request->name;

    // Save changes to database
    $role->save();

    // Redirect back with success message
    return redirect()->back()->with('success', 'Role updated successfully!');
}
//For Grade / Class
/**
 * Classes / grade levels visible to the current admin: everything for a
 * Super Admin who has not picked a school, otherwise one school only
 * (IsAdmin pins School Admins to their own school).
 */
private function schoolScoped($query)
{
    if (session()->has('selected_school')) {
        $query->where('sid', session('selected_school'));
    }
    return $query;
}

/**
 * Classes screen (formerly called "Grade" before the real Grade/Class
 * split — this now manages SchoolClass rows: class code, Tutor(s), and
 * which Grade the class belongs to).
 */
public function grade(Request $request)
{
    $query = $this->schoolScoped(SchoolClass::with(['grade.level', 'tutors:users.id,users.name,users.nickname']))
        ->withCount(['students']);

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $grade = ClassLabel::inOrder($query->get());
    $grades = ClassLabel::inOrder($this->schoolScoped(Grade::query())->get());

    return view('admin.grade.index', compact('grade', 'grades'));
}

/** The Grade must belong to the same school as the class. */
private function validGradeId($gradeId, $sid)
{
    if (empty($gradeId)) {
        return null;
    }
    $grade = Grade::where('id', $gradeId)->where('sid', (string) $sid)->first();
    abort_unless($grade, 422, 'Grade does not belong to this school.');
    return $grade->id;
}

public function addGrade(Request $request)
{
    $sid = session('selected_school');
    if ($sid === null) {
        return redirect()->route('admin.dashboard')->with('error', 'Choose a school first, at the top of the page.');
    }

    $request->validate([
        'name' => ['required', 'string', 'max:255',
            \Illuminate\Validation\Rule::unique('classes', 'name')->where('sid', (string) $sid)],
        'grade_id' => 'nullable|integer',
        'first_month' => 'nullable|date_format:Y-m',
        'language_mode' => 'nullable|in:free,locked',
        'default_language' => ['nullable', \Illuminate\Validation\Rule::in(array_keys(config('zedville.languages')))],
        'language_level' => 'nullable|in:standard,beginner,hybrid',
    ]);

    $class = new SchoolClass();
    $class->sid = $sid;
    $class->classCode = SchoolClass::newCode();
    $class->name = $request->name;
    $class->grade_id = $this->validGradeId($request->grade_id, $sid);
    // A form without the language section (the Classes screen) gives the
    // new Class its Grade's language (Daniel, 2026-10-22).
    if ($request->filled('default_language')) {
        $class->language_mode = $request->input('language_mode', 'free');
        $class->default_language = $request->input('default_language');
        $class->language_level = \App\Support\LanguageLevel::for($class->default_language, $request->input('language_level'));
    } elseif ($grade = Grade::find($class->grade_id)) {
        $class->fill($grade->languageSettings());
    }
    $class->beginIn($request->filled('first_month') ? \Carbon\Carbon::parse($request->first_month . '-01') : null)->save();

    return redirect()->back()->with('success', 'Class added successfully!');
}

public function updateGrade(Request $request, $id)
{
    $class = $this->schoolScoped(SchoolClass::query())->findOrFail($id);

    $request->validate([
        'name' => ['required', 'string', 'max:255',
            \Illuminate\Validation\Rule::unique('classes', 'name')->where('sid', (string) $class->sid)->ignore($class->id)],
        'classCode' => 'nullable|numeric|digits:6|unique:classes,classCode,' . $class->id,
        'grade_id' => 'nullable|integer',
        'first_month' => 'nullable|date_format:Y-m',
        'language_mode' => 'nullable|in:free,locked',
        'default_language' => ['nullable', \Illuminate\Validation\Rule::in(array_keys(config('zedville.languages')))],
        'language_level' => 'nullable|in:standard,beginner,hybrid',
    ]);

    $class->name = $request->name;
    $class->grade_id = $this->validGradeId($request->grade_id, $class->sid);
    // Daniel, 2026-10-21: "the school admin, tutor, can decide if the
    // student can switch languages... the tutor might decide to only have
    // this in that specific language for beginners, to force the students
    // to understand it." Omitted = unchecked "Locked" checkbox, same
    // unchecked-means-off convention used everywhere else this week. Only
    // when the form has the language section at all: the Classes screen's
    // Edit sends no language fields and must not reset them to English.
    if ($request->filled('default_language')) {
        $class->language_mode = $request->input('language_mode', 'free');
        $class->default_language = $request->input('default_language');
        $class->language_level = \App\Support\LanguageLevel::for($class->default_language, $request->input('language_level'));
    }

    // the General Information of its Grade changes the class too, without this field
    if ($request->has('first_month')) {
        $class->unsetRelation('grade')->beginIn($request->filled('first_month') ? \Carbon\Carbon::parse($request->first_month . '-01') : null);
    }

    if ($request->filled('classCode')) {
        $class->classCode = $request->classCode;
    } elseif (empty($class->classCode)) {
        $class->classCode = SchoolClass::newCode();
    }

    $class->save();

    return redirect()->back()->with('success', 'Class updated successfully!');
}

public function deleteGrade($id)
{
    $class = $this->schoolScoped(SchoolClass::query())->findOrFail($id);

    // Never orphan students: they are linked to their class through users.grade.
    if (User::where('role', 4)->where('grade', $class->id)->exists()) {
        return redirect()->back()->with('error', 'This class still has students. Move them to another class first.');
    }

    $class->tutors()->detach();
    $class->delete();

    return redirect()->back()->with('success', 'Class deleted successfully!');
}

// ---- Levels (Rookie, Intermediate, Advance, Advance Economist) - a
// fixed set shared by every school (Daniel, 2026-10-19), not something
// each school types in independently. The Owner only - a school/Grade
// admin ASSIGNS one of these to their Grade (GradeController), they don't
// create new ones.
public function addGradeLevel(Request $request)
{
    abort_unless(auth()->user()->isOwner(), 403);

    $request->validate([
        'name' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::unique('grade_levels', 'name')],
    ]);

    GradeLevel::create([
        'sid' => null,
        'name' => $request->name,
        'sort_order' => (int) GradeLevel::max('sort_order') + 1,
    ]);

    return redirect()->back()->with('success', 'Level added.');
}

public function updateGradeLevel(Request $request, $id)
{
    abort_unless(auth()->user()->isOwner(), 403);

    $level = GradeLevel::findOrFail($id);

    $request->validate([
        'name' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::unique('grade_levels', 'name')->ignore($level->id)],
    ]);

    $level->update(['name' => $request->name]);

    return redirect()->back()->with('success', 'Level renamed.');
}

public function deleteGradeLevel($id)
{
    abort_unless(auth()->user()->isOwner(), 403);

    $level = GradeLevel::findOrFail($id);

    // Grades just become "unassigned"; nothing else is lost.
    Grade::where('grade_level_id', $level->id)->update(['grade_level_id' => null]);
    $level->delete();

    return redirect()->back()->with('success', 'Level removed. Grades using it are now unassigned.');
}
// School Domain
public function schoolDomain(Request $request)
{
    $query = SchoolDomain::with('superAdmin:id,name')->orderBy('id', 'asc');

    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('school_name', 'like', '%' . $search . '%')
              ->orWhere('school_code', 'like', '%' . $search . '%')
              ->orWhere('school_domain', 'like', '%' . $search . '%');
        });
    }

    $SchoolDomain = $query->get();
    $years = SchoolMonthSetting::whereIn('school_id', $SchoolDomain->pluck('id'))->get()->keyBy('school_id');

    return view('admin.domain.index', compact('SchoolDomain', 'years'));
}
    public function addschoolDomain(Request $request)
{
    $request->validate([
        'school_name' => 'required|string|max:255',
        'school_code' => 'required|string|max:50|unique:school_domains,school_code',
        'school_phone' => 'nullable|string|max:20',
        'country_region' => 'nullable|string|max:255',
        'timezone' => 'required|timezone',
        'school_domain' => 'required|string|max:255',
        // without them nobody knew when its year ends (Daniel, 2026-12-26: «no entiendo que German School no tiene curso escolar puesto»)
        'start_month' => 'required|integer|between:1,12',
        'end_month' => 'required|integer|between:1,12',
        'mood' => 'nullable|in:' . implode(',', array_keys(SchoolDomain::MOOD)),
        'investments' => 'nullable|boolean',
    ], [], ['start_month' => 'first month of the school year', 'end_month' => 'last month of the school year']);

    // Extract domain name only
    $inputDomain = trim($request->school_domain);

    // Add protocol if missing, for parse_url to work
    if (!preg_match('/^https?:\/\//', $inputDomain)) {
        $inputDomain = 'http://' . $inputDomain;
    }

    $parsedUrl = parse_url($inputDomain, PHP_URL_HOST);

    // Remove 'www.' prefix if present
    $domainOnly = preg_replace('/^www\./', '', $parsedUrl);

    // Validate uniqueness of cleaned domain
    $existing = SchoolDomain::anywhere()->where('school_domain', $domainOnly)->exists();
    if ($existing) {
        return redirect()->back()->withErrors(['school_domain' => 'This domain already exists.'])->withInput();
    }

    $school = SchoolDomain::create([
        'school_name' => $request->school_name,
        'school_code' => $request->school_code,
        'school_phone' => $request->school_phone,
        'country_region' => $request->country_region,
        'timezone' => $request->timezone,
        'school_domain' => $domainOnly,
        'mood' => $request->input('mood', 'class'),
        'investments' => $request->boolean('investments', true),
    ]);
    SchoolMonthSetting::updateOrCreate(['school_id' => $school->id], $request->only('start_month', 'end_month'));

    return redirect()->back()->with('success', 'School domain added successfully!');
}
public function deleteschoolDomain(Request $request, $id)
{
    if ($request->confirm_code != $request->delete_code) {
        return back()->with('error', 'Confirmation code does not match.');
    }
    // with its people, its classes and its calendar: until 2026-12-26 only the school's own line went
    $school = SchoolDomain::findOrFail($id);
    app(\App\Services\PersonalData::class)->deleteSchool($school, $request->user());
    if ((string) session('selected_school') === (string) $id) {
        session()->forget('selected_school');
    }

    return redirect()->back()->with('success', $school->school_name . ' has been deleted, with its people, its classes and its calendar.');
}
public function updateschoolDomain(Request $request, $id)
{
    $request->validate([
        'school_name' => 'required|string|max:255',
        'school_code' => 'required|string|max:50|unique:school_domains,school_code,' . $id,
        'school_phone' => 'nullable|string|max:20',
        'country_region' => 'nullable|string|max:255',
        'timezone' => 'required|timezone',
        'school_domain' => 'required|string|max:255',
        'start_month' => 'nullable|integer|between:1,12|required_with:end_month',
        'end_month' => 'nullable|integer|between:1,12|required_with:start_month',
        'mood' => 'nullable|in:' . implode(',', array_keys(SchoolDomain::MOOD)),
        'investments' => 'nullable|boolean',
    ], [], ['start_month' => 'first month of the school year', 'end_month' => 'last month of the school year']);

    // Extract domain name only
    $inputDomain = trim($request->school_domain);

    // Add protocol if missing
    if (!preg_match('/^https?:\/\//', $inputDomain)) {
        $inputDomain = 'http://' . $inputDomain;
    }

    $parsedUrl = parse_url($inputDomain, PHP_URL_HOST);

    // Remove 'www.' prefix
    $domainOnly = preg_replace('/^www\./', '', $parsedUrl);

    // Validate uniqueness of cleaned domain excluding current record
    $existing = SchoolDomain::anywhere()->where('school_domain', $domainOnly)
        ->where('id', '!=', $id)
        ->exists();

    if ($existing) {
        return redirect()->back()->withErrors(['school_domain' => 'This domain already exists.'])->withInput();
    }

    // Find and update
    $school = \App\Models\SchoolDomain::findOrFail($id);
    $school->update([
        'school_name' => $request->school_name,
        'school_code' => $request->school_code,
        'school_phone' => $request->school_phone,
        'country_region' => $request->country_region,
        'timezone' => $request->timezone,
        'school_domain' => $domainOnly,
        'mood' => $request->input('mood') ?? $school->mood,
        'investments' => $request->has('investments') ? $request->boolean('investments') : $school->investments,
    ]);
    if ($request->filled('start_month')) {
        SchoolMonthSetting::updateOrCreate(['school_id' => $school->id], $request->only('start_month', 'end_month'));
        $plans = trim(implode(' ', \App\Services\SpendingAutomation::followSchool($school->id, Auth::id())));
    }

    return redirect()->back()->with('success', trim('School domain updated successfully! ' . ($plans ?? '')));
}
/** The Admin calendar: the students' month, week and day, with every class (Daniel, 2026-11-10). */
public function calendar()
{
    return view('admin.calendar.calendar', [
        'calendar' => [
            'locale' => substr(app()->getLocale(), 0, 2),
            'today' => \Carbon\Carbon::now('Europe/Berlin')->toDateString(),
            'activities' => \App\Support\AdminCalendar::activities(),
            'classes' => \App\Support\AdminCalendar::classes(),
            // the school being managed's; with every school at once, none
            'holidays' => session('selected_school') ? \App\Support\StudentCalendar::breaks(null, session('selected_school')) : [],
        ],
    ]);
}

/** The calendar's activities again, after one is added, changed or deleted. */
public function calendarActivities()
{
    return response()->json(\App\Support\AdminCalendar::activities());
}
/*public function class_list()
{
    $classes = Grade::select('id', 'name')->orderBy('name')->get();

    return response()->json([
        'status' => true,
        'data' => $classes
    ]);
}*/
public function class_list()
{
    $query = SchoolClass::select('id', 'name');

    if (session()->has('selected_school')) {
        $query->where('sid', session('selected_school'));
    }

    $classes = $query->orderBy('name')->get();

    return response()->json([
        'status' => true,
        'data' => $classes
    ]);
}
public function city_bank_account(Request $request)
{
    $query = Reach::keep(DB::table('bank_accounts as ba'), 'ba.student_id', 'person')
        ->select(
            'ba.*',
            DB::raw('(
                SELECT t.balance
                FROM transactions1 t
                WHERE t.bank_account_id = ba.id
                ORDER BY t.id DESC
                LIMIT 1
            ) as current_balance')
        )
        ->orderBy('ba.student_name')->orderBy('ba.id');

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('ba.student_name', 'like', '%' . $request->search . '%')
              ->orWhere('ba.student_email', 'like', '%' . $request->search . '%')
              ->orWhere('ba.primary_savings_account_number', 'like', '%' . $request->search . '%');
        });
    }
    // ✅ Apply SID filter (only if selected)
    if (session()->has('selected_school')) {
        $query->where('sid', session('selected_school'));
    }
    //$accounts = $query->get();
    $accounts = $query->paginate(20)->withQueryString();
    // who they are now: the account keeps only the name and the e-mail of the day it was opened
    $students = User::with('gradeRelation.grade', 'schoolRelation')->where('role', 4)->whereIn('id', $accounts->pluck('student_id'))->get()->keyBy('id');

    return view('admin.city-bank.accounts', compact('accounts', 'students'));
}
//Question List
public function login_question(Request $request)
{
    $months = Month::all();
    $levels = GradeLevel::orderBy('sort_order')->get();
    //$questions = LoginQuestion::with('month')->latest()->get();
    //$questions = LoginQuestion::with(['month','options'])->latest()->get();
    $query = LoginQuestion::with(['month','options','school','level']);

    // ✅ SEARCH FILTER
    if ($request->search) {

    $search = $request->search;

    $query->where(function($q) use ($search) {

        // search in question
        $q->where('question', 'like', "%$search%")

          // search in month name
          ->orWhereHas('month', function($m) use ($search) {
              $m->where('name', 'like', "%$search%");
          })

          // ✅ search in school name
          ->orWhereHas('school', function($s) use ($search) {
              $s->where('school_name', 'like', "%$search%");
          });

    });
}

    // Filter by Level / Month so a month's set can be reviewed and edited
    // together (each Level has 10 questions a month).
    // ?level, or the level being worked on (the Admin menu by level, 2026-11-02)
    if ($level = $request->filled('level') ? (int) $request->level : \App\Support\AdminLevel::id()) {
        $query->where('grade_level_id', $level);
    }
    // one month at a time, as its students get them (2026-12-30: all of them are more than a hundred): the first one until
    // another is chosen; «All months» (?month=all) and a search without a month look in every one
    $month = $request->filled('month') || $request->filled('search') ? $request->month : optional($months->first())->id;
    if ($month && $month !== 'all') {
        $query->where('month_id', $month);
    }

    $questions = $query->orderBy('grade_level_id')->orderBy('month_id')->orderBy('id')->get();
    $schools = SchoolDomain::orderBy('id')->get();
    return view('admin.loginQuestion.index', compact('months','questions', 'schools', 'levels') + ['chosenMonth' => $month ?: 'all']);
}
// Question STORE

public function loginQuestionStore(Request $request)
{
    if ($request->id) {

        // ✅ UPDATE QUESTION
        $question = LoginQuestion::find($request->id);

        $question->update([
            'sid' => $request->school,
            'grade_level_id' => $request->grade_level_id,
            'month_name' => $request->month_name,
            'month_id' => $request->month_id,
            'question' => $request->question,
            'type' => $request->type
        ]);

    } else {

        // ✅ CREATE QUESTION
        $question = LoginQuestion::create([
            'sid' => $request->school,
            'grade_level_id' => $request->grade_level_id,
            'month_name' => $request->month_name,
            'month_id' => $request->month_id,
            'question' => $request->question,
            'type' => $request->type
        ]);
    }

    $existingIds = [];

    foreach ($request->options as $key => $option) {

        if (!empty($option)) {

            $optionId = $request->option_ids[$key] ?? null;

            if ($optionId) {

                // ✅ UPDATE OPTION
                $opt = LoginOption::find($optionId);

                if ($opt) {
                    $opt->update([
                        'option_text' => $option,
                        'is_correct' => ($request->correct == $key) ? 1 : 0
                    ]);

                    $existingIds[] = $opt->id;
                }

            } else {

                // ✅ ADD NEW OPTION
                $newOpt = LoginOption::create([
                    'question_id' => $question->id,
                    'option_text' => $option,
                    'is_correct' => ($request->correct == $key) ? 1 : 0
                ]);

                $existingIds[] = $newOpt->id;
            }
        }
    }

    // ✅ DELETE REMOVED OPTIONS
   /* LoginOption::where('question_id', $question->id)
        ->whereNotIn('id', $existingIds)
        ->delete();*/

    $message = $request->id ? 'Updated successfully!' : 'Added successfully!';

    return redirect()->back()->with('success', $message);
}
//Question Delete
public function loginQuestionDestroy(Request $request, $id)
{
    if ($request->confirm_code != $request->delete_code) {
        return back()->with('error', 'Confirmation code does not match.');
    }
    // delete options first
    LoginOption::where('question_id', $id)->delete();
    // delete question
    LoginQuestion::findOrFail($id)->delete();

    return redirect()->back()->with('success', 'Login Question Deleted successfully!');
}
/**
 * Tutor / Admin: Toggle between Management Panel and Citizen View without logging out
 */
public function toggleViewMode(Request $request)
{
    $user = Auth::user();
    if ($user->isAdminOrTutor()) {
        $current = session('view_mode', 'admin');
        $newMode = ($current === 'citizen') ? 'admin' : 'citizen';
        session(['view_mode' => $newMode]);

        return $newMode === 'citizen'
            ? redirect('/dashboard')->with('success', 'Switched to Citizen View.')
            : redirect('/admin/dashboard')->with('success', 'Switched to Management Panel.');
    }

    return redirect('/dashboard');
}
}

