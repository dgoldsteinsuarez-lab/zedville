<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\BankAccount;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\InvestmentMove;
use App\Models\LearningProgress;
use App\Models\SavingsTransaction;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\FinancialFreedom;
use App\Services\Investments;
use App\Services\LearningActivities;
use App\Services\LedgerService;
use App\Services\MonthEndPenaltyService;
use App\Services\PersonalData;
use App\Services\SaverService;
use App\Services\SavingsLedger;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\Level;
use App\Support\LevelFeatures;
use App\Support\Market;
use App\Support\MarketNews;
use App\Support\Money;
use App\Support\NotificationText;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Investing from the Intermediate on (Daniel, 2026-12-29: «Construye las inversiones»), as agreed: first a month of expenses
 * saved and then at most half of the rest; a prize for having the money spread and none for winning; news every quarter, or
 * every month in the Advance levels; a practice basket for whoever can't invest yet; and each school turns it on or off.
 */
class InvestmentsTest extends TestCase
{
    use RefreshDatabase;

    private const SPREAD = ['food' => 2, 'energy' => 2, 'bank' => 1, 'tech' => 2, 'health' => 2, 'gold' => 1];

    protected function setUp(): void
    {
        parent::setUp();
        Hybrid::enable(false);
        LevelFeatures::flush();   // one of these tests turns them off in a level
        $this->setDay('2027-01-12');
    }

    protected function tearDown(): void
    {
        Hybrid::enable(false);
        app()->setLocale('en');
        Carbon::setTestNow();
        Market::flush();
        parent::tearDown();
    }

    private function setDay(string $date): void
    {
        Carbon::setTestNow(Carbon::parse($date . ' 10:00:00', 'Europe/Berlin'));
        Level::flush();
        Market::flush();
    }

    private function school(array $more = []): SchoolDomain
    {
        $code = uniqid();

        return SchoolDomain::forceCreate($more + ['school_name' => 'School ' . $code, 'school_code' => $code, 'school_domain' => $code . '.test']);
    }

