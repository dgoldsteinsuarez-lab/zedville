<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Petition;
use App\Models\PetitionSignature;
use App\Models\Referendum;
use App\Models\ReferendumVote;
use App\Models\Transaction1;
use App\Models\User;
use App\Models\WellbeingPost;
use App\Services\CityBulletin;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

/**
 * City Hall's figures are the city's own (Daniel, 2026-12-24: "haz los datos
 * del ayuntamiento reales"): citizens, salaries, spending, how the money is
 * shared, and what really waits in the Civic Chamber and the Wellbeing Room.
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

    public function test_the_city_is_counted_and_added_up(): void
    {
        $city = $this->students(6);
        foreach ($city->take(5) as $student) {
            $this->month($student, 2000, 1000, 500);
        }
        // another class of the school and a teacher are not in this city
        $this->month($this->students(1, '9801', 3)->first(), 100, 100, 100);
        User::factory()->create(['role' => 3, 'sid' => '9801', 'grade' => 2]);

        $figures = app(CityBulletin::class)->for($city->first());

        $this->assertSame(6, $figures['citizens']);
        $this->assertSame(5, $figures['with_account']);
        $this->assertSame(5 * self::SALARY, $figures['salaries']);
        $this->assertSame(15000.0, $figures['spent'], 'what went into savings is not spent');
        $this->assertSame(['needs' => 57, 'wants' => 29, 'savings' => 14], $figures['split']);
        $this->assertSame(100, array_sum($figures['split']));
        $this->assertSame(round(self::SALARY - $figures['cost'], 2), $figures['left']);
        $this->assertSame(['share' => 20, 'equal' => 20, 'top' => 1], $figures['wealth'], 'everyone has the same');

        $this->actingAs($city->first())->get('/education/main-hall')->assertOk()
            ->assertSee('Your city has 6 citizens')->assertSee('Salaries in May')->assertSee('Ƶ 19,762.00')->assertSee('Ƶ 15,000.00')
            ->assertSee('Out of every 100 zeds, the city puts 57 into needs, 29 into wants and 14 into savings')
            ->assertSee('The richest fifth of the city has 20% of its money')
            ->assertDontSee('Scale B')->assertDontSee('53,650')->assertDontSee('community library')->assertDontSee('With 5 citizens or more');
    }

    public function test_the_richest_fifth_counts_current_accounts_and_open_savings(): void
    {
        $city = $this->students(5);
        foreach ($city as $student) {
            $this->line($student, 'credit', 'Income', 100, 100, 'Monthly Salary Credit - May 2026');
        }
        BankAccount::unguarded(fn () => BankAccount::create(['student_id' => $city[0]->id, 'sid' => '9801', 'student_name' => $city[0]->name, 'student_email' => $city[0]->email,
            'is_open_emergency_account' => 1, 'emergency_fund_account_amount' => 500,
            // closed: its amount is not money of the student's
            'is_open_money_market_account' => 0, 'money_market_account_amount' => 9000]));

        // 600 of 1,000
        $this->assertSame(['share' => 60, 'equal' => 20, 'top' => 1], app(CityBulletin::class)->for($city[1])['wealth']);
    }

    public function test_a_small_class_does_not_give_away_a_classmates_money(): void
    {
        $city = $this->students(2);
        $city->each(fn ($student) => $this->month($student, 2000, 1000, 500));

        $figures = app(CityBulletin::class)->for($city[0]);
        $this->assertFalse($figures['enough']);
        $this->assertNull($figures['spent']);
        $this->assertNull($figures['split']);
        $this->assertNull($figures['wealth']);

        $this->actingAs($city[0])->get('/education/main-hall')->assertOk()
            ->assertSee('Your city has 2 citizens')->assertSee('With 5 citizens or more')
            ->assertDontSee('The richest fifth')->assertDontSee('Out of every 100 zeds')->assertDontSee('Spent in May');
    }

    public function test_before_the_bills_go_out_the_bulletin_shows_last_month(): void
    {
        $city = $this->students(5);
        $city->each(fn ($student) => $this->month($student, 1000, 1000, 0));

        Carbon::setTestNow(Carbon::create(2026, 6, 3, 10, 0, 0, 'Europe/Berlin'));
        $this->assertSame('2026-05', app(CityBulletin::class)->for($city[0])['month']->format('Y-m'));

        Carbon::setTestNow(Carbon::create(2026, 6, 8, 10, 0, 0, 'Europe/Berlin'));
        $june = app(CityBulletin::class)->for($city[0]);
        $this->assertSame('2026-06', $june['month']->format('Y-m'));
        $this->assertNull($june['split'], 'no zero-by-zero slide in a month without movements');

        // a city that starts on the 3rd has no last month
        $new = $this->students(1, '9802')->first();
        Carbon::setTestNow(Carbon::create(2026, 6, 3, 10, 0, 0, 'Europe/Berlin'));
        $this->assertSame('2026-06', app(CityBulletin::class)->for($new)['month']->format('Y-m'));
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
        foreach (['es' => ['Salarios de mayo', 'De cada 100 zeds', '19.762,00'], 'fr' => ['Salaires en mai', 'Sur 100 zeds', 'Eurostat, 2025'], 'de' => ['Gehälter im Mai', 'Von 100 Zeds', 'Weltbank']] as $locale => $texts) {
            $city[0]->forceFill(['preferred_language' => $locale])->save();
            $html = $this->actingAs($city[0]->fresh())->withSession(['locale' => $locale])->get('/education/main-hall')->assertOk();
            foreach ($texts as $text) {
                $html->assertSee($text);
            }
            $html->assertDontSee('cityhall.');
        }
    }
}
