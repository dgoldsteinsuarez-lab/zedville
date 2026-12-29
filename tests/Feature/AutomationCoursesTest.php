<?php

namespace Tests\Feature;

use App\Models\ClassSpendingMonth;
use App\Models\EasyActivity;
use App\Models\FinheroLibraryModule;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\SpendingAutomation;
use App\Support\AutomationCourses;
use App\Support\CityVisits;
use App\Support\PisaRounds;
use App\Support\Talks;
use Carbon\Carbon;
use Database\Seeders\PisaPracticeContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The automation for 30, 45 and 60 minutes a month and the Rookie's years with PISA (Daniel, 2026-12-25: «deberíamos
 * hacer el segundo año de Rookie con un peso mayor en PISA ... podríamos hacer una automatización, como la de 30
 * minutos, pero para 45 y 60 minutos, es decir, con dos o tres entradas al mes»), and half a year for a class that begins
 * in the second semester (2026-12-26: «si empiezo a partir de febrero, solo el segundo semestre»). And the Language
 * School's conversations (2026-12-29: «la Automation puedes hacer cada 3 meses y algunas en optativas») and the visits to the city.
 */
class AutomationCoursesTest extends TestCase
{
    use RefreshDatabase;

    private const LEVELS = [1 => 'Junior', 2 => 'Rookie'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-20 10:00');
        $this->seed(PisaPracticeContentSeeder::class);
        SchoolMonthSetting::create(['school_id' => 1, 'start_month' => 9, 'end_month' => 6]);
        // the Library's modules are put there by a seeder: here, the ones the courses name
        foreach ($this->codes() as $code) {
            if (str_starts_with($code, 'library:')) {
                $key = substr($code, 8);
                FinheroLibraryModule::where('module_key', $key)->exists() ?: FinheroLibraryModule::create(['module_key' => $key, 'title' => 'Module ' . $key, 'icon' => '📘', 'sort_order' => 1, 'lesson' => []]);
            }
        }
    }

    /** Every activity of every course. */
    private function codes(): array
    {
        $codes = [];
        foreach (self::LEVELS as $order => $level) {
            foreach (array_keys(AutomationCourses::names($order)) as $course) {
                foreach (range(1, AutomationCourses::last($order, $course)) as $n) {
                    $codes = array_merge($codes, array_keys(AutomationCourses::month($order, $course, $n, 60)));
                }
            }
        }

        return array_values(array_unique($codes));
    }

    /** A course's months, as a class gets them: month => [its row, what is Required]. */
    private function months(int $order, string $course, int $minutes, bool $simple = false): array
    {
        $months = SpendingAutomation::months(1, Carbon::parse($course === AutomationCourses::HALF ? '2028-01-01' : '2027-09-01'), 9, 6,
            GradeLevel::where('name', self::LEVELS[$order])->value('id'), $course, $minutes, simple: $simple);

        // from September, or half a year from January, to June: the whole course
        $this->assertSame(range(1, AutomationCourses::last($order, $course)), $months->pluck('number')->all());

        return $months->mapWithKeys(fn ($month) => [$month['number'] => [$month, array_keys(array_filter($month['others'], fn ($place) => $place !== 'optional'))]])->all();
    }

    private function required(int $order, string $course, int $minutes, bool $simple = false): array
    {
        return array_merge(...array_column($this->months($order, $course, $minutes, $simple), 1));
    }

    private function each(callable $check): void
    {
        foreach (self::LEVELS as $order => $level) {
            foreach (array_keys(AutomationCourses::names($order)) as $course) {
                foreach (AutomationCourses::VISITS as $minutes => $visits) {
                    $check($order, $course, $minutes, $visits, "$level, $course, $minutes minutes", false);
                    $check($order, $course, $minutes, $visits, "$level, $course, $minutes minutes, in simple words", true);
                }
            }
        }
    }

