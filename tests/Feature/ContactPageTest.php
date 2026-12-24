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
}
