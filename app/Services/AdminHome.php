<?php

namespace App\Services;

use App\Models\CityProposal;
use App\Models\ClassSpendingMonth;
use App\Models\LegalDetail;
use App\Models\MailSender;
use App\Models\Petition;
use App\Models\SchoolClass;
use App\Models\SchoolContract;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Models\SchoolHoliday;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use App\Support\AdminMap;
use App\Support\Level;
use App\Support\Reach;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * What the Dashboard of the Admin tells whoever opens it (Daniel, 2026-12-30, for «una persona que empieza»): what waits for
 * them, what their school still needs, what people usually come to do, and the classes with what they have this month.
 */
class AdminHome
{
    /** What people usually come to do, by role (the Owner's, in a school, as a Super Admin's): [page of the map, said without knowing the page, the rest of its address]. */
    private const TASKS = [
        'super' => [
            ['register', 'Register students'], ['calendar', 'Give a class an activity', '?add=1'], ['calendar', 'See what each class has to do'],
            ['students', 'Look for a student'], ['bonuses', 'Give a student extra money'], ['autopilot', 'A student is ill or away'],
            ['exams', 'Exams and marks'], ['ledger', 'Undo a payment or a fine'], ['year', 'Change the months or the holidays'],
        ],
        'school' => [
            ['register', 'Register students'], ['students', 'Look for a student'], ['calendar', 'See what each class has to do'],
            ['autopilot', 'A student is ill or away'], ['bonuses', 'Give a student extra money'], ['exams', 'Exams and marks'],
            ['staff', 'Add a tutor'], ['year', 'Change the months or the holidays'], ['protection', 'The contract and the letter for the families'],
        ],
        'tutor' => [
            ['mine', 'See how my students are doing'], ['calendar', 'See what each class has to do'], ['register', 'Register students'],
            ['extensions', 'Give a student more time'], ['autopilot', 'A student is ill or away'], ['bonuses', 'Give a student extra money'],
            ['exams', 'Exams and marks'], ['petitions', 'Answer what the students ask for'], ['fines', 'See who was fined'],
        ],
    ];

    /** @return Collection<int, object> {name, where, url, blank, icon, colour} */
    public static function tasks(User $user): Collection
    {
        return collect(self::TASKS[$user->isSuperAdmin() ? 'super' : AdminMap::role($user)])->map(function ($task) use ($user) {
            $page = AdminMap::page($task[0], $user);

            return (object) ['name' => $task[1], 'where' => AdminMap::path($task[0], $user), 'what' => $page->what, 'url' => $page->url . ($task[2] ?? ''),
                'blank' => $page->blank, 'icon' => $page->icon, 'colour' => $page->colour];
        });
    }

    /**
     * What waits for this person: forms answered, petitions and proposals without an answer (of the Owner, only those that no
     * Super Admin has to answer). For the Dashboard, the bell at the top and the numbers of the menu, so it is asked once on each page.
     *
     * @return Collection<string, object> page of the map => {count, text, url, button}
     */
    public static function waiting(User $user): Collection
    {
        $kept = request()->attributes;
        if (!$kept->has('admin-waiting')) {
            $kept->set('admin-waiting', self::look($user));
        }

        return $kept->get('admin-waiting');
    }

    private static function look(User $user): Collection
    {
        $waiting = collect();
        // a form is of whoever made its link
        $forms = !$user->isSuperAdmin() ? collect() : SchoolForm::toSetUp()
            ->when($user->isOwner(), fn ($q) => $q->where(fn ($q) => $q->whereNull('created_by')->orWhereNotIn('created_by', User::where('role', User::ROLE_SUPER_ADMIN)->select('id'))))
            ->latest('sent_at')->get(['id', 'name']);
        if ($forms->isNotEmpty()) {
            $one = $forms->count() === 1;
            $waiting['forms'] = (object) ['count' => $forms->count(), 'text' => $forms->pluck('name')->implode(', ') . ($one ? ' has' : ' have') . ' answered the school form.',
                'url' => $one ? route('admin.school-forms.show', $forms->first()->id) : route('admin.school-forms.index'), 'button' => 'See the answers'];
        }
        // both lists show the school that is open: what waits can be in another one
        $all = $user->isSuperAdmin() && session('selected_school') ? ['all' => 1] : [];
        if (AdminMap::page('petitions', $user)?->look === false && $some = Reach::waiting(Petition::seenBy($user), $user)->where('status', 'pending')->count()) {
            $waiting['petitions'] = (object) ['count' => $some, 'text' => $some === 1 ? 'One petition of the students waits for your answer.' : $some . ' petitions of the students wait for your answer.',
                'url' => route('admin.petition.index', $all), 'button' => 'Read ' . ($some === 1 ? 'it' : 'them')];
        }
        if (AdminMap::page('proposals', $user)?->look === false && $some = Reach::waiting(CityProposal::seenBy($user), $user)->where('status', 'pending')->count()) {
            $waiting['proposals'] = (object) ['count' => $some, 'text' => $some === 1 ? 'A student has proposed a quote for the city.' : 'The students have proposed ' . $some . ' quotes for the city.',
                'url' => route('admin.city-proposals.index', $all), 'button' => 'Choose'];
        }

        return $waiting;
    }

