<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Emergency;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Mailbox;
use App\Models\Referendum;
use App\Models\ReferendumVote;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Models\VandalismEffect;
use App\Services\BrokenWindows;
use App\Services\CityReferendums;
use App\Services\EmergencyService;
use App\Services\LedgerService;
use App\Support\Cases;
use App\Support\LevelFeatures;
use App\Support\Learning;
use App\Support\ReferendumCatalogue;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «Broken windows», the vote with a real effect (Daniel, 2026-12-29: «vale, 50 zeds, tiene efecto real ... los sustituye, si
 * votan que no, tendrán una consecuencia con un gasto mayor»), and the two cases about vandalism without a vote.
 */
class BrokenWindowsTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function setUp(): void
    {
        parent::setUp();
        LevelFeatures::flush();
        Carbon::setTestNow('2026-12-01 09:00'); // a Rookie class's 4th month: the referendum's
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
        parent::tearDown();
    }

    private function classAt(string $level = 'Rookie', array $class = []): SchoolClass
    {
        $grade = Grade::firstOrCreate(['sid' => '1', 'name' => "Grade of $level"], ['grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);

        return SchoolClass::create($class + ['sid' => '1', 'name' => 'A', 'grade_id' => $grade->id]);
    }

    private function student(SchoolClass $class, float $balance = 1000, array $user = []): User
    {
        $student = User::factory()->create($user + ['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($student);
        $account = BankAccount::firstOrCreate(['student_id' => $student->id], ['sid' => '1', 'student_name' => $student->name, 'student_email' => $student->email, 'card_pin' => '1234']);
        $account->forceFill(['created_at' => $student->created_at])->save();
        LedgerService::post($student->id, 'credit', 'Income', $balance, 'Monthly Salary Credit', ['sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => $student->created_at]);

        return $student;
    }

    private function balance(User $student): float
    {
        return round(LedgerService::currentBalance($student->id), 2);
    }

    private function votes(SchoolClass $class, array $votes): Referendum
    {
        $referendum = CityReferendums::openNow($class, BrokenWindows::KEY);
        foreach ($votes as [$student, $vote]) {
            $this->actingAs($student)->postJson("/education/referendum/{$referendum->id}/vote", ['vote' => $vote])->assertOk()->assertJson(['success' => true]);
        }

        return $referendum;
    }

    public function test_with_a_yes_everyone_pays_the_repairs_once_also_who_voted_no_or_did_not_vote(): void
    {
        $class = $this->classAt();
        $students = [$yes, $no, $absent, $also] = [$this->student($class), $this->student($class), $this->student($class), $this->student($class)];
        $referendum = $this->votes($class, [[$yes, 'yes'], [$also, 'yes'], [$no, 'no']]);
        $this->assertSame(0, BrokenWindows::settle($yes), 'not while it is open');

        Carbon::setTestNow('2027-01-06 09:00');
        $this->assertSame(0, BrokenWindows::settle($yes), 'a week after the last day');
        Carbon::setTestNow(BrokenWindows::payDay($referendum)->setTime(9, 0));
        foreach ($students as $student) {
            $this->assertSame([1, 0], [BrokenWindows::settle($student), BrokenWindows::settle($student)]);
            $this->assertSame(1000 - BrokenWindows::FEE, $this->balance($student));
            $line = Transaction1::where('user_id', $student->id)->where('description', BrokenWindows::LINE)->sole();
            $this->assertEquals(BrokenWindows::FEE, $line->amount);
        }
        $this->assertSame(0, Mailbox::where('template', 'vandalism')->count());
        $this->assertSame(4, VandalismEffect::where('kind', BrokenWindows::REPAIRS)->count());
    }

    /** @dataProvider lost */
    public function test_without_a_majority_something_breaks_in_each_home_and_costs_more(array $votes): void
    {
        $class = $this->classAt();
        $students = [$this->student($class), $this->student($class), $this->student($class)];
        $referendum = $this->votes($class, array_map(fn ($i) => [$students[$i], $votes[$i]], array_keys($votes)));

        Carbon::setTestNow($referendum->end_date->copy()->addDays(8)->setTime(9, 0)->subDay());
        $this->assertSame(0, collect($students)->sum(fn ($student) => BrokenWindows::settle($student)));
        Carbon::setTestNow($referendum->end_date->copy()->addMonthNoOverflow()->setTime(9, 0)); // «en un mes»
        foreach ($students as $student) {
            $this->assertSame([1, 0], [BrokenWindows::settle($student), BrokenWindows::settle($student)]);
            $effect = VandalismEffect::where('user_id', $student->id)->sole();
            $this->assertGreaterThan(BrokenWindows::FEE, $effect->amount);
            $this->assertSame(1000 - (float) $effect->amount, $this->balance($student));
            $this->assertNull($effect->emergency_id);
            $letter = Mailbox::where('student_id', $student->id)->where('template', 'vandalism')->sole();
            $html = $this->actingAs($student)->get('/profile/mailbox/show/' . base64_encode($letter->id))->assertOk()->json('html');
            $this->assertStringContainsString('probably', $html);
        }
    }

    public function lost(): array
    {
        return ['the no wins' => [['no', 'no', 'yes']], 'a tie: the plan needs a majority' => [['no', 'yes']]];
    }

    public function test_nothing_happens_without_votes_or_to_whoever_came_after(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        $referendum = $this->votes($class, []);
        Carbon::setTestNow('2027-01-25 09:00');
        $this->assertSame(0, BrokenWindows::settle($student), 'nobody voted');

        ReferendumVote::create(['referendum_id' => $referendum->id, 'student_id' => $student->id, 'vote' => 'yes']);
        $late = $this->student($class, 1000, ['created_at' => '2027-01-08']);
        $this->assertSame([1, 0], [BrokenWindows::settle($student), BrokenWindows::settle($late)]);

        $back = $this->student($class);
        Carbon::setTestNow('2027-04-10 09:00');
        $this->assertSame(0, BrokenWindows::settle($back), 'months later there is nothing to pay');
    }

    public function test_without_the_money_the_account_goes_into_overdraft(): void
    {
        $class = $this->classAt();
        $student = $this->student($class, 20);
        $referendum = $this->votes($class, [[$student, 'yes']]);
        Carbon::setTestNow(BrokenWindows::payDay($referendum));
        BrokenWindows::settle($student);
        $this->assertSame(20 - BrokenWindows::FEE, $this->balance($student));
    }

    public function test_an_intermediates_damage_is_their_second_unexpected_expense_and_not_one_more(): void
    {
        $class = $this->classAt('Intermediate');
        $student = $this->student($class);
        $referendum = $this->votes($class, [[$student, 'no']]);
        Carbon::setTestNow($referendum->end_date->copy()->addMonthNoOverflow());
        $this->assertTrue(EmergencyService::settings(EmergencyService::levelId($student))['enabled']);

        $this->assertSame(1, BrokenWindows::settle($student));
        $emergency = Emergency::where('user_id', $student->id)->sole();
        $this->assertSame([2, BrokenWindows::kindFor($referendum, $student), 1000.0], [(int) $emergency->number, $emergency->kind, $this->balance($student)], 'they choose how to pay it');
        $this->assertTrue(BrokenWindows::replacesEmergency($student));
        $this->actingAs($student)->get(route('emergency.show'))->assertOk();
    }

    public function test_the_story_comes_before_the_ballot_in_every_language(): void
    {
        foreach (self::LOCALES as $locale) {
            foreach (['standard', 'beginner', 'hybrid'] as $level) {
                if ($locale === 'en' && $level === 'hybrid') {
                    continue;
                }
                Referendum::query()->delete();
                $class = $this->classAt('Rookie', ['name' => "$locale $level", 'default_language' => $locale, 'language_mode' => 'locked', 'language_level' => $level]);
                $student = $this->student($class);
                CityReferendums::openNow($class, BrokenWindows::KEY);
                $page = $this->actingAs($student)->get('/education/civic-chamber')->assertOk()->getContent();
                $this->assertStringContainsString('class="rw', $page, "$locale $level");
                $this->assertDoesNotMatchRegularExpression('/zvhy|windows\.[a-z]|referendums\.|:(fee|total|residents)/', strip_tags(preg_replace('~<(script|style)\b.*?</\1>~s', '', $page)), "$locale $level");
            }
        }
    }

    public function test_the_bill_is_what_the_residents_pay_between_all(): void
    {
        $this->assertEquals(BrokenWindows::bill(), BrokenWindows::RESIDENTS * BrokenWindows::FEE);
        foreach (self::LOCALES as $locale) {
            foreach (ReferendumCatalogue::text(BrokenWindows::KEY, $locale)['yes'] as $i => $line) {
                $this->assertSame($i === 1, str_contains($line, (string) (int) BrokenWindows::FEE), "$locale: $line");
            }
        }
    }

    // ── The two cases without a vote ────────────────────────────────

    public function test_each_case_has_its_screens_in_every_language(): void
    {
        foreach (['stop' => 'Junior', 'proof' => 'Advance Economist'] as $case => $level) {
            foreach (self::LOCALES as $locale) {
                foreach (['standard', 'beginner', 'hybrid'] as $words) {
                    if ($locale === 'en' && $words === 'hybrid') {
                        continue;
                    }
                    $class = $this->classAt($level, ['name' => "$locale $words $case", 'default_language' => $locale, 'language_mode' => 'locked', 'language_level' => $words]);
                    $page = $this->actingAs($this->student($class))->get(Learning::url("game-$case"))->assertOk()->getContent();
                    $this->assertSame(1, substr_count($page, '</html>'), 'one page and not one in another');
                    $this->assertDoesNotMatchRegularExpression('/zvhy|game_' . $case . '\.|learning\.names|:(all|glass|bench|work|residents|each|times|year|sum|lamp)\b/', strip_tags(preg_replace('~<(script|style)\b.*?</\1>~s', '', $page)), "$case $locale $words");
                }
                $texts = trans("game_$case", [], $locale);
                foreach (Cases::SCREENS[$case] as $screen => [$picture, $right]) {
                    $this->assertArrayHasKey('title', $texts[$screen], "$case $locale $screen");
                    $this->assertArrayHasKey($picture, $texts['alt'], "$case $locale");
                    $this->assertFileExists(public_path("images/holistonomy/windows-$picture.webp"));
                    if ($right === false) {
                        $this->assertArrayNotHasKey('a', $texts[$screen]);
                        continue;
                    }
                    $this->assertSame(array_keys($texts[$screen]['a']), array_keys($texts[$screen]['why']), "$case $locale $screen");
                    $this->assertCount(3, $texts[$screen]['a']);
                    if ($right !== null) {
                        $this->assertArrayHasKey($right, $texts[$screen]['a'], "$case $locale $screen");
                    }
                }
            }
        }
        $this->assertEquals(BrokenWindows::RESIDENTS, array_sum(Cases::STOP), 'one zed each');
    }
}
