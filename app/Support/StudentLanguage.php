<?php

namespace App\Support;

use App\Models\User;

/**
 * The language a student sees Zedville in, and how simple its texts are.
 *
 * Both start as the class's (default_language, language_level). The tutor can choose others for one student
 * (Daniel, 2026-12-25: "el tutor puede elegir entre qué idioma ponerle al alumno, igual con que si le pone nivel
 * básico o nivel nativo"): users.tutor_language and tutor_language_level, null = as the class.
 *
 * Whether the students may switch, with the buttons at the top, is the class's choice (language_mode):
 *   - 'locked': always the language chosen for them, whatever they picked before;
 *   - 'free': the one they pick (users.preferred_language) and, until they pick one, the one chosen for them.
 *
 * The level is never the student's to change.
 */
class StudentLanguage
{
    /** As the tutor chooses them for one student. */
    public const LEVELS = [
        'standard' => 'Native level',
        'beginner' => 'Beginner (A2/B1)',
        'hybrid' => 'Hybrid + English',
    ];

    /**
     * What the student sees: the language, its level, whether it's locked, and whether the student picked it.
     *
     * @return array{language: string, level: string, locked: bool, picked: bool}
     */
    public static function of(User $student): array
    {
        $class = $student->gradeRelation;
        $given = $student->tutor_language ?? $class->default_language ?? config('app.locale');
        $locked = self::locked($student);
        $language = $locked ? $given : ($student->preferred_language ?? $given);
        if (!array_key_exists($language, config('zedville.languages'))) {
            $language = config('app.locale');
        }

        return [
            'language' => $language,
            'level' => LanguageLevel::for($language, $student->tutor_language_level ?? $class->language_level ?? 'standard'),
            'locked' => $locked,
            'picked' => !$locked && $student->preferred_language !== null && $student->preferred_language !== $given,
        ];
    }

    /** The class has only the language chosen for its students. */
    public static function locked(User $student): bool
    {
        return ($student->gradeRelation->language_mode ?? 'free') === 'locked';
    }

    /** The tutor chose a language or a level for this student. */
    public static function hasOwn(User $student): bool
    {
        return $student->tutor_language !== null || $student->tutor_language_level !== null;
    }

    /**
     * The tutor's choice for one student; null = as the class. It counts from now on: a language the student
     * had picked before is forgotten (in a class that lets them switch, they can pick again).
     */
    public static function give(User $student, ?string $language, ?string $level): void
    {
        if ($language !== null || $student->tutor_language !== null) {
            $student->preferred_language = null;
        }
        $student->tutor_language = $language;
        $student->tutor_language_level = $level === null ? null
            : LanguageLevel::for($language ?? $student->gradeRelation->default_language ?? 'en', $level);
        $student->save();
    }

    /** In a few words, for a list: "Español · Beginner (A2/B1)". */
    public static function label(string $language, string $level): string
    {
        return (config('zedville.languages')[$language] ?? strtoupper($language))
            . ($level === 'standard' ? '' : ' · ' . self::LEVELS[$level]);
    }
}