    /**
     * What Zedville itself needs once, for every school, before real students come in: only what is missing. It is the Owner's.
     *
     * @return Collection<int, object> {name, text, url, button}
     */
    public static function platform(): Collection
    {
        return collect([
            MailSender::connected() ? null : (object) ['name' => 'The mailbox', 'text' => 'Connect the address Zedville writes from. Until then, whoever forgets the password is let in by the tutor.', 'url' => route('admin.mail-sender'), 'button' => 'Connect it'],
            LegalDetail::current()->isComplete() ? null : (object) ['name' => 'Who runs Zedville', 'text' => 'Write who is responsible: without it no school can sign its contract.', 'url' => route('admin.privacy'), 'button' => 'Write it'],
        ])->filter()->values();
    }

    /**
     * What a school needs to work, in the order it is done: each step with whether it is done, what there is or what is missing,
     * and where. The Super Admin's also has the month's activities, which the school doesn't give.
     *
     * @param Collection<int, SchoolClass> $classes as classes() gives them
     * @return Collection<int, object> {key, name, done, text, url, button}
     */
    public static function steps(SchoolDomain $school, Collection $classes, User $user): Collection
    {
        $names = fn (Collection $some) => $some->pluck('short_name')->implode(', ');
        $many = fn (int $some, string $what) => $some . ' ' . str($what)->plural($some);
        $step = fn (string $key, string $name, bool $done, string $text, string $url, string $button) => (object) compact('key', 'name', 'done', 'text', 'url', 'button');
        $month = fn (int $number) => SchoolYear::monthName($number, 'en');

        $noLevel = $classes->filter(fn ($class) => !$class->grade?->level);
        $steps = collect([$step('classes', 'Grades and classes', $classes->isNotEmpty() && $noLevel->isEmpty(),
            match (true) {
                $classes->isEmpty() => 'Make the grades of the school and, inside each one, its classes.',
                $noLevel->isNotEmpty() => 'Without a level, so without activities: ' . $names($noLevel) . '. Give the grade one.',
                default => $many($classes->pluck('grade_id')->unique()->count(), 'grade') . ', ' . $many($classes->count(), 'class'),
            }, route('admin.grades.index'), 'Open Grades')]);

        [$first, $last] = [SchoolMonthSetting::schoolStartMonth($school->id), SchoolMonthSetting::schoolEndMonth($school->id)];
        $steps[] = $step('year', 'School year', $first && $last, match (true) {
            $first && $last => 'From ' . $month($first) . ' to ' . $month($last),
            (bool) $first => 'It starts in ' . $month($first) . '. Choose its last month too: the months after it are holidays by themselves.',
            default => 'Choose its first and its last month: the questions and the activities of each month depend on them.',
        }, route('admin.school-month-settings', ['school' => $school->id]), 'Choose the months');

        $from = SchoolYear::startOfYear($first ?: 9, today());
        $holidays = SchoolHoliday::where('school_id', $school->id)->where('end_date', '>=', $from->toDateString())->orderBy('start_date')->get();
        $next = $holidays->first(fn ($holiday) => $holiday->end_date->gte(today()));
        $steps[] = $step('holidays', 'Holidays', $holidays->isNotEmpty(), match (true) {
            $holidays->isEmpty() => 'Write the days without class, once for everybody: on those days nothing is given and nobody is fined.',
            $next === null => $holidays->count() . ' written, all of them over',
            $next->start_date->lte(today()) => 'Now: ' . $next->name . ', until ' . $next->end_date->format('j F'),
            default => 'Next: ' . $next->name . ', from ' . $next->start_date->format('j F'),
        }, route('admin.school-month-settings', ['school' => $school->id]), 'Write them');

        $noTutor = $classes->filter(fn ($class) => $class->tutors->isEmpty());
        $steps[] = $step('tutors', 'Tutors', $classes->isNotEmpty() && $noTutor->isEmpty(),
            $noTutor->isNotEmpty() ? 'No tutor yet: ' . $names($noTutor) . '.' : ($classes->isEmpty() ? 'Make their accounts and say which classes each one has.' : 'Every class has one'),
            route('admin.staff.index'), 'Open Tutors and staff');

        // a School Admin can sign it only once Zedville says who is on the other side
        $signed = SchoolContract::signedBy((int) $school->id);
        if ($user->isSuperAdmin() || $signed || LegalDetail::current()->isComplete()) {
            $steps[] = $user->isSuperAdmin()
                ? $step('contract', 'Contract', $signed, $signed ? 'Signed' : 'The school signs it on the internet, before real students come in. Send it its link.', route('admin.privacy'), 'Open the contracts')
                : $step('contract', 'Contract', $signed, $signed ? 'Signed' : 'Your school still has to sign the contract about the students\' data. Whoever may sign for the school does it on the internet, in five minutes.', route('admin.data-protection'), 'Read and sign');
        }

        $empty = $classes->filter(fn ($class) => !$class->students_count);
        $steps[] = $step('students', 'Students', $classes->isNotEmpty() && $empty->isEmpty(),
            $empty->isNotEmpty() ? 'Nobody yet in ' . $names($empty) . '. Send the class its link.' : ($classes->isEmpty() ? 'When there is a class, send its students the link.' : $many($classes->sum('students_count'), 'student')),
            route('admin.registration.index', $empty->count() === 1 ? ['class' => $empty->first()->id] : []), 'Register students');

        if ($user->isSuperAdmin()) {
            $none = $classes->filter(fn ($class) => $class->students_count && $class->grade?->level && !$class->away && !$class->plan && !$class->activities);
            $level = $none->first()?->grade->level;
            $automatic = $level && (int) $level->sort_order < Level::INTERMEDIATE;
            $steps[] = $step('activities', 'This month\'s activities', $classes->isNotEmpty() && $empty->count() < $classes->count() && $none->isEmpty(),
                $none->isNotEmpty() ? 'Nothing to do yet in ' . $names($none) . '.' . ($automatic ? ' The Automation gives a class its whole year at once.' : '')
                    : ($empty->count() === $classes->count() ? 'When there are students, give their class its activities.' : 'Every class with students has them'),
                !$level ? route('admin.admin.calendar') : ($automatic ? route('admin.spending.automation', ['level' => $level->id]) : route('admin.levels.show', $level->id)),
                !$level ? 'Open the calendar' : ($automatic ? 'Open Automation' : 'Open the ' . $level->name));
        }

        return $steps->values();
    }

