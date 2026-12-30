<?php

namespace App\Services;

use App\Models\ClassSpendingMonth;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolContract;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Models\SchoolHoliday;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use App\Support\AdminMap;
use App\Support\AutomationCourses;
use App\Support\ClassLabel;
use App\Support\LanguageLevel;
use App\Support\Level;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * A school in Zedville from the form it filled in (App\Models\SchoolForm; Daniel, 2026-12-25). draft() turns the
 * answers into what will be created, for the Super Admin to check and change; create() makes the school with its
 * months and its holidays, its grades and classes with their language, the automation of the Junior and the Rookie, and
 * the tutors' accounts; toDo() is what is left to do by hand. A class that begins in the middle of the school year does
 * half a year's course, and its Month 1 is then (Daniel, 2026-12-26: «si empiezo a partir de febrero, solo el segundo
 * semestre»).
 */
class SchoolSetup
{
    /** @return array{school: array<string, mixed>, classes: array<int, array<string, mixed>>} */
    public static function draft(SchoolForm $form): array
    {
        $school = $form->answers['school'] ?? [];
        [$start, $end] = [(int) ($school['start_month'] ?? 9), (int) ($school['end_month'] ?? 6)];
        $classes = collect($form->classes())->values()->map(fn ($class, $i) => [
            'name' => $class['name'],
            'grade' => self::gradeOf($class['name']),
            'level' => SchoolForm::LEVELS[$class['level']] ?? null, // null: the school asked for advice
            'first' => $first = max($class['first'], self::earliest()),
            'minutes' => $class['minutes'] < 45 ? 30 : ($class['minutes'] < 60 ? 45 : 60),
            'course' => self::course(SchoolForm::YEARS[$class['years'] ?? ''] ?? AutomationCourses::FIRST, $first, $start, $end),
            'plan' => $i % count(SpendingAutomation::PLANS) + 1, // a different one for each class
            'language' => $class['language'],
            'language_level' => $class['language_level'],
            'mode' => $class['switch'] === 'no' ? 'locked' : 'free',
            'tutor_name' => $class['tutor_name'] ?? null,
            'tutor_email' => $class['tutor_email'] ?? null,
        ]);
        // a grade has one level: "Grade 8" with 8A in the Junior and 8B in the Rookie are two grades
        $levels = $classes->groupBy('grade')->map(fn ($same) => $same->pluck('level')->filter()->unique()->count());
        $names = GradeLevel::pluck('name', 'sort_order');

        return [
            'school' => [
                'name' => $school['name'] ?? $form->name,
                'code' => self::code($school['name'] ?? $form->name),
                // without school addresses the students get made-up ones, at a name that is nobody else's
                'domain' => ($school['domain'] ?? null) ?: Str::slug($school['name'] ?? $form->name) . '.zedville.com',
                'timezone' => $school['timezone'] ?? 'Europe/Berlin',
                'country_region' => trim(($school['city'] ?? '') . ', ' . ($school['country'] ?? ''), ', '),
                'start_month' => $start,
                'end_month' => $end,
                // with the families' written consent the tutors may see it too, and nobody has it yet: toDo() says when to change it
                'mood' => ($school['mood'] ?? 'class') === 'off' ? 'off' : 'class',
                'investments' => (bool) ($school['investments'] ?? true),
            ],
            'classes' => $classes->map(fn ($class) => $levels[$class['grade']] > 1 && $class['level']
                ? ['grade' => $class['grade'] . ' ' . $names[$class['level']]] + $class : $class)->all(),
        ];
    }

