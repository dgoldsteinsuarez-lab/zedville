<?php

namespace App\Support\Maths;

use App\Services\CurrencyExchangeService;

/**
 * The Junior's maths: the sums of the shopping, rounding to know if the money is enough, percentages by tens (the
 * 50/30/20 rule), changing money at the Money Factory's board and a year of interest (the bank's 2 % and 4 %).
 * Each lesson: three drawings to understand it and five kinds of exercise, each with four sets of numbers.
 */
class Junior extends Lessons
{
    /** Adding up the shopping and working out the change. */
    public static function change(): array
    {
        return [
            'learn' => [
                self::rows([['🥛', self::z(1.10)], ['🥖', self::z(1.35)], ['🍎', self::z(2.25)]], self::z(4.70, 'total')),
                self::jumps([self::z(4.70, 'price'), self::z(5), self::z(10, 'you_give')], [self::z(.30), self::z(5)]),
                [self::bar([[self::z(4.70, 'price'), 'a'], [self::z(5.30, 'change'), 'b']], 0, self::z(10, 'you_give')), self::sum(self::z(4.70), '+', self::z(5.30, null, 'key'), '=', self::z(10))],
            ],
            'do' => [
                [[['🥛', 1.10, '🥖', 1.35], ['🍌', 1.79, '🥚', 2.85], ['🧃', 1.65, '🍪', 2.40], ['🍎', 2.25, '🧀', 3.90]],
                    fn ($i, $a, $j, $b) => self::ask('total', $a + $b, self::rows([[$i, self::z($a)], [$j, self::z($b)]]),
                        self::sum(self::z($a), '+', self::z($b), '=', self::z($a + $b, 'total', 'key')))],
                [[[3, '🥐', 1.20, '🥛', 1.10], [4, '🥖', 1.35, '🧀', 3.90], [2, '🍦', 2.50, '💧', 1.20], [5, '🍌', .30, '🥚', 2.85]],
                    fn ($n, $i, $a, $j, $b) => self::ask('total', $n * $a + $b, self::tags([[$i, self::z($a, 'each'), null, self::n($n, null, null, '×')], [$j, self::z($b)]]),
                        [self::sum(self::n($n), '×', self::z($a), '=', self::z($n * $a)), self::sum(self::z($n * $a), '+', self::z($b), '=', self::z($n * $a + $b, 'total', 'key'))])],
                [[[7.65, 10], [13.40, 20], [3.85, 5], [16.25, 20]],
                    fn ($price, $note) => self::ask('change', $note - $price, self::tags([['🛒', self::z($price, 'price')], ['💵', self::z($note, 'you_give')]]),
                        [self::jumps([self::z($price, 'price'), self::z(ceil($price)), self::z($note, 'you_give')], [self::z(ceil($price) - $price), self::z($note - ceil($price))]),
                            self::sum(self::z(ceil($price) - $price), '+', self::z($note - ceil($price)), '=', self::z($note - $price, 'change', 'key'))])],
                [[['🍓', 2.20, '🥛', 1.10, '🥚', 2.85, 10], ['🍝', .95, '🍅', 1.80, '🧀', 3.90, 20], ['🥪', 3.50, '🧃', 1.65, '🍪', 2.40, 10], ['📓', 2.75, '🖊️', 1.30, '📚', 9.90, 20]],
                    fn ($i, $a, $j, $b, $k, $c, $note) => self::ask('change', $note - $a - $b - $c, [self::rows([[$i, self::z($a)], [$j, self::z($b)], [$k, self::z($c)]]), self::tags([['💵', self::z($note, 'you_give')]])],
                        [self::sum(self::z($a), '+', self::z($b), '+', self::z($c), '=', self::z($a + $b + $c, 'total')), self::sum(self::z($note, 'you_give'), '−', self::z($a + $b + $c, 'total'), '=', self::z($note - $a - $b - $c, 'change', 'key'))])],
                [[['🎬', 9.50, 6], ['🍔', 7.35, 5], ['⚽', 24.90, 18.50], ['📚', 12.80, 9.50]],
                    fn ($i, $price, $have) => self::ask('missing', $price - $have, self::tags([[$i, self::z($price, 'price')], ['💰', self::z($have, 'you_have')]]),
                        self::sum(self::z($price, 'price'), '−', self::z($have, 'you_have'), '=', self::z($price - $have, 'missing', 'key')))],
            ],
        ];
    }

