<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\LearningActivityController;
use App\Models\Concerns\OfASchool;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * "If this superadmin enters, he will only see his schools" (Daniel, 2026-12-30): nothing of the school of another one is on any
 * page, and no address nor form changes it. The other school has a row in every table that is of a school or of a person, all with
 * the same number (OTHER) and with a word nobody else has (MARK), so a page or an address made later is looked at too.
 * App\Support\Reach, App\Models\Concerns\OfASchool and App\Http\Middleware\WithinReach.
 */
class ReachTest extends TestCase
{
    use RefreshDatabase;

    private const OTHER = 990001;
    private const MARK = 'Zqxj';

    /** The columns that say whose a row is. */
    private const OF = ['sid', 'school_id', 'cid', 'class_id', 'classId', 'grade_id', 'student_id', 'studentId', 'user_id'];

    /** The same for every school, or of the program itself: their pages are only the Owner's, or have nothing of anybody. */
    private const COMMON = ['activitiestype', 'avatars', 'budget_config', 'city_mall_items', 'email_templates', 'failed_jobs', 'grade_levels', 'groceriesomnivore',
        'groceriespecastarian', 'groceriesvegan', 'groceriesvegetarian', 'grocery_costs', 'jobs', 'login_questions', 'manage_payees_biller', 'mascots', 'order_items',
        'penalty_wants_items', 'products', 'roles', 'room_poster', 'sessions', 'stores', 'supermarketname', 'supermarkets'];

    /** Of a school or of a person, without a model: what asks for them goes through Reach::keep(), or by a person who is looked at first. */
    private const WITHOUT_MODEL = ['activity_completions', 'class_tutor', 'finhero_activity_registry', 'finhero_monthly_settings', 'finhero_student_points',
        'mba_position', 'orders', 'participation_logs', 'privacy_actions', 'student_closet'];

    /** What a row has to say to be among those that wait or are open: that is where it would show. */
    private const SAYS = ['petitions.status' => 'pending', 'city_proposals.status' => 'pending', 'city_proposals.type' => 'quote', 'referendums.status' => 'active', 'autopilot_periods.status' => 'active',
        'salary_bonuses.status' => 'active', 'salary_bonuses.frequency' => 'monthly', 'loans.status' => 'active', 'credit_cards.status' => 'active', 'insurance_policies.status' => 'active',
        'finhero_activity_registry.type' => 'task', 'calendar_events.position' => 'required', 'classes.language_mode' => 'free', 'mba_position.activity_key' => 'mba'];

    /** Pages that show people, classes or schools to whoever has them all. */
    private const SHOWN = ['admin/dashboard', 'admin/student', 'admin/staff', 'admin/school-domain', 'admin/school-forms', 'admin/privacy', 'admin/accounts', 'admin/ledger', 'admin/loans', 'admin/credit-cards',
        'admin/health-insurance', 'admin/activity-fines', 'admin/salary-bonuses', 'admin/autopilot', 'admin/exam-results', 'admin/petition', 'admin/city-proposals', 'admin/referendum', 'admin/calendar',
        'admin/calendar/activities', 'admin/register-students', 'admin/email-campaigns', 'admin/email-campaigns/create', 'admin/login-question/school-month-settings', 'admin/find?q=zqxj',
        'api/admin/calendar-events'];

    /** What the forms of the addresses with a number need, so that they get as far as looking for it. */
    private const FILLED = ['name' => 'Changed', 'title' => 'Changed', 'status' => 'approved', 'confirm' => self::MARK . ' Student', 'reason' => 'A good reason', 'amount' => 5, 'password' => 'a-good-one-22',
        'tutor_feedback' => 'Changed', 'school_name' => 'Changed', 'school_code' => 'CHNG', 'school_domain' => 'changed.test', 'timezone' => 'Europe/Madrid', 'start_month' => 2, 'end_month' => 3,
        'start_date' => '2027-01-10', 'end_date' => '2027-01-20', 'language' => 'de', 'position' => 'optional'];

