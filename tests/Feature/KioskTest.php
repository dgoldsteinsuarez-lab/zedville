<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Elections;
use App\Services\LearningActivities;
use App\Support\Hybrid;
use App\Support\Kiosk;
use App\Support\Learning;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * The Kiosk and the elections of Zedland (Daniel, 2026-12-29: «desarrollar su pensamiento crítico y reconocer sesgos y
 * manipulación»; «Habrá una votación, al segundo año»). Above all: both parties are treated alike, and a vote is secret.
 */
class KioskTest extends TestCase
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
        Hybrid::enable(false);
        parent::tearDown();
    }

    private function classAt(string $level = 'Rookie', array $class = []): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . ' ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);

        return SchoolClass::create($class + ['sid' => '1', 'name' => 'C' . $grade->id, 'grade_id' => $grade->id]);
    }

    private function student(SchoolClass $class): User
    {
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($user);

        return $user;
    }

    private function election(SchoolClass $class, string $first = '2026-12-01', string $last = '2026-12-31'): CalendarEvent
    {
        return LearningActivities::give($class, Elections::KEY, 'required', Carbon::parse($first), Carbon::parse($last));
    }

    private function vote(User $student, string $vote)
    {
        return $this->actingAs($student)->postJson(route('kiosk.vote'), ['vote' => $vote]);
    }

    /** A class whose students have voted this. @param string[] $votes */
    private function voted(array $votes): CalendarEvent
    {
        $class = $this->classAt();
        $event = $this->election($class);
        foreach ($votes as $vote) {
            $this->vote($this->student($class), $vote)->assertOk();
        }

        return $event;
    }

    // ---- both sides alike ----------------------------------------------------------------------------------

    public function test_both_newspapers_use_as_many_tricks_and_publish_as_many_fair_stories(): void
    {
        $stories = collect(Kiosk::raw());
        $biased = $stories->filter(fn ($one) => isset($one[1]))->countBy(fn ($one) => $one[0])->all();
        $this->assertEquals(['free' => 6, 'public' => 6], $biased);
        $this->assertEquals(['free' => 2, 'public' => 2, 'daily' => 4], $stories->reject(fn ($one) => isset($one[1]))->countBy(fn ($one) => $one[0])->all());
        // each trick once, and every activity with stories that lean and stories that don't
        $this->assertEqualsCanonicalizing(Kiosk::TRICKS, $stories->pluck(1)->filter()->values()->all());
        foreach (Kiosk::BIAS as $activity => $keys) {
            $leaning = $stories->only($keys)->filter(fn ($one) => isset($one[1]))->pluck(0);
            $this->assertCount(4, $keys);
            $this->assertGreaterThan(0, 4 - $leaning->count(), $activity);
            $this->assertCount(2, $leaning->unique(), "$activity: only one of the newspapers uses tricks");
        }
        $this->assertEquals(['free' => 4, 'public' => 4, 'daily' => 4], collect(Kiosk::TOPICS)->countBy()->all());
        // in the debate, one trick each
        $this->assertEqualsCanonicalizing(array_keys(Kiosk::PARTIES), array_column(Kiosk::DEBATE, 0));
    }

    public function test_the_trick_is_one_of_the_three_to_choose_from(): void
    {
        $this->assertEqualsCanonicalizing(Arr::flatten(Kiosk::BIAS), array_keys(Kiosk::raw()));
        foreach (Kiosk::raw() as $key => $story) {
            if (isset($story[1])) {
                $this->assertCount(3, array_unique($story[2]), $key);
                $this->assertContains($story[1], $story[2], $key);
                $this->assertEmpty(array_diff($story[2], Kiosk::TRICKS), $key);
            }
        }
    }

    public function test_every_story_is_told_in_the_four_languages(): void
    {
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach (array_keys(Kiosk::BIAS) as $activity) {
                foreach (Kiosk::stories($activity) as $key => $story) {
                    $where = "$key, $locale";
                    $all = $story->head . ' ' . implode(' ', $story->lines);
                    $this->assertSame((bool) $story->trick, str_contains($all, '{') || (bool) $story->cut, "$where: where the trick shows");
                    $this->assertSame(substr_count($all, '{'), substr_count($all, '}'), $where);
                    $this->assertSame((bool) $story->trick, (bool) $story->fair, $where);
                    foreach ($story->bars as $bar) {
                        $this->assertNotEmpty($bar->label, $where);
                    }
                }
            }
            foreach (array_keys(Kiosk::LINE) as $activity) {
                foreach (Kiosk::topics($activity) as $key => $topic) {
                    // the other two newspapers, and not the one that has just been read
                    $this->assertEqualsCanonicalizing(array_diff(array_keys(Kiosk::PAPERS), [$topic->paper]), array_keys($topic->others), "$key, $locale");
                }
            }
            foreach (array_keys(Kiosk::PARTIES) as $party) {
                $this->assertCount(3, __("election.$party.promises"), $locale);
            }
            // a newspaper isn't called like its party (Daniel, 2026-12-29)
            foreach (Kiosk::PARTIES as $party => [$paper]) {
                $this->assertStringNotContainsStringIgnoringCase(__("kiosk.parties.$party.name"), __("kiosk.papers.$paper"));
            }
        }
    }

    public function test_the_pay_slip_favours_neither_party(): void
    {
        $student = $this->student($this->classAt());
        $best = collect(Elections::pay($student))->map(fn ($one) => collect($one['months'])->map(fn ($slips) => collect($slips)->sortByDesc('left')->keys()->first())->all())->all();
        $this->assertSame(['good' => 'solidarity', 'bad' => 'solidarity'], $best['low']);
        $this->assertSame(['good' => 'opportunity', 'bad' => 'opportunity'], $best['high']);
        $this->assertSame(['good' => 'opportunity', 'bad' => 'solidarity'], $best['you']);
    }

    // ---- the pages -----------------------------------------------------------------------------------------

    public function test_every_page_opens_in_every_language_level_and_kind_of_class(): void
    {
        foreach ([['Junior', 'en', 'standard'], ['Rookie', 'es', 'standard'], ['Intermediate', 'fr', 'beginner'], ['Advance', 'de', 'hybrid'], ['Advance Economist', 'es', 'hybrid']] as [$level, $locale, $how]) {
            $class = $this->classAt($level, ['default_language' => $locale, 'language_level' => $how]);
            $this->election($class);
            $this->actingAs($this->student($class));
            $pages = array_merge([route('kiosk.index'), route('kiosk.election')], array_map(fn ($key) => route('kiosk.play', $key), Kiosk::keys()));
            foreach ($pages as $page) {
                $html = $this->get($page)->assertOk()->getContent();
                $this->assertDoesNotMatchRegularExpression('/(kiosk|election)\.[a-z_]+(\.[a-z_]+)*\s*</', $html, "$page, $locale: a text is missing");
            }
        }
        $this->get('/kiosk/bias-9')->assertNotFound();
    }

    public function test_the_city_map_leads_to_it(): void
    {
        $this->actingAs($this->student($this->classAt()))->get(route('education.city'))->assertOk()->assertSee(route('kiosk.index'), false);
    }

    public function test_its_four_stories_finish_the_activity_the_class_was_given(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        $event = LearningActivities::give($class, 'news-bias-1', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        $this->actingAs($student);
        foreach (Kiosk::pieces('bias-1') as $n => $story) {
            $this->postJson(route('kiosk.piece', 'bias-1'), ['piece' => $story, 'right' => false])->assertOk()->assertJson(['count' => $n + 1, 'done' => $n === 3]);
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $student->id, 'activity_id' => $event->id]);
        $this->postJson(route('kiosk.piece', 'bias-1'), ['piece' => 'shops'])->assertUnprocessable();
        // the album of tricks has the ones of its two biased stories
        $this->assertSame(['compare', 'cause'], $this->get(route('kiosk.index'))->viewData('found'));
    }

    // ---- the elections --------------------------------------------------------------------------------------

    public function test_a_class_votes_only_when_it_has_its_elections(): void
    {
        $student = $this->student($this->classAt());
        $this->actingAs($student)->get(route('kiosk.election'))->assertRedirect(route('kiosk.index'));
        $this->vote($student, 'blank');
        $this->assertDatabaseCount('election_ballots', 0);
        $this->get(route('kiosk.index'))->assertSee(__('election.later'));
    }

    public function test_the_vote_can_only_come_by_the_ballot_box(): void
    {
        $class = $this->classAt();
        $event = $this->election($class);
        $student = $this->student($class);
        // not as one more piece of the activity
        $this->actingAs($student)->postJson('/kiosk/election/piece', ['piece' => 'vote']);
        $this->assertFalse(Elections::hasVoted($student, $event));
        $this->vote($student, 'mayor')->assertUnprocessable();
        $this->assertDatabaseCount('election_ballots', 0);
    }

    public function test_everybody_votes_once(): void
    {
        $class = $this->classAt();
        $event = $this->election($class);
        $student = $this->student($class);
        $this->vote($student, 'solidarity')->assertOk()->assertJson(['count' => 1]);
        $this->vote($student, 'opportunity')->assertOk();
        $this->assertSame(['blank' => 0, 'opportunity' => 0, 'solidarity' => 1], $this->ballots($event));
        // a tutor who tries it doesn't vote
        $this->vote(User::factory()->create(['role' => 3, 'sid' => '1', 'grade' => $class->id]), 'solidarity')->assertOk();
        $this->assertSame(1, array_sum($this->ballots($event)));
    }

    private function ballots(CalendarEvent $event): array
    {
        return DB::table('election_ballots')->where('event_id', $event->id)->orderBy('party')->pluck('votes', 'party')->map(fn ($n) => (int) $n)->all();
    }

    public function test_nothing_says_what_a_student_voted(): void
    {
        // the ballot box has no student and no time
        $this->assertEqualsCanonicalizing(['event_id', 'party', 'votes'], array_diff(Schema::getColumnListing('election_ballots'), ['id']));

        $class = $this->classAt();
        $this->election($class);
        [$one, $other] = [$this->student($class), $this->student($class)];
        $said = $this->vote($one, 'solidarity')->getContent();
        $this->assertSame($said, $this->vote($other, 'opportunity')->getContent());
        // what is kept about both is the same
        $kept = fn ($student) => LearningProgress::where('student_id', $student->id)->where('activity', Elections::KEY)->first()->pieces;
        $this->assertEquals($kept($one), $kept($other));
        foreach ([$one, $other] as $student) {
            foreach (['activity_completions' => 'student_id'] as $table => $column) {
                $this->assertDoesNotMatchRegularExpression('/solidarity|opportunity|blank/', DB::table($table)->where($column, $student->id)->get()->toJson());
            }
        }
    }

    public function test_the_result_waits_until_the_days_are_over(): void
    {
        $event = $this->voted(['opportunity', 'opportunity', 'opportunity', 'solidarity', 'solidarity', 'blank']);
        $this->assertEquals((object) ['state' => 'open', 'voted' => 6, 'winner' => null, 'clear' => false, 'shares' => []], Elections::result($event));
        $student = User::where('grade', $event->classId)->first();
        $this->assertNull($this->actingAs($student)->get(route('kiosk.election'))->assertOk()->viewData('result'));

        Carbon::setTestNow('2027-01-02 10:00');
        $result = Elections::result($event);
        $this->assertSame(['done', 'opportunity', false], [$result->state, $result->winner, $result->clear]);
        $this->assertEqualsWithDelta(.5, $result->shares['opportunity'], .001);
        $this->get(route('kiosk.election'))->assertOk()->assertSee(__('election.result'))->assertSee('50%');
        // and nobody votes any more
        $late = $this->student(SchoolClass::find($event->classId));
        $this->vote($late, 'blank');
        $this->assertSame(6, array_sum($this->ballots($event)));
    }

    public function test_a_result_that_would_tell_a_vote_has_no_figures(): void
    {
        $few = $this->voted(['opportunity', 'opportunity', 'solidarity', 'blank']);
        $same = $this->voted(['solidarity', 'solidarity', 'solidarity', 'solidarity', 'opportunity']);
        $tie = $this->voted(['solidarity', 'solidarity', 'opportunity', 'opportunity', 'blank']);
        Carbon::setTestNow('2027-01-02 10:00');
        $this->assertSame(['few', null, []], [Elections::result($few)->state, Elections::result($few)->winner, Elections::result($few)->shares]);
        $this->assertSame(['solidarity', true, []], [Elections::result($same)->winner, Elections::result($same)->clear, Elections::result($same)->shares]);
        $this->assertSame([null, false], [Elections::result($tie)->winner, Elections::result($tie)->clear]);
        foreach ([$few, $same, $tie] as $event) {
            $this->actingAs(User::where('grade', $event->classId)->first())->get(route('kiosk.election'))->assertOk()
                ->assertSee(__(['few' => 'election.few', 'same' => 'election.clear', 'tie' => 'election.tie'][$event->is($few) ? 'few' : ($event->is($same) ? 'same' : 'tie')]));
        }
    }

    public function test_a_second_election_asks_for_a_new_vote(): void
    {
        $class = $this->classAt();
        $this->election($class);
        $student = $this->student($class);
        $this->vote($student, 'blank');
        Carbon::setTestNow('2027-05-05 10:00');
        $second = $this->election($class, '2027-05-01', '2027-05-31');
        $this->assertFalse(Elections::hasVoted($student, $second));
        $this->vote($student, 'solidarity');
        $this->assertSame(['blank' => 0, 'opportunity' => 0, 'solidarity' => 1], $this->ballots($second));
    }

    public function test_the_tutor_and_admin_read_how_many_voted_and_the_result(): void
    {
        $event = $this->voted(['opportunity', 'opportunity', 'opportunity', 'solidarity', 'solidarity', 'blank']);
        $class = SchoolClass::find($event->classId);
        $line = fn () => view('admin.partials.election', ['election' => Elections::lastOf(collect([$class->id]))->get($class->id)])->render();
        $this->assertStringContainsString('6 of 6 voted', $line());
        $this->assertStringNotContainsString('Opportunity', $line());
        Carbon::setTestNow('2027-01-02 10:00');
        $this->assertMatchesRegularExpression('/Opportunity won.*Opportunity 50%, Solidarity 33%, Blank 17%/s', $line());
    }

    public function test_every_activity_of_the_kiosk_can_be_given_at_every_level(): void
    {
        $this->assertCount(count(Kiosk::keys()) + 1, Learning::all('news'));
        foreach (Learning::all('news') as $key => $one) {
            $this->assertNotNull($one->picture, $key);
            foreach (self::LOCALES as $locale) {
                $this->assertNotSame('learning.names.' . $key, __('learning.names.' . $key, [], $locale));
            }
        }
    }
}
