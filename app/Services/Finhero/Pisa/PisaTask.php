<?php

namespace App\Services\Finhero\Pisa;

use App\Services\MoneyFactory\Activities;
use App\Support\FinheroPicture;

/**
 * A FinHero task for what the PISA questions ask and Zedville didn't teach
 * yet (Daniel, 2026-11-15: "crear actividades tipo FinHero para estas
 * preguntas de PISA ... de diferentes niveles con ayuda al final, con las
 * imágenes correspondientes"): its questions go from the easier PISA levels
 * to the harder ones, each with its level and its picture, and the help comes
 * at the end. The texts are lang/<locale>/pisa_<slug>.php - each question's
 * right option first, the page mixes them for each student -, the pictures
 * public/images/finhero/<slug>/ (App\Support\FinheroPicture).
 */
abstract class PisaTask
{
    /** Its texts and pictures. */
    public const SLUG = '';

    /** Each question's PISA level (1-5) and picture (a name in its folder, or null), in the texts' order. */
    public const QUESTIONS = [];

    public static function stage(int $studentId): array
    {
        return ['scene' => FinheroPicture::url(static::SLUG, 'scene'), 'help' => (array) __('pisa_' . static::SLUG . '.help')];
    }

    public static function questions(int $studentId): array
    {
        $rand = Activities::random('pisa_' . static::SLUG, $studentId);
        $texts = __('pisa_' . static::SLUG . '.questions');

        return array_map(fn ($meta, $q) => Activities::choice($rand, $q['text'], $q['options'], [
            'why' => $q['why'],
            'pisa' => $meta['pisa'],
            'image' => $meta['image'] ? FinheroPicture::url(static::SLUG, $meta['image']) : null,
            'alt' => $q['alt'] ?? '',
        ]), static::QUESTIONS, $texts);
    }
}
