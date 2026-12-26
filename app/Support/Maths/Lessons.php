<?php

namespace App\Support\Maths;

use App\Support\Money;

/**
 * What the maths lessons (App\Support\Maths) are written with: the values - an amount of zeds, a percentage, a number
 * with its unit -, the drawings that explain them and the exercises.
 *
 * A value is ['v' => its number, 'say' => the way the page writes it, 'word' => what it is (maths.w.<word>), 'tone'].
 * It keeps its number so that a test can work out every sum the page shows. The tone 'key' is what the student is
 * looking for. A drawing is an array with its 'kind', that education/academy/maths/_draw.blade.php turns into HTML.
 */
abstract class Lessons
{
    /** An amount of zeds, without cents when it has none: 48 Ƶ, 4,70 Ƶ. */
    protected static function z(float $amount, ?string $word = null, ?string $tone = null): array
    {
        return self::value($amount, Money::short($amount), $word, $tone);
    }

    /** A percentage, by its number: 25 is 25 %. */
    protected static function p(float $percent, ?string $word = null, ?string $tone = null): array
    {
        return self::value($percent / 100, Money::plain($percent, 2) . (app()->getLocale() === 'en' ? '%' : "\u{00A0}%"), $word, $tone);
    }

    /** A number, maybe with its unit: 6, 0,75 kg, 38 $. */
    protected static function n(float $number, ?string $word = null, ?string $tone = null, string $unit = ''): array
    {
        if (in_array($unit, ['$', '€', '£'], true)) {
            return self::value($number, Money::short($number, $unit), $word, $tone);
        }

        return self::value($number, Money::plain($number, 4) . ($unit === '' ? '' : "\u{00A0}" . $unit), $word, $tone);
    }

    /** What something is multiplied or divided by, with its two decimals: 1,10. */
    protected static function by(float $times): array
    {
        return self::value($times, Money::number($times, 2), null, null);
    }

    /** Something written as it is (500 g), maybe with its number for the sums. */
    protected static function text(string $say, ?float $number = null, ?string $tone = null, ?string $word = null): array
    {
        return ['v' => $number, 'say' => str_replace(' ', "\u{00A0}", $say), 'word' => $word, 'tone' => $tone];
    }

    private static function value(float $number, string $say, ?string $word, ?string $tone): array
    {
        return ['v' => $number, 'say' => $say, 'word' => $word, 'tone' => $tone];
    }

    // ── The drawings ────────────────────────────────────────────────

    /** A calculation: values and the signs between them. */
    protected static function sum(array|string ...$parts): array
    {
        return ['kind' => 'sum', 'parts' => $parts];
    }

    /** A bar that is the whole, cut into its parts: [value, tone, what is written over it]. $cuts draws that many equal pieces on it. */
    protected static function bar(array $parts, int $cuts = 0, ?array $all = null): array
    {
        return ['kind' => 'bar', 'parts' => $parts, 'cuts' => $cuts, 'all' => $all];
    }

    /** From one amount to another in jumps: the stops, and what is written on each jump between them. */
    protected static function jumps(array $stops, array $jumps): array
    {
        return ['kind' => 'jumps', 'stops' => $stops, 'jumps' => $jumps];
    }

    /** Where a number is between whole ones, and the one it is rounded to. */
    protected static function near(float $from, float $to, float $step, array $value, array $rounded): array
    {
        return ['kind' => 'near', 'from' => $from, 'to' => $to, 'step' => $step, 'value' => $value, 'rounded' => $rounded];
    }

    /** A ticket or a statement: [picture or null, value, another value to its right or null] one under the other, and maybe the total. */
    protected static function rows(array $rows, ?array $total = null, ?array $other = null): array
    {
        return ['kind' => 'rows', 'rows' => $rows, 'total' => $total, 'other' => $other];
    }

    /** Two amounts that grow together: [[500 g, 0,95 Ƶ], [1 kg, 1,90 Ƶ]] and by how much, ['× 2']. */
    protected static function ratio(array $columns, array $steps): array
    {
        return ['kind' => 'ratio', 'columns' => $columns, 'steps' => $steps];
    }

    /** Things side by side: [picture, the big value, smaller ones under it, a sticker]. With keys, they are the options to choose from. */
    protected static function tags(array $tags): array
    {
        return ['kind' => 'tags', 'tags' => $tags];
    }

    /** Columns that grow: [value, what is under it, how much of it is new]. */
    protected static function cols(array $cols): array
    {
        return ['kind' => 'cols', 'cols' => $cols];
    }

    // ── The exercises ───────────────────────────────────────────────

    /**
     * One exercise: the question (maths.ask.<ask>), its answer, what the student looks at and how it is worked out.
     * $unit is what the answer is measured in; $choices, the options when it isn't a number (option => maths.w.<word>,
     * or null when the options are the things in the picture).
     */
    protected static function ask(string|array $ask, float|string $answer, array $scene, array $how, string $unit = 'Ƶ', ?array $choices = null): array
    {
        [$ask, $with] = is_array($ask) ? $ask : [$ask, []];

        return ['ask' => $ask, 'with' => $with, 'answer' => is_float($answer) || is_int($answer) ? round($answer, 2) : $answer,
            'scene' => isset($scene['kind']) ? [$scene] : $scene, 'how' => isset($how['kind']) ? [$how] : $how,
            'unit' => $unit, 'choices' => $choices, 'choose' => !is_float($answer) && !is_int($answer)];
    }
}