    /** Rounding to know, without a calculator, whether the money is enough. */
    public static function round(): array
    {
        $enough = function ($have, $i, $a, $j, $b, $k, $c) {
            $about = round($a) + round($b) + round($c);
            $exact = round($a + $b + $c, 2);

            return self::ask(['enough', ['money' => self::z($have)['say']]], $exact <= $have ? 'yes' : 'no', self::rows([[$i, self::z($a)], [$j, self::z($b)], [$k, self::z($c)]]),
                [self::sum(self::z(round($a)), '+', self::z(round($b)), '+', self::z(round($c)), '=', self::z($about, 'about')), self::sum(self::z($a), '+', self::z($b), '+', self::z($c), '=', self::z($exact, 'exact', 'key'))],
                '', ['yes' => 'yes', 'no' => 'no']);
        };
        $about = fn ($i, $a, $j, $b, $k, $c) => self::ask('about', round($a) + round($b) + round($c), self::rows([[$i, self::z($a)], [$j, self::z($b)], [$k, self::z($c)]]),
            [self::rows([[$i, self::z($a), self::z(round($a))], [$j, self::z($b), self::z(round($b))], [$k, self::z($c), self::z(round($c))]], null, ['exact', 'about']),
                self::sum(self::z(round($a)), '+', self::z(round($b)), '+', self::z(round($c)), '=', self::z(round($a) + round($b) + round($c), 'about', 'key'))]);

        return [
            'learn' => [
                self::near(1, 3, 1, self::z(1.95), self::z(2)),
                self::rows([['🥖', self::z(1.95), self::z(2)], ['🍓', self::z(3.10), self::z(3)], ['🧀', self::z(4.80), self::z(5)]], self::z(10, 'about'), ['exact', 'about']),
                [self::tags([['💰', self::z(10, 'you_have')]]), self::sum(self::z(1.95), '+', self::z(3.10), '+', self::z(4.80), '=', self::z(9.85, 'exact', 'key'))],
            ],
            'do' => [
                [[['🧃', 3.85], ['🎬', 9.20], ['🍝', 7.40], ['🧢', 12.70]],
                    fn ($i, $price) => self::ask('round', round($price), self::tags([[$i, self::z($price)]]), self::near(floor($price) - 1, floor($price) + 2, 1, self::z($price), self::z(round($price), null, 'key')))],
                [[['👟', 47], ['🎒', 32], ['🚲', 128], ['📱', 264]],
                    fn ($i, $price) => self::ask('round_ten', round($price, -1), self::tags([[$i, self::z($price)]]), self::near(floor($price / 10) * 10 - 10, floor($price / 10) * 10 + 20, 10, self::z($price), self::z(round($price, -1), null, 'key')))],
                [[['🥚', 2.85, '🥛', 1.10, '🍎', 4.90], ['🍝', .95, '🍅', 1.80, '🧀', 6.10], ['🍔', 7.90, '🍦', 2.95, '🧃', 2.10], ['📓', 2.75, '🖊️', 1.30, '📚', 9.90]], $about],
                [[[4, '🥐', 1.95], [3, '🎬', 8.90], [6, '🍦', 2.05], [5, '🧦', 3.90]],
                    fn ($n, $i, $price) => self::ask('about_many', $n * round($price), self::tags([[$i, self::z($price, 'each'), null, self::n($n, null, null, '×')]]),
                        self::sum(self::n($n), '×', self::z(round($price)), '=', self::z($n * round($price), 'about', 'key')))],
                [[[15, '🍓', 4.90, '🧀', 3.95, '🍝', 5.80], [10, '🍔', 3.10, '🍦', 2.95, '🧃', 4.80], [20, '👕', 8.95, '🧦', 5.10, '🧢', 7.20], [12, '🥛', 2.95, '🥚', 3.85, '🍎', 4.10]], $enough],
            ],
        ];
    }

