<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\LearningActivityController;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Support\AdminHelp;
use App\Support\AdminMap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * The Admin organised for somebody who begins (Daniel, 2026-12-30: «se puede organizar todo mejor para una persona que empieza,
 * que sea más intuitiva e informativa … sin perder nada en el camino»). App\Support\AdminMap has every page once, and the menu,
 * the titles, the search box, the page of each level and Help read it: so a new page is written there, or the test of the
 * addresses fails.
 */
class AdminMapTest extends TestCase
{
    use RefreshDatabase;

    /** What each role had in the menu and on the Dashboard before 2026-12-30: all of it has to be there still. The Super Admin of then is the Owner. */
    private const OLD = [
        'owner' => ['dashboard', 'school-forms', 'mail-sender', 'privacy', 'school-domain', 'grades', 'grade', 'student', 'register-students', 'staff', 'role', 'email-templates',
            'email-campaigns', 'accounts', 'ledger', 'salary-bonuses', 'loans', 'health-insurance', 'credit-cards', 'activity-fines', 'pisa', 'exam-results', 'education/poster',
            'curriculum', 'finhero/point-defaults', 'city-map', 'education/city-mall', 'education/city-mall-store', 'education/supermarket-store-names', 'education/supermarket',
            'npos', 'wellbeing', 'referendum', 'petition', 'calendar', 'profile', 'autopilot', 'login-question/school-month-settings'],
        'school' => ['dashboard', 'grades', 'grade', 'student', 'register-students', 'staff', 'salary-bonuses', 'exam-results', 'calendar', 'data-protection', 'profile', 'autopilot',
            'login-question/school-month-settings'],
        'tutor' => ['dashboard', 'my-students', 'extensions', 'learning/economics', 'salary-bonuses', 'loans', 'health-insurance', 'credit-cards', 'activity-fines', 'exam-results',
            'referendum', 'petition', 'calendar', 'profile', 'autopilot'],
    ];

    /** Of that, what is the same for every school: a Super Admin, who looks after some of them, doesn't have it (Daniel, 2026-12-30). */
    private const ONLY_THE_OWNER = ['mail-sender', 'role', 'email-templates', 'pisa', 'education/poster', 'curriculum', 'finhero/point-defaults', 'city-map', 'education/city-mall',
        'education/city-mall-store', 'education/supermarket-store-names', 'education/supermarket', 'npos', 'wellbeing', 'login-question'];

    /** And in the group of each level; the numbers, the levels that had it. */
    private const OLD_LEVEL = ['spending/automation' => [1, 2], 'education/spending-activity' => [1, 5], 'spending/shopping-lists' => [1, 5], 'spending/plans' => [1, 5],
        'education/emergency-fund-account' => [1, 5], 'education/donation' => [1, 5], 'intermediate/setup' => [3, 3], 'emergencies' => [3, 5], 'level-features' => [1, 5],
        'finhero/activities' => [1, 5], 'finhero/task-activities' => [1, 5], 'login-question' => [1, 5], 'engagement/substitute-goods' => [1, 5],
        'engagement/easy-activities' => [1, 5], 'money-factory' => [1, 5], 'hybrid/activities' => [1, 5]];

    /** What the old menus called what now has another name: whoever writes it in the search box still finds the page. */
    private const OLD_NAMES = ['School Domain' => 'schools', 'School User' => 'staff', 'Role' => 'roles', 'Mail Box' => 'mailbox', 'E-mails' => 'mailbox', 'Email Templates' => 'templates',
        'Email Campaigns' => 'campaigns', 'Reverse / Adjust' => 'ledger', 'PISA' => 'pisa-levels', 'Poster room' => 'posters', 'FinHero Point Defaults' => 'points', 'Store' => 'stores',
        'Supermarket Stores' => 'supermarket-stores', 'Supermarket Products' => 'supermarket', 'NPOs' => 'npos', 'Civic Chamber Referendums' => 'referendums',
        'Civic Chamber Petitions' => 'petitions', 'Autopilot' => 'autopilot', 'Months and holidays' => 'year', 'Needs, Wants & Savings Match' => 'finhero', 'Academy' => 'academy'];

    /** The addresses that aren't a page of the menu: the page they hang from, or null for what only answers other pages. */
    private const NOT_PAGES = [
        'admin/badges/class-summary' => null, 'admin/calendar/activities' => null, 'admin/class-list' => null, 'admin/class-months' => null, 'admin/education/products-list' => null, 'admin/education/store-list' => null,
        'admin/education/supermarket-list' => null, 'admin/find' => null, 'admin/find/index' => null, 'admin/finhero/class-summary' => null, 'admin/finhero/settings' => null,
        'admin/password-help' => null, 'admin/promise' => null,
        'admin/city-map/streets' => 'map', 'admin/education/monthly-budget-activity' => 'finhero', 'admin/email-campaigns/create' => 'campaigns', 'admin/email-templates/create' => 'templates',
        'admin/referendum/create' => 'referendums', 'admin/wellbeing/create' => 'wellbeing',
        // the older form of the Spending activities, for the links that may still go there
        'admin/education/high-budget-activity' => null,
    ];

