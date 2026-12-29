<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * Two cases about vandalism without a vote (Daniel, 2026-12-29: «¿crees que se pueden también indicar los gastos en limpieza y
 * reparación por vandalismo y usar para todos los niveles, sobre diferentes casos, y que, por ejemplo, no siempre haya que
 * votar?»). The Rookies and the Intermediates vote on «Broken windows» (App\Services\BrokenWindows), the Advance on
 * 'prevent' (ReferendumCatalogue).
 *
 *  - stop, for a Junior: a broken bus stop, who pays for it, how much it is for each resident and what else that money buys.
 *  - proof, for an Advance Economist: crime fell in New York after the trains were cleaned. Does that prove it? Other causes,
 *    a randomised trial and the costs that fall on others.
 *
 * Both are the same page (resources/views/education/holistonomy/_case.blade.php), for somebody who learns alone: a screen
 * says one thing and asks about it, and whoever gets it wrong reads why and tries again. Their texts are in
 * lang/<locale>/game_<case>.php; the pictures, in tools/pictures/scenes/windows.txt. No answer is kept.
 *
 * Sources, checked in December 2026: zaragoza.es (2.3 million euros a year), Harcourt and Ludwig in the University of Chicago
 * Law Review 73 (2006) and NPR (Los Angeles), Branas and others in PNAS (2018), autofacil.es (a street lamp, 1,200 €).
 */
class Cases
{
    /**
     * case => screen => [its picture, the right option (null: every option is good; false: nothing is asked)]. The options are the texts' 'a', in that order.
     */
    public const SCREENS = [
        'stop' => [
            'start' => ['stop', false], 'who' => ['stop', 'taxes'], 'bill' => ['stop', 'one'], 'year' => ['stop', 'all'],
            'choose' => ['stopok', null], 'see' => ['stop', 'tell'], 'card' => ['stopok', false],
        ],
        'proof' => [
            'start' => ['metro', false], 'city' => ['metro', 'other'], 'cause' => ['metro', 'jobs'], 'test' => ['plot0', 'lot'],
            'result' => ['plot1', 'there'], 'cost' => ['broken', 'external'], 'card' => ['fixed', false],
        ],
    ];

    /** The bus stop: what repairing it costs, and how many times it happened this year. */
    public const STOP = ['glass' => 700, 'bench' => 400, 'work' => 100];
    public const TIMES = 12;

    /** The icons of the rows of a screen. */
    private const ROWS = ['glass' => '🪟', 'bench' => '🪑', 'work' => '🛠️', 'plots' => '🌳', 'less' => '📉'];

    private const SOURCES = [
        'stop' => ['Ayuntamiento de Zaragoza', 'https://www.zaragoza.es/sede/servicio/noticia/230331'],
        'proof' => ['PNAS, 2018', 'https://pubmed.ncbi.nlm.nih.gov/29483246/'],
    ];

    /** The whole case in the student's language, ready for the page. */
    public static function all(string $case): array
    {
        $values = function (string $locale) {
            $zeds = fn ($amount) => Money::short($amount, 'Ƶ', $locale);
            $all = array_sum(self::STOP);

            return ['glass' => $zeds(self::STOP['glass']), 'bench' => $zeds(self::STOP['bench']), 'work' => $zeds(self::STOP['work']), 'all' => $zeds($all),
                'residents' => Money::number(\App\Services\BrokenWindows::RESIDENTS, 0, $locale), 'each' => $zeds($all / \App\Services\BrokenWindows::RESIDENTS),
                'times' => self::TIMES, 'year' => $zeds($all * self::TIMES), 'sum' => $zeds($all + self::TIMES), 'lamp' => $zeds(\App\Services\BrokenWindows::BILL['lamps'][2])];
        };
        $texts = collect(Arr::dot(trans("game_$case", [], 'en')))->keys()->reject(fn ($key) => str_ends_with($key, '_hy') || str_starts_with($key, 'alt.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_$case.$key", $values)))])->all();
        $part = fn ($name, $what) => is_array($some = trans("game_$case.$name.$what", [], 'en')) ? $some : [];
        $screens = collect(self::SCREENS[$case])->map(fn ($screen, $name) => (object) [
            'picture' => $screen[0], 'right' => $screen[1], 'options' => array_keys($part($name, 'a')),
            'rows' => array_map(fn ($row) => Icon::url(self::ROWS[$row]), array_combine($rows = array_keys($part($name, 'rows')), $rows)),
        ]);

        return [
            'case' => $case,
            'texts' => $texts,
            'screens' => $screens->all(),
            'pictures' => $screens->pluck('picture')->unique()->mapWithKeys(fn ($one) => [$one => ['src' => PlacePicture::url('holistonomy', "windows-$one"), 'alt' => __("game_$case.alt.$one")]])->all(),
            'source' => self::SOURCES[$case],
        ];
    }
}
