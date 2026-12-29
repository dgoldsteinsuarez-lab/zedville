<?php

namespace Tests\Feature;

use App\Support\ContentTranslations;
use App\Support\FrenchSpaces;
use Illuminate\Support\Arr;
use Tests\TestCase;

/**
 * In French a line never begins with a lonely "!" or "?", nor is a number cut in two: the space before ? ! : ; », after «
 * and between the thousands doesn't break. It is put as the texts are read, so the files keep ordinary spaces.
 */
class FrenchSpacesTest extends TestCase
{
    /** An ordinary space where French needs one that doesn't break (a ":name" is a value, not punctuation). */
    private const LOOSE = '/ [?!»]| [:;](?!\w)|« |\d \d{3}(?!\d)/u';

    protected function tearDown(): void
    {
        app()->setLocale('en');
        parent::tearDown();
    }

    public function test_only_the_spaces_of_french_punctuation_and_numbers_change(): void
    {
        $this->assertSame(
            ['a' => "Et mon travail\u{00A0}?", 'b' => ["«\u{00A0}Non\u{00A0}!\u{00A0}»", "Il y a 29\u{00A0}000 machines\u{00A0}: voici :name", 'Le 12 mai 2026', 'https://zedville.com/?a=1;b=2'], 'c' => 3],
            FrenchSpaces::in(['a' => 'Et mon travail ?', 'b' => ['« Non ! »', 'Il y a 29 000 machines : voici :name', 'Le 12 mai 2026', 'https://zedville.com/?a=1;b=2'], 'c' => 3])
        );
    }

    public function test_every_french_text_of_the_website_has_them_and_no_other_language_does(): void
    {
        app()->setLocale('fr');
        foreach (glob(lang_path('fr/*.php')) as $file) {
            $group = basename($file, '.php');
            foreach (array_filter(Arr::dot(trans($group)), 'is_string') as $key => $text) {
                $this->assertDoesNotMatchRegularExpression(self::LOOSE, $text, "$group.$key");
            }
        }
        $lessons = 0;
        foreach (glob(resource_path('content-translations/fr/*.php')) as $file) {
            foreach (array_keys(require $file) as $english) {
                $text = ContentTranslations::get(basename($file, '.php'), $english);
                if (is_string($text) && $text !== $english) {
                    $this->assertDoesNotMatchRegularExpression(self::LOOSE, $text, "$file: $english");
                    $lessons++;
                }
            }
        }
        $this->assertGreaterThan(500, $lessons);

        // what is written in the other languages stays as it is in the files
        foreach (['en', 'es', 'de'] as $locale) {
            app()->setLocale($locale);
            $this->assertSame(require lang_path("$locale/learning.php"), trans('learning'), $locale);
        }
    }
}
