<?php

namespace App\Support;

/**
 * Zedville's own posters for the poster room (Daniel, 2026-12-25: "Posters con frases de famosos inversores o
 * frases sobre finanzas personales con imágenes que atraen, interesantes, informativas o graciosas ... unas 50
 * que se van cambiando poco a poco cada mes"). App\Services\PosterWall says which ones hang each month.
 *
 * The pictures are made by code (tools/pictures, scenes "p_<key>") and have no words, so one picture serves the
 * four languages: the words are in lang/<locale>/posters.php and are written over the free part of the picture.
 *
 * Every quote was looked up in December 2026 in its first source or in Quote Investigator. Famous ones that
 * nobody can prove are not here, or the poster itself says so (Einstein, Newton).
 */
class Posters
{
    public const KINDS = [
        'investor' => 'Famous investors',
        'thinker' => 'Writers and thinkers',
        'proverb' => 'Proverbs of the world',
        'fact' => 'Useful to know',
        'fun' => 'With humour',
    ];

    /** key => [kind, colour behind the words, typeface, language of the original], in the order they come to the wall. */
    private const ITEMS = [
        'hay' => ['investor', '#7CC7F2', 'black', 'en'],
        'elephant' => ['thinker', '#FFC845', 'serif', 'en'],
        'feet' => ['proverb', '#2CA7A0', 'round', 'tr'],
        'vampire' => ['fun', '#5A3A86', 'caps', null],
        'sheep' => ['investor', '#FF8A66', 'black', 'en'],
        'fire' => ['thinker', '#1C4556', 'serif', 'en'],
        'hen' => ['proverb', '#EB6A55', 'round', 'es'],
        'onion' => ['fun', '#B9E3C6', 'round', null],
        'cat' => ['investor', '#2FA98C', 'serif', 'en'],
        'leak' => ['thinker', '#57AEE8', 'black', 'en'],
        'eggs' => ['proverb', '#9FDCB9', 'round', null],
        'snowball' => ['fact', '#BFE0F5', 'caps', null],
        'hare' => ['investor', '#FFD45E', 'serif', 'en'],

        'price' => ['investor', '#FFC247', 'black', 'en'],
        'jars' => ['thinker', '#96DAC4', 'serif', 'en'],
        'path' => ['proverb', '#A5D8F6', 'caps', 'zh'],
        'pizza' => ['fact', '#FFE3A8', 'black', null],

        'rain' => ['investor', '#6E93B8', 'caps', 'en'],
        'spread' => ['thinker', '#8CCB78', 'serif', 'en'],
        'dust' => ['proverb', '#FFE0D6', 'serif', 'ja'],
        'scarf' => ['fun', '#F5B35F', 'round', null],

        'shade' => ['investor', '#BDE8D2', 'serif', 'en'],
        'tag' => ['thinker', '#363C66', 'serif', 'en'],
        'nest' => ['proverb', '#98D2F2', 'round', 'fr'],
        'double' => ['fact', '#F3C73F', 'black', null],

        'kid' => ['investor', '#FF9F45', 'round', 'en'],
        'hours' => ['thinker', '#8FD0F5', 'serif', 'en'],
        'penny' => ['proverb', '#8E2436', 'serif', 'de'],
        'trap' => ['fact', '#BFA8F0', 'black', 'en'],

        'bubble' => ['investor', '#F5A3C1', 'round', 'en'],
        'newton' => ['thinker', '#1B2852', 'serif', 'en'],
        'black' => ['proverb', '#7F84B5', 'caps', 'ar'],
        'chute' => ['fact', '#7CCBF4', 'black', null],

        'glass' => ['investor', '#1F4068', 'serif', 'en'],
        'barrel' => ['thinker', '#F59A4A', 'serif', 'la'],
        'measure' => ['proverb', '#D9824A', 'round', 'sw'],
        'kilo' => ['fact', '#A9DCEF', 'round', null],

        'gold' => ['investor', '#C63A45', 'black', 'en'],
        'parcels' => ['thinker', '#F49BBB', 'round', 'en'],
        'bread' => ['thinker', '#35A58E', 'serif', 'en'],
        'sleep' => ['fun', '#34498A', 'round', null],

        'bank' => ['investor', '#F3DDB8', 'serif', 'en'],
        'purse' => ['thinker', '#E8705F', 'serif', 'la'],
        'bonsai' => ['thinker', '#F2DDB0', 'serif', 'en'],
        'cups' => ['fact', '#F6AFC2', 'black', null],

        'crystal' => ['investor', '#43307A', 'caps', 'en'],
        'room' => ['thinker', '#3C8570', 'serif', 'en'],
        'podium' => ['thinker', '#B3A0F2', 'serif', 'en'],
        'einstein' => ['fact', '#FFD24A', 'round', null],

        'scales' => ['investor', '#8F7CEB', 'serif', 'en'],
        'october' => ['thinker', '#F2784B', 'serif', 'en'],
        'plate' => ['thinker', '#33508C', 'serif', 'en'],
        'hook' => ['fact', '#1D6E9E', 'black', null],

        'future' => ['fun', '#F7BFCB', 'round', null],
    ];

