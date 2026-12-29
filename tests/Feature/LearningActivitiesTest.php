<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\CalendarEvent;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\AdminCalendar;
use App\Support\CalendarLink;
use App\Support\CalendarTitle;
use App\Support\Learning;
use App\Support\Tariffs;
use App\Support\TradeRoutes;
use App\Support\TransactionText;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * What is learned by playing and practising (Daniel, 2026-12-25): the Holistonomy games - «puedes presentarlo como
 * juegos con sus nombres ... debería poder ponerlo como actividad en Educational, es decir, en Admin» - and the
 * engine they share with the maths and the graphs: given to a class on its calendar, done piece by piece.
 */
class LearningActivitiesTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-10 10:00');
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
        parent::tearDown();
    }

    private function classAt(string $level = 'Rookie', array $class = []): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . ' ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);

        return SchoolClass::create($class + ['sid' => '1', 'name' => 'C' . $grade->id, 'grade_id' => $grade->id]);
    }

    private function student(SchoolClass $class, array $attributes = []): User
    {
        $user = User::factory()->create($attributes + ['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($user);

        return $user;
    }

    private function give(SchoolClass $class, string $key, string $position = 'required', string $first = '2026-12-01', string $last = '2026-12-31'): CalendarEvent
    {
        return LearningActivities::give($class, $key, $position, Carbon::parse($first), Carbon::parse($last));
    }

    private function play(User $student, string $key, string ...$pieces)
    {
        foreach ($pieces as $piece) {
            $answer = $this->actingAs($student)->postJson(route('holistonomy.piece', substr($key, 5)), ['piece' => $piece])->assertOk();
        }

        return $answer;
    }

    private function done(User $student, CalendarEvent $event): bool
    {
        return DB::table('activity_completions')->where('student_id', $student->id)->where('activity_id', $event->id)->exists();
    }

    public function test_the_games_are_the_ones_of_the_students_level_and_the_ones_their_class_has(): void
    {
        $rookies = $this->classAt();
        $rookie = $this->student($rookies);
        $keys = fn ($page) => $page->viewData('games')->pluck('key')->all();
        $this->assertSame(['game-domino', 'game-routes', 'game-pact', 'game-hours', 'game-later', 'game-machines'], $keys($this->actingAs($rookie)->get(route('holistonomy.index'))->assertOk()->assertSee('Trade routes')->assertDontSee('Behind a share')));

        $this->give($rookies, 'game-tariff');
        $this->assertSame(['game-domino', 'game-routes', 'game-tariff', 'game-pact', 'game-hours', 'game-later', 'game-machines'], $keys($this->get(route('holistonomy.index'))->assertSee('Open or protect?')));

        $this->assertCount(11, $keys($this->actingAs($this->student($this->classAt('Advance')))->get(route('holistonomy.index'))));
    }

    public function test_every_game_opens_in_every_language_and_in_a_hybrid_class(): void
    {
        foreach (self::LOCALES as $locale) {
            $student = $this->student($this->classAt('Intermediate', ['default_language' => $locale]));
            foreach (Learning::all('game') as $key => $game) {
                $this->actingAs($student)->get(Learning::url($key))->assertOk()->assertSee(__('learning.names.' . $key, [], $locale));
            }
        }
        $student = $this->student($this->classAt('Intermediate', ['default_language' => 'es', 'language_level' => 'hybrid']));
        foreach (Learning::all('game') as $key => $game) {
            $this->actingAs($student)->get(Learning::url($key))->assertOk()->assertSee(__('learning.names.' . $key, [], 'es'));
        }
        $this->get('/holistonomy/unknown')->assertNotFound();
    }

    public function test_every_activity_has_its_name_and_its_line_in_every_language(): void
    {
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach (Learning::all() as $key => $one) {
                foreach ([Learning::name($key), Learning::what($key), Learning::title($key)] as $text) {
                    $this->assertNotEmpty($text, "$locale $key");
                    $this->assertDoesNotMatchRegularExpression('/^(learning|graphs)\.|-\d|:name/', $text, "$locale $key");
                }
                $this->assertNotEmpty(Learning::url($key), $key);
                $this->assertGreaterThan(0, $one->needs, $key);
                if ($one->kind === 'game') {
                    $this->assertGreaterThanOrEqual($one->needs, count(Learning::pieces($key)), $key);
                }
                $this->assertLessThanOrEqual(40, strlen($key), 'learning_progress.activity');
            }
        }
    }

    /** Given to a class it is on its calendar, once; given again, it changes its days and keeps the first one. */
    public function test_a_class_gets_a_game_on_its_calendar_and_its_board(): void
    {
        $class = $this->classAt('Rookie', ['default_language' => 'es']);
        $student = $this->student($class);
        $event = $this->give($class, 'game-routes', 'optional', '2026-12-05', '2026-12-20');
        $this->assertSame(['game-routes', 'optional', '2026-12-05', '2026-12-21'], [$event->title, $event->position, $event->start->toDateString(), $event->end->toDateString()]);
        $again = $this->give($class, 'game-routes', 'required', '2026-12-10', '2026-12-31');
        $this->assertSame($event->id, $again->id);
        $this->assertSame(['required', '2026-12-05', '2027-01-01'], [$again->position, $again->start->toDateString(), $again->end->toDateString()]);
        $this->assertNull(LearningActivities::give($class, 'game-unknown', 'required', now(), now()));

        app()->setLocale('es');
        $this->assertSame('Holistonomía: Rutas del comercio', CalendarTitle::forStudent('game-routes'));
        $this->assertSame(route('holistonomy.game', 'routes'), CalendarLink::forStudent('game-routes', $student));
        app()->setLocale('en');
        $this->actingAs($student)->get(route('education.educational_finance_department'))->assertOk()->assertSee('Holistonomía: Rutas del comercio')->assertSee(route('holistonomy.game', 'routes'), false);

        LearningActivities::take($class->id, 'game-routes');
        $this->assertDatabaseMissing('calendar_events', ['id' => $event->id]);
        $this->get(route('education.educational_finance_department'))->assertOk()->assertDontSee('Holistonomía: Rutas del comercio');
    }

    public function test_a_game_is_done_piece_by_piece(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        $event = $this->give($class, 'game-domino');

        $this->play($student, 'game-domino', 'gas', 'gas')->assertJson(['count' => 1, 'needs' => 3, 'done' => false]);
        $this->postJson(route('holistonomy.piece', 'domino'), ['piece' => 'nothing'])->assertStatus(422);
        $this->postJson(route('holistonomy.piece', 'unknown'), ['piece' => 'gas'])->assertNotFound();
        $this->play($student, 'game-domino', 'coffee');
        $this->assertFalse($this->done($student, $event));
        $this->get(route('holistonomy.game', 'domino'))->assertSee('2 of 3')->assertSee('Required');

        $this->play($student, 'game-domino', 'cocoa')->assertJson(['count' => 3, 'done' => true]);
        $this->assertTrue($this->done($student, $event));
        // off the Education board (the bell still remembers that it was given)
        $this->assertCount(0, $this->get(route('education.educational_finance_department'))->assertOk()->viewData('learningActivities'));
        $this->assertNotNull(LearningProgress::where('student_id', $student->id)->value('completed_at'));

        // next month it starts again: the ones done in December don't count
        Carbon::setTestNow('2027-01-10 10:00');
        $january = $this->give($class, 'game-domino', 'required', '2027-01-01', '2027-01-31');
        $this->assertNotSame($event->id, $january->id);
        $this->play($student, 'game-domino', 'gas')->assertJson(['count' => 1, 'done' => false]);
        $this->assertFalse($this->done($student, $january));
    }

    /** Played before the class had it this month: it counts as soon as the class has it. Without a class activity it is the student's own. */
    public function test_a_game_played_on_ones_own_counts(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        $this->play($student, 'game-routes', 'lipstick', 'phone')->assertJson(['done' => true]);
        $this->assertDatabaseHas('activity_completions', ['student_id' => $student->id, 'activity_type' => 'own:game-routes']);

        $event = $this->give($class, 'game-routes', 'required', '2026-12-10');
        $this->actingAs($student)->get(route('holistonomy.index'))->assertOk();
        $this->assertTrue($this->done($student, $event));

        // a tutor who tries it leaves nothing behind
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $this->play($tutor, 'game-routes', 'lipstick', 'phone')->assertJson(['count' => 0]);
        $this->assertDatabaseMissing('learning_progress', ['student_id' => $tutor->id]);
    }

    public function test_a_required_one_not_done_is_fined_with_its_name(): void
    {
        DB::table('activity_fine_settings')->update(['amount' => 50, 'active_since' => '2026-11-03']);
        $class = $this->classAt('Rookie', ['default_language' => 'es']);
        $students = collect([$this->student($class), $this->student($class)])->each(function (User $student) {
            $account = BankAccount::create(['student_id' => $student->id, 'sid' => '1', 'student_name' => $student->name, 'student_email' => $student->email, 'card_pin' => '1234', 'is_open_emergency_account' => 0, 'is_open_money_market_account' => 0]);
            DB::table('bank_accounts')->where('id', $account->id)->update(['created_at' => '2026-10-01']);
            Transaction1::create(['user_id' => $student->id, 'sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => '2026-11-01', 'description' => 'Opening balance', 'type' => 'credit', 'category' => 'Income', 'amount' => 1000, 'balance' => 1000]);
        });
        $this->give($class, 'game-routes', 'required', '2026-12-01', '2026-12-20');
        $this->play($students[0], 'game-routes', 'jeans', 'spread');

        Carbon::setTestNow('2026-12-21 00:20');
        $this->artisan('fines:apply --write')->assertSuccessful();
        $fine = Transaction1::where('category', 'Fine')->sole();
        $this->assertSame([$students[1]->id, 50.0], [$fine->user_id, (float) $fine->amount]);
        app()->setLocale('es');
        $this->assertStringContainsString('Holistonomía: Rutas del comercio', TransactionText::forStudent($fine->description));
    }

    public function test_the_admins_calendar_shows_it_by_its_name(): void
    {
        $class = $this->classAt();
        $this->give($class, 'game-tariff');
        $this->actingAs(User::factory()->create(['role' => 1]));
        $this->assertStringContainsString('Open or protect?', json_encode(AdminCalendar::activities()));
    }

    // ── Trade routes ────────────────────────────────────────────────

    public function test_the_trade_routes_are_whole_and_their_sums_right(): void
    {
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            $places = __('game_routes.places');
            $products = TradeRoutes::all();
            $this->assertCount(4, $products);
            foreach ($products as $product) {
                $name = $locale . ' ' . $product['key'];
                $this->assertWritten($product, $name);
                $this->assertCount(4, $product['parts'], $name);
                // carnauba palms only grow in Brazil, but there is always something to choose
                $this->assertGreaterThan(1, count(array_filter($product['parts'], fn ($part) => count($part['from']) > 1)), $name);
                foreach ($product['parts'] as $part) {
                    foreach ($part['from'] as $from) {
                        $this->assertArrayHasKey($from['place'], $places, $name);
                    }
                }
                // the cheapest route leaves the shop's order with something earned, and all in one country costs more
                $cheap = $product['work'] + array_sum(array_map(fn ($part) => min(array_column($part['from'], 'price')), $product['parts']));
                $this->assertLessThan($product['pays'], $cheap, $name);
                $this->assertGreaterThan($cheap, $product['alone']['total'], $name);
                $near = array_filter($product['alone']['guess'], fn ($sum) => abs($sum - $product['alone']['total']) < .1 * $product['alone']['total']);
                $this->assertCount(1, $near, $name . ': one of the guesses, and only one, is about right');
            }
        }
        // the map draws every place
        $map = file_get_contents(public_path('images/holistonomy/world-map.js'));
        foreach (array_keys(__('game_routes.places')) as $place) {
            $this->assertStringContainsString($place . ':', str_replace('"', '', $map), $place);
        }
    }

    // ── Open or protect? ────────────────────────────────────────────

    public function test_the_tariffs_texts_and_figures(): void
    {
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            $cases = Tariffs::all();
            $this->assertCount(5, $cases);
            foreach ($cases as $case) {
                $name = $locale . ' ' . $case['key'];
                $this->assertWritten($case, $name);
                $this->assertCount(4, $case['people'], $name);
                foreach (['some', 'none'] as $which) {
                    $this->assertGreaterThan(1, count($case[$which]['choices']), $name);
                    // every mark has its figure
                    preg_match_all('/#(\w+)/', json_encode($case[$which]), $marks);
                    foreach ($marks[1] as $mark) {
                        $this->assertArrayHasKey($mark, $case['rows'][5]['say'], "$name #$mark");
                    }
                }
            }
        }
        foreach (Tariffs::keys() as $key) {
            $rows = array_map(fn ($tariff) => Tariffs::row($key, $tariff), Tariffs::STEPS);
            $this->assertSame(0, $rows[0]['state'], $key);
            foreach ($rows as $i => $row) {
                $this->assertSame(Tariffs::SHOWN, array_sum($row['shown']), $key);
                $this->assertGreaterThanOrEqual(0, min($row['shown']), $key);
                $this->assertEqualsWithDelta($row['sold'], $row['here'] + $row['abroad'], 1, $key);
                if ($i) {
                    // the higher the tariff: dearer, fewer from abroad, never fewer made here
                    $this->assertGreaterThan($rows[$i - 1]['price'], $row['price'], $key);
                    $this->assertLessThan($rows[$i - 1]['abroad'], $row['abroad'], $key);
                    $this->assertGreaterThanOrEqual($rows[$i - 1]['here'], $row['here'], $key);
                }
            }
        }
        // a 20 % tariff on washing machines: 80 Ƶ more each, 30 jobs, 240,000 Ƶ each
        $row = Tariffs::row('washer', 20);
        $this->assertSame([480.0, 80, 30, 7200000], [$row['price'], $row['jobs'], $row['won'], $row['extra']]);
        // with steel and with the neighbour, more jobs are lost than won
        foreach (['steel', 'neighbour'] as $key) {
            $this->assertGreaterThan(Tariffs::row($key, 25)['won'], Tariffs::row($key, 25)['lost']);
        }
    }

    /** Every text of a game's data is there: nothing empty, nothing left as its key. */
    private function assertWritten(array $data, string $name): void
    {
        array_walk_recursive($data, function ($value, $key) use ($name) {
            if (is_string($value) && !in_array($key, ['safe', 'each'], true)) {
                $this->assertNotSame('', trim($value), "$name $key");
                $this->assertDoesNotMatchRegularExpression('/^game_\w+\./', $value, "$name $key");
            }
            if ($key === 'icon') {
                $this->assertNotEmpty($value, "$name: a picture is missing");
            }
        });
    }
}