    /** Percentages without a calculator: 10 % is a tenth, and the others come from it. */
    public static function percent(): array
    {
        $tens = fn (int $percent) => fn ($all) => self::ask(['percent_of', ['p' => self::p($percent)['say'], 'all' => self::z($all)['say']]], $all * $percent / 100,
            self::bar([[self::z($all * $percent / 100), 'a', self::p($percent), true], [self::z($all * (1 - $percent / 100)), 'none', null, true]], 10, self::z($all)),
            [self::sum(self::z($all), '÷', self::n(10), '=', self::z($all / 10, 'ten', $percent === 10 ? 'key' : null)), ...($percent === 10 ? [] : [self::sum(self::n($percent / 10), '×', self::z($all / 10), '=', self::z($all * $percent / 100, 'part', 'key'))])]);

        return [
            'learn' => [
                [self::bar([[self::z(20), 'a', self::p(10)], [self::z(180), 'none', null, true]], 10, self::z(200)), self::sum(self::z(200), '÷', self::n(10), '=', self::z(20, null, 'key'))],
                [self::bar([[self::z(60), 'a', self::p(30)], [self::z(140), 'none', null, true]], 10, self::z(200)), self::sum(self::n(3), '×', self::z(20), '=', self::z(60, null, 'key'))],
                [self::bar([[self::z(100), 'a', self::p(50)], [self::z(100), 'none', null, true]], 10, self::z(200)), self::sum(self::z(200), '÷', self::n(2), '=', self::z(100, null, 'key'))],
            ],
            'do' => [
                [[[80], [150], [240], [320]], $tens(10)],
                [[[90], [130], [260], [480]], fn ($all) => self::ask(['percent_of', ['p' => self::p(50)['say'], 'all' => self::z($all)['say']]], $all / 2,
                    self::bar([[self::z($all / 2), 'a', self::p(50), true], [self::z($all / 2), 'none', null, true]], 10, self::z($all)), self::sum(self::z($all), '÷', self::n(2), '=', self::z($all / 2, 'half', 'key')))],
                [[[60], [150], [350], [400]], $tens(20)],
                [[[50], [120], [300], [250]], $tens(30)],
                [[[40], [200], [120], [300]], fn ($all) => self::ask(['percent_of', ['p' => self::p(5)['say'], 'all' => self::z($all)['say']]], $all / 20,
                    self::bar([[self::z($all / 20), 'a', self::p(5), true], [self::z($all * .95), 'none', null, true]], 10, self::z($all)),
                    [self::sum(self::z($all), '÷', self::n(10), '=', self::z($all / 10, 'ten')), self::sum(self::z($all / 10), '÷', self::n(2), '=', self::z($all / 20, 'part', 'key'))])],
            ],
        ];
    }

    /** Changing money with the Money Factory's board: from zeds you multiply, back to zeds you divide. */
    public static function currency(): array
    {
        $units = ['USD' => '$', 'EUR' => '€', 'GBP' => '£', 'CAD' => 'CAD', 'JPY' => 'JPY', 'CHF' => 'CHF'];
        $rate = fn (string $code) => round(CurrencyExchangeService::base($code), CurrencyExchangeService::decimals($code));
        $board = fn (string $code) => self::sum(self::z(1), '=', self::n($rate($code), null, null, $units[$code]));
        $to = fn ($zeds, $code) => self::ask('you_get', $zeds * $rate($code), [$board($code), self::tags([['💱', self::z($zeds, 'you_change')]])],
            self::sum(self::z($zeds), '×', self::n($rate($code)), '=', self::n($zeds * $rate($code), 'you_get', 'key', $units[$code])), $units[$code]);
        $usd = $rate('USD');

        return [
            'learn' => [
                self::ratio([[self::z(1), self::n($usd, null, null, '$')], [self::z(10), self::n($usd * 10, null, null, '$')], [self::z(100), self::n($usd * 100, null, null, '$')]], [self::n(10), self::n(10)]),
                [self::ratio([[self::z(1), self::n($usd, null, null, '$')], [self::z(40), self::n($usd * 40, null, null, '$')]], [self::n(40)]), self::sum(self::n($usd * 40, null, null, '$'), '÷', self::n($usd), '=', self::z(40, null, 'key'))],
                [self::tags([['👕', self::z(18), 'here'], ['👕', self::n($usd * 20, null, null, '$'), 'abroad']]), self::sum(self::n($usd * 20, null, null, '$'), '÷', self::n($usd), '=', self::z(20, 'abroad', 'key'))],
            ],
            'do' => [
                [[[60, 'USD'], [40, 'EUR'], [100, 'GBP'], [20, 'CAD']], $to],
                [[[10, 'JPY'], [20, 'JPY'], [5, 'JPY'], [30, 'JPY']], $to],
                [[[40, 'USD'], [20, 'EUR'], [100, 'GBP'], [60, 'EUR']],
                    fn ($zeds, $code) => self::ask('in_zeds', $zeds, [$board($code), self::tags([['🏷️', self::n($zeds * $rate($code), 'price', null, $units[$code])]])],
                        self::sum(self::n($zeds * $rate($code), null, null, $units[$code]), '÷', self::n($rate($code)), '=', self::z($zeds, null, 'key')))],
                [[['🎧', 45, 40, 'USD'], ['👟', 55, 60, 'EUR'], ['🎒', 38, 30, 'GBP'], ['🧥', 65, 80, 'USD']],
                    fn ($i, $here, $abroad, $code) => self::ask('cheaper', $here < $abroad ? 'here' : 'abroad', [$board($code), self::tags(['here' => [$i, self::z($here), 'here'], 'abroad' => [$i, self::n($abroad * $rate($code), null, null, $units[$code]), 'abroad']])],
                        [self::sum(self::n($abroad * $rate($code), null, null, $units[$code]), '÷', self::n($rate($code)), '=', self::z($abroad, 'abroad')), self::sum(self::z(min($here, $abroad), $here < $abroad ? 'here' : 'abroad', 'key'), '<', self::z(max($here, $abroad), $here < $abroad ? 'abroad' : 'here'))], '')],
                [[[100], [50], [150], [200]],
                    fn ($zeds) => self::ask('leaves', $zeds * 1.02, self::tags([['💱', self::z($zeds, 'you_change')], ['🏦', self::p(2, 'commission')]]),
                        [self::sum(self::z($zeds), '×', self::p(2), '=', self::z($zeds * .02, 'commission')), self::sum(self::z($zeds, 'you_change'), '+', self::z($zeds * .02, 'commission'), '=', self::z($zeds * 1.02, 'total', 'key'))])],
            ],
        ];
    }