    private function classAt(string $level = 'Rookie', string $name = '8A'): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . ' ' . $name, 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);

        return SchoolClass::create(['sid' => '1', 'name' => $name, 'grade_id' => $grade->id]);
    }

    /** The class's calendar: title => [position, first day, the day after the last]. */
    private function calendar(SchoolClass $class): array
    {
        return DB::table('calendar_events')->where('classId', $class->id)->get()
            ->mapWithKeys(fn ($e) => [$e->title => [$e->position, substr($e->start, 0, 10), substr($e->end, 0, 10)]])->all();
    }

    public function test_a_month_fits_in_its_minutes_and_in_its_visits(): void
    {
        $this->each(function (int $order, string $course, int $minutes, int $visits, string $which, bool $simple) {
            $all = AutomationActivities::flat(AutomationActivities::catalogue($order, GradeLevel::where('name', self::LEVELS[$order])->value('id')));
            $year = 0;
            foreach ($this->months($order, $course, $minutes, $simple) as $n => [$month, $required]) {
                $this->assertNotEmpty($required, "$which, month $n");
                // enough to choose from: Platinum needs three Optional ones
                $this->assertGreaterThanOrEqual(3, count($month['others']) - count($required), "$which, month $n");
                foreach (array_keys($month['others']) as $code) {
                    $this->assertNotSame('gone', AutomationActivities::about($all, $code)[2], "$which, month $n: $code");
                }
                $times = AutomationActivities::visits($all, $month['others'], (bool) $month['activity'], $n === 1, $visits);
                $this->assertCount($visits, $times);
                // the first month opens the account; the last one has the exam
                $times[1] += ($n === 1 && AutomationCourses::isNew($course) ? AutomationActivities::OPENING : 0) + ($n === AutomationCourses::last($order, $course) && AutomationCourses::hasExam($order) ? AutomationActivities::EXAM : 0);
                $this->assertLessThanOrEqual($minutes, array_sum($times), "$which, month $n");
                $this->assertLessThanOrEqual(30, max($times), "$which, month $n: a visit");
                $year += array_sum($times);
            }
            // and the time is used
            $this->assertGreaterThan($minutes * AutomationCourses::last($order, $course) * 0.8, $year, $which);
        });
    }

    public function test_more_time_is_the_same_months_with_more_in_them(): void
    {
        $this->each(function (int $order, string $course, int $minutes, int $visits, string $which, bool $simple) {
            if ($minutes > 30) {
                $less = $this->months($order, $course, $minutes - 15, $simple);
                foreach ($this->months($order, $course, $minutes, $simple) as $n => [$month, $required]) {
                    $this->assertSame([], array_diff($less[$n][1], $required), "$which, month $n");
                    $this->assertSame([], array_diff(array_keys($less[$n][0]['others']), array_keys($month['others'])), 'what doesn’t fit is Optional');
                }
            }
        });
    }

    /** Daniel: "no quiero que el alumno se aburra con actividades aburridas y repetitivas". */
    public function test_nothing_is_required_twice(): void
    {
        $once = fn (array $codes) => array_values(array_filter($codes, fn ($code) => !in_array($code, AutomationCourses::AGAIN, true) && !str_starts_with($code, 'mission:')));
        $this->each(function (int $order, string $course, int $minutes, int $visits, string $which, bool $simple) use ($once) {
            $codes = $once($this->required($order, $course, $minutes, $simple));
            $this->assertSame(array_values(array_unique($codes)), $codes, $which);
            // the ones that are different each time, not two months running
            $before = [];
            foreach ($this->months($order, $course, $minutes, $simple) as $n => [, $required]) {
                $this->assertSame([], array_values(array_intersect($required, $before)), "$which, months " . ($n - 1) . " and $n");
                $before = $required;
            }
        });
        foreach (array_keys(AutomationCourses::VISITS) as $minutes) {
            foreach ([false, true] as $simple) {
                $this->assertSame([], array_values(array_intersect($once($this->required(2, AutomationCourses::FIRST, $minutes, $simple)), $once($this->required(2, AutomationCourses::PISA, $minutes, $simple)))), "the two years, $minutes minutes");
            }
        }
    }

    /** No course is all theory (Daniel, 2026-12-26: «que no sea todo teoría, sino también contenido entretenido ... una buena mezcla»). */
    public function test_each_visit_has_something_to_play_or_to_do(): void
    {
        // sorting, adding up and comparing a month's money is to do; the lessons, the maths and the tasks with questions aren't
        $this->assertSame([true, true, true, true, true, true], array_map([AutomationCourses::class, 'isPlayed'], ['task:task_1', 'task:task_4', AutomationCourses::FUND, AutomationCourses::GIFT, 'learn:game-share', 'learn:talk-party']));
        $this->assertSame([false, false, false, false, false], array_map([AutomationCourses::class, 'isPlayed'], ['task:task_22', 'task:task_31', 'library:task_1', 'learn:maths-pay', 'learn:pisa-pay']));
        $this->each(function (int $order, string $course, int $minutes, int $visits, string $which, bool $simple) {
            $played = [];
            foreach ($this->months($order, $course, $minutes, $simple) as $n => [$month, $required]) {
                // the first visit has the Spending activity, a new class's account or the final exam
                $does = $month['activity'] || ($n === 1 && AutomationCourses::isNew($course)) || ($n === AutomationCourses::last($order, $course) && AutomationCourses::hasExam($order)) ? [1] : [];
                foreach (array_filter($month['others'], fn ($place) => $place !== 'optional') as $code => $place) {
                    if (AutomationCourses::isPlayed($code)) {
                        $does[] = AutomationActivities::visit($place);
                        $played[] = $code;
                    }
                }
                $this->assertSame([], array_values(array_diff(range(1, $visits), $does)), "$which, month $n: a visit that is all theory");
            }
            $this->assertGreaterThanOrEqual(8, count(array_unique($played)), "$which: a good mix");
        });
    }

    public function test_a_pisa_round_comes_after_what_teaches_it(): void
    {
        $this->each(function (int $order, string $course, int $minutes, int $visits, string $which, bool $simple) {
            // the second year begins with what the first one, for the same minutes, has taught
            $taught = $course === AutomationCourses::PISA ? $this->required($order, AutomationCourses::FIRST, $minutes, $simple) : [];
            foreach ($this->required($order, $course, $minutes, $simple) as $code) {
                if (str_starts_with($code, 'learn:pisa-')) {
                    $round = PisaRounds::get(substr($code, 11));
                    $lessons = array_merge(array_map(fn ($lesson) => 'learn:maths-' . $lesson, $round->maths), $round->taught, $round->junior);
                    $this->assertNotEmpty(array_intersect($lessons, $taught), "$which: $code");
                }
                $taught[] = $code;
            }
        });
    }

    /** Question of the PISA final exam (pisa_practice_content.json, real_exam) => the activities that teach it. */
    private const EXAM = [
        1 => ['learn:maths-change', 'task:task_2', 'library:task_2'],                  // the price of 4 pens
        2 => ['task:task_1', 'library:task_1'],                                        // a want, not a need
        3 => ['learn:maths-unit', 'task:task_19', 'library:lib_rookie_3'],             // cheaper per egg
        4 => ['task:task_2'],                                                          // a budget's total
        5 => ['learn:maths-part', 'library:task_4'],                                   // the share that goes to rent
        6 => ['learn:maths-pay', 'library:lib_rookie_1', 'task:task_22'],              // net pay
        7 => ['library:task_8', 'library:lib_rookie_4', 'task:task_20'],               // the invoice
        8 => ['learn:maths-discount', 'task:task_21', 'library:lib_rookie_3'],         // 15% off
        9 => ['library:task_6', 'learn:maths-loan'],                                   // a year of interest
        10 => ['learn:maths-compound', 'library:lib_int_4'],                           // interest on interest
        11 => ['learn:maths-excess', 'library:lib_int_11', 'learn:pisa-insurance'],    // the excess
        12 => ['learn:maths-bands', 'library:lib_int_14', 'task:task_28'],             // tax in bands
    ];

    /** Zedville teaches all that PISA asks: in one year, with 45 minutes a month or more; with 30, in the two years. */
    public function test_the_courses_teach_what_the_final_exam_asks(): void
    {
        $exam = json_decode(file_get_contents(database_path('seeders/data/pisa_practice_content.json')), true)['real_exam']['questions'];
        $this->assertCount(count($exam), self::EXAM);
        $missing = fn (array $codes) => array_keys(array_filter(self::EXAM, fn ($taught) => !array_intersect($taught, $codes)));
        foreach ([false, true] as $simple) {
            $years = [];
            foreach (array_keys(AutomationCourses::VISITS) as $minutes) {
                $years['two'][$minutes] = $missing(array_merge($this->required(2, AutomationCourses::FIRST, $minutes, $simple), $this->required(2, AutomationCourses::PISA, $minutes, $simple)));
                $years['only'][$minutes] = $missing($this->required(2, AutomationCourses::ONLY, $minutes, $simple));
                $years['half'][$minutes] = $missing($this->required(2, AutomationCourses::HALF, $minutes, $simple));
            }
            $this->assertSame(['two' => [30 => [8], 45 => [], 60 => []], 'only' => [30 => [10], 45 => [], 60 => []], // half a year has the essentials
                'half' => [30 => [5, 9, 10, 12], 45 => [5, 9, 10], 60 => [5, 9, 10]]], $years);
        }
        // what doesn't fit is there, as Optional
        foreach ([AutomationCourses::ONLY, AutomationCourses::HALF] as $course) {
            $codes = array_merge(...array_map(fn ($n) => array_keys(AutomationCourses::month(2, $course, $n, 30)), range(1, AutomationCourses::last(2, $course))));
            $this->assertSame([], $missing($codes), $course);
        }
    }

    /** «Deberíamos hacer el segundo año de Rookie con un peso mayor en PISA». */
    public function test_the_rookies_years_with_pisa(): void
    {
        $rounds = fn (string $course, int $minutes) => array_values(array_filter($this->required(2, $course, $minutes), fn ($code) => str_starts_with($code, 'learn:pisa-')));
        $counts = [];
        foreach ([AutomationCourses::FIRST, AutomationCourses::PISA, AutomationCourses::ONLY, AutomationCourses::HALF] as $course) {
            foreach (array_keys(AutomationCourses::VISITS) as $minutes) {
                $counts[$course][$minutes] = count($rounds($course, $minutes));
            }
        }
        $this->assertSame(['first' => [30 => 0, 45 => 4, 60 => 10], 'pisa' => [30 => 7, 45 => 10, 60 => 11], 'only' => [30 => 5, 45 => 9, 60 => 13], 'semester' => [30 => 0, 45 => 1, 60 => 6]], $counts);
        // with an hour a month, the two years have the twenty-one
        $this->assertCount(count(PisaRounds::all()), array_unique(array_merge($rounds(AutomationCourses::FIRST, 60), $rounds(AutomationCourses::PISA, 60))));
        // fewer Spending activities, and never more than two of the three in a month
        $this->assertSame([4, 2, 2, 1], array_map(fn ($course) => count(array_filter($this->months(2, $course, 30), fn ($month) => $month[0]['activity'])), array_keys($counts)));
    }

    /** «La Automation puedes hacer cada 3 meses y algunas en optativas»: the Language School's conversations. */
    public function test_a_conversation_every_three_months(): void
    {
        $talks = fn (int $order, string $course, bool $simple) => collect($this->months($order, $course, 45, $simple))
            ->map(fn ($month) => array_filter($month[0]['others'], fn ($code) => str_starts_with($code, 'learn:talk-'), ARRAY_FILTER_USE_KEY));
        foreach (self::LEVELS as $order => $level) {
            foreach (array_keys(AutomationCourses::names($order)) as $course) {
                $native = $talks($order, $course, false);
                $this->assertSame(['optional'], $native->flatMap(fn ($month) => array_values($month))->unique()->values()->all(), "$level, $course");
                $keys = $native->flatMap(fn ($month) => array_keys($month));
                $this->assertSame($keys->unique()->all(), $keys->all(), "$level, $course: none comes twice");
                $this->assertContains($keys->count(), [5, 6], "$level, $course");
                // in simple words the same ones, one of them Required every three months
                $simple = $talks($order, $course, true);
                $this->assertSame($native->map(fn ($month) => array_keys($month))->all(), $simple->map(fn ($month) => array_keys($month))->all());
                $required = $simple->filter(fn ($month) => array_diff($month, ['optional']))->keys()->all();
                $this->assertSame(AutomationCourses::talksIn($order, $course), $required, "$level, $course");
                $this->assertCount($course === AutomationCourses::HALF ? 2 : 3, $required);
                foreach (array_slice($required, 1) as $i => $n) {
                    $this->assertSame(3, $n - $required[$i], "$level, $course");
                }
            }
        }
        // in its two years, a Rookie class has the eight
        $years = $talks(2, AutomationCourses::FIRST, true)->merge($talks(2, AutomationCourses::PISA, true))->flatMap(fn ($month) => array_keys($month));
        $this->assertSame(array_map(fn ($scene) => 'learn:talk-' . $scene, Talks::keys()), collect(Talks::keys())->map(fn ($scene) => 'learn:talk-' . $scene)->filter(fn ($code) => $years->contains($code))->values()->all());
    }

    /** «En Opcionales, para que vean todo lo que hay en la página»: Discover the city, one visit a month (Daniel, 2026-12-29). */
    public function test_a_visit_to_the_city_every_month(): void
    {
        $this->each(function (int $order, string $course, int $minutes, int $visits, string $which, bool $simple) {
            $before = null;
            $seen = [];
            foreach ($this->months($order, $course, $minutes, $simple) as $n => [$month]) {
                $city = array_filter($month['others'], fn ($code) => str_starts_with($code, 'learn:city-'), ARRAY_FILTER_USE_KEY);
                $this->assertSame(['optional'], array_values($city), "$which, month $n");
                $this->assertNotSame($before, key($city), "$which, month $n: the same as last month");
                $seen[] = $before = key($city);
            }
            $this->assertEqualsCanonicalizing(array_map(fn ($key) => 'learn:' . $key, array_keys(CityVisits::KEYS)), array_values(array_unique($seen)), "$which: the four places");
        });
    }

    public function test_a_class_has_the_conversations_of_its_language_level(): void
    {
        $talk = fn (SchoolClass $class, string $month, string $key) => ClassSpendingMonth::where('class_id', $class->id)->where('month', $month)->first()->others['learn:talk-' . $key] ?? null;
        foreach (['standard' => 'optional', 'beginner' => 'required', 'hybrid' => 'required'] as $level => $place) {
            $class = $this->classAt('Rookie', 'Class ' . $level);
            $class->update(['default_language' => 'es', 'language_level' => $level]);
            SpendingAutomation::turnOn($class, 1, Carbon::parse('2027-01-01'));
            $this->assertSame([$place, 'optional'], [$talk($class, '2027-03', 'party'), $talk($class, '2027-01', 'account')], $level);
        }

        // the class's level changes in February: March gets the conversation as Required, and what the class has already stays
        $class = $this->classAt('Rookie', '8A');
        SpendingAutomation::turnOn($class, 2, Carbon::parse('2027-01-01'), null, AutomationCourses::HALF, 45);
        Carbon::setTestNow('2027-02-03 08:00');
        $this->artisan('automation:apply')->assertSuccessful();
        $given = $this->calendar($class);
        $plan = fn () => ClassSpendingMonth::where('class_id', $class->id)->orderBy('month')->get()->map(fn ($row) => [$row->month, $row->number, $row->plan, $row->course, $row->minutes, $row->activity_id, $row->npo_id])->all();
        $before = $plan();
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $tutor->tutoredClasses()->attach($class->id);
        $save = fn (string $level) => $this->actingAs($tutor)->put(route('admin.tutor.class-language', $class->id), ['default_language' => 'es', 'language_level' => $level])->assertSessionHas('success');
        $save('hybrid');
        $this->assertSame(['required-2', 'optional'], [$talk($class, '2027-03', 'jacket'), ClassSpendingMonth::where('class_id', $class->id)->where('month', '2027-03')->first()->others[$this->missionKey('How much is it in other currencies?')]]);
        $this->assertSame([$before, $given], [$plan(), $this->calendar($class)], 'the same plan, and this month as it was');
        $save('beginner');
        $this->assertSame('required-2', $talk($class, '2027-03', 'jacket'));
        $save('standard');
        $this->assertSame('optional', $talk($class, '2027-03', 'jacket'));

        // a month changed by hand stays as the admin left it
        ClassSpendingMonth::where('class_id', $class->id)->where('month', '2027-03')->first()->update(['by_hand' => true]);
        $save('beginner');
        $this->assertSame(['optional', 'required-2'], [$talk($class, '2027-03', 'jacket'), $talk($class, '2027-06', 'fraud')]);
    }

    private function missionKey(string $title): string
    {
        return EasyActivity::where('title', $title)->first()->key();
    }

    public function test_each_visits_activities_open_a_week_after_the_last_ones(): void
    {
        $class = $this->classAt();
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($student);
        $this->actingAs(User::factory()->create(['role' => 1]))->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 2, 'first' => '2027-01', 'course' => 'pisa', 'minutes' => 60])
            ->assertSessionHas('success', '8A: Plan 2 for 60 minutes a month (Second year, with PISA), from January 2027 to June 2027.');
        $row = ClassSpendingMonth::where('month', '2027-01')->first();
        $this->assertSame(['pisa', 60, 3], [$row->course, $row->minutes, $row->visits()]);

        Carbon::setTestNow('2027-01-01 00:05');
        $this->artisan('automation:apply')->assertSuccessful();
        $calendar = $this->calendar($class);
        $this->assertSame(['required', '2027-01-01', '2027-02-01'], $calendar['pisa-statement']);
        $this->assertSame(['required', '2027-01-08', '2027-02-01'], $calendar['library-Module lib_rookie_1']);
        $this->assertSame(['required', '2027-01-15', '2027-02-01'], $calendar['task-Gross and net pay']);
        $this->assertSame(['optional', '2027-01-01', '2027-02-01'], $calendar['Substitute Goods: My Shopping Basket']);
        // the student sees them when they open, and their notices too
        Carbon::setTestNow('2027-01-04 10:00');
        $board = fn () => $this->actingAs($student)->get(route('education.educational_finance_department'))->assertOk();
        $board()->assertSee('PISA: The bank statement')->assertDontSee('Module lib_rookie_1');
        Carbon::setTestNow('2027-01-09 10:00');
        $board()->assertSee('PISA: The bank statement')->assertSee('Module lib_rookie_1')->assertDontSee('Gross and net pay');

        // changed on the 10th: what it has keeps its days; a new one of the first visit opens at once, one of the third with it
        Carbon::setTestNow('2027-01-10 10:00');
        $others = $row->fresh()->others;
        $this->actingAs(User::factory()->create(['role' => 1]))->put(route('admin.spending.automation.update', $class), ['months' => ['2027-01' => ['spending4' => 'high', 'npo_id' => $row->npo_id,
            'others' => $others + ['task:task_1' => 'required', 'task:task_4' => 'required-3']]]])->assertSessionHas('success');
        $calendar = $this->calendar($class);
        $this->assertSame('2027-01-08', $calendar['library-Module lib_rookie_1'][1]);
        $this->assertSame(['2027-01-10', '2027-01-15'], [$calendar['task-Classify Your Salary'][1], $calendar['task-IT TASK 4 Budgeting'][1]]);
        $this->assertSame('2027-01-15', $calendar['task-Gross and net pay'][1]);
    }

    public function test_with_few_days_left_the_visits_are_closer(): void
    {
        $class = $this->classAt();
        SpendingAutomation::turnOn($class, 1, now(), null, AutomationCourses::FIRST, 45); // the 20th: twelve days
        $calendar = $this->calendar($class);
        $this->assertSame(['2026-12-26', '2027-01-01'], array_slice($calendar['Emergency Fund'], 1));
        $this->assertSame(['optional', '2026-12-20', '2027-01-01'], $calendar['pisa-phonepay']);

        // changed the next day: the second visit stays on its day
        Carbon::setTestNow('2026-12-21 10:00');
        $row = ClassSpendingMonth::where('class_id', $class->id)->where('month', '2026-12')->first();
        $this->actingAs(User::factory()->create(['role' => 1]))->put(route('admin.spending.automation.update', $class), ['months' => ['2026-12' => ['spending4' => 'high', 'npo_id' => $row->npo_id,
            'others' => $row->others + ['task:task_4' => 'required-2']]]])->assertSessionHas('success');
        $calendar = $this->calendar($class);
        $this->assertSame(['2026-12-26', '2026-12-26'], [$calendar['Emergency Fund'][1], $calendar['task-IT TASK 4 Budgeting'][1]]);
    }

    /** Begun when the month is ending (Daniel, 2026-12-26): no visit opens after it. */
    public function test_in_the_months_last_week_every_visit_opens_at_once(): void
    {
        foreach (['2026-12-26' => '8A', '2026-12-30' => '8B', '2026-12-31' => '8C'] as $day => $name) {
            Carbon::setTestNow($day . ' 10:00');
            $class = $this->classAt('Rookie', $name);
            SpendingAutomation::turnOn($class, 1, now(), null, 'only', 60);
            $calendar = $this->calendar($class);
            $this->assertGreaterThan(5, count($calendar));
            $this->assertSame([[$day, '2027-01-01']], collect($calendar)->map(fn ($event) => array_slice($event, 1))->unique()->values()->all(), $name);
        }
    }

    public function test_the_admin_sees_each_course_and_copies_a_classs(): void
    {
        [$a, $b] = [$this->classAt('Rookie', '8A'), $this->classAt('Rookie', '8B')];
        $rookie = $a->grade->grade_level_id;
        $this->actingAs(User::factory()->create(['role' => 1]));
        $this->get(route('admin.spending.automation', ['level' => $rookie]))->assertOk()->assertSee('First year of two')->assertSee('30 minutes a month (1 visit)')->assertDontSee('<th>Visit 1', false);
        $this->get(route('admin.spending.automation', ['level' => $rookie, 'course' => 'only', 'minutes' => 60]))->assertOk()->assertSee('<th>Visit 3', false)->assertSee('Where do I put my money?')->assertDontSee('za-chip za-gone', false);
        // half a year is its last six months, with the exam in the last one; the Junior has its own courses, and one that it doesn't have is the first
        $this->get(route('admin.spending.automation', ['level' => $rookie, 'course' => 'semester', 'minutes' => 45]))->assertOk()->assertSee('With five, month 5 is left out.')
            ->assertSee('<td>1. January</td>', false)->assertSee('<td>6. June</td>', false)->assertDontSee('<td>7. ', false)->assertDontSee('za-chip za-gone', false);
        $junior = GradeLevel::where('name', 'Junior')->value('id');
        $this->get(route('admin.spending.automation', ['level' => $junior, 'course' => 'pisa', 'minutes' => 45]))->assertOk()->assertDontSee('Second year, with PISA')->assertSee('Half a school year')
            ->assertSee('<td>10. January</td>', false)->assertSee('<th>Visit 2', false)->assertDontSee('za-chip za-gone', false);
        // a class that reads in simple words has something else in its third month
        $this->get(route('admin.spending.automation', ['level' => $rookie]))->assertOk()->assertSee('Simple words or hybrid')->assertViewHas('plans', fn ($plans) => $plans[1][2]['others']['learn:talk-party'] === 'optional');
        $this->get(route('admin.spending.automation', ['level' => $rookie, 'texts' => 'simple']))->assertOk()->assertSee('A party on a budget')->assertDontSee('za-chip za-gone', false)
            ->assertViewHas('plans', fn ($plans) => $plans[1][2]['others']['learn:talk-party'] === 'required');
        $this->post(route('admin.spending.automation.store'), ['cid' => $a->id, 'plan' => 1, 'first' => '2027-01', 'course' => 'fourth', 'minutes' => 50])->assertSessionHasErrors(['course', 'minutes']);

        $this->post(route('admin.spending.automation.store'), ['cid' => $a->id, 'plan' => 1, 'first' => '2027-01', 'course' => 'only', 'minutes' => 45])->assertSessionHas('success');
        $this->post(route('admin.spending.automation.copy', $a))->assertSessionHas('success');
        $this->assertSame([['only', 45]], ClassSpendingMonth::where('class_id', $b->id)->get()->map(fn ($row) => [$row->course, $row->minutes])->unique()->values()->all());
        $this->get(route('admin.spending.automation', ['level' => $rookie]))->assertOk()->assertSee('45 min, 2 visits')->assertSee('data-position="required-2"', false);
    }
}