    /**
     * Makes it all, or nothing.
     *
     * @param array{school: array<string, mixed>, classes: array<int, array<string, mixed>>} $data as draft() gives it
     * @return array<int, array{name: string, email: string, password: string}> the tutors' temporary passwords, to show once
     */
    public static function create(SchoolForm $form, array $data, User $admin): array
    {
        return DB::transaction(function () use ($form, $data, $admin) {
            $school = SchoolDomain::create([
                'school_name' => $data['school']['name'], 'school_code' => $data['school']['code'], 'school_domain' => $data['school']['domain'],
                'timezone' => $data['school']['timezone'], 'country_region' => $data['school']['country_region'] ?? null,
                'mood' => $data['school']['mood'] ?? 'class',
                'investments' => (bool) ($data['school']['investments'] ?? true),
                // of the Super Admin who sent the form, also when the Owner makes the school from it
                'super_admin_id' => User::anywhere()->whereKey($form->created_by)->where('role', User::ROLE_SUPER_ADMIN)->value('id'),
            ]);
            SchoolMonthSetting::updateOrCreate(['school_id' => $school->id], ['start_month' => (int) $data['school']['start_month'], 'end_month' => (int) $data['school']['end_month']]);
            foreach ($form->answers['school']['holidays'] ?? [] as $holiday) {
                SchoolHoliday::create(['school_id' => $school->id, 'created_by' => $admin->id] + $holiday);
            }

            $levels = GradeLevel::pluck('id', 'sort_order');
            $tutors = [];
            foreach (collect($data['classes'])->groupBy('grade') as $name => $classes) {
                $grade = Grade::create(self::language($classes->first()) + ['sid' => $school->id, 'name' => $name, 'grade_level_id' => $levels[$classes->first()['level']]]);
                foreach ($classes as $row) {
                    $class = SchoolClass::create(self::language($row) + ['sid' => $school->id, 'classCode' => SchoolClass::newCode(), 'name' => $row['name'], 'grade_id' => $grade->id]);
                    // Month 1 is the month they start, also in the middle of the school year
                    $class->beginIn(Carbon::parse($row['first'] . '-01'))->save();
                    if ($email = mb_strtolower((string) ($row['tutor_email'] ?? ''))) {
                        $tutors[$email] ??= ['name' => $row['tutor_name'] ?: Str::before($email, '@'), 'classes' => []];
                        $tutors[$email]['classes'][] = $class->id;
                    }
                    if ($row['level'] < Level::INTERMEDIATE && $row['minutes']) {
                        SpendingAutomation::turnOn($class->setRelation('grade', $grade->load('level')), (int) $row['plan'], Carbon::parse($row['first'] . '-01'),
                            $admin->id, $row['course'] ?? AutomationCourses::FIRST, (int) $row['minutes']);
                    }
                }
            }

            $passwords = [];
            foreach ($tutors as $email => $tutor) {
                $password = User::temporaryPassword();
                User::create(['sid' => $school->id, 'name' => $tutor['name'], 'nickname' => Str::limit(Str::before($tutor['name'], ' '), 30, ''), 'email' => $email,
                    'password' => Hash::make($password), 'role' => User::ROLE_TUTOR, 'must_change_password' => true])
                    ->tutoredClasses()->sync($tutor['classes']);
                $passwords[] = ['name' => $tutor['name'], 'email' => $email, 'password' => $password];
            }
            $form->update(['school_id' => $school->id]);
            SchoolContract::where('school_form_id', $form->id)->update(['school_id' => $school->id]);

            return $passwords;
        });
    }