    /** A student with a salary behind and this much in the Emergency Fund and in the current account. */
    private function student(string $level = 'Intermediate', float $fund = 4000, float $current = 1000, array $class = [], ?SchoolDomain $school = null): User
    {
        $sid = (string) ($school ?? $this->school())->id;
        $grade = Grade::create(['sid' => $sid, 'name' => $level . ' ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);
        $room = SchoolClass::create($class + ['sid' => $sid, 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
        $user = User::factory()->create(['role' => 4, 'sid' => $sid, 'grade' => $room->id, 'created_at' => '2026-09-01']);
        $account = BankAccount::create(['student_id' => $user->id, 'sid' => $sid, 'student_name' => $user->name, 'student_email' => $user->email, 'card_pin' => '1234']);
        $account->forceFill(['is_open_emergency_account' => 1, 'created_at' => '2026-09-01'])->save();
        $this->finishActivation($user);
        LedgerService::post($user->id, 'credit', 'Income', $current, 'Monthly Salary', ['sid' => $sid, 'bank_account_id' => $account->id]);
        if ($fund) {
            SavingsLedger::post($account->fresh(), 'emergency', 'credit', 'Own Transfer', $fund, 'x');
        }

        return $user->fresh();
    }

    private function account(User $user): BankAccount
    {
        return BankAccount::where('student_id', $user->id)->first();
    }

    private function buy(User $user, int $amount = 200, array $eggs = self::SPREAD, string $from = 'emergency'): ?string
    {
        return app(Investments::class)->buy($user, $eggs, $amount, $from);
    }

    public function test_who_can_invest(): void
    {
        $this->assertFalse(Investments::offered($this->student('Junior')));
        $this->assertFalse(Investments::offered($this->student('Rookie')));
        foreach (['Intermediate' => 'quarter', 'Advance' => 'month', 'Advance Economist' => 'half'] as $level => $pace) {
            $student = $this->student($level);
            $this->assertTrue(Investments::offered($student), $level);
            $this->assertSame($pace, Market::pace($student), $level);
        }

        // a school that doesn't want them doesn't have the tab, but keeps what its students already have there
        $school = $this->school();
        $student = $this->student(school: $school);
        $this->assertTrue(Investments::offered($student));
        $this->assertNull($this->buy($student));
        $other = $this->student(school: $school);
        $school->forceFill(['investments' => false])->save();
        $this->assertSame([false, true], [Investments::offered($student), Investments::tab($student)]);
        $this->assertSame('invest_not_yours', $this->buy($student));
        $this->assertFalse(Investments::tab($other));
        $this->assertNull(app(Investments::class)->sell($student, 'food'));

        // and a level without them, neither
        $off = array_values(array_diff(array_keys(LevelFeatures::FEATURES), ['investments']));
        LevelFeatures::save(GradeLevel::where('name', 'Advance')->first(), $off);
        Level::flush();
        $this->assertFalse(Investments::offered($this->student('Advance')));
    }

    public function test_first_a_month_of_expenses_and_then_at_most_half_of_the_rest(): void
    {
        $month = round(MonthEndPenaltyService::salary() * .8, 2);   // no month behind: the salary less the fund's fifth
        $poor = $this->student(fund: 1000);
        $room = Investments::room($poor);
        $this->assertSame([false, 0, round($month - 1000, 2)], [$room['ready'], $room['room'], $room['missing']]);
        $this->assertSame('invest_fund', $this->buy($poor));

        $student = $this->student(fund: $month + 1002);
        $room = Investments::room($student);
        $this->assertSame([true, 501.0, 500], [$room['ready'], $room['limit'], $room['room']]);
        $this->assertSame('invest_too_much', $this->buy($student, 510));
        $this->assertNull($this->buy($student, 300));
        // what is invested counts as saved (only the zed it cost is gone), so 200 more is still the most
        $this->assertSame(200, Investments::room($student)['room']);
        $this->assertSame('invest_too_much', $this->buy($student, 210));
        $this->assertNull($this->buy($student, 200));
        $this->assertSame(0, Investments::room($student)['room']);

        // nor fewer than ten eggs, nor amounts that don't divide by ten, nor from an account that isn't there
        $rich = $this->student(fund: 9000);
        $this->assertSame('invest_eggs', $this->buy($rich, 100, ['food' => 9]));
        $this->assertSame('invest_eggs', $this->buy($rich, 100, ['food' => 12, 'gold' => -2]));
        $this->assertSame('invest_eggs', $this->buy($rich, 100, ['food' => 5.5, 'gold' => 4.5]));
        $this->assertSame(['invest_amount', 'invest_amount'], [$this->buy($rich, 40), $this->buy($rich, 105)]);
        $this->assertSame('invest_account', $this->buy($rich, 100, self::SPREAD, 'zd_savings'));
        $this->assertSame('invest_account', $this->buy($rich, 100, self::SPREAD, 'nothing'));
        $this->assertSame(0, InvestmentMove::where('user_id', $rich->id)->count());
    }

    public function test_buying_and_selling_move_the_money_with_a_fee(): void
    {
        $student = $this->student();
        $this->assertNull($this->buy($student));
        $this->assertSame(3799.0, (float) $this->account($student)->emergency_fund_account_amount);
        $this->assertDatabaseHas('savings_transactions', ['user_id' => $student->id, 'amount' => 201, 'category' => 'Own Transfer', 'description' => Investments::BOUGHT]);

        $basket = Investments::portfolio($student);
        $this->assertEqualsWithDelta(200, $basket['value'], .05);
        $this->assertSame([200.0, 6, true, null], [$basket['cost'], $basket['baskets'], $basket['spread'], $basket['heavy']]);
        $this->assertEquals(self::SPREAD, $basket['eggs']);
        $this->assertSame(array_values(array_intersect(array_keys(Market::PLACES), array_keys(self::SPREAD))), array_keys($basket['places']), 'in the market’s order');
        $this->assertSame(1.0, (float) InvestmentMove::where('user_id', $student->id)->sum('fee'), 'one fee for the whole purchase');
        $this->assertEqualsWithDelta(40 / Market::price('tech', 'quarter'), $basket['places']['tech']['units'], .00001);

        // half of what is in a basket: into the current account, less the zed it costs
        $before = LedgerService::currentBalance($student->id);
        $this->assertNull(app(Investments::class)->sell($student, 'tech', true));
        $this->assertEqualsWithDelta($before + 19, LedgerService::currentBalance($student->id), .011);
        $this->assertEqualsWithDelta(20, Investments::portfolio($student)['places']['tech']['cost'], .011);
        $this->assertNull(app(Investments::class)->sell($student, 'tech'));
        $this->assertArrayNotHasKey('tech', Investments::portfolio($student)['places']);
        $this->assertSame('invest_nothing', app(Investments::class)->sell($student, 'tech'));
        $this->assertSame('invest_nothing', app(Investments::class)->sell($student, 'travel'));

        // what is spent, received or fined doesn't change because of it: it is their own money going from one place to another
        $this->assertSame(['Own Transfer'], Transaction1::where('user_id', $student->id)->where('description', Investments::SOLD)->distinct()->pluck('category')->all());

        // through the page, in the student's language
        $this->actingAs($student)->post(route('invest.buy'), ['eggs' => ['food' => 10], 'amount' => 50, 'from' => 'emergency'])->assertRedirect(route('invest.index'))->assertSessionHas('success');
        $this->post(route('invest.sell'), ['place' => 'food', 'part' => 'all'])->assertRedirect(route('invest.index'))->assertSessionHas('success');
        $this->post(route('invest.sell'), ['place' => 'food', 'part' => 'all'])->assertSessionHas('error');
        $this->post(route('invest.buy'), ['eggs' => ['food' => 10], 'amount' => 45, 'from' => 'emergency'])->assertSessionHas('error');
        $this->post(route('invest.sell'), ['place' => 'bitcoin', 'part' => 'all'])->assertSessionHasErrors('place');
    }

    public function test_the_ten_eggs_say_how_the_money_is_shared_out(): void
    {
        $this->assertSame(['food' => 5, 'gold' => 5], Investments::eggs(['food' => 100, 'gold' => 100]));
        $this->assertSame(['food' => 3, 'tech' => 3, 'gold' => 4], Investments::eggs(['food' => 100, 'tech' => 100, 'gold' => 110]));
        $this->assertSame([10, 10, 10], array_map(fn ($values) => array_sum(Investments::eggs($values)), [[1, 1, 1], [7, 93, 11, 2], [.01, 900]]));
        $this->assertSame(['food' => 0], Investments::eggs(['food' => 0]));
        // four baskets at least and no more than four eggs in any
        $this->assertTrue(Investments::spread(['a' => 4, 'b' => 2, 'c' => 2, 'd' => 2]));
        $this->assertFalse(Investments::spread(['a' => 4, 'b' => 3, 'c' => 3]));
        $this->assertFalse(Investments::spread(['a' => 5, 'b' => 2, 'c' => 2, 'd' => 1]));
        // all in one, or a bit in five, when a virus empties the streets
        $this->assertSame([-26.0, -2.6], [Investments::effect(MarketNews::BASKETS['one'], 'virus'), Investments::effect(MarketNews::BASKETS['many'], 'virus')]);
    }

    public function test_dividends_and_the_prize_for_spreading_come_once(): void
    {
        $spread = $this->student();
        $single = $this->student();
        $small = $this->student();
        $this->buy($spread);
        $this->buy($single, 200, ['energy' => 10]);
        $this->buy($small, 50, ['food' => 3, 'energy' => 3, 'bank' => 2, 'gold' => 2]);

        // the oil's quarter pays on 1 March: the day before, nothing
        $this->setDay('2027-02-28');
        Investments::daily();
        $this->assertSame(0, InvestmentMove::whereIn('kind', ['dividend', 'prize'])->count());

        $this->setDay('2027-03-01');
        $late = $this->student();
        $this->buy($late);
        Investments::daily();
        Investments::daily();
        $units = fn ($user, $place) => (float) InvestmentMove::where(['user_id' => $user->id, 'place' => $place, 'kind' => 'buy'])->sum('units');
        $owed = round(collect(array_keys(self::SPREAD))->sum(fn ($place) => round($units($spread, $place) * Market::dividend($place, 'quarter', 1), 2)), 2);
        $this->assertGreaterThan(0, $owed);
        $paid = fn ($user, $line) => (float) Transaction1::where('user_id', $user->id)->where('description', $line)->sum('amount');
        $this->assertSame([$owed, 25.0], [$paid($spread, Investments::DIVIDENDS), $paid($spread, Investments::SPREAD_PRIZE)]);
        // all in one company: its dividends, but no prize; too little money: dividends of cents, and no prize either
        $this->assertGreaterThan(0, $paid($single, Investments::DIVIDENDS));
        $this->assertSame([0.0, 0.0], [$paid($single, Investments::SPREAD_PRIZE), $paid($small, Investments::SPREAD_PRIZE)]);
        // whoever bought that same day waits for the next ones
        $this->assertSame(0.0, $paid($late, Investments::DIVIDENDS));
        $this->assertSame([$owed, 25.0], [Investments::portfolio($spread)['dividends'], Investments::portfolio($spread)['prizes']]);

        // the next quarter, again; and in the one of the virus the bank doesn't pay
        $this->setDay('2027-06-02');
        Investments::daily();
        $this->assertSame([50.0, 25.0], [$paid($spread, Investments::SPREAD_PRIZE), $paid($late, Investments::SPREAD_PRIZE)]);
        $this->assertSame(0.0, Market::dividend('bank', 'quarter', 4));
        $this->assertSame(['tech', 'travel', 'gold'], array_keys(array_filter(Market::PLACES, fn ($place) => $place[1] == 0)));
    }

    public function test_a_faster_market_keeps_what_they_have(): void
    {
        $student = $this->student();
        $this->buy($student);
        app(Investments::class)->practise($student, ['food' => 10]);
        $this->setDay('2027-05-20');
        $before = Investments::portfolio($student);
        $practice = Investments::portfolio($student, true)['value'];

        // the class goes up to the Advance: other prices, the same zeds
        Grade::whereKey(SchoolClass::find($student->grade)->grade_id)->update(['grade_level_id' => GradeLevel::where('name', 'Advance')->value('id')]);
        Level::flush();
        $student = User::find($student->id);
        $this->assertSame('month', Market::pace($student));
        $after = Investments::portfolio($student);
        $this->assertEqualsWithDelta($before['value'], $after['value'], .1);
        $this->assertSame([$before['cost'], $before['eggs']], [$after['cost'], $after['eggs']]);
        $this->assertEqualsWithDelta($practice, Investments::portfolio($student, true)['value'], .05);
        $this->assertSame(7, InvestmentMove::where(['user_id' => $student->id, 'kind' => 'convert'])->count());
        Investments::portfolio($student);
        $this->assertSame(7, InvestmentMove::where(['user_id' => $student->id, 'kind' => 'convert'])->count(), 'only once');

        // that month's dividends are for the shares they had before the change
        Investments::payDue($student);
        $this->assertGreaterThan(0, Investments::portfolio($student)['dividends']);
    }

    public function test_the_practice_basket_follows_the_market_and_keeps_what_it_has_won(): void
    {
        $student = $this->student('Intermediate', 0, 100);
        $this->assertSame('invest_eggs', app(Investments::class)->practise($student, ['food' => 3]));
        $this->assertNull(app(Investments::class)->practise($student, ['travel' => 10]));
        $this->assertEqualsWithDelta(100, Investments::portfolio($student, true)['value'], .05);
        $this->assertSame([[], 100.0], [Investments::portfolio($student)['places'], LedgerService::currentBalance($student->id)], 'nothing of their own is touched');

        // the trade agreement of April: +9 % for whoever travels
        $this->setDay('2027-05-20');
        $value = Investments::portfolio($student, true)['value'];
        $this->assertGreaterThan(105, $value);
        $this->assertNull(app(Investments::class)->practise($student, ['gold' => 5, 'food' => 5]));
        $basket = Investments::portfolio($student, true);
        $this->assertEqualsWithDelta($value, $basket['value'], .1);
        $this->assertSame([100.0, ['food' => 5, 'gold' => 5]], [$basket['cost'], $basket['eggs']]);
        // its dividends are pretend as well
        $this->setDay('2027-07-01');
        $this->setDay('2027-09-02');
        Investments::daily();
        $this->assertGreaterThan(0, Investments::portfolio($student, true)['dividends']);
        $this->assertSame(0, Transaction1::where('user_id', $student->id)->where('description', Investments::DIVIDENDS)->count());
        $this->assertSame([0.0, ['food', 'gold']], [Investments::worth($student->id), array_keys(Investments::own($student))]);
    }

    public function test_what_is_invested_is_still_saved(): void
    {
        $student = $this->student();
        $saved = SaverService::savedThisMonth($student->id)['amount'];
        $months = FinancialFreedom::of($student->id)['savings'];
        $this->buy($student);
        // only the zed it cost is gone
        $this->assertEqualsWithDelta($saved - 1, SaverService::savedThisMonth($student->id)['amount'], .011);
        $this->assertEqualsWithDelta($months - 1, FinancialFreedom::of($student->id)['savings'], .1);
        app(Investments::class)->sell($student, 'food');
        $this->assertEqualsWithDelta($saved - 41, SaverService::savedThisMonth($student->id)['amount'], .011);
        $history = SaverService::history([$student->id])[$student->id];
        $this->assertEqualsWithDelta($saved - 41, end($history)['amount'], .011);
    }

    public function test_the_news_reaches_whoever_follows_the_market_once(): void
    {
        [$real, $practice, $none, $rookie] = [$this->student(class: ['default_language' => 'es']), $this->student(), $this->student(), $this->student('Rookie')];
        $this->buy($real);
        app(Investments::class)->practise($practice, ['food' => 10]);
        $told = fn () => AppNotification::where('type', 'market_news')->orderBy('user_id')->pluck('user_id')->all();
        $this->setDay('2027-01-28');
        Investments::daily();
        $this->assertSame([], $told(), 'the news is old by then');

        $this->setDay('2027-04-01');
        Investments::daily();
        Investments::daily();
        $this->setDay('2027-04-03');
        Investments::daily();
        $this->assertSame([$real->id, $practice->id], $told());
        $one = AppNotification::where(['type' => 'market_news', 'user_id' => $real->id])->first();
        app()->setLocale('es');
        $this->assertSame(['Noticia en el mercado', 'Muchos países firman un acuerdo de comercio'], NotificationText::for($one));
        $this->setDay('2027-07-01');
        Investments::daily();
        $this->assertSame([$real->id, $real->id, $practice->id, $practice->id], $told());
    }

    public function test_its_pages_open_for_everybody_and_in_every_language(): void
    {
        $classes = [[], ['default_language' => 'es'], ['default_language' => 'fr'], ['default_language' => 'de'], ['language_mode' => 'locked', 'default_language' => 'es', 'language_level' => 'hybrid'], ['default_language' => 'de', 'language_level' => 'beginner']];
        foreach (['Intermediate', 'Advance', 'Advance Economist'] as $level) {
            foreach ($classes as $i => $class) {
                $student = $this->student($level, $i % 2 ? 4000 : 500, 1000, $class);
                if ($i % 2) {
                    $this->buy($student);
                } elseif ($i) {
                    app(Investments::class)->practise($student, ['tech' => 6, 'gold' => 4]);
                }
                foreach (['invest.index', 'invest.start', 'invest.news', 'bank.index'] as $page) {
                    $where = "$level, $page, " . json_encode($class);
                    $answer = $this->actingAs($student)->get(route($page));
                    $this->assertSame(200, $answer->status(), $where . ' ' . $answer->headers->get('Location'));
                    $html = $answer->getContent();
                    $this->assertStringNotContainsString('zvhy:', $html, "a hybrid text left as a code: $where");
                    $this->assertDoesNotMatchRegularExpression('/>\s*(invest|flash|bank_ui|learning|game_\w+)\.[a-z_.]+\s*</', $html, "a text that isn’t there: $where");
                    $this->assertDoesNotMatchRegularExpression('/>[^<{]*[\s(]:(amount|value|cost|place|date|n|least|have|need|missing|price|title|up|down)\b[^<{]*</', $html, "a text without its number: $where");
                }
                Hybrid::enable(false);
            }
        }
        // without investments the bank has no tab, but the two activities open for whoever is given them
        $rookie = $this->student('Rookie');
        $this->actingAs($rookie)->get(route('invest.index'))->assertRedirect(route('bank.index'));
        $this->get(route('bank.index'))->assertOk()->assertDontSee(route('invest.index'));
        $this->get(route('invest.start'))->assertOk();
        $this->get(route('invest.news'))->assertOk();
    }

    public function test_a_hybrid_class_reads_amounts_names_and_dates_as_each_language_writes_them(): void
    {
        app()->setLocale('de');
        $text = fn (string $key, array $values) => __("invest.$key", $values);
        $this->assertSame("Wert heute: 1.234,50\u{00A0}Ƶ", $text('today', ['value' => Money::said(1234.5)]), 'and with only one language, that one');
        Hybrid::enable();
        $sides = fn (string $mixed) => [Hybrid::side($mixed, 'target'), Hybrid::side($mixed, 'english')];
        $this->assertSame(["Wert heute: 1.234,50\u{00A0}Ƶ", "Worth today: Ƶ\u{00A0}1,234.50"], $sides($text('today', ['value' => Money::said(1234.5)])));
        $this->assertSame(['Alles in Zed Energie', 'All in Zed Energy'], $sides($text('news.bar_all', ['place' => MarketNews::place('energy')])));
        $first = fn (string $locale) => Carbon::parse('2027-01-01')->locale($locale)->shortDay();
        $this->assertSame(['Die nächste am 1. Jan.', 'The next one, on 1 Jan'], $sides($text('next_news', ['date' => $first])));
        $this->assertSame('1er janv.', $first('fr'));
    }

    public function test_your_first_investment_puts_the_practice_eggs_and_is_done(): void
    {
        $student = $this->student(class: ['default_language' => 'es']);
        LearningActivities::give($student->gradeRelation, 'invest-start', 'required', Carbon::parse('2027-01-01'), Carbon::parse('2027-01-31'));
        $this->actingAs($student)->get(route('invest.start'))->assertOk()->assertSee('Una acción es un trocito de una empresa');
        $this->postJson(route('invest.practise'), ['eggs' => ['food' => 4]])->assertStatus(422)->assertJsonStructure(['error']);
        $this->postJson(route('invest.practise'), ['eggs' => self::SPREAD])->assertOk()->assertJson(['ok' => true]);
        $this->assertEquals(self::SPREAD, Investments::portfolio($student, true)['eggs']);
        $this->postJson(route('invest.piece', 'start'))->assertOk()->assertJson(['done' => true]);
        $this->assertNotNull(LearningProgress::where(['student_id' => $student->id, 'activity' => 'invest-start'])->value('completed_at'));
        $this->assertDatabaseCount('activity_completions', 1);
    }

    public function test_the_news_is_another_activity_every_quarter(): void
    {
        $student = $this->student();
        $class = $student->gradeRelation;
        $give = fn (string $month) => LearningActivities::give($class, 'invest-news', 'required', Carbon::parse($month), Carbon::parse($month)->endOfMonth());
        $give('2027-01-01');
        $this->actingAs($student)->get(route('invest.news'))->assertOk()->assertSee('A war leaves the world without part of its oil');
        $this->postJson(route('invest.piece', 'news'))->assertOk()->assertJson(['done' => true, 'pieces' => ['quarter-1']]);

        $this->setDay('2027-04-05');
        $give('2027-04-01');
        $state = app(LearningActivities::class)->state($student, 'invest-news');
        $this->assertSame([false, 0, ['quarter-1']], [$state->done, $state->count, $state->pieces]);
        $this->get(route('invest.news'))->assertOk()->assertSee('Many countries sign a trade agreement');
        $this->postJson(route('invest.piece', 'news'))->assertOk()->assertJson(['done' => true]);
        $this->assertDatabaseCount('activity_completions', 2);
        // what the page asks and what it answers go together
        foreach ([3, 4, 5] as $level) {
            foreach (MarketNews::asks('deal', $level) as $place) {
                $this->assertNotSame(0, Market::moves('deal')[$place]);
            }
        }
    }

    public function test_the_school_turns_them_on_or_off_and_the_admin_sees_the_news_to_come(): void
    {
        $school = $this->school();
        $student = $this->student(school: $school);
        $admin = User::factory()->create(['role' => 1, 'sid' => null]);
        $level = GradeLevel::where('name', 'Intermediate')->value('id');
        $page = $this->actingAs($admin)->get(route('admin.learning.index', ['section' => 'invest', 'level' => $level]))->assertOk();
        $page->assertSee('Your first investment')->assertSee('The news of the next quarters')->assertSeeInOrder(['A war leaves the world without part of its oil', 'Zed Energy +21%', 'Many countries sign a trade agreement']);
        $this->post(route('admin.learning.store', ['section' => 'invest', 'level' => $level]), ['classes' => [$student->grade], 'activities' => ['learn:invest-start'], 'first' => '2027-01-12', 'last' => '2027-01-31', 'position' => 'required'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('calendar_events', ['classId' => $student->grade, 'title' => 'invest-start', 'position' => 'required']);
        $advance = GradeLevel::where('name', 'Advance')->value('id');
        $this->get(route('admin.learning.index', ['section' => 'invest', 'level' => $advance]))->assertOk()->assertSee('The news of the next months');
        // a section that isn't there, or that isn't for the level
        $this->get('/admin/learning/nothing')->assertNotFound();

        // the tutor sees each student's: whether they are spread and what they are missing to begin
        $tutor = User::factory()->create(['role' => 3, 'sid' => (string) $school->id]);
        DB::table('class_tutor')->insert(['class_id' => $student->grade, 'user_id' => $tutor->id]);
        $this->buy($student);
        $this->actingAs($tutor)->get(route('admin.tutor.my-students.show', $student->id))->assertOk()->assertSee('id="investments"', false)->assertSee('Well spread.')->assertSee('Zed Energy');
        $poor = $this->student(fund: 100, school: $school);
        DB::table('class_tutor')->insert(['class_id' => $poor->grade, 'user_id' => $tutor->id]);
        $this->get(route('admin.tutor.my-students.show', $poor->id))->assertOk()->assertSee('id="investments"', false);
    }

    public function test_it_is_an_activity_of_these_levels_and_part_of_a_students_data(): void
    {
        foreach (['invest-start', 'invest-news'] as $key) {
            $this->assertSame([3, 4, 5], Learning::get($key)->levels);
            $this->assertNotNull(Learning::get($key)->picture);
        }
        $student = $this->student();
        $this->buy($student);
        $this->assertSame('user_id', collect(PersonalData::TABLES)->collapse()['investment_moves'] ?? null);
        $this->assertSame(6, InvestmentMove::where('user_id', $student->id)->count());
        $this->assertSame(2, SavingsTransaction::where('user_id', $student->id)->count());
    }
}