    private SchoolDomain $school;

    protected function setUp(): void
    {
        parent::setUp();
        $this->school = SchoolDomain::create(['school_name' => 'Zedville Academy', 'school_code' => 'ZEDM', 'school_domain' => 'zedm.test']);
    }

    /** Somebody of the school, or who looks after it; the tutor has a class of the Rookie and one of the Advance, so also the economics. */
    private function person(string $role): User
    {
        $user = User::factory()->create(['role' => ['owner' => User::ROLE_OWNER, 'super' => User::ROLE_SUPER_ADMIN, 'school' => 2, 'tutor' => 3][$role],
            'sid' => in_array($role, ['school', 'tutor'], true) ? $this->school->id : null, 'promised_at' => $role === 'super' ? now() : null]);
        if ($role === 'super') {
            $this->school->update(['super_admin_id' => $user->id]);
        }
        foreach ($role === 'tutor' ? ['Rookie', 'Advance'] : [] as $level) {
            $grade = Grade::create(['sid' => $this->school->id, 'name' => 'Grade ' . $level, 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);
            SchoolClass::create(['sid' => $this->school->id, 'name' => 'Class ' . $level, 'grade_id' => $grade->id])->tutors()->attach($user->id);
        }
        $this->actingAs($user)->withSession(['selected_school' => $this->school->id]);

        return $user;
    }

    /** @return string[] the addresses a piece of a page links to */
    private function links(string $html): array
    {
        preg_match_all('~<a\b[^>]*\bhref="([^"]+)"~', $html, $found);

        return array_map('html_entity_decode', $found[1]);
    }

    public function test_nothing_of_the_old_menus_and_dashboards_is_lost(): void
    {
        foreach (self::OLD + ['super' => array_diff(self::OLD['owner'], self::ONLY_THE_OWNER)] as $role => $addresses) {
            $this->person($role);
            // in the menu, in the everyday things of the Dashboard or in the list of every page of Help
            $links = array_merge($this->links($this->get('/admin/dashboard')->assertOk()->getContent()), $this->links($this->get('/admin/help')->assertOk()->getContent()));
            $lost = array_diff(array_map(fn ($address) => url('admin/' . $address), $addresses), array_map(fn ($link) => strtok($link, '?'), $links));
            $this->assertSame([], array_values($lost), $role);

            foreach (in_array($role, ['owner', 'super'], true) ? range(1, 5) : [] as $order) {
                $level = GradeLevel::where('sort_order', $order)->firstOrFail();
                $all = self::OLD_LEVEL + collect(LearningActivityController::SECTIONS)->mapWithKeys(fn ($levels, $section) => ['learning/' . $section => $levels])->all();
                $has = array_keys(array_filter($all, fn ($levels) => $order >= $levels[0] && $order <= $levels[1]));
                $has = array_map(fn ($address) => url('admin/' . $address) . '?level=' . $level->id, $role === 'owner' ? $has : array_diff($has, self::ONLY_THE_OWNER));
                $lost = array_diff($role === 'owner' ? [...$has, url("admin/curriculum/levels/{$level->id}/categories")] : $has, $links);
                $this->assertSame([], array_values($lost), $level->name);
            }
        }
    }

    public function test_every_page_of_the_admin_is_in_the_map(): void
    {
        $pages = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => in_array('GET', $route->methods(), true) && str_starts_with($route->uri(), 'admin/') && !str_contains($route->uri(), '{'))->map->uri();
        $forgotten = $pages->diff(AdminMap::addresses())->diff(array_keys(self::NOT_PAGES))->values()->all();
        $this->assertSame([], $forgotten, 'A new page of the Admin is written in App\Support\AdminMap: then it is in the menu, in the search box and in Help, and has its title. '
            . 'If it only answers another page, in NOT_PAGES of this test.');
        // and nothing in the map leads nowhere
        foreach (AdminMap::addresses() as $address) {
            $this->assertNotNull(Route::getRoutes()->match(Request::create($address)), $address);
        }
    }

    /** @return array<string, array{0: string}> */
    public function roles(): array
    {
        return ['the Owner' => ['owner'], 'a Super Admin' => ['super'], 'the School Admin' => ['school'], 'the tutor' => ['tutor']];
    }

