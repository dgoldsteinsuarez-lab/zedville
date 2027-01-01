<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The contact page showed info@example.com and a form that sent nothing (2026-12-24). */
class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_address_comes_from_the_settings(): void
    {
        config(['zedville.contact_email' => 'hello@school.example']);
        $page = $this->get('/contact')->assertOk()->assertSee('Write to us')->assertDontSee('info@example.com')->assertDontSee('<form action="#"', false);
        // the button, the address under it and the footer
        $this->assertSame(3, substr_count($page->getContent(), 'mailto:hello@school.example'));
    }

    public function test_without_an_address_none_is_made_up(): void
    {
        config(['zedville.contact_email' => null]);
        $this->get('/contact')->assertOk()->assertSee('We will publish our address here very soon.')->assertDontSee('mailto:');
    }

    public function test_the_page_is_in_the_visitors_language_and_every_link_goes_somewhere(): void
    {
        foreach (['es' => 'Aviso legal', 'fr' => 'Mentions légales', 'de' => 'Impressum'] as $language => $notice) {
            $this->get('/contact', ['Accept-Language' => $language])->assertOk()->assertSee($notice)
                ->assertDontSee('href="#"', false)->assertDontSee('Legal notice')->assertDontSee('FAQ');
            $this->flushSession();
        }
        // the template's pages, with text that said nothing (2026-12-31)
        foreach (['/faq', '/how-it-work', '/thank-you'] as $old) {
            $this->get($old)->assertRedirect('/');
        }
    }

    /** Nexovah made the skeleton of the website and the page says so (Daniel, 2027-01-01). */
    public function test_the_footer_credits_who_made_the_first_version(): void
    {
        foreach (['en' => 'First version built by Nexovah', 'es' => 'Primera versión desarrollada por Nexovah', 'fr' => 'Première version développée par Nexovah',
            'de' => 'Erste Version entwickelt von Nexovah'] as $language => $credit) {
            $this->get('/contact', ['Accept-Language' => $language])->assertOk()->assertSee($credit)->assertDontSee('Designed by');
            $this->flushSession();
        }
    }
}
