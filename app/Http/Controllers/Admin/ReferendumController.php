<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referendum;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Services\CityReferendums;
use App\Services\ReferendumActivity;
use App\Support\ClassLabel;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Admin > City Hall > Civic Chamber Referendums (Daniel, 2026-12-24: "Zedville los pone, lo que haga el tutor
 * es su decisión"): the ones Zedville opens by itself in a class (App\Services\CityReferendums) - to read, open
 * another day, take out or put back -, and all that have been held, with the tutors' own.
 *
 * Super Admin: every class. Tutor: the ones that reach their students, changing only their classes' and the
 * ones they made. School Admin: looks at the school's. How many have voted is shown while it is open and the
 * result once it has closed; who voted what, never.
 */
class ReferendumController extends Controller
{
    public function index(Request $request)
    {
        $classes = $this->classes();
        $class = $classes->firstWhere('id', (int) $request->class) ?? $classes->first();
        if ($class) {
            CityReferendums::openDue($class);
        }

        $referendums = $this->visible()->where('status', '!=', 'skipped')
            ->orderByRaw("case when status = 'open' and (end_date is null or end_date >= ?) then 0 else 1 end", [today()->toDateString()])
            ->orderByDesc('start_date')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.civic-chamber.referendum.index', [
            'classes' => $classes,
            'class' => $class,
            'plan' => $class ? CityReferendums::plan($class) : collect(),
            'referendums' => $referendums,
            'names' => $this->names($referendums->getCollection()),
            'asActivity' => $referendums->getCollection()->mapWithKeys(fn ($referendum) => [$referendum->id => $this->asActivity($referendum)]),
            'fine' => (float) \App\Models\ActivityFineSetting::current()->amount,
            'canAct' => $this->acts(),
            'changes' => $referendums->getCollection()->filter(fn ($referendum) => $this->changes($referendum))->pluck('id'),
        ]);
    }

    /** "Optional activity", "Required activity" or "Only a vote"; '' for a Grade's or a school's, which each class has its way. */
    private function asActivity(Referendum $referendum): string
    {
        if (!$referendum->activity_as && !$referendum->class_id) {
            return '';
        }
        $as = ReferendumActivity::as(SchoolClass::find($referendum->class_id), $referendum);

        return ReferendumActivity::OPTIONS[$as] . ($as === 'none' ? '' : ' activity');
    }

    /** One of Zedville's six in a class: opened today, taken out or put back. */
    public function zedville(SchoolClass $class, string $key, string $do)
    {
        abort_unless($this->classes()->contains('id', $class->id) && CityReferendums::belongs($class, $key), 404);
        $message = match ($do) {
            'open' => 'It is open until ' . CityReferendums::openNow($class, $key, Auth::id())->end_date->format('j F Y') . '.',
            'out' => $this->takenOut($class, $key),
            'back' => CityReferendums::putBack($class, $key) ? 'It is back, and open now.' : 'It is back in its month.',
        };

        return redirect()->route('admin.referendum.index', ['class' => $class->id])->with('success', $message);
    }

    /** How the class has its referendums: an Optional or a Required activity, or only a vote. */
    public function activity(Request $request, SchoolClass $class)
    {
        abort_unless($this->classes()->contains('id', $class->id), 404);
        $as = $request->validate(['as' => ['required', Rule::in(array_keys(ReferendumActivity::OPTIONS))]])['as'];
        ReferendumActivity::change($class, $as);

        return redirect()->route('admin.referendum.index', ['class' => $class->id])->with('success', match ($as) {
            'required' => 'From now on, a referendum is a Required activity of the class.',
            'optional' => 'From now on, a referendum is an Optional activity of the class.',
            'none' => 'From now on, a referendum is only a vote in the class.',
        });
    }

    private function takenOut(SchoolClass $class, string $key): string
    {
        CityReferendums::takeOut($class, $key, Auth::id());

        return 'It is taken out. You can put it back whenever you want.';
    }

    // ── The tutor's own ─────────────────────────────────────────────

    public function create()
    {
        return view('admin.civic-chamber.referendum.form', ['referendum' => null, 'voters' => $this->voters(), 'voted' => 0]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'question' => ['required', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'voters' => ['required', Rule::in($this->voters()->flatMap(fn ($group) => $group->keys())->all())],
        ], ['voters.in' => 'Choose who votes.']);

        [$who, $id] = explode(':', $data['voters']);
        $class = $who === 'class' ? SchoolClass::findOrFail($id) : null;
        $referendum = Referendum::create([
            'sid' => match ($who) {
                'class' => $class->sid,
                'grade' => SchoolClass::where('grade_id', $id)->value('sid'),
                'school' => $id,
            },
            'class_id' => optional($class)->id,
            'grade_id' => $who === 'grade' ? $id : null,
            'status' => 'open',
            'created_by' => Auth::id(),
        ] + collect($data)->except('voters')->all());
        ReferendumActivity::sync($referendum->fresh());

        return redirect()->route('admin.referendum.index', array_filter(['class' => optional($class)->id]))->with('success', 'Your referendum is ready.');
    }

    public function edit($id)
    {
        $referendum = $this->mine($id);

        return view('admin.civic-chamber.referendum.form', ['referendum' => $referendum, 'voters' => collect(), 'voted' => $referendum->votes()->count()]);
    }

    /** Zedville's: only its last day. The tutor's own: its texts too, and the question while nobody has voted. */
    public function update(Request $request, $id)
    {
        $referendum = $this->mine($id);
        $rules = $referendum->isZedvilles() ? ['end_date' => $this->rules()['end_date']] : $this->rules() + ['start_date' => ['nullable', 'date']];
        if (!$referendum->isZedvilles() && !$referendum->votes()->exists()) {
            $rules['question'] = ['required', 'string', 'max:255'];
        }
        $data = $request->validate($rules);

        // a new last day opens it again, if it had been closed by hand
        $data['status'] = optional($referendum->end_date)->toDateString() === date('Y-m-d', strtotime($data['end_date'])) ? $referendum->status : 'open';
        $events = ReferendumActivity::events($referendum)->pluck('id'); // it is on the calendar by its question
        $referendum->update($data);
        \App\Models\CalendarEvent::whereIn('id', $events)->update(['title' => ReferendumActivity::title($referendum)]);
        ReferendumActivity::moved($referendum);

        return $this->back($referendum)->with('success', 'Saved.');
    }

    /** Today is its last day, and its result can be read already. */
    public function close($id)
    {
        $referendum = $this->mine($id);
        if ($referendum->state() === Referendum::OPEN) {
            $referendum->update(['status' => 'closed', 'end_date' => today()->toDateString()]);
            ReferendumActivity::sync($referendum);
        }

        return $this->back($referendum)->with('success', 'It is closed. Its result is in the Civic Chamber and in City Hall.');
    }

    /** With its votes. One of Zedville's is taken out of the class, or it would open again by itself. */
    public function destroy($id)
    {
        $referendum = $this->mine($id);
        CityReferendums::forget($referendum);
        $referendum->isZedvilles() ? $referendum->update(['status' => 'skipped']) : $referendum->delete();

        return $this->back($referendum)->with('success', $referendum->isZedvilles() ? 'It is taken out. You can put it back whenever you want.' : 'Deleted.');
    }

    private function rules(): array
    {
        return [
            'description' => ['nullable', 'string', 'max:2000'],
            'yes_text' => ['nullable', 'string', 'max:1000'],
            'no_text' => ['nullable', 'string', 'max:1000'],
            // without a last day its result would never come out
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }

    private function back(Referendum $referendum)
    {
        return redirect()->route('admin.referendum.index', array_filter(['class' => $referendum->class_id]));
    }

    // ── Who sees and changes what ───────────────────────────────────

    /** Super Admin and tutors act; the School Admin only looks (Admin Roles & Permissions). */
    private function acts(): bool
    {
        return Auth::user()->isSuperAdmin() || Auth::user()->isTutor();
    }

    /** The classes the viewer looks after, each with its label. */
    private function classes(): Collection
    {
        $user = Auth::user();
        $query = $user->isTutor() ? $user->tutoredClasses()->with('grade.level') : SchoolClass::with('grade.level')
            ->when(!$user->isSuperAdmin(), fn ($q) => $q->where('classes.sid', $user->sid))
            ->when($user->isSuperAdmin() ? session('selected_school') : null, fn ($q, $sid) => $q->where('classes.sid', $sid));

        return $query->get()->each(fn ($class) => $class->label = ClassLabel::make(optional($class->grade)->name, $class->name))
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    /** The referendums the viewer sees: for a tutor, every one that reaches their students. */
    private function visible()
    {
        $user = Auth::user();
        if (!$user->isTutor()) {
            return Referendum::query()->when(!$user->isSuperAdmin(), fn ($q) => $q->where('sid', $user->sid))
                ->when($user->isSuperAdmin() ? session('selected_school') : null, fn ($q, $sid) => $q->where('sid', $sid));
        }
        $classes = $this->classes();

        return Referendum::where(fn ($q) => $q->whereIn('class_id', $classes->pluck('id'))->orWhere('created_by', $user->id)
            ->orWhere(fn ($q) => $q->whereNull('class_id')->whereIn('sid', $classes->pluck('sid')->filter()->unique())
                ->where(fn ($q) => $q->whereNull('grade_id')->orWhereIn('grade_id', $classes->pluck('grade_id')->filter()->unique()))));
    }

    private function changes(Referendum $referendum): bool
    {
        $user = Auth::user();

        return $user->isSuperAdmin() || ($user->isTutor() && ((int) $referendum->created_by === (int) $user->id
            || ($referendum->class_id && $user->tutoredClasses()->where('classes.id', $referendum->class_id)->exists())));
    }

    private function mine($id): Referendum
    {
        $referendum = $this->visible()->findOrFail($id);
        abort_unless($this->changes($referendum), 403);

        return $referendum;
    }

    /** Who can be asked: the classes, their Grades and, for the Super Admin, a whole school. "class:6" => "Grade 9 · 9A". */
    private function voters(): Collection
    {
        $classes = $this->classes();
        $schools = SchoolDomain::whereIn('id', $classes->pluck('sid')->filter()->unique())->pluck('school_name', 'id');
        $of = fn ($sid) => $schools->count() > 1 ? ' (' . $schools->get($sid) . ')' : '';

        return collect([
            'One class' => $classes->mapWithKeys(fn ($class) => ['class:' . $class->id => $class->label . $of($class->sid)]),
            'Every class of a Grade' => $classes->filter(fn ($class) => $class->grade)->unique('grade_id')
                ->mapWithKeys(fn ($class) => ['grade:' . $class->grade_id => $class->grade->name . $of($class->sid)]),
            'The whole school' => Auth::user()->isSuperAdmin() ? $schools->mapWithKeys(fn ($name, $id) => ['school:' . $id => $name]) : collect(),
        ])->filter->isNotEmpty();
    }

    /** Who votes on each one, in words: its id => "Grade 9 · 9A". */
    private function names(Collection $referendums): Collection
    {
        $classes = SchoolClass::with('grade')->whereIn('id', $referendums->pluck('class_id')->filter())->get()->keyBy('id');
        $grades = \App\Models\Grade::whereIn('id', $referendums->pluck('grade_id')->filter())->pluck('name', 'id');
        $schools = Auth::user()->isSuperAdmin() && !session('selected_school') ? SchoolDomain::pluck('school_name', 'id') : collect();

        return $referendums->mapWithKeys(fn ($referendum) => [$referendum->id => match (true) {
            (bool) $referendum->class_id => ClassLabel::make(optional(optional($classes->get($referendum->class_id))->grade)->name, optional($classes->get($referendum->class_id))->name),
            (bool) $referendum->grade_id => $grades->get($referendum->grade_id) . ', every class',
            default => 'The whole school',
        } . ($schools->count() > 1 ? ' (' . $schools->get($referendum->sid) . ')' : '')]);
    }
}