    /** @dataProvider roles */
    public function test_each_page_opens_with_its_name_and_what_it_is_for(string $role): void
    {
        $user = $this->person($role);
        $pages = AdminMap::everything($user)->flatMap->pages->concat([AdminMap::page('dashboard', $user), AdminMap::page('help', $user)]);
        $this->assertGreaterThan(['owner' => 60, 'super' => 45, 'school' => 15, 'tutor' => 15][$role], $pages->count());
        $this->assertSame([], $pages->countBy('key')->filter(fn ($times) => $times > 1)->keys()->all(), 'once each');

        foreach ($pages as $page) {
            if ($page->blank) {
                $this->get($page->url)->assertRedirectContains('/school-contract/'); // the school's contract, a page of its own
                continue;
            }
            $html = $this->get($page->url)->assertOk()->getContent();
            $this->assertSame(1, preg_match_all('~<h1\b[^>]*>(.*?)</h1>~s', $html, $titles), $page->key . ': one title');
            $this->assertStringStartsWith($page->name, trim(html_entity_decode(strip_tags($titles[1][0]))), $page->key);
            $this->assertStringContainsString('<title>' . e($page->name), $html, $page->key);
            // where it is in the menu: marked once, in a group that is open
            $menu = strstr(strstr($html, 'id="adminMenu"'), '</nav>', true);
            if (str_contains($menu, 'href="' . e($page->url) . '"')) {
                $this->assertSame(1, substr_count($menu, 'aria-current="page"'), $page->key);
            }
            if ($page->key !== 'dashboard') {
                $this->assertStringContainsString('class="zvw-path"', $html, $page->key);
            }
            // the Dashboard and the calendar say it by themselves
            if (!in_array($page->key, ['dashboard', 'calendar'], true)) {
                $this->assertTrue(str_contains($html, '<p class="zv-what">' . e($page->what)), $page->key);
            }
        }
    }

    public function test_the_pages_that_hang_from_another_say_so(): void
    {
        $user = $this->person('owner');
        foreach (array_filter(self::NOT_PAGES) as $address => $key) {
            $page = AdminMap::page($key, $user);
            $html = $this->get($address)->assertOk()->assertSeeInOrder($address === 'admin/education/monthly-budget-activity'
                ? ['class="zvw-path"', '<h1 class="zv-title">' . $page->name] // the same page, in another tab
                : ['class="zvw-path"', '<a href="' . $page->url . '">' . e($page->name) . '</a>', '<h1 class="zv-title">'], false)->getContent();
            $this->assertSame(1, substr_count($html, '<h1'), $address);
        }
        $this->get('admin/referendum/create')->assertSeeInOrder(['class="zvw-path"', '>City Hall<', '>Referendums</a>'], false);
    }

    /** Nobody is offered, nor can open, what isn't theirs. */
    public function test_what_is_not_theirs_is_neither_offered_nor_open(): void
    {
        foreach (['owner', 'super', 'school', 'tutor'] as $role) {
            $user = $this->person($role);
            $links = array_map(fn ($link) => strtok($link, '?'), array_merge($this->links($this->get('/admin/dashboard')->getContent()), $this->links($this->get('/admin/help')->getContent())));
            foreach (AdminMap::addresses() as $key => $address) {
                if (!AdminMap::page($key, $user)) {
                    $this->assertNotContains(url($address), $links, "$role: $key");
                    $this->assertContains($this->get($address)->status(), [302, 403, 404], "$role: $key");
                }
            }
        }
    }

    /** «Solo lo que él puede cambiar» (Daniel, 2026-12-22) is the School Admin's menu; what they only look at is in Help and in the search box. */
    public function test_a_school_admin_finds_what_they_only_look_at_in_help_and_not_in_the_menu(): void
    {
        $user = $this->person('school');
        $help = $this->get('/admin/help')->assertOk()->assertSee('Only to look at')->getContent();
        $menu = strstr(strstr($help, 'id="adminMenu"'), '</nav>', true);
        foreach (['accounts', 'activity-fines', 'loans', 'health-insurance', 'credit-cards', 'referendum', 'petition'] as $address) {
            $this->assertNotContains(url('admin/' . $address), $this->links($menu));
            $this->assertContains(url('admin/' . $address), $this->links($help));
        }
        $this->assertContains('Loans', array_column($this->getJson(route('admin.find.index'))->json(), 'n'));
        $this->assertTrue(AdminMap::page('petitions', $user)->look);
        $this->get('/admin/petition')->assertOk()->assertSee('The tutors answer them.');
    }