    /** A year of interest: what 2 % or 4 % gives. */
    public static function interest(): array
    {
        $year = fn ($saved, $rate) => self::ask('interest_year', $saved * $rate / 100, self::tags([['🏦', self::z($saved, 'saved')], ['📅', self::p($rate, 'a_year')]]),
            self::sum(self::z($saved), '×', self::n($rate), '÷', self::n(100), '=', self::z($saved * $rate / 100, 'interest', 'key')));

        return [
            'learn' => [
                self::ratio([[self::z(100, 'saved'), self::z(2, 'interest')], [self::z(500), self::z(10)]], [self::n(5)]),
                [self::tags([['🏦', self::z(500, 'saved')], ['📅', self::p(2, 'a_year')]]), self::sum(self::z(500), '×', self::n(2), '÷', self::n(100), '=', self::z(10, 'interest', 'key'))],
                self::bar([[self::z(500, 'saved'), 'a'], [self::z(10, 'interest'), 'b']], 0, self::z(510, 'after_year')),
            ],
            'do' => [
                [[[100, 4], [200, 2], [300, 4], [400, 2]], $year],
                [[[250, 4], [650, 2], [350, 4], [450, 2]], $year],
                [[[500, 4], [750, 2], [800, 4], [950, 2]],
                    fn ($saved, $rate) => self::ask('after_year', $saved * (1 + $rate / 100), self::tags([['🏦', self::z($saved, 'saved')], ['📅', self::p($rate, 'a_year')]]),
                        [self::sum(self::z($saved), '×', self::n($rate), '÷', self::n(100), '=', self::z($saved * $rate / 100, 'interest')), self::sum(self::z($saved, 'saved'), '+', self::z($saved * $rate / 100, 'interest'), '=', self::z($saved * (1 + $rate / 100), 'after_year', 'key'))])],
                [[[400, 2], [600, 4], [300, 2], [500, 4]],
                    fn ($saved, $rate) => self::ask('half_year', $saved * $rate / 200, self::tags([['🏦', self::z($saved, 'saved')], ['📅', self::p($rate, 'a_year')]]),
                        [self::sum(self::z($saved), '×', self::n($rate), '÷', self::n(100), '=', self::z($saved * $rate / 100, 'a_year')), self::sum(self::z($saved * $rate / 100), '÷', self::n(2), '=', self::z($saved * $rate / 200, 'interest', 'key'))])],
                [[[200, 4, 300, 2], [150, 4, 400, 2], [500, 4, 700, 2], [250, 4, 600, 2]],
                    function ($a, $ra, $b, $rb) {
                        [$ia, $ib] = [$a * $ra / 100, $b * $rb / 100];

                        return self::ask('more_interest_year', $ia > $ib ? 'a' : 'b', self::tags(['a' => ['🏦', self::z($a), self::p($ra, 'a_year')], 'b' => ['🏦', self::z($b), self::p($rb, 'a_year')]]),
                            [self::sum(self::z($a), '×', self::p($ra), '=', self::z($ia, 'interest', $ia > $ib ? 'key' : null)), self::sum(self::z($b), '×', self::p($rb), '=', self::z($ib, 'interest', $ib > $ia ? 'key' : null))], '');
                    }],
            ],
        ];
    }
}
