<?php

namespace App\Support;

/**
 * How simple a class's texts are, in its language: standard, for beginners (A2/B1) or hybrid
 * (App\Support\Hybrid). The four languages have a version for beginners, English too: it is for
 * schools that don't teach in it. A hybrid class mixes its language with English, so there is none
 * in English (Daniel, 2026-12-25: "no hagas clases híbridas de inglés, basta con inglés básico e
 * inglés normal").
 */
class LanguageLevel
{
    /** As the Admin forms name them (admin.partials.language-level). */
    public const OPTIONS = [
        'standard' => 'Standard :language (native level)',
        'beginner' => 'Beginner :language (A2/B1): simpler words, shorter sentences',
        'hybrid' => 'Hybrid: :language and English',
    ];

    /** The level a class can have in a language: hybrid English is English for beginners. */
    public static function for(?string $language, ?string $level): string
    {
        $level = isset(self::OPTIONS[$level]) ? $level : 'standard';

        return $level === 'hybrid' && ($language ?? 'en') === 'en' ? 'beginner' : $level;
    }

    /** Whether the texts of a level are for someone who is learning the language: simple words, or a part of them in English. */
    public static function isSimple(?string $level): bool
    {
        return in_array($level, ['beginner', 'hybrid'], true);
    }

    /** In a few words, for a list of classes; null for standard. */
    public static function badge(?string $language, ?string $level): ?string
    {
        return ['beginner' => 'Beginner (A2/B1)', 'hybrid' => 'Hybrid + English'][self::for($language, $level)] ?? null;
    }
}