    public function test_the_search_box_finds_a_page_by_the_name_it_used_to_have(): void
    {
        $user = $this->person('owner');
        $index = collect($this->getJson(route('admin.find.index'))->assertOk()->json());
        $plain = fn (?string $text) => str_replace('-', '', Str::lower(Str::ascii((string) $text)));
        // as public/asset/admin/js/zv-admin.js looks for it: every word written, or its singular, is the beginning of one of the page's
        $finds = fn (string $words) => $index->filter(fn ($row) => collect(preg_split('/[^\p{L}\p{N}]+/u', $plain($words), -1, PREG_SPLIT_NO_EMPTY))
            ->every(fn ($word) => Str::contains(' ' . str_replace('(', ' ', $plain($row['n'] . ' ' . ($row['w'] ?? '') . ' ' . ($row['l'] ?? '') . ' ' . ($row['g'] ?? ''))),
                array_map(fn ($one) => ' ' . $one, strlen($word) > 4 ? [$word, preg_replace('/s$/', '', $word), preg_replace('/es$/', '', $word)] : [$word]))))->pluck('n');

        foreach (self::OLD_NAMES as $old => $key) {
            $this->assertContains(AdminMap::name($key), $finds($old), $old);
        }
        // in one's own words, and in Spanish
        foreach (['holidays' => 'School year and holidays', 'vacaciones' => 'School year and holidays', 'multa' => 'Activity fines', 'contraseña' => 'A student has forgotten the password',
            'registrar alumnos' => 'Register students', 'student registration' => 'Register students', 'mood' => 'Schools', 'enfermo' => 'Absences (Autopilot)',
            'multas' => 'Activity fines', 'taxes' => 'Level features', 'email' => 'The mailbox', 'sign-up' => 'Register students'] as $words => $name) {
            $this->assertContains($name, $finds($words), $words);
        }
        // every page and every question, and each page of the levels with its levels
        $this->assertSame(AdminMap::everything($user)->flatMap->pages->count() + 2 + AdminHelp::for($user)->count(), $index->count());
        $this->assertSame(['Junior', 'Rookie'], array_column($index->firstWhere('n', 'Automation')['v'], 0));
    }

    /** @dataProvider lookers */
    public function test_the_page_of_a_level_says_what_each_thing_is_for(string $role): void
    {
        $this->person($role);
        $grade = Grade::create(['sid' => $this->school->id, 'name' => 'Grade 8', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        SchoolClass::create(['sid' => $this->school->id, 'name' => 'Class 8R', 'grade_id' => $grade->id]);

        foreach (GradeLevel::orderBy('sort_order')->get() as $level) {
            $page = $this->get(route('admin.levels.show', $level->id))->assertOk()->assertSee('What this level teaches');
            foreach (AdminMap::level($level, auth()->user())->parts as $part => $pages) {
                $page->assertSee($part);
                foreach ($pages as $one) {
                    $page->assertSee('<a href="' . e($one->url) . '"><b>' . e($one->name) . '</b><span>' . e($one->what) . '</span></a>', false);
                }
            }
            $rookie = $level->name === 'Rookie';
            $rookie ? $page->assertSee('Class 8R')->assertSee('gives a grade or a class its whole year at once') : $page->assertDontSee('Class 8R');
            // the same page of the other levels, at the top
            $page->assertSeeInOrder(['class="zvw-levels"', ...GradeLevel::orderBy('sort_order')->pluck('id')->map(fn ($id) => route('admin.levels.show', $id))], false);
        }
        $this->actingAs($this->person('school'))->get(route('admin.levels.show', $grade->grade_level_id))->assertForbidden();
    }

    /** @return array<string, array{0: string}> */
    public function lookers(): array
    {
        return ['the Owner' => ['owner'], 'a Super Admin' => ['super']];
    }

    /** The steps of Help name the buttons as they are written on the pages, and their links open. */
    public function test_help_names_buttons_that_are_really_there(): void
    {
        $written = collect([resource_path('views/admin'), resource_path('views/tutor'), resource_path('views/layouts'), resource_path('views/auth'), resource_path('views/partials'), lang_path('en')])
            ->flatMap(fn ($folder) => File::allFiles($folder))->map(fn ($file) => $file->getContents())->implode("\n");
        $written = preg_replace('/\s+/', ' ', str_replace(["\\'", '&amp;'], ["'", '&'], $written));

        foreach (['owner', 'super', 'school', 'tutor'] as $role) {
            $user = $this->person($role);
            foreach (AdminHelp::for($user) as $one) {
                $steps = implode(' ', array_map('strval', $one->steps));
                $this->assertDoesNotMatchRegularExpression('/[{}]|\*\*/', $steps, $one->key);
                $this->assertNotEmpty($one->steps, $one->key);
                preg_match_all('~<b>(.+?)</b>~', $steps, $buttons);
                foreach ($buttons[1] as $button) {
                    $this->assertStringContainsString(html_entity_decode($button, ENT_QUOTES), $written, "$role, $one->key: «{$button}»");
                }
                foreach ($this->links($steps) as $link) {
                    $this->get($link)->assertOk();
                }
            }
        }
    }
}