    /** What is left to do by hand in a school made from its form. @return array<int, string> */
    public static function toDo(SchoolForm $form): array
    {
        $classes = ClassLabel::inOrder(SchoolClass::with('grade.level', 'tutors')->where('sid', $form->school_id)->get());
        $names = fn (Collection $some) => $some->pluck('short_name')->implode(', ');
        $level = fn ($class) => (int) optional(optional($class->grade)->level)->sort_order;
        $automated = ClassSpendingMonth::whereIn('class_id', $classes->pluck('id'))->pluck('class_id')->unique();
        $longer = collect($form->classes())->filter(fn ($class) => $class['minutes'] > max(array_keys(AutomationCourses::VISITS)));

        $school = $form->school;

        return array_values(array_filter([
            $school && !SchoolContract::signedBy($school->id)
                ? 'The contract about the students\' data isn\'t signed yet: don\'t send the classes their links until it is. Its link is in ' . AdminMap::name('privacy') . '.' : null,
            ($form->answers['school']['mood'] ?? '') === 'tutor' && optional($school)->mood !== 'tutor'
                ? 'The school wants the tutors to see how each student feels. When it tells you that it has the families\' written consent (the slip is in its letter), change it in ' . AdminMap::name('schools') . '.' : null,
            ($none = $classes->filter(fn ($class) => $class->tutors->isEmpty()))->isNotEmpty()
                ? 'No tutor yet: ' . $names($none) . '. Create the account in ' . AdminMap::name('staff') . '.' : null,
            'Someone at the school can manage it too: create a School Admin in ' . AdminMap::name('staff') . '.',
            ($high = $classes->filter(fn ($class) => $level($class) >= Level::INTERMEDIATE))->isNotEmpty()
                ? $names($high) . ': the automation is for the Junior and the Rookie. Give these classes their activities by hand, as the monthly plan says.' : null,
            ($off = $classes->filter(fn ($class) => $level($class) && $level($class) < Level::INTERMEDIATE && !$automated->contains($class->id)))->isNotEmpty()
                ? $names($off) . ': the automation is off. Turn it on in Automation, or give the activities by hand.' : null,
            $longer->isNotEmpty()
                ? $longer->map(fn ($class) => $class['name'] . ' (' . $class['minutes'] . ' minutes a month)')->implode(', ') . ': the automation fills 60. There is time for more activities.' : null,
            SchoolHoliday::where('school_id', $form->school_id)->doesntExist()
                ? 'The school hasn\'t written its holidays. Put them in ' . AdminMap::name('year') . ', once for every class.' : null,
            !empty($form->answers['school']['no_domain'])
                ? 'The students have no school address. Give each one a made-up one that ends in @' . optional($form->school)->school_domain . ': it is only for logging in, no e-mail arrives there.' : null,
            !empty($form->answers['notes']) ? 'Read what the school wrote at the end of the form.' : null,
        ]));
    }

    /** A class that has half a school year left does its course, whatever the form says of the years - but for the second year of two. */
    private static function course(string $asked, string $first, int $startMonth, int $endMonth): string
    {
        $left = SchoolYear::courseMonth($startMonth, Carbon::create(2000, $endMonth, 1)) - SchoolYear::courseMonth($startMonth, Carbon::parse($first . '-01')) + 1;

        return $asked !== AutomationCourses::PISA && $left > 0 && $left <= AutomationCourses::HALF_MONTHS ? AutomationCourses::HALF : $asked;
    }

    /** The first month proposed for a class: this one while it has a week left, else the next. The admin can choose this one all the same. */
    public static function earliest(): string
    {
        return (SpendingAutomation::daysLeft() >= SpendingAutomation::MIN_LEFT ? now() : now()->startOfMonth()->addMonth())->format('Y-m');
    }

    /** The grade a class is probably in: "9A" is in "Grade 9", "3.º ESO B" in "3.º ESO", "Klasse 9b" in "Klasse 9". */
    public static function gradeOf(string $class): string
    {
        $class = trim($class);
        if (preg_match('/^(\d{1,2})\s*[.\-]?\s*\p{L}?$/u', $class, $m)) {
            return 'Grade ' . $m[1];
        }

        return preg_match('/^(.*\s\d{1,2})\p{L}$/u', $class, $m) || preg_match('/^(.*\S)\s+\S+$/u', $class, $m) ? $m[1] : $class;
    }

    /** A code nobody has: the initials of the school's name and a number, "CSJ001". */
    public static function code(string $name): string
    {
        $words = array_values(array_filter(explode(' ', preg_replace('/[^A-Z ]/', '', strtoupper(Str::ascii($name))))));
        $letters = str_pad(count($words) > 1 ? implode('', array_map(fn ($word) => $word[0], array_slice($words, 0, 3))) : substr($words[0] ?? 'ZED', 0, 3), 3, 'Z');
        $number = 1;
        while (SchoolDomain::anywhere()->where('school_code', $code = $letters . str_pad((string) $number, 3, '0', STR_PAD_LEFT))->exists()) {
            $number++;
        }

        return $code;
    }

    /** The language of a class, as grades and classes keep it. */
    private static function language(array $row): array
    {
        return ['default_language' => $row['language'], 'language_mode' => $row['mode'], 'language_level' => LanguageLevel::for($row['language'], $row['language_level'])];
    }
}