    /**
     * The classes of a school (of a tutor, only theirs) by grade, each with its grade and level, its tutors, how many students
     * it has and this month: `plan` of the Automation (or `begins`, the month it is going to have it from), how many `activities`,
     * and `away`, why it has none, when it hasn't begun or is on holiday.
     *
     * @return Collection<int, SchoolClass>
     */
    public static function classes(int $school, User $user): Collection
    {
        $classes = SchoolClass::with('grade.level', 'tutors:users.id,users.name,users.nickname')->withCount('students')->where('sid', $school)
            ->when($user->isTutor(), fn ($q) => $q->whereIn('id', $user->tutoredClasses()->pluck('classes.id')))->get()
            ->sortBy(fn ($class) => sprintf('%03d %s %s', $class->grade?->level?->sort_order ?? 999, $class->grade?->name, $class->name), SORT_NATURAL)->values();
        $ids = $classes->pluck('id');
        $plans = ClassSpendingMonth::whereIn('class_id', $ids)->where('month', now()->format('Y-m'))->pluck('plan', 'class_id');
        $next = ClassSpendingMonth::whereIn('class_id', $ids)->where('month', '>', now()->format('Y-m'))->selectRaw('class_id, min(month) as first')->groupBy('class_id')->pluck('first', 'class_id');
        $given = DB::table('calendar_events')->whereIn('classId', $ids->map(fn ($id) => (string) $id)->all())
            ->where('start', '<=', now()->endOfMonth())->where('end', '>', now()->startOfMonth())->get(['title', 'classId'])
            // a notice isn't an activity, and a referendum opens by itself
            ->reject(fn ($event) => CalendarSync::isNotice($event) || ReferendumActivity::is($event->title))->countBy('classId');

        return $classes->each(function ($class) use ($plans, $next, $given) {
            $class->plan = $plans[$class->id] ?? null;
            $class->begins = !$class->plan && isset($next[$class->id]) ? Carbon::parse($next[$class->id] . '-01')->format('F') : null;
            $class->activities = $given[$class->id] ?? 0;
            $class->away = $class->first_month && $class->first_month > now()->format('Y-m') ? 'Begins in ' . Carbon::parse($class->first_month . '-01')->format('F')
                : (!$class->activities && SchoolCalendar::monthOff($class, Carbon::now()) ? 'Holidays' : null);
        });
    }

