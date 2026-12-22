<?php

namespace Tests\Feature;

use App\Services\Finhero\Pisa\PisaTask;
use App\Services\Finhero\QuizTasks;
use App\Support\FinheroPicture;
use App\Support\FinheroTaskCatalog;
use Tests\TestCase;

/**
 * The FinHero tasks for what the PISA questions ask (Daniel, 2026-11-15:
 * "crear actividades tipo FinHero para estas preguntas de PISA ... de
 * diferentes niveles con ayuda al final, con las imágenes correspondientes"):
 * each one complete in every language, its questions from the easier PISA
 * levels to the harder ones, its pictures there - translated when they have
 * words - and readable. No database: it only reads the files.
 */
class PisaTaskContentTest extends TestCase
{
    private const LOCALES = ['en', 'es', 'fr', 'de'];

    public static function tasks(): array
    {
        $tasks = array_filter(QuizTasks::ALL, fn ($task) => is_subclass_of($task['class'], PisaTask::class));

        return array_combine(array_keys($tasks), array_map(fn ($key) => [$key], array_keys($tasks)));
    }

    /** @dataProvider tasks */
    public function test_its_questions_go_from_easier_to_harder_levels(string $key): void
    {
        $task = QuizTasks::ALL[$key];
        $class = $task['class'];
        $levels = array_column($class::QUESTIONS, 'pisa');

        $this->assertSame($class::SLUG, $task['key']);
        $this->assertSame('pisa_' . $class::SLUG, $task['text']);
        // short tasks (Daniel, 2026-12-22, of the first one: "a bit too long and boring to do all of them at once")
        $this->assertGreaterThanOrEqual(3, count($levels), 'at least three questions');
        $this->assertSame($levels, collect($levels)->sort()->values()->all(), 'the easier levels first');
        $this->assertEmpty(array_diff($levels, [1, 2, 3, 4, 5]));
        $this->assertGreaterThan(min($levels), max($levels), 'more than one level');
        $this->assertSame([min($levels), max($levels)], FinheroTaskCatalog::pisa($key), 'the catalog says its levels');
        $this->assertArrayHasKey($key, FinheroTaskCatalog::TASKS);
        $this->assertTrue(view()->exists('finhero.' . str_replace('_', '-', $key)), 'its page');
    }

    /** @dataProvider tasks */
    public function test_its_texts_are_complete_in_every_language(string $key): void
    {
        $class = QuizTasks::ALL[$key]['class'];
        $name = FinheroTaskCatalog::TASKS[$key][0];
        $options = null;

        foreach (self::LOCALES as $locale) {
            $file = lang_path($locale . '/pisa_' . $class::SLUG . '.php');
            $this->assertFileExists($file);
            $texts = require $file;
            $this->assertNotEmpty($texts['title'] ?? null, "$locale title");
            $this->assertNotEmpty($texts['intro'] ?? null, "$locale intro");
            $this->assertIsArray($texts['help'] ?? null, "$locale help");
            $this->assertGreaterThanOrEqual(3, count($texts['help']), "$locale: the help has its steps");
            $this->assertCount(count($class::QUESTIONS), $texts['questions'], "$locale: a text for each question");

            foreach ($texts['questions'] as $i => $q) {
                $this->assertNotEmpty($q['text'] ?? null, "$locale question $i");
                $this->assertNotEmpty($q['why'] ?? null, "$locale question $i: why");
                $this->assertGreaterThanOrEqual(3, count($q['options'] ?? []), "$locale question $i: options");
                $this->assertSame(count($q['options']), count(array_unique($q['options'])), "$locale question $i: options differ");
                $options[$i] ??= count($q['options']);
                $this->assertSame($options[$i], count($q['options']), "$locale question $i: as many options as in English");
                if ($class::QUESTIONS[$i]['image']) {
                    $this->assertNotEmpty($q['alt'] ?? null, "$locale question $i: what its picture shows");
                }
                // money the way each language writes it: "Ƶ 2.40" in English, "2,40 Ƶ" in the others (with a
                // space or a no-break one), each text on its own so two amounts in a row don't look like one
                foreach (array_merge([$q['text'], $q['why'], $q['alt'] ?? ''], $q['options']) as $words) {
                    $this->assertDoesNotMatchRegularExpression($locale === 'en' ? '/\d[\s\x{A0}\x{202F}]?Ƶ/u' : '/Ƶ[\s\x{A0}\x{202F}]?\d/u', $words, "$locale question $i: money format");
                }
            }

            if ($locale !== 'en') {
                $names = require resource_path('content-translations/' . $locale . '/activities.php');
                $this->assertArrayHasKey($name, $names, "$locale: the task's name");
            }
        }
    }

    /** @dataProvider tasks */
    public function test_its_pictures_are_there_and_readable(string $key): void
    {
        $class = QuizTasks::ALL[$key]['class'];
        $folder = public_path('images/finhero/' . $class::SLUG);

        $this->assertNotNull(FinheroPicture::url($class::SLUG, 'scene'), 'its scene');
        foreach (array_filter(array_column($class::QUESTIONS, 'image')) as $image) {
            foreach (self::LOCALES as $locale) {
                $file = $folder . '/' . $image . ($locale === 'en' ? '' : '.' . $locale) . '.svg';
                $this->assertFileExists($file, "$image in $locale");
            }
        }

        // a picture never makes its words smaller than 12 px on a phone: at most 400 wide, letters of 14 at least
        foreach (glob($folder . '/*.svg') as $file) {
            $svg = simplexml_load_file($file);
            $this->assertNotFalse($svg, basename($file) . ' is valid');
            if (str_starts_with(basename($file), 'scene')) {
                continue;
            }
            [, , $width] = array_map('floatval', preg_split('/[\s,]+/', trim((string) $svg['viewBox'])));
            $this->assertLessThanOrEqual(400, $width, basename($file) . ' width');
            preg_match_all('/font-size="([\d.]+)"/', file_get_contents($file), $sizes);
            $this->assertNotEmpty($sizes[1], basename($file) . ' has words');
            $this->assertGreaterThanOrEqual(14, min(array_map('floatval', $sizes[1])), basename($file) . ' letters');
            $this->assertNotEmpty((string) $svg->title, basename($file) . ' says what it shows');
        }
    }
}
