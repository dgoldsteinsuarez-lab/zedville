<?php

namespace App\Support;

use App\Models\Street;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Discover the city (Daniel, 2026-12-29: «En Opcionales, para que vean todo lo que hay en la página ... añade el armario ... o que
 * visiten la sala de pósteres y elijan el que más les guste, o el de bienestar para que vean un vídeo o lean un artículo ... o que vaya
 * a las calles y busque un economista concreto, una calle, y lo lea. Es decir, actividades para descubrir la ciudad»): four short
 * visits, each one an activity of App\Support\Learning. They open in the real place, and doing there what it is for marks
 * them (App\Http\Controllers\Student\CityVisitController).
 *
 * Every month they are new: the closet asks about four other things, four new posters hang and it is the turn of another street.
 */
class CityVisits
{
    /** key => [minutes, icon], in the order of the card on the city page. */
    public const KEYS = ['city-street' => [3, '🪧'], 'city-closet' => [3, '🧥'], 'city-posters' => [4, '🖼️'], 'city-wellbeing' => [4, '🌿']];

    /** The street of each month from December 2026 on (streets.id): one after the other think very differently. */
    private const ORDER = [1, 21, 2, 3, 4, 14, 22, 18, 5, 6, 12, 15, 23, 7, 17, 9, 19, 10, 8, 25, 26, 16, 11, 27, 24, 13, 20];

    private const START = '2026-12-01';

    /** What the wrong answers are taken from: never from the same family, whose ideas are alike. */
    public const FAMILIES = [
        'investors' => [2, 11, 17, 18, 25],
        'society' => [4, 19, 26, 27],
        'markets' => [1, 6, 8, 9, 20, 24],
        'state' => [3, 16, 23],
        'justice' => [5, 10],
        'prices' => [7, 12, 13, 15],
        'people' => [14, 21, 22],
    ];

    /** Who each street is named after (the street itself doesn't always say the first name). */
    public const NAMES = [
        1 => 'Adam Smith', 2 => 'Warren Buffett', 3 => 'John Maynard Keynes', 4 => 'Karl Marx', 5 => 'Francisco de Vitoria', 6 => 'Milton Friedman',
        7 => 'Alfred Marshall', 8 => 'Jean-Baptiste Say', 9 => 'Friedrich Hayek', 10 => 'Luis de Molina', 11 => 'Benjamin Graham', 12 => 'Irving Fisher',
        13 => 'Léon Walras', 14 => 'Joseph Schumpeter', 15 => 'Vilfredo Pareto', 16 => 'Paul Samuelson', 17 => 'Peter Lynch', 18 => 'John Bogle',
        19 => 'Thomas Piketty', 20 => 'Ludwig von Mises', 21 => 'Daniel Kahneman', 22 => 'Thorstein Veblen', 23 => 'John Kenneth Galbraith', 24 => 'Thomas Sowell',
        25 => 'John Templeton', 26 => 'Friedrich Engels', 27 => 'Antonio Gramsci',
    ];

    public static function url(string $key): string
    {
        return match ($key) {
            'city-closet' => route('closet.index'),
            'city-posters' => route('education.educational_finance_department', ['room' => 'posters']),
            'city-wellbeing' => route('education.well-being-room'),
            default => route('education.city'),
        };
    }

    /** The street everybody looks for this month. */
    public static function street(?CarbonInterface $date = null): ?Street
    {
        $month = max(0, (int) Carbon::parse(self::START)->diffInMonths(($date ?? now())->copy()->startOfMonth(), false));

        return Street::find(self::ORDER[$month % count(self::ORDER)]);
    }

    /** Three streets, one of them $street: what made each one famous is an answer to «What made ... famous?». */
    public static function options(int $street): array
    {
        $others = collect(self::FAMILIES)->reject(fn ($family) => in_array($street, $family, true))->values();
        $wrong = collect([$street, $street + 3])->map(fn ($turn) => $others[$turn % $others->count()])->map(fn ($family) => $family[$street % count($family)])->all();
        array_splice($wrong, $street % 3, 0, [$street]);

        return $wrong;
    }
}
