<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\Street;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\LearningActivities;
use App\Services\PosterWall;
use App\Services\StudentWork;
use App\Services\Wardrobe;
use App\Support\CityVisits;
use App\Support\Hybrid;
use App\Support\Learning;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use Tests\TestCase;

/**
 * Discover the city (Daniel, 2026-12-29: «en Opcionales, para que vean todo lo que hay en la página ... actividades para
 * descubrir la ciudad»): four short visits, each one done in its own place - the street of the month, the closet, the poster
 * room and the Wellbeing Room -, new every month.
 */
class CityVisitsTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-10 10:00');
        Hybrid::enable(false);
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
        Hybrid::enable(false);
        parent::tearDown();
    }

    private function student(string $level = 'Rookie', array $class = []): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . ' ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => 'C' . $grade->id, 'grade_id' => $grade->id]);
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($user);

        return $user;
    }

    private function visit(string $visit, array $data = [])
    {
        return $this->postJson('/education/city/visit/' . $visit, $data);
    }

    public function test_another_street_each_month_and_all_of_them_before_any_comes_back(): void
    {
        $streets = collect(range(0, 26))->map(fn ($n) => CityVisits::street(Carbon::parse('2026-12-15')->startOfMonth()->addMonths($n))->id);
        $this->assertEqualsCanonicalizing(Street::pluck('id')->all(), $streets->all());
        $this->assertSame($streets[0], CityVisits::street(Carbon::parse('2029-03-31 23:00'))->id, 'and then again from the first');
        // the same one from the first day of the month to the last
        $this->assertSame(CityVisits::street(Carbon::parse('2027-01-01 00:00'))->id, CityVisits::street(Carbon::parse('2027-01-31 23:59'))->id);
    }

    public function test_every_street_has_its_question_in_the_four_languages(): void
    {
        $families = collect(CityVisits::FAMILIES)->flatten();
        $this->assertCount(27, $families);
        foreach (Street::all() as $street) {
            $who = CityVisits::NAMES[$street->id] ?? '';
            $this->assertStringContainsString(' ' . \Illuminate\Support\Str::afterLast($who, ' ') . ' ', ' ' . $street->name . ' ', "street {$street->id} is $who's");
            $this->assertSame(1, $families->filter(fn ($id) => $id === $street->id)->count(), $street->name);

            $three = CityVisits::options($street->id);
            $this->assertCount(3, array_unique($three), $street->name);
            $this->assertContains($street->id, $three, $street->name);
            $own = collect(CityVisits::FAMILIES)->first(fn ($family) => in_array($street->id, $family, true));
            $this->assertSame([$street->id], array_values(array_intersect($three, $own)), $street->name . ': two answers of the same family');
            foreach (self::LOCALES as $locale) {
                foreach (['famous', 'life'] as $part) {
                    $this->assertTrue(Lang::has("visits.$part.{$street->id}", $locale, false), "$locale, $part of {$street->name}");
                }
                // no answer says whose it is
                $this->assertStringNotContainsStringIgnoringCase(\Illuminate\Support\Str::afterLast($who, ' '), __('visits.famous.' . $street->id, [], $locale), "$locale: the answer gives {$street->name} away");
            }
        }
    }

    public function test_each_visit_is_done_where_it_is_and_every_month_again(): void
    {
        $student = $this->student();
        $this->actingAs($student);

        // the closet: a wrong answer is an answer too, and what isn't one of the four isn't
        $four = Wardrobe::examples($student);
        $this->visit('closet')->assertStatus(422);
        $this->visit('closet', ['choice' => 999999])->assertStatus(422);
        $this->visit('closet', ['choice' => $four->firstWhere('best', false)->id])->assertOk()->assertExactJson(['done' => true, 'right' => false]);

        // the street of the month
        $street = CityVisits::street()->id;
        $others = array_diff(CityVisits::options($street), [$street]);
        $this->visit('street', ['choice' => collect(range(1, 27))->diff(CityVisits::options($street))->first()])->assertStatus(422);
        $this->visit('street', ['choice' => reset($others)])->assertOk()->assertExactJson(['done' => true, 'right' => false]);

        // a poster that hangs today, and it hangs then beside the closet
        $this->visit('posters', ['choice' => 'nothing'])->assertStatus(422);
        $this->assertNull(Wardrobe::poster($student));
        $wall = app(PosterWall::class)->for($student);
        $this->visit('posters', ['choice' => $wall[2]['ref']])->assertOk()->assertExactJson(['done' => true, 'right' => true]);
        Carbon::setTestNow('2026-12-10 10:05');
        $this->visit('posters', ['choice' => $wall[4]['ref']])->assertOk();
        $this->assertSame($wall[4]['ref'], Wardrobe::poster($student)['ref'], 'the last one chosen');
        $this->get('/closet')->assertOk()->assertSee(__('closet.frame_yours'));

        $this->visit('wellbeing')->assertOk()->assertExactJson(['done' => true, 'right' => true]);
        $this->visit('nowhere')->assertNotFound();

        $keys = array_keys(CityVisits::KEYS);
        $states = fn () => collect(app(LearningActivities::class)->states($student, $keys))->map->done->values()->all();
        $this->assertSame([true, true, true, true], $states());
        $this->assertSame(4, \DB::table('activity_completions')->where('student_id', $student->id)->where('activity_type', 'like', 'own:city-%')->count(), 'towards the badge');
        $this->get('/education/city')->assertOk()->assertSee(__('visits.all_done'));

        // of the Wellbeing Room, only that the student was there
        $this->assertSame(['end'], array_keys(LearningProgress::where('student_id', $student->id)->where('activity', 'city-wellbeing')->value('pieces')));

        Carbon::setTestNow('2027-01-08 10:00');
        $this->assertSame([false, false, false, false], $states(), 'new in January');
        $this->assertNotNull(Wardrobe::poster($student), 'the favourite poster stays');
    }

    public function test_a_class_has_a_visit_and_its_student_does_it(): void
    {
        $student = $this->student();
        $class = SchoolClass::find($student->grade);
        foreach (array_keys(CityVisits::KEYS) as $key) {
            AutomationActivities::give($class, 'learn:' . $key, 'optional', now(), now()->addDays(10), 1);
        }
        $this->assertSame(array_keys(CityVisits::KEYS), LearningActivities::toDo($student)->pluck('title')->all());

        // each place says so, and until when
        $this->actingAs($student);
        $this->get('/education/educational-finance-department?room=posters')->assertOk()->assertSee('Visit: My closet')->assertSee('From your class, until 20 Dec');
        foreach (['/closet', '/education/well-being-room'] as $page) {
            $this->get($page)->assertOk()->assertSee('From your class, until 20 Dec');
        }
        $this->get('/education/city')->assertOk()->assertSee('Until 20 Dec')->assertSee(CityVisits::street()->name);

        $this->visit('wellbeing')->assertOk()->assertJson(['done' => true]);
        $event = CalendarEvent::where('classId', $class->id)->where('title', 'city-wellbeing')->value('id');
        $this->assertTrue(\DB::table('activity_completions')->where('student_id', $student->id)->where('activity_id', $event)->exists());
        $this->assertSame(['city-street', 'city-closet', 'city-posters'], LearningActivities::toDo($student)->pluck('title')->all());
        $this->get('/education/well-being-room')->assertOk()->assertSee('✓ Done!')->assertDontSee('From your class');
    }

    public function test_the_map_shows_the_visits_in_every_language(): void
    {
        foreach (self::LOCALES as $locale) {
            foreach (['standard', 'beginner', 'hybrid'] as $level) {
                if ($locale === 'en' && $level === 'hybrid') {
                    continue;
                }
                $student = $this->student('Junior', ['language_mode' => 'locked', 'default_language' => $locale, 'language_level' => $level]);
                $html = $this->actingAs($student)->get('/education/city')->assertOk()->getContent();
                foreach (['visits.title', 'learning.names.city-street', 'learning.names.city-wellbeing', 'visits.famous.' . CityVisits::street()->id] as $key) {
                    $this->assertStringContainsString(e(__($key, [], $locale)), $html, "$locale, $level: $key");
                }
                $this->assertDoesNotMatchRegularExpression('/visits\.[a-z_.0-9]+[<"]/', $html, "$locale, $level: a text is missing");
                foreach (['/education/educational-finance-department', '/education/well-being-room'] as $page) {
                    $this->get($page)->assertOk()->assertSee('data-visit=', false);
                }
                Hybrid::enable(false);
                app()->setLocale('en');
            }
        }
    }

    public function test_the_admin_gives_them_and_the_tutor_sees_them(): void
    {
        $student = $this->student('Junior');
        $class = SchoolClass::find($student->grade);
        $admin = User::factory()->create(['role' => 1]);
        $page = route('admin.learning.index', 'city') . '?level=' . GradeLevel::where('name', 'Junior')->value('id');
        $html = $this->actingAs($admin)->withSession(['selected_school' => '1'])->get($page)->assertOk()->assertSee('Discover the city')->assertSee('The street of the month')->getContent();
        // they are for discovering: Optional unless the admin says otherwise
        $this->assertMatchesRegularExpression('/value="optional"\s+checked/', $html);
        $this->assertDoesNotMatchRegularExpression('/value="required"\s+checked/', $html);
        $this->post(route('admin.learning.store', 'city'), ['classes' => [$class->id], 'activities' => ['learn:city-closet', 'learn:city-street'], 'position' => 'optional', 'first' => '2026-12-10', 'last' => '2026-12-31'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(2, CalendarEvent::where('classId', $class->id)->where('position', 'optional')->whereIn('title', ['city-closet', 'city-street'])->count());
        $this->assertCount(4, AutomationActivities::catalogue(1)['Discover the city']);

        // everything a student does, and which poster they like best (Daniel: «el tutor ve todo»)
        $wall = app(PosterWall::class)->for($student);
        $this->actingAs($student);
        $this->visit('posters', ['choice' => $wall[1]['ref']])->assertOk();
        $this->visit('wellbeing')->assertOk();
        $done = StudentWork::everything($student)->keyBy('name');
        $this->assertSame('Discover the city', $done['My favourite poster']->area);
        $this->assertSame('their favourite: ' . $wall[1]['text'], $done['My favourite poster']->result);
        $this->assertSame('', $done['The Wellbeing Room']->result);

        // staff look round without doing the visits
        $this->actingAs($admin);
        $this->visit('wellbeing')->assertOk()->assertJson(['done' => false]);
        $this->assertSame(0, LearningProgress::where('student_id', $admin->id)->count());
        $this->assertSame('Visit: My closet', Learning::title('city-closet'));
    }
}
