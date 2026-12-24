<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

/**
 * The Vocational Training Centre (Daniel, 2026-11-15: "hay que crear un edificio para Formación Profesional
 * ... ya puedes ponerla en la ciudad"): a building of the Education Hub with its page, in the student's language.
 */
class VocationalTrainingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_education_hub_has_it_and_its_page_opens(): void
    {
        $student = User::factory()->create(['role' => 4]);

        $this->actingAs($student)->get('/education/city/education-hub')->assertOk()
            ->assertViewHas('buildings', fn ($buildings) => collect($buildings)->contains(fn ($b) => $b['name'] === 'Vocational Training Centre'
                && $b['route'] === route('vocational.index')));

        $this->actingAs($student)->get('/vocational-training')->assertOk()
            ->assertSee('Vocational Training Centre')
            ->assertSee('Coming soon');
    }

    /** "¿es verdad que la formación profesional empieza con 16 en todos los países?" (Daniel, 2026-12-23): no. */
    public function test_it_says_when_it_starts_in_each_country_and_compares_work_ai_and_saving(): void
    {
        $student = User::factory()->create(['role' => 4, 'preferred_language' => 'en']);
        $this->actingAs($student)->get('/vocational-training')->assertOk()
            ->assertSee('In most countries, at what age can you start?')
            // schools can be anywhere, so the examples are from every continent (Daniel, 2026-12-24: "it should be done worldwide")
            ->assertSee('India')->assertSee('United States')->assertSee('Colombia')->assertSee('China')->assertSee('South Africa')->assertSee('Australia')
            ->assertSee('OECD')->assertDontSee('Eurostat')
            ->assertDontSee('At 16 there is more than one road');
    }

    public function test_its_texts_are_in_every_language(): void
    {
        foreach (['es' => 'Centro de Formación Profesional', 'fr' => 'Centre de formation professionnelle', 'de' => 'Berufsbildungszentrum'] as $locale => $name) {
            $this->assertSame($name, trans('vocational.name', [], $locale));
            $this->assertSame($name, trans('city.buildings.vocational-school', [], $locale));
            $this->assertCount(3, trans('vocational.coming', [], $locale));
            // the same texts as in English, none left out and none left in English
            [$story, $english] = [Arr::dot(trans('vocational.story', [], $locale)), Arr::dot(trans('vocational.story', [], 'en'))];
            $this->assertSame([], array_diff(array_keys($english), array_keys($story)), $locale);
            $this->assertNotSame($english['ai'], $story['ai']);
            $this->assertNotSame($english['roads'], $story['roads']);
        }
    }
}