    /** The originals in languages Zedville doesn't speak. */
    private const ORIGINALS = [
        'path' => '千里之行，始於足下',
        'dust' => '塵も積もれば山となる',
        'black' => 'القرش الأبيض ينفع في اليوم الأسود',
        'feet' => 'Ayağını yorganına göre uzat.',
        'measure' => 'Haba na haba hujaza kibaba.',
        'purse' => 'Non intellegunt homines quam magnum vectigal sit parsimonia.',
        'barrel' => 'Non qui parum habet, sed qui plus cupit, pauper est.',
    ];

    /** The pictures with their free part at the bottom; in the others it is at the top. */
    private const WORDS_BELOW = ['black', 'chute', 'hook'];

    /** typeface => [the width of a letter, the height of a line], both as a part of the letters' size. */
    private const FONTS = ['serif' => [.5, 1.1], 'round' => [.545, 1.14], 'caps' => [.41, 1.04], 'black' => [.63, 1.12]];

    /** The free part of a picture, in hundredths of the poster's width: how wide and, if a poster has less, how high. */
    private const WIDTH = 84;
    private const HEIGHT = 45;
    private const LESS_HIGH = [
        'plate' => 31, 'vampire' => 34, 'future' => 34, 'bread' => 34, 'sleep' => 36, 'dust' => 36, 'pizza' => 37, 'kid' => 37,
        'rain' => 37, 'cups' => 38, 'path' => 38, 'parcels' => 39, 'scarf' => 39, 'bonsai' => 39, 'shade' => 40, 'glass' => 41,
        'fire' => 41, 'bubble' => 41, 'newton' => 42, 'double' => 43, 'purse' => 43, 'penny' => 43,
    ];

    /** @return string[] in the order they come to the wall */
    public static function keys(): array
    {
        return array_keys(self::ITEMS);
    }

    public static function exists(string $key): bool
    {
        return isset(self::ITEMS[$key]);
    }

    public static function kind(string $key): string
    {
        return self::ITEMS[$key][0];
    }

    /** One poster in a language (the page's one if none is given): never mixed with English, it is a picture with words. */
    public static function get(string $key, ?string $locale = null): array
    {
        [$kind, $colour, $font, $original] = self::ITEMS[$key];
        $locale ??= app()->getLocale();
        $words = fn (string $part, string $in) => (string) __("posters.items.$key.$part", [], $in);

        return self::dress($words('text', $locale), "images/posters/$key", $colour, $font, in_array($key, self::WORDS_BELOW, true), self::LESS_HIGH[$key] ?? self::HEIGHT) + [
            'key' => $key,
            'kind' => $kind,
            'by' => $words('by', $locale),
            'who' => $words('who', $locale),
            'mean' => $words('mean', $locale),
            'english' => self::plain($words('text', 'en')),
            'original' => $original && $original !== $locale
                ? ['lang' => $original, 'text' => self::ORIGINALS[$key] ?? self::plain($words('text', $original))]
                : null,
        ];
    }

    /** What <x-poster> needs to write some words over the free part of a picture ("<picture>.webp" and, smaller, "<picture>-s.webp"). */
    public static function dress(string $text, string $picture, string $colour, string $font = 'round', bool $below = false, int $room = self::HEIGHT): array
    {
        $plain = self::plain($text);

        return [
            'key' => basename($picture),
            'colour' => $colour,
            'ink' => self::ink($colour),
            'font' => $font,
            'below' => $below,
            'room' => $room,
            'size' => self::size($plain, $font, $room - 1),
            'picture' => asset("$picture.webp"),
            'small' => asset("$picture-s.webp"),
            'text' => $plain,
            'html' => preg_replace('/\*\*(.+?)\*\*/u', '<b>$1</b>', e($text)),
        ];
    }

    private static function plain(string $text): string
    {
        return str_replace('**', '', $text);
    }

    /** White words on a dark colour, dark ones on a light colour. */
    private static function ink(string $colour): string
    {
        [$r, $g, $b] = array_map(function (string $part) {
            $value = hexdec($part) / 255;

            return $value <= .04045 ? $value / 12.92 : (($value + .055) / 1.055) ** 2.4;
        }, str_split(ltrim($colour, '#'), 2));

        return .2126 * $r + .7152 * $g + .0722 * $b < .22 ? 'light' : 'dark';
    }

    /** The biggest letters with which the words fit in the free part, in hundredths of the poster's width. */
    private static function size(string $text, string $font, int $room): float
    {
        [$letter, $line] = self::FONTS[$font];
        $lengths = array_map('mb_strlen', preg_split('/ /u', $text));

        for ($size = 15.0; $size > 4; $size -= .2) {
            $row = self::WIDTH / ($size * $letter);
            $rows = 1;
            $used = 0;
            foreach ($lengths as $length) {
                if ($used && $used + 1 + $length > $row) {
                    $rows++;
                    $used = 0;
                }
                $used += ($used ? 1 : 0) + $length;
            }
            if (max($lengths) <= $row && $rows * $size * $line <= $room) {
                break;
            }
        }

        return round($size, 1);
    }
}