    private User $admin;
    private SchoolDomain $school;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'name' => 'Ana Prueba', 'promised_at' => now()]);
        foreach (['North School', 'East School'] as $i => $name) {
            $school = SchoolDomain::create(['school_name' => $name, 'school_code' => 'ZED' . $i, 'school_domain' => "zed$i.test", 'super_admin_id' => $this->admin->id]);
            foreach (GradeLevel::orderBy('sort_order')->get() as $level) {
                $grade = Grade::create(['sid' => $school->id, 'name' => 'Grade ' . $level->name, 'grade_level_id' => $level->id]);
                $class = SchoolClass::create(['sid' => $school->id, 'name' => 'Class ' . $level->name, 'grade_id' => $grade->id]);
                User::factory()->create(['role' => 4, 'sid' => $school->id, 'grade' => $class->id, 'name' => 'Leo ' . $level->name]);
            }
            $i === 0 && $this->school = $school;
        }
        $this->otherSchool();
    }

    /** @return array<string, array<int, object>> the tables with something of a school or of a person, with their columns */
    private function tables(): array
    {
        return collect(DB::select('select table_name t, column_name c, data_type d, column_type y, is_nullable n, character_maximum_length l, extra e from information_schema.columns where table_schema = database()'))
            ->groupBy('t')->filter(fn ($columns, $table) => !in_array($table, self::COMMON, true) && $columns->pluck('c')->intersect(self::OF)->isNotEmpty())->map->all()->all();
    }

    /** The school of another Super Admin, with a row in every table. */
    private function otherSchool(): void
    {
        $ben = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'name' => self::MARK . ' Admin', 'promised_at' => now()]);
        $id = self::OTHER;
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('school_domains')->insert(['id' => $id, 'school_name' => self::MARK . ' School', 'school_code' => self::MARK, 'school_domain' => 'zqxj.test', 'super_admin_id' => $ben->id]);
        DB::table('grades')->insert(['id' => $id, 'sid' => $id, 'name' => self::MARK . ' Grade', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        DB::table('classes')->insert(['id' => $id, 'sid' => $id, 'name' => self::MARK . ' Class', 'grade_id' => $id, 'classCode' => 'ZQXJCL']);
        foreach (GradeLevel::where('name', '!=', 'Rookie')->pluck('id') as $level) {   // and a class of every other level
            $grade = DB::table('grades')->insertGetId(['sid' => $id, 'name' => self::MARK . ' Grade ' . $level, 'grade_level_id' => $level]);
            DB::table('classes')->insert(['sid' => $id, 'name' => self::MARK . ' Class ' . $level, 'grade_id' => $grade, 'classCode' => 'ZQXJ0' . $level]);
        }
        User::factory()->create(['id' => $id, 'role' => 4, 'sid' => $id, 'grade' => $id, 'name' => self::MARK . ' Student', 'email' => 'zqxj@zqxj.test', 'nickname' => self::MARK]);
        User::factory()->create(['id' => $id + 1, 'role' => 3, 'sid' => $id, 'name' => self::MARK . ' Tutor']);
        User::factory()->create(['id' => $id + 2, 'role' => 2, 'sid' => $id, 'name' => self::MARK . ' School Admin']);

        foreach ($this->tables() as $table => $columns) {
            if (in_array($table, ['users', 'classes', 'grades'], true)) {
                continue;
            }
            DB::table($table)->insert(collect($columns)->mapWithKeys(fn ($column) => [$column->c => $this->value($table, $column)])->all());
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    private function value(string $table, object $column)
    {
        $name = $column->c;
        $number = in_array($column->d, ['int', 'bigint', 'smallint', 'tinyint', 'mediumint', 'decimal', 'float', 'double', 'year'], true);

        return match (true) {
            isset(self::SAYS["$table.$name"]) => self::SAYS["$table.$name"],
            $name === 'id' || in_array($name, self::OF, true) || ($number && (str_ends_with($name, '_by') || in_array($name, ['person', 'impersonated_id', 'recipient_id', 'school_form_id'], true))) => self::OTHER,
            str_starts_with($column->y, 'enum(') => explode("'", $column->y)[1],
            $name === 'year' => now()->year,
            $number => 1,
            in_array($name, ['start', 'start_date', 'created_at', 'updated_at', 'sent_at', 'earned_at', 'completed_at', 'transaction_date'], true) => now()->subDay()->startOfDay(),
            in_array($name, ['end', 'end_date', 'expires_at', 'extended_to'], true) => now()->addDays(9)->startOfDay(),
            in_array($column->d, ['date', 'datetime', 'timestamp', 'time'], true) => $column->n === 'YES' ? null : now()->startOfDay(),   // closed, answered or signed: not yet
            $name === 'month' || $name === 'first_month' => now()->format('Y-m'),
            $column->d === 'longtext' => json_encode([self::MARK]),
            in_array($name, ['language', 'default_language'], true) => 'en',
            default => Str::limit(self::MARK . ' ' . $table . ' ' . $name, (int) min($column->l ?: 60, 60), ''),
        };
    }

    /** Everything there is of the other school, to see that it is the same afterwards: nothing changed, nothing gone and nothing more. */
    private function snapshot(): array
    {
        return collect($this->tables())->map(fn ($columns, $table) => DB::table($table)->where(function ($q) use ($columns) {
            foreach ($columns as $column) {
                in_array($column->c, [...self::OF, 'id'], true) && $q->orWhereIn($column->c, [self::OTHER, self::OTHER + 1, self::OTHER + 2]);
            }
        })->get()->map(fn ($row) => json_encode($row))->sort()->values()->all())->put('school_domains', DB::table('school_domains')->where('id', self::OTHER)->get()->map(fn ($row) => json_encode($row))->all())->all();
    }

    /** @return \Illuminate\Support\Collection<int, \Illuminate\Routing\Route> the addresses of the Admin that aren't only the Owner's */
    private function routes(string ...$methods)
    {
        return collect(Route::getRoutes()->getRoutes())->filter(fn ($route) => in_array('admin', $route->gatherMiddleware(), true)
            && !in_array('role:owner', $route->gatherMiddleware(), true) && array_intersect($methods, $route->methods()))->values();
    }

    /** A new table says whose its rows are: with the trait in its model, or in one of the two lists above. */
    public function test_every_table_of_a_school_or_of_a_person_is_limited(): void
    {
        $models = [];
        foreach (glob(app_path('Models/*.php')) as $file) {
            $class = 'App\\Models\\' . basename($file, '.php');
            if (is_subclass_of($class, Model::class) && !(new \ReflectionClass($class))->isAbstract()) {
                $models[(new $class)->getTable()][] = $class;
            }
        }
        $free = collect($this->tables())->keys()->reject(fn ($table) => in_array($table, self::WITHOUT_MODEL, true)
            || (isset($models[$table]) && collect($models[$table])->every(fn ($class) => in_array(OfASchool::class, class_uses_recursive($class), true))));
        $this->assertSame([], $free->values()->all(), 'The model of a new table with the school, the class or the person of each row uses App\Models\Concerns\OfASchool.');
        // and a model that uses it says by which of its columns
        foreach (collect($models)->flatten()->filter(fn ($class) => in_array(OfASchool::class, class_uses_recursive($class), true)) as $class) {
            $columns = DB::getSchemaBuilder()->getColumnListing((new $class)->getTable());
            $this->assertSame([], array_diff(array_keys($class::REACH), $columns), $class);
        }
    }

    /** @return array<string, array{0: bool}> */
    public function whether(): array
    {
        return ['with every school of theirs' => [false], 'with one of them open' => [true]];
    }

    /** @dataProvider whether */
    public function test_nothing_of_another_school_is_on_any_page(bool $open): void
    {
        $this->actingAs($this->admin)->withSession(['selected_school' => $open ? $this->school->id : null]);
        $sections = array_keys(LearningActivityController::SECTIONS);
        $levels = GradeLevel::orderBy('sort_order')->pluck('id')->all();
        // each address once and, those of a level, with each level
        $pages = $this->routes('GET')->reject(fn ($route) => str_contains(str_replace('{section}', '', $route->uri()), '{'))
            ->flatMap(fn ($route) => collect(str_contains($route->uri(), '{section}') ? array_map(fn ($section) => str_replace('{section}', $section, $route->uri()), $sections) : [$route->uri()])
                ->flatMap(fn ($uri) => in_array('admin.level', $route->gatherMiddleware(), true) ? array_map(fn ($level) => "$uri?level=$level", $levels) : [$uri]))
            ->merge(array_map(fn ($level) => 'admin/levels/' . $level, $levels));
        $this->assertGreaterThan(130, $pages->count());
        $before = $this->snapshot();
        // of the tutors, of the school, about a class that has to be said, once promised, and inside a school
        $other = ['admin/my-students' => 403, 'admin/extensions' => 403, 'admin/data-protection' => 404, 'admin/class-months' => 404, 'admin/promise' => 302];

        [$wrong, $opened] = [[], []];
        foreach ($pages as $page) {
            $answer = $this->get('/' . $page);
            $opened[strtok($page, '?')][] = $answer->status();
            $look = [$answer->getContent()];
            if (str_contains($answer->getContent(), 'name="search"') || in_array($page, ['admin/find', 'admin/student'], true)) {
                // what looks for somebody, looks for the word nobody else has
                $look[] = str_ireplace(['value="' . self::MARK . '"', '«' . self::MARK . '»', 'search=' . self::MARK], '', $this->get('/' . $page . '?' . http_build_query(['q' => self::MARK, 'search' => self::MARK]))->getContent());
            }
            foreach ($look as $html) {
                if (($at = stripos($html, self::MARK)) !== false) {
                    $wrong[$page] = 'shows ' . preg_replace('/\s+/', ' ', substr($html, max(0, $at - 80), 160));
                }
            }
        }
        $this->assertSame([], $wrong);
        // every page has opened: those of a level, in the levels that have it
        $this->assertSame([], array_filter($opened, fn ($statuses, $page) => !in_array($other[$page] ?? 200, $statuses, true) || array_diff($statuses, [$other[$page] ?? 200, 404]), ARRAY_FILTER_USE_BOTH));
        $this->assertSame($before, $this->snapshot());
    }

    /** So that the test above can fail: to the Owner, the other school shows in the same pages. */
    public function test_the_owner_does_see_it_in_those_pages(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_OWNER]))->withSession(['selected_school' => null]);
        $blind = [];
        foreach (self::SHOWN as $page) {
            $answer = $this->get('/' . $page);
            if (stripos($answer->getContent(), self::MARK) === false || $answer->status() !== 200) {
                $blind[$page] = $answer->status() . ' ' . $answer->exception?->getMessage();
            }
        }
        $this->assertSame([], $blind);
    }

    /** An address with the number of something of another school finds nothing, whatever is sent with it. */
    public function test_no_address_opens_nor_changes_anything_of_another_school(): void
    {
        $before = $this->snapshot();
        $this->actingAs($this->admin)->withSession(['selected_school' => null]);
        $section = array_key_first(LearningActivityController::SECTIONS);
        $answers = [];
        foreach ($this->routes('GET', 'POST', 'PUT', 'PATCH', 'DELETE')->filter(fn ($route) => str_contains($route->uri(), '{')) as $route) {
            $address = str_replace(['{section}', '{key}', '{do}', '{batch}'], [$section, 'bags', 'now', self::MARK . ' autopilot_periods batch_id'], $route->uri());
            if (!str_contains($address, '{') && str_contains($route->uri(), '{section}')) {
                continue;   // a page, seen above, and its form, below
            }
            $address = preg_replace('/\{\w+\??\}/', (string) self::OTHER, $address);
            foreach (array_intersect(['GET', 'POST', 'PUT', 'DELETE'], $route->methods()) as $method) {
                session()->forget(['error', 'success', 'errors']);
                $answer = $this->call($method, '/' . $address, $method === 'GET' ? [] : self::FILLED);
                $this->assertStringNotContainsStringIgnoringCase(self::MARK, $answer->getContent(), $address);
                // refused, or a page that says that there is no such thing: never because something else was missing in the form
                $answers["$method $address"] = match (true) {
                    in_array($answer->status(), [403, 404], true) => 'refused',
                    $answer->status() === 302 && str_contains((string) session('error'), 'not found') => 'refused',
                    default => $answer->status() . ' ' . (session('errors')?->first() ?? session('error') ?? session('success')),
                };
            }
        }
        $this->assertGreaterThan(70, count($answers));
        $this->assertSame([], array_filter($answers, fn ($said) => $said !== 'refused'));
        $this->assertSame($before, $this->snapshot());
    }

    /** Nor does a form that names it: the school, the class, the grade or the person of another one. */
    public function test_no_form_gives_anything_to_another_school(): void
    {
        $before = $this->snapshot();
        $this->actingAs($this->admin)->withSession(['selected_school' => null]);
        $forms = $this->routes('POST', 'PUT')->map(fn ($route) => [in_array('POST', $route->methods(), true) ? 'POST' : 'PUT', str_replace('{section}', array_key_first(LearningActivityController::SECTIONS), $route->uri())])
            ->reject(fn ($form) => str_contains($form[1], '{') || $form[1] === 'admin/promise');
        $this->assertGreaterThan(30, $forms->count());
        foreach ($forms as [$method, $address]) {
            foreach ([['class_id' => self::OTHER], ['cid' => 'class:' . self::OTHER], ['cid' => 'grade:' . self::OTHER], ['classes' => [self::OTHER]], ['student_id' => self::OTHER], ['sid' => self::OTHER], ['school_id' => self::OTHER], ['scope_school_id' => self::OTHER], ['user_ids' => [self::OTHER]]] as $names) {
                $this->assertSame(404, $this->call($method, '/' . $address, $names)->status(), $address . ' ' . json_encode($names));
            }
            // the number as the name of a field: the months of each school, the language of each student, the grades that move up
            $this->call($method, '/' . $address, collect(['schools', 'grades', 'students'])->mapWithKeys(fn ($name) => [$name => [self::OTHER => ['start_month' => 3, 'end_month' => 5, 'language' => 'de', 'level' => 'beginner', 'move' => 1, 'name' => 'Changed', 'level_id' => GradeLevel::value('id')]]])->all());
        }
        $this->assertSame($before, $this->snapshot());
        // the class of another one between two of theirs
        $mine = SchoolClass::query()->pluck('id')->take(2)->all();
        $this->post(route('admin.learning.store', array_key_first(LearningActivityController::SECTIONS)), ['classes' => [$mine[0], self::OTHER, $mine[1]]])->assertNotFound();
        $this->getJson('/admin/class-months?class=' . $mine[0] . ',' . self::OTHER)->assertDontSee(self::MARK);
    }

    /** The other side: with the number of something of theirs, the same addresses open. */
    public function test_what_is_theirs_opens(): void
    {
        $class = SchoolClass::where('sid', $this->school->id)->firstOrFail();
        $student = User::where('grade', $class->id)->firstOrFail();
        $this->actingAs($this->admin);
        foreach (["admin/grades/{$class->grade_id}/general-information", "admin/student/details/{$student->id}", "admin/student/{$student->id}/data", "admin/finhero/student/{$student->id}",
            "admin/badges/student/{$student->id}/view", "admin/register-students/{$class->id}/sheet", "admin/register-students?class={$class->id}", "admin/class-months?class={$class->id}",
            "admin/dashboard?school={$this->school->id}"] as $address) {
            $this->assertContains($this->get('/' . $address)->status(), [200, 302], $address);
        }
        $this->put("/admin/grades/{$class->grade_id}", ['name' => 'Grade 7 new', 'grade_level_id' => $class->grade->grade_level_id])->assertSessionHasNoErrors();
        $this->assertSame('Grade 7 new', $class->grade->fresh()->name);
    }

    /** Nobody else has a limit here: the Owner, the school's own people in their pages, and what runs by itself every night. */
    public function test_only_a_super_admin_has_this_limit(): void
    {
        $all = DB::table('users')->count();
        $this->assertSame($all, User::count());   // nobody is logged in: a command
        $this->actingAs(User::factory()->create(['role' => User::ROLE_OWNER]));
        $this->assertSame($all + 1, User::count());
        $this->actingAs($this->admin);
        $this->assertSame(11, User::count());     // ten students, and themself
        $this->assertSame(0, User::whereKey(self::OTHER)->update(['name' => 'Changed']));
        $this->assertSame(self::MARK . ' Student', DB::table('users')->where('id', self::OTHER)->value('name'));
        $this->assertTrue(User::anywhere()->where('email', 'zqxj@zqxj.test')->exists());   // so that an e-mail is only once in Zedville
    }
}
