<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_its_texts_are_in_every_language(): void
    {
        foreach (['es' => 'Centro de Formación Profesional', 'fr' => 'Centre de formation professionnelle', 'de' => 'Berufsbildungszentrum'] as $locale => $name) {
            $this->assertSame($name, trans('vocational.name', [], $locale));
            $this->assertSame($name, trans('city.buildings.vocational-school', [], $locale));
            $this->assertCount(3, trans('vocational.coming', [], $locale));
        }
    }
}