    /**
     * The Super Admins, each with their schools and how many students those have (Daniel, 2026-12-30: "my Dashboard only shows the
     * superadmin name and schools"). Only the Owner asks for them.
     */
    public static function superAdmins(): Collection
    {
        $students = self::students();

        return User::where('role', User::ROLE_SUPER_ADMIN)->with('schools')->orderBy('name')->get()->each(function ($admin) use ($students) {
            $admin->setRelation('schools', SchoolDomain::inOrder($admin->schools));
            $admin->students = (int) $admin->schools->sum(fn ($school) => (int) ($students[$school->id] ?? 0));
        });
    }

    /** @return Collection<string, int> school => how many students it has */
    private static function students(): Collection
    {
        return User::where('role', 4)->whereNotNull('sid')->selectRaw('sid, count(*) as n')->groupBy('sid')->pluck('n', 'sid');
    }

    /** The schools to choose one from: with their classes, their students and how much each still needs. The Owner's, those without a Super Admin. */
    public static function schools(User $user): Collection
    {
        $schools = SchoolDomain::inOrder(SchoolDomain::when($user->isOwner(), fn ($q) => $q->whereNull('super_admin_id'))->get());
        $students = self::students();

        return $schools->each(function ($school) use ($user, $students, $schools) {
            $school->students = (int) ($students[$school->id] ?? 0);
            // with many schools, only the numbers: what each one needs is on its own Dashboard
            $classes = $schools->count() <= 30 ? self::classes((int) $school->id, $user) : null;
            $school->classes = $classes ? $classes->count() : SchoolClass::where('sid', $school->id)->count();
            $school->missing = $classes ? self::steps($school, $classes, $user)->where('done', false)->pluck('name') : null;
        });
    }

    /**
     * The students and the classes a search finds, for whoever may open them; for whoever has more than one school, the schools too,
     * and for the Owner the Super Admins. @return array<int, array{n: string, s: string, u: string}>
     */
    public static function find(User $user, string $words, int $most = 6): array
    {
        $like = '%' . addcslashes($words, '%_\\') . '%';
        $school = $user->isSuperAdmin() ? session('selected_school') : $user->sid;
        $own = $user->isTutor() ? $user->tutoredClasses()->pluck('classes.id') : null;

        $schools = !$user->isSuperAdmin() ? collect() : SchoolDomain::with('superAdmin:id,name')
            ->where(fn ($q) => $q->where('school_name', 'like', $like)->orWhere('school_code', 'like', $like))->orderBy('school_name')->limit(4)->get()
            ->map(fn ($one) => ['n' => $one->school_name, 's' => 'School' . ($user->isOwner() && $one->superAdmin ? ' of ' . $one->superAdmin->name : '') . ' · open it', 'u' => url('admin/dashboard') . '?school=' . $one->id]);
        $admins = !$user->isOwner() ? collect() : User::where('role', User::ROLE_SUPER_ADMIN)->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('email', 'like', $like))
            ->orderBy('name')->limit(3)->get(['id', 'name', 'email'])->map(fn ($one) => ['n' => $one->name, 's' => 'Super Admin · ' . $one->email, 'u' => url('admin/super-admins') . '#admin-' . $one->id]);

        $classes = SchoolClass::with('grade')->when($school, fn ($q) => $q->where('sid', $school))->when($own, fn ($q) => $q->whereIn('id', $own))
            ->where('name', 'like', $like)->orderBy('name')->limit(3)->get()
            ->map(fn ($class) => ['n' => 'Class ' . $class->name, 's' => trim($class->grade?->name . ' · students', ' ·'),
                'u' => $user->isTutor() ? url('admin/my-students') . '#class-' . $class->id : url('admin/student') . '?class_id=' . $class->id]);
        $students = User::with('gradeRelation.grade')->where('role', 4)->when($school, fn ($q) => $q->where('sid', $school))->when($own, fn ($q) => $q->whereIn('grade', $own))
            ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('nickname', 'like', $like)->orWhere('email', 'like', $like)->orWhere('citizenId', 'like', $like))
            ->orderBy('name')->limit($most + 1)->get(['id', 'name', 'nickname', 'grade', 'email']);
        // more than there is room for: the last row opens the list of Students with the same words (a tutor has no such page)
        $all = $students->count() > $most && !$user->isTutor()
            ? [['n' => 'See every student with «' . $words . '»', 's' => 'Students', 'u' => url('admin/student') . '?search=' . rawurlencode($words)]] : [];
        $students = $students->take($most)->map(fn ($student) => ['n' => $student->name . ($student->nickname && $student->nickname !== $student->name ? ' (' . $student->nickname . ')' : ''),
                's' => $student->gradeRelation ? 'Student of ' . $student->gradeRelation->full_name : 'Student without a class',
                'u' => url($user->isTutor() ? 'admin/my-students/' . $student->id : 'admin/student/details/' . $student->id)]);

        return $admins->concat($schools)->concat($classes)->concat($students)->concat($all)->values()->all();
    }
}
