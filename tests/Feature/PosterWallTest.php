<?php

namespace Tests\Feature;

use App\Models\RoomPoster;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Services\PosterWall;
use App\Support\Hybrid;
use App\Support\Posters;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The poster room: Zedville's posters change little by little every month (Daniel, 2026-12-25). */
class PosterWallTest extends TestCase
{
    use RefreshDatabase;

    private function wall(): PosterWall
    {
        return app(PosterWall::class);
    }

    public function test_every_month_four_posters_come_and_the_others_stay_where_they_were(): void
    {
        $this->travelTo('2026-12-31 23:00:00');
        $this->assertSame(0, $this->wall()->month());
        $this->travelTo('2027-02-01 00:30:00');
        $this->assertSame(2, $this->wall()->month());

        for ($month = 0; $month < 30; $month++) {
            $now = $this->wall()->keys($month);
            $next = $this->wall()->keys($month + 1);

            $this->assertSame(range(0, 12), array_keys($now));
            $this->assertCount(13, array_unique($now), "month $month has a poster twice");
            $this->assertCount(9, array_intersect_assoc($now, $next));
            $this->assertCount(4, $this->wall()->arrivals($month + 1));
            $this->assertCount(4, $this->wall()->departures($month));
        }
        $this->assertSame([], $this->wall()->arrivals(0), 'on the first wall nothing is marked as new');
    }

    public function test_every_poster_hangs_within_a_school_year_and_a_bit(): void
    {
        $seen = [];
        for ($month = 0; $month < 12; $month++) {
            $seen = array_merge($seen, $this->wall()->keys($month));
        }

        $this->assertEqualsCanonicalizing(Posters::keys(), array_values(array_unique($seen)));
        $this->assertGreaterThanOrEqual(50, count(Posters::keys()));
    }

    public function test_a_poster_taken_down_is_replaced_only_in_its_place(): void
    {
        $before = $this->wall()->keys(0);
        RoomPoster::create(['poster_key' => $before[5], 'active' => false]);
        $after = $this->wall()->keys(0);

        $this->assertNotContains($before[5], $after);
        $this->assertSame([5 => $before[5]], array_diff_assoc($before, $after));
        $this->assertCount(13, array_unique($after));

        // hung again: everything as it was
        RoomPoster::where('poster_key', $before[5])->update(['active' => true]);
        $this->assertSame($before, $this->wall()->keys(0));
    }

    public function test_with_nearly_every_poster_down_the_other_places_stay_empty(): void
    {
        foreach (array_slice(Posters::keys(), 3) as $key) {
            RoomPoster::create(['poster_key' => $key, 'active' => false]);
        }

        $this->assertCount(3, array_filter($this->wall()->keys(0)));
        $this->assertCount(3, $this->wall()->for(User::factory()->create()));
    }

    public function test_the_pictures_of_a_school_take_the_first_places_only_there(): void
    {
        $school = SchoolDomain::create(['school_name' => 'One', 'school_code' => 'ONE', 'school_domain' => 'one.example']);
        $other = SchoolDomain::create(['school_name' => 'Two', 'school_code' => 'TWO', 'school_domain' => 'two.example']);
        RoomPoster::create(['poster_name' => 'For all', 'poster_image' => 'all.png']);
        RoomPoster::create(['poster_name' => 'Drawing contest', 'poster_image' => 'contest.png', 'sid' => $school->id]);
        RoomPoster::create(['poster_name' => 'An old one', 'poster_image' => 'old.png', 'active' => false]);

        $wall = $this->wall()->for(User::factory()->create(['sid' => $school->id]));
        $this->assertCount(13, $wall);
        $this->assertSame(['Drawing contest', 'For all'], array_column(array_slice($wall, 0, 2), 'text'));
        $this->assertSame($this->wall()->keys($this->wall()->month())[2], $wall[2]['key']);

        $this->assertSame(['For all'], array_column(array_filter($this->wall()->for(User::factory()->create(['sid' => $other->id])), fn ($poster) => !$poster['key']), 'text'));
    }

    public function test_every_poster_has_its_pictures_and_its_words_in_the_four_languages(): void
    {
        foreach (Posters::keys() as $key) {
            $this->assertFileExists(public_path("images/posters/$key.webp"));
            $this->assertFileExists(public_path("images/posters/$key-s.webp"));

            foreach (array_keys(config('zedville.languages')) as $locale) {
                $poster = Posters::get($key, $locale);
                foreach (['text', 'by', 'mean'] as $part) {
                    $this->assertNotSame('', $poster[$part], "$key: $part in $locale");
                    $this->assertStringNotContainsString('posters.items', $poster[$part]);
                }
                $this->assertStringContainsString('<b>', $poster['html'], "$key in $locale has no word that stands out");
                $this->assertStringNotContainsString('*', $poster['html']);
                $this->assertGreaterThan(5, $poster['size'], "$key in $locale has too many words");
            }
        }
        $this->assertSame(['lang' => 'fr', 'text' => "Petit à petit, l'oiseau fait son nid."], Posters::get('nest', 'de')['original']);
        $this->assertNull(Posters::get('nest', 'fr')['original']);
        $this->assertNull(Posters::get('cups', 'de')['original']);
    }

    public function test_a_student_sees_the_wall_and_what_each_poster_means(): void
    {
        $student = User::factory()->create(['role' => 4]);
        $first = Posters::get($this->wall()->keys($this->wall()->month())[0], 'en');

        $page = $this->actingAs($student)->get('/education/educational-finance-department');
        $page->assertOk()->assertSee(__('posters.title'))->assertSee($first['by'])->assertSee($first['mean']);
        $this->assertSame(13, substr_count($page->getContent(), 'class="pr-open"'));
    }

    public function test_a_poster_is_never_mixed_with_english_in_a_hybrid_class(): void
    {
        app()->setLocale('de');
        Hybrid::enable();
        $poster = Posters::get('nest');
        Hybrid::enable(false);

        $this->assertSame('Nach und nach baut der Vogel sein Nest.', $poster['text']);
        $this->assertSame('Little by little, the bird builds its nest.', $poster['english']);
    }

    public function test_only_the_super_admin_takes_posters_down(): void
    {
        $this->actingAs(User::factory()->create(['role' => 2]))->get('/admin/education/poster')->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 1]));
        $this->get('/admin/education/poster?lang=es')->assertOk()->assertSee('Refrán turco');
        $this->post('/admin/education/poster/switch', ['key' => 'hay', 'on' => 0])->assertSessionHasNoErrors();
        $this->assertSame(['hay'], RoomPoster::off());
        $this->get('/admin/education/poster')->assertOk()->assertSee('Hang it again');
        $this->post('/admin/education/poster/switch', ['key' => 'hay', 'on' => 1]);
        $this->assertSame([], RoomPoster::off());
        $this->post('/admin/education/poster/switch', ['key' => 'nothing', 'on' => 0])->assertSessionHasErrors('key');

        $own = RoomPoster::create(['poster_name' => 'Ours', 'poster_image' => 'ours.png']);
        $this->post('/admin/education/poster/switch', ['id' => $own->id, 'on' => 0]);
        $this->assertFalse($own->fresh()->active);
    }
}
