<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\AutopilotPeriod;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Referendum;
use App\Models\ReferendumVote;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Services\CityReferendums;
use App\Support\NotificationText;
use App\Support\ReferendumCatalogue;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The city's referendums (Daniel, 2026-12-24): "los referéndums deben estar escritos para el voto, después de
 * votar, pueden leer las consecuencias de tal voto ... no tiene efecto ... haz 3 al año, pero haz 6 por si una
 * clase está dos años haciendo un nivel. Zedville los pone, lo que haga el tutor es su decisión".
 */
class CityReferendumsTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-01 09:00'); // the 4th month of a year that begins in September
    }

    private function classAt(string $level = 'Rookie', string $name = '8A', array $class = [], string $sid = '1'): SchoolClass
    {
        $grade = Grade::firstOrCreate(['sid' => $sid, 'name' => 'Grade of ' . $level], ['grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);

        return SchoolClass::create($class + ['sid' => $sid, 'name' => $name, 'grade_id' => $grade->id]);
    }

    private function student(SchoolClass $class): User
    {
        $user = User::factory()->create(['role' => 4, 'sid' => $class->sid, 'grade' => $class->id]);
        $this->finishActivation($user);

        return $user;
    }

    private function tutor(SchoolClass ...$classes): User
    {
        $tutor = User::factory()->create(['role' => 3, 'sid' => $classes[0]->sid]);
        $tutor->tutoredClasses()->attach(collect($classes)->pluck('id'));

        return $tutor;
    }

    private function vote(Referendum $referendum, User $student, string $vote)
    {
        return $this->actingAs($student)->postJson("/education/referendum/{$referendum->id}/vote", ['vote' => $vote]);
    }

    // ── The questions ───────────────────────────────────────────────

    public function test_each_level_has_three_months_with_two_or_three_questions_and_none_is_repeated(): void
    {
        $given = collect(ReferendumCatalogue::LEVELS)->each(function ($months) {
            $this->assertCount(3, $months);
            foreach ($months as $questions) {
                $this->assertContains(count($questions), [2, 3]);
            }
        })->flatten();

        $this->assertCount(33, $given); // «Broken windows» is for the Rookies and for the Intermediates
        $this->assertEqualsCanonicalizing(ReferendumCatalogue::keys(), $given->unique()->all());
        $this->assertSame(GradeLevel::orderBy('sort_order')->pluck('sort_order')->map(fn ($n) => (int) $n)->all(), array_keys(ReferendumCatalogue::LEVELS));
    }

    public function test_every_question_says_the_same_in_the_four_languages(): void
    {
        $numbers = function (string $text) {
            $text = preg_replace('/[\x{00a0}\x{202f}]/u', '', $text);
            $text = str_replace(',', '.', preg_replace('/(?<=\d)[.,](?=\d{3}(\D|$))/', '', $text));
            preg_match_all('/\d+(?:\.\d+)?/', $text, $all);
            sort($all[0]);

            return $all[0];
        };
        foreach (ReferendumCatalogue::keys() as $key) {
            $english = ReferendumCatalogue::text($key, 'en');
            foreach (self::LOCALES as $locale) {
                $text = ReferendumCatalogue::text($key, $locale);
                $this->assertSame(['q', 'now', 'yes', 'no', 'yes_not', 'no_not', 'where', 'real'], array_keys($text), "$locale $key");
                $this->assertStringEndsWith('?', $text['q'], "$locale $key");
                $this->assertCount(2, $text['yes'], "$locale $key: what is won and what it costs");
                $this->assertCount(2, $text['no'], "$locale $key: what is won and what it costs");
                $this->assertCount(count($english['real']), $text['real'], "$locale $key");
                // what could happen is chosen out of two: the four that aren't so are other sentences (Daniel, 2026-12-25)
                foreach (['yes', 'no'] as $side) {
                    $this->assertCount(2, $text[$side . '_not'], "$locale $key");
                }
                $lines = array_merge($text['yes'], $text['no'], $text['yes_not'], $text['no_not']);
                $this->assertCount(8, array_unique($lines), "$locale $key");
                foreach (\Illuminate\Support\Arr::dot($text) as $part => $line) {
                    $this->assertNotSame('', trim($line));
                    // "twice" is written with a number in the others, and billions as thousands of millions
                    if (!in_array("$key.$part", ['pool.yes.1', 'stadium.real.0', 'donors.real.1'], true)) {
                        $this->assertSame($numbers(data_get($english, $part)), $numbers($line), "$locale $key.$part");
                    }
                }
            }
            // short enough to come in both languages in a hybrid class
            foreach (\Illuminate\Support\Arr::dot($english) as $part => $line) {
                $this->assertLessThanOrEqual(14, count(explode(' ', str_replace("\u{a0}", ' ', $line))), "$key.$part");
            }
            $this->assertStringStartsWith('https://', ReferendumCatalogue::source($key)[1]);
            $this->assertNotNull(\App\Support\Icon::url(ReferendumCatalogue::icon($key)), "$key has no picture");
        }
    }

    /** Daniel, 2026-12-25: "verdaderas preguntas de decisión" - and for schools of any country and religion. */
    public function test_every_question_asks_for_a_decision_and_works_anywhere(): void
    {
        foreach (ReferendumCatalogue::keys() as $key) {
            foreach (['en' => 'Should ', 'es' => '¿Quieres ', 'fr' => 'Veux-tu ', 'de' => 'Soll'] as $locale => $asks) {
                $text = ReferendumCatalogue::text($key, $locale);
                $this->assertStringStartsWith($asks, $text['q'], "$locale $key");
                $this->assertDoesNotMatchRegularExpression('/sunday|domingo|dimanche|sonntag/i', $text['q'] . $text['now'], "$locale $key");
            }
        }
    }

    // ── Opening and closing by themselves ───────────────────────────

    public function test_it_opens_on_the_first_of_its_month_and_closes_at_the_end(): void
    {
        [$class, $empty, $noLevel] = [$this->classAt(), $this->classAt('Rookie', '8B'), SchoolClass::create(['sid' => '1', 'name' => 'X'])];
        $this->student($class);
        $this->student($noLevel);

        $this->assertSame(['windows'], CityReferendums::openAll()->pluck('key')->all(), 'only the class with a level and students');
        $this->assertCount(0, CityReferendums::openAll(), 'once');
        $row = Referendum::sole();
        $this->assertSame(['2026-12-01', '2026-12-31', $class->id, null], [$row->start_date->toDateString(), $row->end_date->toDateString(), $row->class_id, $row->created_by]);
        $this->assertSame(Referendum::OPEN, $row->state());

        Carbon::setTestNow('2027-01-01 00:10');
        $this->assertSame(Referendum::CLOSED, $row->state());
        $this->assertCount(0, CityReferendums::openAll(), 'January has none');
        $this->assertSame('2027-04-01', CityReferendums::next($class)->toDateString());

        Carbon::setTestNow('2027-04-03 08:00');
        $this->assertSame('bus', CityReferendums::openDue($class)->key);
        $this->assertNull(CityReferendums::next($class), 'the last of the year');
    }

    public function test_with_few_days_left_it_stays_open_the_next_month_too(): void
    {
        $class = $this->classAt();
        $this->student($class);
        Carbon::setTestNow('2026-12-24 12:00');

        $this->assertSame('2027-01-31', CityReferendums::openDue($class)->end_date->toDateString());
    }

    public function test_a_second_year_at_the_level_brings_the_other_questions(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        $keys = [];
        foreach ([2026, 2027, 2028] as $year) {
            Carbon::setTestNow("$year-12-01 09:00");
            $keys[] = CityReferendums::openDue($class)->key;
            if ($year === 2026) {
                $this->vote(Referendum::sole(), $student, 'yes')->assertOk();
            }
        }
        $this->assertSame(['windows', 'pension', 'baby'], $keys);

        // whoever repeats the year in another class gets the ones they haven't voted on
        $new = $this->classAt('Rookie', '8B');
        $student->update(['grade' => $new->id]);
        Carbon::setTestNow('2029-12-01 09:00');
        $this->assertSame('pension', CityReferendums::openDue($new)->key);
    }

    public function test_a_month_on_autopilot_passes_it_to_the_next_one(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        AutopilotPeriod::create(['student_id' => $student->id, 'start_date' => '2026-12-01', 'end_date' => '2027-01-03', 'reason' => 'Holidays', 'created_by' => $student->id, 'status' => 'active']);

        $this->assertNull(CityReferendums::openDue($class));
        $this->assertSame('2027-01-01', CityReferendums::next($class)->toDateString());
        Carbon::setTestNow('2027-01-04 09:00');
        $this->assertSame(['windows', '2027-01-31'], [CityReferendums::openDue($class)->key, Referendum::sole()->end_date->toDateString()]);
    }

    public function test_an_intermediate_class_counts_its_months_from_the_one_it_started_in(): void
    {
        $class = $this->classAt('Intermediate', '10A', ['intermediate_started_on' => '2026-11-01']);
        $this->student($class);

        $this->assertSame('wages', CityReferendums::openDue($class)->key, 'its second month');
    }

    // ── Voting ──────────────────────────────────────────────────────

    public function test_the_ballot_has_only_the_question_and_what_would_happen_is_read_after_voting(): void
    {
        $class = $this->classAt();
        [$me, $other] = [$this->student($class), $this->student($class)];
        $text = ReferendumCatalogue::text('windows', 'en');
        $after = array_map(fn ($line) => e($line), [$text['yes'][0], $text['yes'][1], $text['no'][0], $text['no'][1], $text['where'], $text['real'][0]]);

        $page = $this->actingAs($me)->get('/education/civic-chamber')->assertOk()->assertSee($text['q'])->assertSee($text['now']);
        $referendum = Referendum::sole();
        $this->vote($referendum, $other, 'no')->assertOk();
        $trick = $this->actingAs($me)->get('/education/civic-chamber?read=' . $referendum->id)->assertOk();
        foreach ($after as $line) {
            $page->assertDontSee($line, false);
            $trick->assertDontSee($line, false);
        }
        $trick->assertDontSee('class="rf-bar"', false)->assertDontSee('1 Vote')->assertSee('name="vote"', false);

        $url = $this->vote($referendum, $me, 'yes')->assertOk()->assertJson(['success' => true])->json('url');
        $read = $this->actingAs($me)->get($url)->assertOk()->assertSee('You voted yes.')->assertSeeInOrder([$text['yes'][0], $text['no'][0], $text['real'][0]])
            ->assertDontSee('name="vote"', false);
        foreach ($after as $line) {
            $read->assertSee($line, false);
        }
        // whoever voted no reads what would happen with a No first
        $this->actingAs($other)->get($url)->assertSee('You voted no.')->assertSeeInOrder([$text['no'][0], $text['yes'][0]]);
        $this->actingAs($me)->get('/education/civic-chamber')->assertSee('You have voted.')->assertSee('January 1, 2027')->assertDontSee('class="rf-bar"', false);

        $this->vote($referendum, $me, 'no')->assertJson(['success' => false]);
        $this->assertSame('yes', ReferendumVote::where('student_id', $me->id)->sole()->vote);
    }

    public function test_the_result_comes_out_when_it_has_closed(): void
    {
        $class = $this->classAt();
        [$a, $b, $c] = [$this->student($class), $this->student($class), $this->student($class)];
        $referendum = CityReferendums::openDue($class);
        $page = fn () => $this->actingAs($a)->get('/education/civic-chamber')->assertOk();
        $hall = fn () => $this->actingAs($a)->get('/education/main-hall')->assertOk();
        foreach ([[$a, 'yes'], [$b, 'no'], [$c, 'no']] as [$student, $vote]) {
            $this->vote($referendum, $student, $vote)->assertOk();
        }
        $hall()->assertDontSee('The last referendum');

        Carbon::setTestNow('2027-01-05 09:00');
        $page()->assertSee('No won')->assertSee('67%')->assertSee('33%')->assertSee('3 votes');
        $hall()->assertSee('The last referendum')->assertSee('67%');
        $this->vote($referendum, $this->student($class), 'yes')->assertNotFound();

        ReferendumVote::where('student_id', $c->id)->delete();
        $page()->assertSee('A tie')->assertDontSee('Yes won');
        ReferendumVote::query()->delete();
        $page()->assertSee('Nobody voted')->assertDontSee('Yes won');
        $hall()->assertDontSee('The last referendum');
        Carbon::setTestNow('2027-02-05 09:00');
        $hall()->assertDontSee('The last referendum');
    }

    public function test_the_vote_is_secret_and_its_notice_comes_in_the_students_language(): void
    {
        $class = $this->classAt('Rookie', '8A', ['default_language' => 'es', 'language_mode' => 'locked']);
        $student = $this->student($class);
        $this->vote(CityReferendums::openDue($class), $student, 'no')->assertOk();

        $notice = AppNotification::where('user_id', $student->id)->where('type', 'vote_cast')->sole();
        $this->assertStringNotContainsString('"no"', $notice->body);
        app()->setLocale('es');
        $this->assertSame(['Voto guardado', 'Hemos guardado tu voto en «' . ReferendumCatalogue::text('windows', 'es')['q'] . '». Es secreto.'], NotificationText::for($notice->fresh()));
    }

    public function test_it_waits_on_the_dashboard_until_the_student_votes(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        $line = 'Vote: ' . ReferendumCatalogue::text('windows', 'en')['q'];

        $this->actingAs($student)->get('/dashboard')->assertOk()->assertSee($line);
        $this->vote(Referendum::sole(), $student, 'yes')->assertOk();
        $this->actingAs($student)->get('/dashboard')->assertOk()->assertDontSee($line);
    }

    /** @dataProvider languages */
    public function test_all_of_them_can_be_voted_and_read_in_every_language(string $locale, string $level): void
    {
        $class = $this->classAt('Rookie', '8A', ['default_language' => $locale, 'language_mode' => 'locked', 'language_level' => $level]);
        $student = $this->student($class);
        foreach (ReferendumCatalogue::keys() as $key) {
            Referendum::query()->delete();
            $referendum = Referendum::create(['key' => $key, 'question' => 'x', 'status' => 'open', 'sid' => '1', 'class_id' => $class->id, 'start_date' => '2026-12-01', 'end_date' => '2026-12-31']);
            $ballot = $this->actingAs($student)->get('/education/civic-chamber')->assertOk()->getContent();
            $this->vote($referendum, $student, 'yes')->assertOk();
            $read = $this->actingAs($student)->get('/education/civic-chamber?read=' . $referendum->id)->assertOk()->getContent();
            $text = ReferendumCatalogue::text($key, $locale);
            $this->assertTrue(str_contains($ballot, e($text["q"])), "$locale $key Q");
            $this->assertTrue(str_contains($ballot, e($text["now"])), "$locale $key NOW");
            foreach (array_merge($text['yes'], $text['no'], $text['real']) as $line) {
                $this->assertFalse(str_contains($ballot, e($line)), "$locale $key: read before voting" . ": $line");
                $this->assertTrue(str_contains($read, e($line)), "$locale $key: $line");
            }
            $this->assertDoesNotMatchRegularExpression('/zvhy|referendums\.|cityhall\./', strip_tags(preg_replace('~<(script|style)\b.*?</\1>~s', '', $ballot . $read)), "$locale $key");
        }
    }

    public function languages(): array
    {
        return ['English' => ['en', 'standard'], 'Spanish' => ['es', 'standard'], 'French, for beginners' => ['fr', 'beginner'], 'German, hybrid' => ['de', 'hybrid']];
    }

    // ── What the tutor does ─────────────────────────────────────────

    public function test_the_tutor_takes_one_out_puts_it_back_or_opens_it_another_day(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        $tutor = $this->tutor($class);
        $do = fn (string $key, string $do) => $this->actingAs($tutor)->post("/admin/referendum/zedville/{$class->id}/{$key}/{$do}");

        $this->actingAs($tutor)->get('/admin/referendum')->assertOk()->assertSee('Should everyone pay')->assertSee('0 of 1 have voted')->assertSee('For a second year at this level (4)');
        $this->vote(Referendum::sole(), $student, 'yes')->assertOk();

        $do('windows', 'out')->assertRedirect();
        $this->assertSame([Referendum::SKIPPED, 0, 0], [Referendum::sole()->state(), ReferendumVote::count(), AppNotification::where('type', 'vote_cast')->count()]);
        $this->assertNull(CityReferendums::openDue($class), 'it stays out');
        $this->actingAs($student)->get('/education/civic-chamber')->assertDontSee('name="vote"', false)->assertSee('The next referendum opens on April 1, 2027.');

        $do('windows', 'back')->assertRedirect();
        $this->assertSame(Referendum::OPEN, Referendum::sole()->state());

        // April's, today; in April there isn't another
        $do('bus', 'open')->assertRedirect();
        $this->assertSame('2026-12-01', Referendum::where('key', 'bus')->sole()->start_date->toDateString());
        Carbon::setTestNow('2027-04-01 09:00');
        $this->assertNull(CityReferendums::openDue($class));

        $do('metro', 'open')->assertNotFound(); // another level's
        $this->assertSame(['windows', 'bus'], CityReferendums::plan($class)->whereNotNull('row')->pluck('key')->all());
    }

    public function test_a_question_of_the_tutors_own(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        $tutor = $this->tutor($class);
        $own = ['question' => 'Plants in class?', 'description' => 'We have none.', 'yes_text' => 'We water them in turns.', 'no_text' => 'More room on the tables.',
            'start_date' => '2026-12-03', 'end_date' => '2026-12-10', 'voters' => 'class:' . $class->id];

        $this->actingAs($tutor)->post('/admin/referendum/store', ['end_date' => '2026-12-02'] + $own)->assertSessionHasErrors('end_date');
        $this->actingAs($tutor)->post('/admin/referendum/store', ['voters' => 'school:1'] + $own)->assertSessionHasErrors('voters');
        $this->actingAs($tutor)->post('/admin/referendum/store', $own)->assertRedirect()->assertSessionHasNoErrors();
        $referendum = Referendum::where('question', 'Plants in class?')->sole();

        $page = fn (string $query = '') => $this->actingAs($student)->get('/education/civic-chamber' . $query)->assertOk();
        $page()->assertDontSee('<h2 class="rf-q">Plants in class?', false); // not yet: it is only announced
        $this->vote($referendum, $student, 'yes')->assertNotFound();
        Carbon::setTestNow('2026-12-03 09:00');
        $page('?read=' . $referendum->id)->assertSee('Plants in class?')->assertSee('We have none.')->assertDontSee('We water them in turns.');
        $this->vote($referendum, $student, 'yes')->assertOk();
        $page('?read=' . $referendum->id)->assertSeeInOrder(['We water them in turns.', 'More room on the tables.']);

        // once somebody has voted the question stays; the tutor sees how many, not what
        $edit = "/admin/referendum/update/{$referendum->id}";
        $this->actingAs($tutor)->put($edit, ['question' => 'Something else?', 'end_date' => '2026-12-11'])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(['Plants in class?', '2026-12-11'], [$referendum->fresh()->question, $referendum->fresh()->end_date->toDateString()]);
        $this->actingAs($tutor)->get('/admin/referendum')->assertSee('1 of 1 have voted')->assertDontSee('won with')->assertDontSee($student->name);

        $this->actingAs($tutor)->post("/admin/referendum/close/{$referendum->id}")->assertRedirect();
        $this->actingAs($tutor)->get('/admin/referendum')->assertSee('Yes won with 100% of 1 vote');
        $page()->assertSee('Yes won');
        $this->actingAs($tutor)->put($edit, ['end_date' => '2026-12-20'])->assertRedirect();
        $this->assertSame(Referendum::OPEN, $referendum->fresh()->state(), 'a later last day opens it again');
        $this->actingAs($tutor)->delete("/admin/referendum/delete/{$referendum->id}")->assertRedirect();
        $this->assertSame([0, 0], [Referendum::where('question', 'Plants in class?')->count(), ReferendumVote::count()]);
    }

    public function test_each_role_sees_and_changes_what_is_theirs(): void
    {
        SchoolDomain::unguarded(fn () => SchoolDomain::create(['id' => 1, 'school_name' => 'One School', 'school_code' => 'ONE', 'school_phone' => '1', 'country_region' => 'Germany', 'timezone' => 'Europe/Berlin', 'school_domain' => 'one.example']));
        [$mine, $sister, $far] = [$this->classAt(), $this->classAt('Rookie', '8B'), $this->classAt('Rookie', '8A', [], '2')];
        [$tutor, $colleague, $stranger] = [$this->tutor($mine), $this->tutor($sister), $this->tutor($far)];
        $admin = User::factory()->create(['role' => 2, 'sid' => '1']);
        $super = User::factory()->create(['role' => 1]);
        $ask = fn (User $who, string $question, string $voters) => $this->actingAs($who)->post('/admin/referendum/store', ['question' => $question, 'end_date' => '2026-12-20', 'voters' => $voters])->assertSessionHasNoErrors();

        // for the whole Grade: both tutors see it, only its author changes it
        $ask($tutor, 'A Grade trip?', 'grade:' . $mine->grade_id);
        $ask($super, 'A school garden?', 'school:1');
        $grade = Referendum::where('question', 'A Grade trip?')->sole();
        foreach ([$mine, $sister] as $class) {
            $this->actingAs($this->student($class))->get('/education/civic-chamber')->assertSee('A Grade trip?')->assertSee('A school garden?');
        }
        $this->actingAs($this->student($far))->get('/education/civic-chamber')->assertDontSee('A Grade trip?')->assertDontSee('A school garden?');
        foreach ([$tutor, $colleague, $admin, $super] as $viewer) {
            $this->actingAs($viewer)->get('/admin/referendum')->assertOk()->assertSee('A Grade trip?')->assertSee('A school garden?');
        }
        $this->actingAs($stranger)->get('/admin/referendum')->assertOk()->assertDontSee('A Grade trip?');
        $this->actingAs($tutor)->get("/admin/referendum/edit/{$grade->id}")->assertOk();
        $this->actingAs($colleague)->get("/admin/referendum/edit/{$grade->id}")->assertForbidden();
        $this->actingAs($stranger)->get("/admin/referendum/edit/{$grade->id}")->assertNotFound();

        // the School Admin looks and touches nothing
        $this->actingAs($admin)->get('/admin/referendum')->assertDontSee('Open now')->assertDontSee('Take out')->assertDontSee('Ask your own question');
        $this->actingAs($admin)->post("/admin/referendum/close/{$grade->id}")->assertForbidden();
        $this->actingAs($tutor)->post("/admin/referendum/zedville/{$sister->id}/windows/open")->assertNotFound();

        // of Zedville's only the last day changes, and deleting it takes it out of the class
        $zedvilles = Referendum::where('class_id', $mine->id)->where('key', 'windows')->sole();
        $this->actingAs($tutor)->put("/admin/referendum/update/{$zedvilles->id}", ['question' => 'Other?', 'end_date' => '2026-12-15'])->assertRedirect();
        $this->assertSame(['2026-12-15', false], [$zedvilles->fresh()->end_date->toDateString(), $zedvilles->fresh()->question === 'Other?']);
        $this->actingAs($tutor)->delete("/admin/referendum/delete/{$zedvilles->id}")->assertRedirect();
        $this->assertSame(Referendum::SKIPPED, $zedvilles->fresh()->state());
        $this->assertNull(CityReferendums::openDue($mine), 'or it would open again by itself');
    }
}
