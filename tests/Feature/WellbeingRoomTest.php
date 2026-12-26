<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WellbeingPost;
use App\Services\CityBulletin;
use App\Services\WellbeingRoom;
use App\Support\Hybrid;
use App\Support\Wellbeing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** City Hall's Wellbeing Room: articles and videos from reliable sources in four topics (Daniel, 2026-12-25). */
class WellbeingRoomTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/education/well-being-room';

    private function added(array $with = []): WellbeingPost
    {
        return WellbeingPost::create($with + ['title' => 'Our counsellor', 'short_description' => 'Room 12, every Tuesday.', 'type' => 'article', 'category' => 'stress', 'status' => 1]);
    }

    public function test_every_topic_has_three_articles_and_two_videos(): void
    {
        foreach (array_keys(Wellbeing::TOPICS) as $topic) {
            $this->assertCount(3, Wellbeing::articles($topic));
            $this->assertCount(2, Wellbeing::videos($topic));
        }
        $this->assertSame(['financial', 'stress', 'lifestyle', 'general'], array_keys(app(WellbeingRoom::class)->topics()));
    }

    public function test_every_article_has_its_pictures_its_words_and_a_source_in_the_four_languages(): void
    {
        foreach (Wellbeing::articles() as $key) {
            $this->assertFileExists(public_path("images/wellbeing/$key.webp"));
            $this->assertFileExists(public_path("images/wellbeing/$key-s.webp"));

            foreach (array_keys(config('zedville.languages')) as $locale) {
                $article = Wellbeing::article($key, $locale);
                foreach (['title', 'ask', 'p1', 'p2', 'p3'] as $part) {
                    $this->assertNotSame('', trim($article['words'][$part]), "$key: $part in $locale");
                    $this->assertLessThanOrEqual(110, mb_strlen($article['words'][$part]), "$key: $part in $locale is long");
                }
                $this->assertStringStartsWith('https://', $article['url']);
                $this->assertNotSame('', $article['source']);
                $this->assertTrue($article['tool'] !== 'choose' || in_array($article['right'], $article['options'], true), "$key has no right answer");
            }
        }
    }

    public function test_a_video_is_in_the_students_language_or_has_subtitles_in_it(): void
    {
        foreach (Wellbeing::videos() as $key) {
            foreach (array_keys(config('zedville.languages')) as $locale) {
                $video = Wellbeing::video($key, $locale);
                $this->assertTrue($video['spoken'] === $locale || ($video['spoken'] === 'en' && $video['subtitled']), "$key in $locale");
                $this->assertStringStartsWith('https://www.youtube-nocookie.com/embed/' . $video['id'], $video['embed']);
                $this->assertStringContainsString('cc_lang_pref=' . $locale, $video['embed']);
                $this->assertMatchesRegularExpression('/^\d+:\d\d$/', $video['length']);
            }
        }
    }

    public function test_the_page_shows_the_four_topics_and_loads_nothing_from_youtube(): void
    {
        $page = $this->actingAs(User::factory()->create(['role' => 4]))->get(self::URL);

        $page->assertOk()->assertSeeInOrder(['Money and you', 'Stress and worries', 'Healthy habits', 'You and the others'])
            ->assertSee('What goes through your head? Turn it round.')->assertSee(Wellbeing::HELPLINES, false)
            ->assertDontSee('<iframe', false);
        $this->assertSame(12, substr_count($page->getContent(), 'id="read-'));
        $this->assertSame(8, substr_count($page->getContent(), 'data-embed='));
    }

    public function test_the_page_is_in_the_students_language(): void
    {
        $this->actingAs(User::factory()->create(['role' => 4, 'preferred_language' => 'es']))->get(self::URL)->assertOk()
            ->assertSee('El dinero y tú')->assertSee('Finanzas para Todos')->assertDontSee('Money and you');
    }

    public function test_a_hybrid_class_sees_titles_in_the_language_it_learns_and_sources_in_english(): void
    {
        app()->setLocale('es');
        Hybrid::enable();
        $article = Wellbeing::article('wait');
        $video = Wellbeing::video('stress');
        Hybrid::enable(false);

        $this->assertStringContainsString('Espera un día antes de comprar', $article['poster']['text']);
        $this->assertStringNotContainsString('Wait', $article['poster']['text']);
        $this->assertSame('University of Rochester', $article['source']);
        $this->assertSame('en', $video['spoken']);
        $this->assertTrue($video['subtitled']);
    }

    public function test_what_an_admin_adds_comes_first_and_only_for_its_language(): void
    {
        $this->added(['link_url' => 'https://www.who.int/health-topics']);
        $this->added(['title' => 'Solo en español', 'language' => 'es']);
        $this->added(['title' => 'Not ready', 'status' => 0]);
        $this->added(['title' => 'Breathing with us', 'type' => 'video', 'youtube_url' => 'https://youtu.be/WuyPuH9ojCE?t=3', 'read_time' => '4:16', 'short_description' => 'TED-Ed']);

        $stress = app(WellbeingRoom::class)->topics()['stress'];
        $this->assertSame(['Our counsellor', 'Breathe and count to five'], array_slice(array_column($stress['articles'], 'title'), 0, 2));
        $this->assertCount(4, $stress['articles']);
        $this->assertSame('who.int', $stress['articles'][0]['source']);
        $this->assertStringContainsString('/embed/WuyPuH9ojCE?', $stress['videos'][0]['embed']);

        app()->setLocale('es');
        $this->assertSame('Solo en español', app(WellbeingRoom::class)->topics()['stress']['articles'][0]['title']);

        app()->setLocale('en');
        $this->actingAs(User::factory()->create(['role' => 4]))->get(self::URL)->assertOk()
            ->assertSee('Room 12, every Tuesday.')->assertDontSee('Not ready')->assertDontSee('Solo en español');
    }

    public function test_city_hall_announces_only_what_an_admin_added(): void
    {
        $this->added();
        $this->added(['title' => 'Solo en español', 'language' => 'es']);
        $this->added(['title' => 'Zedville', 'item' => 'article:sleep']);

        $this->assertSame(1, app(CityBulletin::class)->newPosts());
    }

    public function test_an_article_taken_out_is_gone_until_it_is_put_back(): void
    {
        $this->actingAs(User::factory()->create(['role' => 1]));
        $titles = fn () => array_column(app(WellbeingRoom::class)->topics()['lifestyle']['articles'], 'key');

        $this->post('/admin/wellbeing/switch', ['item' => 'article:sleep', 'on' => 0])->assertSessionHasNoErrors();
        $this->assertSame(['move', 'screens'], $titles());
        $this->get('/admin/wellbeing?lang=de')->assertOk()->assertSee('Put it back')->assertSee('Geldsorgen')->assertDontSee('Sleep charges your battery');

        $this->post('/admin/wellbeing/switch', ['item' => 'article:sleep', 'on' => 1]);
        $this->assertSame(['sleep', 'move', 'screens'], $titles());
        $this->post('/admin/wellbeing/switch', ['item' => 'article:nothing', 'on' => 0])->assertSessionHasErrors('item');

        // a topic with everything out is no longer there
        foreach (Wellbeing::articles('general') as $key) {
            $this->post('/admin/wellbeing/switch', ['item' => "article:$key", 'on' => 0]);
        }
        foreach (Wellbeing::videos('general') as $key) {
            $this->post('/admin/wellbeing/switch', ['item' => "video:$key", 'on' => 0]);
        }
        $this->assertSame(['financial', 'stress', 'lifestyle'], array_keys(app(WellbeingRoom::class)->topics()));
    }

    public function test_only_the_super_admin_writes_in_the_wellbeing_room(): void
    {
        $this->actingAs(User::factory()->create(['role' => 2]))->get('/admin/wellbeing')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 1]));
        $form = ['type' => 'video', 'title' => 'Calm', 'category' => 'stress', 'language' => 'fr', 'short_description' => 'TED-Ed', 'read_time' => '4:28', 'status' => 1, 'content' => 'x'];

        $this->get('/admin/wellbeing/create')->assertOk();
        $this->post('/admin/wellbeing/store', $form)->assertSessionHasErrors('youtube_url');
        $this->post('/admin/wellbeing/store', $form + ['youtube_url' => 'https://example.org/video'])->assertSessionHasErrors('youtube_url');
        $this->post('/admin/wellbeing/store', $form + ['youtube_url' => 'https://www.youtube.com/watch?v=CqgmozFr_GM'])->assertSessionHasNoErrors()->assertRedirect(route('admin.wellbeing.index'));

        $post = WellbeingPost::own()->sole();
        $this->assertSame(['fr', null, '4:28', true], [$post->language, $post->content, $post->read_time, $post->status]);
        $this->get('/admin/wellbeing/edit/' . $post->id)->assertOk()->assertSee('CqgmozFr_GM');

        // turned into an article: its video goes
        $this->put('/admin/wellbeing/update/' . $post->id, ['type' => 'article', 'content' => 'Breathe.', 'link_url' => 'javascript:alert(1)'] + $form)->assertSessionHasErrors('link_url');
        $this->put('/admin/wellbeing/update/' . $post->id, ['type' => 'article', 'content' => 'Breathe.', 'youtube_url' => $post->youtube_url] + $form)->assertSessionHasNoErrors();
        $this->assertSame([null, 'Breathe.', null], [$post->fresh()->youtube_url, $post->fresh()->content, $post->fresh()->read_time]);

        // Zedville's own can be taken out, but not changed or deleted
        $item = $this->added(['item' => 'article:sleep', 'status' => 0]);
        $this->get('/admin/wellbeing/edit/' . $item->id)->assertNotFound();
        $this->delete('/admin/wellbeing/delete/' . $item->id)->assertNotFound();
        $this->delete('/admin/wellbeing/delete/' . $post->id);
        $this->assertSame(0, WellbeingPost::own()->count());
    }

    /** @dataProvider addresses */
    public function test_it_knows_the_address_of_a_youtube_video(?string $address, ?string $id): void
    {
        $this->assertSame($id, Wellbeing::youtubeId($address));
    }

    public function addresses(): array
    {
        return [
            ['https://www.youtube.com/watch?v=WuyPuH9ojCE', 'WuyPuH9ojCE'], ['https://www.youtube.com/watch?app=desktop&v=WuyPuH9ojCE&t=5s', 'WuyPuH9ojCE'],
            ['https://youtu.be/WuyPuH9ojCE?si=abc', 'WuyPuH9ojCE'], ['https://www.youtube.com/shorts/WuyPuH9ojCE', 'WuyPuH9ojCE'],
            ['https://www.youtube-nocookie.com/embed/WuyPuH9ojCE', 'WuyPuH9ojCE'], ['https://www.youtube.com/@TEDEd', null],
            ['https://www.youtube.com/watch?v=short', null], ['https://example.org/', null], [null, null],
        ];
    }

    public function test_the_command_says_which_addresses_are_gone(): void
    {
        $this->added(['link_url' => 'https://example.org/old']);
        Http::fake(['example.org/*' => Http::response('', 404), 'www.nhs.uk/*' => Http::response('', 403), '*' => Http::response('ok')]);

        $this->artisan('wellbeing:links')->expectsOutputToContain('Gone')->expectsOutputToContain('Did not answer')->assertFailed();
        Http::assertSent(fn ($request) => str_starts_with($request->url(), 'https://www.youtube.com/oembed?'));
    }
}
