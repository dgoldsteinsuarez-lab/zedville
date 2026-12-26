<?php

namespace Tests\Feature;

use App\Models\Petition;
use App\Models\PetitionSignature;
use App\Models\Referendum;
use App\Models\ReferendumVote;
use App\Models\Transaction1;
use App\Models\User;
use App\Models\WellbeingPost;
use App\Services\CityBulletin;
use App\Support\Town;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

/**
 * City Hall's figures are a small town's, with the class in it (Daniel, 2026-12-24
 * and 25): inhabitants, salaries, spending, how the money is shared, and what
 * really waits in the Civic Chamber and the Wellbeing Room.
 */
class CityBulletinTest extends TestCase
{
    use RefreshDatabase;

    private const SALARY = 3952.40;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 5, 20, 10, 0, 0, 'Europe/Berlin'));
    }

    private function students(int $count, string $sid = '9801', int $grade = 2): Collection
    {
        return User::factory()->count($count)->create(['role' => 4, 'sid' => $sid, 'grade' => $grade]);
    }

    private function line(User $user, string $type, string $category, float $amount, float $balance, string $description = 'Something', string $date = '2026-05-10'): void
    {
        Transaction1::create(['user_id' => $user->id, 'sid' => $user->sid, 'transaction_date' => $date, 'description' => $description,
            'type' => $type, 'category' => $category, 'amount' => $amount, 'balance' => $balance]);
    }

    /** The month's salary, then needs, wants and savings. */
    private function month(User $user, float $needs, float $wants, float $savings, string $date = '2026-05-10'): void
    {
        $left = self::SALARY;
        $this->line($user, 'credit', 'Income', self::SALARY, $left, 'Monthly Salary Credit - May 2026', $date);
        foreach (['Needs' => $needs, 'Wants' => $wants, 'Savings' => $savings] as $category => $amount) {
            if ($amount > 0) {
                $this->line($user, 'debit', $category, $amount, $left -= $amount, 'Something', $date);
            }
        }
    }

    /** Daniel, 2026-12-25: "la ciudad tiene más habitantes, calcula una ciudad pequeña, casi una aldea". */
    public function test_the_city_is_a_small_town_with_the_class_in_it(): void
    {
        $city = $this->students(3);
        // another class of the school and a teacher don't live in this one
        $this->students(4, '9801', 3);
        User::factory()->create(['role' => 3, 'sid' => '9801', 'grade' => 2]);

        $figures = app(CityBulletin::class)->for($city->first());
        $this->assertSame([1203, 550], [$figures['inhabitants'], $figures['with_job']]);
        $this->assertSame(2735000.0, $figures['income'], 'salaries, pensions and benefits, to the thousand');
        $this->assertSame(['needs' => 58, 'wants' => 27, 'savings' => 15], $figures['split']);
        $this->assertSame(['fifth' => 71, 'half' => 5], $figures['wealth']);
        $this->assertSame(round(self::SALARY - $figures['cost'], 2), $figures['left']);

        $this->actingAs($city->first())->get('/education/main-hall')->assertOk()
            ->assertSee('Your city is a small town of 1,203 people')->assertSee('550 of them have a job')
            ->assertSee('Citizens &amp; Economy · May', false)->assertSee("Ƶ\u{00A0}2,735,000", false)->assertSee('Spent so far')
            ->assertSee('Out of every 100 zeds, the city puts 58 into needs, 27 into wants and 15 into savings')
            ->assertSee('The richest fifth of the city has 71% of its money')->assertSee('The poorest half has only 5% of it.')
            ->assertDontSee('Your class:')->assertDontSee('29 citizens')->assertDontSee('53,650');
    }

    public function test_the_town_spends_day_by_day_and_never_more_than_comes_in(): void
    {
        $user = $this->students(1)->first();
        $spent = 0;
        foreach ([8, 15, 25, 31] as $day) {
            Carbon::setTestNow(Carbon::create(2026, 5, $day, 10, 0, 0, 'Europe/Berlin'));
            $figures = app(CityBulletin::class)->for($user);
            $this->assertGreaterThan($spent, $spent = $figures['spent'], "day $day");
            $this->assertLessThan($figures['income'], $figures['spent']);
        }
        foreach (range(1, 12) as $month) {
            foreach ([0.0, .05] as $rise) {
                $town = Town::month(Carbon::create(2026, $month, 1), 30, $rise);
                $shares = CityBulletin::shares(array_intersect_key($town, CityBulletin::RULE));
                $this->assertGreaterThanOrEqual(5, $shares['savings'], "$month, $rise");
                $this->assertEqualsWithDelta(58, $shares['needs'], 5);
            }
        }
        $this->assertSame(1200, array_sum(Town::PEOPLE));
        $this->assertEqualsWithDelta(9.9, Town::PEOPLE['unemployed'] / (Town::PEOPLE['unemployed'] + Town::PEOPLE['workers']) * 100, .1);
    }

    /** The class's own shares stand beside the town's - never in a class so small that they would give away a classmate's. */
    public function test_a_class_of_five_sees_its_own_shares_beside_the_towns(): void
    {
        $city = $this->students(5);
        $city->take(4)->each(fn ($student) => $this->month($student, 2000, 1000, 500));
        $this->assertNull(app(CityBulletin::class)->for($city[0])['class_split']);

        $this->month($city[4], 2000, 1000, 500);
        $this->assertSame(['needs' => 57, 'wants' => 29, 'savings' => 14], app(CityBulletin::class)->for($city[0])['class_split']);
        $this->actingAs($city[0])->get('/education/main-hall')->assertOk()->assertSee('50/30/20 rule: 50%')->assertSee('Your class: 57%');
    }

    public function test_before_the_bills_go_out_the_bulletin_shows_last_month(): void
    {
        $user = $this->students(1)->first();
        Carbon::setTestNow(Carbon::create(2026, 6, 3, 10, 0, 0, 'Europe/Berlin'));
        $figures = app(CityBulletin::class)->for($user);
        $this->assertSame('2026-05', $figures['month']->format('Y-m'));
        $this->assertSame(round(Town::month($figures['month'], 1)['spent'], -3), $figures['spent'], 'the whole month');
        $this->actingAs($user)->get('/education/main-hall')->assertOk()->assertSee('Citizens &amp; Economy · May', false)->assertDontSee('Spent so far');

        Carbon::setTestNow(Carbon::create(2026, 6, 8, 10, 0, 0, 'Europe/Berlin'));
        $this->assertSame('2026-06', app(CityBulletin::class)->for($user)['month']->format('Y-m'));
    }

    public function test_whole_shares_always_add_up_to_one_hundred(): void
    {
        $this->assertSame(['a' => 34, 'b' => 33, 'c' => 33], CityBulletin::shares(['a' => 1, 'b' => 1, 'c' => 1]));
        $this->assertSame(['a' => 100, 'b' => 0], CityBulletin::shares(['a' => 7.5, 'b' => 0]));
        $this->assertNull(CityBulletin::shares(['a' => 0, 'b' => 0]));
    }

    public function test_only_what_really_waits_for_the_student_is_announced(): void
    {
        [$me, $other] = $this->students(2)->all();
        $page = fn () => $this->actingAs($me)->get('/education/main-hall')->assertOk();

        $page()->assertDontSee('class="alert-strip"', false)->assertDontSee('needs your attention')->assertDontSee('need your attention')->assertDontSee('new post');

        $voted = Referendum::create(['question' => 'A longer break?', 'status' => 'open', 'sid' => '9801', 'class_id' => 2, 'created_by' => $other->id]);
        ReferendumVote::create(['referendum_id' => $voted->id, 'student_id' => $me->id, 'vote' => 'yes']);
        ReferendumVote::create(['referendum_id' => Referendum::create(['question' => 'Plants in class?', 'status' => 'open', 'sid' => '9801', 'created_by' => $other->id])->id,
            'student_id' => $other->id, 'vote' => 'no']);
        Referendum::create(['question' => 'An old question?', 'status' => 'closed', 'sid' => '9801', 'created_by' => $other->id]);
        Referendum::create(['question' => 'Another class?', 'status' => 'open', 'sid' => '9801', 'class_id' => 3, 'created_by' => $other->id]);

        $petition = fn ($title, $by, $status = 'approved') => Petition::create(['title' => $title, 'description' => 'x', 'created_by' => $by->id, 'sid' => '9801', 'class_id' => 2, 'status' => $status]);
        $petition('My own petition', $me);
        $petition('Not checked yet', $other, 'pending');
        PetitionSignature::create(['petition_id' => $petition('Already signed', $other)->id, 'student_id' => $me->id]);

        $page()->assertSee('Open referendum: “Plants in class?”')->assertSee('1 item needs your attention')
            // the bell may still name the others
            ->assertViewHas('agenda', fn ($agenda) => $agenda['referendums']->all() === ['Plants in class?'] && $agenda['petitions']->isEmpty())
            ->assertDontSee('waiting for your signature')->assertDontSee('more</span>', false);

        $petition('A book corner', $other);
        $petition('More trees', $other);
        WellbeingPost::create(['title' => 'Sleep well', 'type' => 'article', 'status' => 1]);
        WellbeingPost::create(['title' => 'A draft', 'type' => 'article', 'status' => 0]);
        $old = WellbeingPost::create(['title' => 'From winter', 'type' => 'video', 'status' => 1]);
        WellbeingPost::where('id', $old->id)->update(['created_at' => '2026-01-10']);

        $page()->assertSee('This petition is waiting for your signature: “More trees”')->assertSee('and 1 more')
            ->assertSee('3 items need your attention')->assertSee('1 new post');
    }

    public function test_the_bulletin_reads_well_in_every_language(): void
    {
        $city = $this->students(5);
        $city->each(fn ($student) => $this->month($student, 2000, 1000, 500));
        foreach (['es' => ['viven en ella 1.205 personas', 'De cada 100 zeds', 'Tu clase: 57'], 'fr' => ['Salaires et retraites', 'Sur 100 zeds', 'Eurostat, 2025'], 'de' => ['1.205 Menschen', 'Von 100 Zeds', 'Weltbank']] as $locale => $texts) {
            $city[0]->forceFill(['preferred_language' => $locale])->save();
            $html = $this->actingAs($city[0]->fresh())->withSession(['locale' => $locale])->get('/education/main-hall')->assertOk();
            foreach ($texts as $text) {
                $html->assertSee($text);
            }
            $html->assertDontSee('cityhall.');
        }
    }
}
