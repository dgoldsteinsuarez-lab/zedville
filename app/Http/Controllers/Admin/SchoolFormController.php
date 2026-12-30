<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\SchoolContract;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Models\User;
use App\Services\SchoolSetup;
use App\Services\SpendingAutomation;
use App\Support\AdminMap;
use App\Support\AutomationCourses;
use App\Support\ClassLabel;
use App\Support\LanguageLevel;
use App\Support\Level;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * The forms for schools (App\Models\SchoolForm), the Super Admin's: a link for each school, its answers when they
 * come, and the school created from them once checked (App\Services\SchoolSetup).
 */
class SchoolFormController extends Controller
{
    public function index()
    {
        // first those with something to do, then the newest
        $forms = SchoolForm::with('school')->latest('id')->get()
            ->sortBy(fn (SchoolForm $form) => array_search($form->state(), ['answered', 'waiting', 'ready', 'closed'], true))->values();

        return view('admin.school-forms.index', compact('forms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'language' => ['required', Rule::in(array_keys(config('zedville.languages')))],
        ]);
        $form = SchoolForm::start($data['name'], $data['language'], Auth::id());

        return redirect()->route('admin.school-forms.index')->with('success', 'The link for ' . $form->name . ' is ready: copy the message and send it to the school.')
            ->with('new_form', $form->id);
    }

    public function show(SchoolForm $form)
    {
        $state = $form->state();

        return view('admin.school-forms.show', [
            'form' => $form,
            'state' => $state,
            'draft' => $form->sent_at && !$form->school_id ? SchoolSetup::draft($form) : null,
            'levels' => \App\Models\GradeLevel::orderBy('sort_order')->pluck('name', 'sort_order'),
            'courses' => collect(range(1, Level::INTERMEDIATE - 1))->mapWithKeys(fn ($order) => [$order => AutomationCourses::names($order)]),
            'classes' => $form->school_id ? ClassLabel::inOrder(SchoolClass::with('grade.level', 'tutors')->where('sid', $form->school_id)->get()) : collect(),
            'toDo' => $form->school_id ? SchoolSetup::toDo($form) : [],
            'contract' => SchoolContract::where('school_form_id', $form->id)->latest('id')->first(),
        ]);
    }

    /** Creates the school, as checked on the page. */
    public function create(Request $request, SchoolForm $form)
    {
        abort_unless($form->state() === 'answered', 404);

        $free = function (string $attribute, $value, Closure $fail) {
            if ($value && User::anywhere()->where('email', $value)->exists()) {
                $fail($value . ' already has an account in Zedville. Leave it empty and give the class its tutor in ' . AdminMap::name('staff') . '.');
            }
        };
        $data = $request->validate([
            'school.name' => 'required|string|max:255',
            'school.code' => 'required|string|max:50|unique:school_domains,school_code',
            'school.domain' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i', 'unique:school_domains,school_domain'],
            'school.timezone' => 'required|timezone',
            'school.country_region' => 'nullable|string|max:255',
            'school.start_month' => 'required|integer|between:1,12',
            'school.end_month' => 'required|integer|between:1,12',
            'school.mood' => ['nullable', Rule::in(array_keys(SchoolDomain::MOOD))],
            'school.investments' => 'nullable|boolean',
            'classes' => 'required|array|min:1',
            'classes.*.name' => 'required|string|max:255|distinct:ignore_case',
            'classes.*.grade' => 'required|string|max:255',
            'classes.*.level' => 'required|integer|exists:grade_levels,sort_order',
            'classes.*.first' => 'required|date_format:Y-m',
            'classes.*.minutes' => ['nullable', 'integer', Rule::in([0, ...array_keys(AutomationCourses::VISITS)])],
            'classes.*.course' => ['nullable', Rule::in(array_keys(AutomationCourses::names(Level::INTERMEDIATE - 1)))],
            'classes.*.plan' => ['nullable', 'integer', Rule::in(array_keys(SpendingAutomation::PLANS))],
            'classes.*.language' => ['required', Rule::in(array_keys(config('zedville.languages')))],
            'classes.*.language_level' => ['required', Rule::in(array_keys(LanguageLevel::OPTIONS))],
            'classes.*.mode' => 'required|in:free,locked',
            'classes.*.tutor_name' => 'nullable|string|max:255',
            'classes.*.tutor_email' => ['nullable', 'email', 'max:255', $free],
        ], [
            'school.domain.unique' => 'Another school already has the domain :input.',
            'school.domain.regex' => 'Write only the domain, the part after the @: myschool.org.',
            'classes.*.level.required' => 'Choose a level for every class.',
            'classes.*.name.distinct' => 'Two classes have the same name.',
        ]);

        $data['school']['domain'] = strtolower($data['school']['domain']);
        foreach ($data['classes'] as &$class) {
            $class = ['level' => (int) $class['level'], 'minutes' => (int) ($class['minutes'] ?? 0), 'plan' => (int) ($class['plan'] ?? 1),
                'first' => max($class['first'], now()->format('Y-m'))] + $class;
        }
        unset($class);
        $mixed = collect($data['classes'])->groupBy('grade')->filter(fn ($classes) => $classes->pluck('level')->unique()->count() > 1);
        if ($mixed->isNotEmpty()) {
            return back()->withInput()->withErrors(['classes' => $mixed->map(fn ($classes, $grade) => $classes->pluck('name')->implode(' and ') . ' are both in "' . $grade
                . '" but at different levels. A grade has one level: give them two grades.')->implode(' ')]);
        }

        $passwords = SchoolSetup::create($form, $data, Auth::user());
        session(['selected_school' => $form->school_id]);

        return redirect()->route('admin.school-forms.show', $form)->with('success', $data['school']['name'] . ' is ready, and it is now the school you are managing.')
            ->with('passwords', $passwords);
    }

    /** The link stops working, or works again. */
    public function toggle(SchoolForm $form)
    {
        $form->update(['closed_at' => $form->closed_at ? null : now()]);

        return back()->with('success', 'The link for ' . $form->name . ($form->closed_at ? ' is closed.' : ' works again.'));
    }

    public function destroy(SchoolForm $form)
    {
        // without a school its contract goes too: at once, or if it is signed when the law stops asking for it
        $contracts = SchoolContract::where('school_form_id', $form->id)->whereNull('school_id');
        (clone $contracts)->whereNull('accepted_at')->delete();
        $contracts->update(['ended_at' => now()]);
        $form->delete();

        return redirect()->route('admin.school-forms.index')->with('success', 'The form of ' . $form->name . ' and its answers are deleted.');
    }
}
