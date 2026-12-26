<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\User;
use App\Support\Dominoes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Holistonomy, the economy's domino effect (Daniel, 2026-12-23: "Can you put a globe in the city map? and add this
 * activity there?"): 26 chains, in the four languages, each domino with its picture; without the reasons for hybrid
 * classes. Since 2026-12-25 it is the first of the Holistonomy games (LearningActivitiesTest).
 */
class HolistonomyTest extends TestCase
{
    use RefreshDatabase;

    private function student(array $class = []): User
    {
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => '8A']);

        return User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
    }

    public function test_the_globe_on_the_city_map_opens_it(): void
    {
        $student = $this->student();
        // the globe is in Central Park, on the whole map and in its district (Daniel, 2026-12-24)
        $this->actingAs($student)->get(route('education.city'))->assertOk()->assertSee('zv-sign', false)->assertSee(route('holistonomy.index'), false);
        $this->get(route('education.city.district', 'civic-plaza'))->assertOk()->assertSee(route('holistonomy.index'), false);
        $this->get(route('education.city.district', 'future-developments'))->assertOk()->assertDontSee(route('holistonomy.index'), false);

        $this->get(route('holistonomy.index'))->assertOk()->assertSee('Holistonomy')->assertSee('The domino effect')->assertSee(route('holistonomy.game', 'domino'), false);
        $page = $this->get(route('holistonomy.game', 'domino'))->assertOk();
        $this->assertCount(26, $page->viewData('chains'));
        $this->assertSame(5, count($page->viewData('groups')));
    }

    public function test_every_chain_is_whole_in_every_language(): void
    {
        $english = null;
        foreach (['en', 'es', 'fr', 'de'] as $locale) {
            app()->setLocale($locale);
            $chains = Dominoes::all();
            $this->assertCount(26, $chains);
            foreach ($chains as $chain) {
                $name = $locale . ' ' . $chain['key'];
                $this->assertNotEmpty($chain['name'], $name);
                $this->assertNotEmpty($chain['when'], $name);
                $this->assertCount(5, $chain['falls'], $name);
                $this->assertCount(2, $chain['also'], $name);
                $this->assertNotEmpty($chain['icon'], $name);
                foreach ([...$chain['falls'], ...$chain['also']] as $domino) {
                    $this->assertNotEmpty($domino['text'], $name);
                    $this->assertNotEmpty($domino['why'], $name);
                    $this->assertNotEmpty($domino['icon'], $name . ': ' . $domino['text']);
                }
                $this->assertNotEmpty($chain['stays']['text'], $name);
                $this->assertNotEmpty($chain['stays']['icon'], $name);
                // no two dominoes of a chain say the same: a guess has one right answer
                $texts = array_column([...$chain['falls'], ...$chain['also'], $chain['stays']], 'text');
                $this->assertSame($texts, array_values(array_unique($texts)), $name);
            }
            $first = array_column(array_column($chains, 'falls'), 0);
            $english ??= $first;
            if ($locale !== 'en') {
                $same = array_intersect_assoc(array_column($first, 'text'), array_column($english, 'text'));
                $this->assertSame([], $same, "$locale: left in English");
            }
        }
    }

    public function test_a_hybrid_class_is_informed_not_told_why(): void
    {
        $why = trans('holistonomy.chains.gas.falls', [], 'es')[1][1];
        $domino = trans('holistonomy.chains.gas.falls', [], 'es')[4][0];
        $json = fn (string $text) => trim(json_encode($text), '"');
        $spanish = $this->actingAs($this->student(['default_language' => 'es']))->get(route('holistonomy.game', 'domino'))->assertOk()->getContent();
        $this->assertStringContainsString($json($why), str_replace('\\\\u', '\\u', $spanish));

        $page = $this->actingAs($this->student(['default_language' => 'es', 'language_level' => 'hybrid', 'name' => '8B']))->get(route('holistonomy.game', 'domino'))->assertOk()
            ->assertSee('El efecto dominó')->getContent();
        $page = str_replace('\\\\u', '\\u', $page);
        $this->assertStringContainsString($json($domino), $page);
        $this->assertStringNotContainsString($json($why), $page);
        $this->assertStringNotContainsString($json(trans('holistonomy.chains.gas.falls', [], 'en')[1][1]), $page);
        app()->setLocale('en');
    }
}
