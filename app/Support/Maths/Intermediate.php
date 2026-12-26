<?php

namespace App\Support\Maths;

use App\Services\LoanService;

/**
 * The Intermediate's maths: prices in an index, interest on interest, what a loan costs in all, the excess of an
 * insurance, the income tax in bands and what a share earns - what FinHero's tasks 5, 7, 9, 11, 17, 26 to 28 and 30
 * ask for, with Zedville's own loan (8 % APR) and its adults' tax bands (0 % up to 12,000 Ƶ, 20 % up to 40,000 Ƶ and
 * 35 % above).
 */
class Intermediate extends Lessons
{
    /** How much prices have gone up, and what an index says. */
    public static function index(): array
    {
        $more = function ($salary, $prices) {
            return self::ask('more_or_less', $salary > $prices ? 'more' : ($salary === $prices ? 'same' : 'less'), self::tags([['💼', self::text('+' . self::p($salary)['say']), 'salary'], ['🛒', self::text('+' . self::p($prices)['say']), 'prices']]),
                self::sum(self::p($salary, 'salary', 'key'), $salary > $prices ? '>' : ($salary < $prices ? '<' : '='), self::p($prices, 'prices')), '', ['more' => 'more', 'same' => 'same', 'less' => 'less']);
        };

        return [
            'learn' => [
                [self::cols([[self::z(400), 'before'], [self::z(420), 'now', 20]]), self::sum(self::z(20, 'rise'), '÷', self::z(400, 'before'), '=', self::p(5, 'inflation', 'key'))],
                self::ratio([[self::z(400), self::n(100, 'index')], [self::z(420), self::n(105)]], [self::by(1.05)]),
                [self::tags([['💼', self::z(1000, 'salary')], ['🛒', self::text('+' . self::p(5)['say'], null, null, 'prices')]]), self::sum(self::z(1000), '÷', self::by(1.05), '≈', self::z(952, 'buys', 'key'))],
            ],
            'do' => [
                [[[400, 420], [250, 260], [500, 530], [300, 309]],
                    fn ($before, $now) => self::ask('rise', ($now - $before) / $before * 100, self::tags([['🛒', self::z($before), 'before'], ['🛒', self::z($now), 'now']]),
                        [self::sum(self::z($now), '−', self::z($before), '=', self::z($now - $before, 'rise')), self::sum(self::z($now - $before, 'rise'), '÷', self::z($before, 'before'), '=', self::p(($now - $before) / $before * 100, 'inflation', 'key'))], '%')],
                [[[250, 265], [400, 412], [200, 230], [500, 540]],
                    fn ($before, $now) => self::ask('index', $now / $before * 100, self::tags([['🛒', self::z($before), self::text(__('maths.w.index') . ' 100')], ['🛒', self::z($now), 'now']]),
                        self::sum(self::z($now, 'now'), '÷', self::z($before, 'before'), '×', self::n(100), '=', self::n($now / $before * 100, 'index', 'key')), '')],
                [[['🏠', 700, 3], ['🚲', 250, 4], ['📱', 300, 5], ['✈️', 160, 2.5]],
                    fn ($i, $price, $rise) => self::ask(['price_next', ['p' => self::p($rise)['say']]], $price * (1 + $rise / 100), self::tags([[$i, self::z($price, 'price')]]),
                        self::sum(self::z($price), '×', self::by(1 + $rise / 100), '=', self::z($price * (1 + $rise / 100), 'now', 'key')))],
                [[[1500, 4], [2000, 3], [1250, 4], [1800, 5]],
                    fn ($salary, $rise) => self::ask(['keep_up', ['p' => self::p($rise)['say']]], $salary * (1 + $rise / 100), self::tags([['💼', self::z($salary, 'salary')], ['🛒', self::text('+' . self::p($rise)['say']), 'prices']]),
                        self::sum(self::z($salary, 'salary'), '×', self::by(1 + $rise / 100), '=', self::z($salary * (1 + $rise / 100), 'salary', 'key')))],
                [[[2, 5], [4, 3], [3, 3], [1, 4]], $more],
            ],
        ];
    }

    /** Interest that earns interest. */
    public static function compound(): array
    {
        $grow = function ($saved, $rate, $years) {
            $steps = [];
            for ($year = 1, $has = $saved; $year <= $years; $year++, $has = $next) {
                $next = round($has * (1 + $rate / 100), 2);
                $steps[] = self::sum(self::z($has), '×', self::by(1 + $rate / 100), '=', self::z($next, null, $year === $years ? 'key' : null));
            }

            return [$steps, $has];
        };
        $scene = fn ($saved, $rate, $years) => self::tags([['🏦', self::z($saved, 'saved')], ['📈', self::p($rate, 'a_year')], ['📅', self::n($years, $years === 1 ? 'year' : 'years')]]);
        $after = function ($saved, $rate, $years) use ($grow, $scene) {
            [$steps, $has] = $grow($saved, $rate, $years);

            return self::ask('after_years', $has, $scene($saved, $rate, $years), $steps);
        };

        return [
            'learn' => [
                self::cols([[self::z(1000), self::n(0)], [self::z(1100), self::n(1), 100]]),
                self::cols([[self::z(1000), self::n(0)], [self::z(1100), self::n(1), 100], [self::z(1210), self::n(2), 110]]),
                [self::cols([[self::z(1000), self::n(0)], [self::z(1100), self::n(1), 100], [self::z(1210), self::n(2), 110], [self::z(1331), self::n(3), 121]]), self::sum(self::z(1000), '×', self::by(1.1), '×', self::by(1.1), '×', self::by(1.1), '=', self::z(1331, null, 'key'))],
            ],
            'do' => [
                [[[500, 5, 1], [1200, 5, 1], [2000, 6, 1], [800, 5, 1]], $after],
                [[[100, 10, 2], [1000, 5, 2], [400, 10, 2], [2000, 5, 2]], $after],
                [[[1000, 10, 3], [200, 10, 3], [3000, 10, 3], [2000, 10, 3]], $after],
                [[[1000, 5, 2], [500, 10, 2], [2000, 4, 2], [300, 10, 2]],
                    function ($saved, $rate, $years) use ($grow, $scene) {
                        [$steps, $has] = $grow($saved, $rate, $years);
                        $steps[1]['parts'][4]['tone'] = null;

                        return self::ask('interest_years', $has - $saved, $scene($saved, $rate, $years), [...$steps, self::sum(self::z($has), '−', self::z($saved, 'saved'), '=', self::z($has - $saved, 'interest', 'key'))]);
                    }],
                [[[1000, 10, 2], [2000, 5, 2], [500, 10, 2], [3000, 4, 2]],
                    function ($saved, $rate, $years) use ($grow, $scene) {
                        [, $has] = $grow($saved, $rate, $years);
                        $simple = $saved * $rate / 100 * $years;

                        return self::ask('more_than_simple', $has - $saved - $simple, $scene($saved, $rate, $years),
                            [self::sum(self::n($years), '×', self::z($saved * $rate / 100), '=', self::z($simple, 'simple')), self::sum(self::z($has), '−', self::z($saved), '=', self::z($has - $saved, 'compound')),
                                self::sum(self::z($has - $saved, 'compound'), '−', self::z($simple, 'simple'), '=', self::z($has - $saved - $simple, null, 'key'))]);
                    }],
            ],
        ];
    }

    /** What a loan costs in all: the instalments and the interest. */
    public static function loan(): array
    {
        // loans whose last instalment equals the others, so instalment × months is the bank's own total
        $quote = fn ($amount, $months) => LoanService::quote($amount, $months);
        $offer = fn ($amount, $months) => ['📄', self::z($quote($amount, $months)['instalment'], 'per_month'), self::n($months, 'months')];
        $total = fn ($amount, $months, $key = null) => self::sum(self::z($quote($amount, $months)['instalment'], 'per_month'), '×', self::n($months, 'months'), '=', self::z($quote($amount, $months)['total'], 'pay_back', $key));
        $interest = fn ($amount, $months, $key = null) => self::sum(self::z($quote($amount, $months)['total'], 'pay_back'), '−', self::z($amount, 'borrowed'), '=', self::z($quote($amount, $months)['interest'], 'interest', $key));

        return [
            'learn' => [
                [self::tags([['📄', self::z(234.52, 'per_month')], ['📅', self::n(12, 'months')]]), $total(2700, 12, 'key')],
                [self::bar([[self::z(2700, 'borrowed'), 'a'], [self::z(114.24, 'interest'), 'b', self::z(114.24), true]], 0, self::z(2814.24, 'pay_back')), $interest(2700, 12, 'key')],
                self::tags([['📄', self::n(12, 'months'), self::z(234.52, 'per_month'), self::z(114.24, 'interest')], ['📄', self::n(24, 'months'), self::z(121.77, 'per_month'), self::z(222.48, 'interest')]]),
            ],
            'do' => [
                [[[1000, 6], [500, 6], [1000, 12], [3200, 12]],
                    fn ($amount, $months) => self::ask('pay_back', $quote($amount, $months)['total'], self::tags([['🤝', self::z($amount, 'borrowed')], $offer($amount, $months)]), $total($amount, $months, 'key'))],
                [[[2700, 12], [1000, 12], [500, 24], [3200, 24]],
                    fn ($amount, $months) => self::ask('loan_interest', $quote($amount, $months)['interest'], self::tags([['🤝', self::z($amount, 'borrowed')], $offer($amount, $months)]), [$total($amount, $months), $interest($amount, $months, 'key')])],
                [[[1000, 6, 12], [2700, 24, 12], [500, 24, 6], [3200, 12, 24]],
                    fn ($amount, $a, $b) => self::ask('cheaper_loan', $a < $b ? 'a' : 'b', self::tags(['a' => $offer($amount, $a), 'b' => $offer($amount, $b)]), [$total($amount, $a, $a < $b ? 'key' : null), $total($amount, $b, $b < $a ? 'key' : null)], '')],
                [[[2700, 12, 24], [1000, 6, 12], [500, 6, 24], [3200, 12, 24]],
                    function ($amount, $short, $long) use ($quote, $offer, $total) {
                        [$a, $b] = [$quote($amount, $short), $quote($amount, $long)];

                        return self::ask('more_interest', $b['total'] - $a['total'], self::tags([$offer($amount, $short), $offer($amount, $long)]),
                            [$total($amount, $short), $total($amount, $long), self::sum(self::z($b['total']), '−', self::z($a['total']), '=', self::z($b['total'] - $a['total'], 'more_interest', 'key'))]);
                    }],
                [[[2000, 8], [1500, 6], [900, 20], [600, 18]],
                    fn ($owe, $rate) => self::ask('owe_interest', $owe * $rate / 100, self::tags([['💳', self::z($owe, 'you_owe')], ['📅', self::p($rate, 'a_year')]]), self::sum(self::z($owe, 'you_owe'), '×', self::p($rate), '=', self::z($owe * $rate / 100, 'interest', 'key')))],
            ],
        ];
    }

    /** Who pays what with an insurance: the excess, the copayment and the premium. */
    public static function excess(): array
    {
        $pays = fn ($repair, $excess) => min($repair, $excess);

        return [
            'learn' => [
                self::bar([[self::z(200, 'excess'), 'b'], [self::z(700, 'insurer'), 'a']], 0, self::z(900, 'repair')),
                [self::tags([['🔧', self::z(150, 'repair')], ['📄', self::z(200, 'excess')]]), self::bar([[self::z(150, 'you_pay'), 'b']], 0, self::z(150, 'repair'))],
                [self::bar([[self::z(200, 'excess'), 'b'], [self::z(140, 'copay'), 'c'], [self::z(560, 'insurer'), 'a']], 0, self::z(900, 'repair')), self::sum(self::z(700, 'rest'), '×', self::p(20), '=', self::z(140, 'copay', 'key'))],
            ],
            'do' => [
                [[['🛵', 900, 200], ['🚗', 1250, 300], ['🚲', 480, 150], ['🏠', 2400, 500]],
                    fn ($i, $repair, $excess) => self::ask('insurer_pays', $repair - $excess, self::tags([[$i, self::z($repair, 'repair')], ['📄', self::z($excess, 'excess')]]), self::sum(self::z($repair, 'repair'), '−', self::z($excess, 'excess'), '=', self::z($repair - $excess, 'insurer', 'key')))],
                [[['🛵', 140, 200], ['🚗', 260, 300], ['🚲', 650, 200], ['📱', 90, 150]],
                    fn ($i, $repair, $excess) => self::ask('you_pay', $pays($repair, $excess), self::tags([[$i, self::z($repair, 'repair')], ['📄', self::z($excess, 'excess')]]),
                        self::sum(self::z($repair, 'repair', $repair < $excess ? 'key' : null), $repair < $excess ? '<' : '>', self::z($excess, 'excess', $repair < $excess ? null : 'key')))],
                [[['🛵', 30, 200, 900], ['🚲', 12, 150, 480], ['🚗', 45, 300, 1250], ['📱', 9, 50, 260]],
                    fn ($i, $month, $excess, $repair) => self::ask('year_cost', $month * 12 + $excess, self::tags([['📄', self::z($month, 'premium_month')], [$i, self::z($repair, 'repair')], ['📄', self::z($excess, 'excess')]]),
                        [self::sum(self::z($month), '×', self::n(12, 'months'), '=', self::z($month * 12, 'premium')), self::sum(self::z($month * 12, 'premium'), '+', self::z($excess, 'excess'), '=', self::z($month * 12 + $excess, 'you_pay', 'key'))])],
                [[[1000, 200, 20], [800, 500, 30], [700, 100, 10], [1500, 300, 20]],
                    fn ($bill, $excess, $copay) => self::ask('you_pay', $excess + ($bill - $excess) * $copay / 100, self::tags([['🏥', self::z($bill, 'bill')], ['📄', self::z($excess, 'excess')], ['📄', self::p($copay, 'copay')]]),
                        [self::sum(self::z($bill), '−', self::z($excess), '=', self::z($bill - $excess, 'rest')), self::sum(self::z($bill - $excess), '×', self::p($copay), '=', self::z(($bill - $excess) * $copay / 100, 'copay')),
                            self::sum(self::z($excess, 'excess'), '+', self::z(($bill - $excess) * $copay / 100, 'copay'), '=', self::z($excess + ($bill - $excess) * $copay / 100, 'you_pay', 'key'))])],
                [[[20, 400, 45, 50], [15, 100, 5, 350], [30, 300, 50, 100], [10, 150, 20, 0]],
                    function ($pa, $ea, $pb, $eb) {
                        [$a, $b] = [$pa * 12 + $ea, $pb * 12 + $eb];

                        return self::ask('cheaper_policy', $a < $b ? 'a' : 'b', [self::tags([['🔧', self::z(1000, 'repair')]]), self::tags(['a' => ['📄', self::z($pa, 'premium_month'), self::z($ea, 'excess')], 'b' => ['📄', self::z($pb, 'premium_month'), self::z($eb, 'excess')]])],
                            [self::sum(self::z($pa), '×', self::n(12), '+', self::z($ea), '=', self::z($a, null, $a < $b ? 'key' : null)), self::sum(self::z($pb), '×', self::n(12), '+', self::z($eb), '=', self::z($b, null, $b < $a ? 'key' : null))], '');
                    }],
            ],
        ];
    }

    /** Income tax, each band with its rate. */
    public static function bands(): array
    {
        $bands = function ($income) {
            $parts = [[self::z(min($income, 12000)), 'none', self::p(0)]];
            $income > 12000 && $parts[] = [self::z(min($income, 40000) - 12000), 'a', self::p(20)];
            $income > 40000 && $parts[] = [self::z($income - 40000), 'b', self::p(35)];

            return self::bar($parts, 0, self::z($income, 'income'));
        };
        $tax = function ($income) use ($bands) {
            $middle = min($income, 40000) - 12000;
            $top = max(0, $income - 40000);
            $how = [$bands($income), self::sum(self::z($middle), '×', self::p(20), '=', self::z($middle * .2, $top ? null : 'tax', $top ? null : 'key'))];
            if ($top) {
                $how[] = self::sum(self::z($top), '×', self::p(35), '=', self::z($top * .35));
                $how[] = self::sum(self::z($middle * .2), '+', self::z($top * .35), '=', self::z($middle * .2 + $top * .35, 'tax', 'key'));
            }

            return self::ask('tax', $middle * .2 + $top * .35, [self::tax(), self::tags([['💼', self::z($income, 'income')]])], $how);
        };

        return [
            'learn' => [
                $bands(45000),
                [$bands(45000), self::sum(self::z(28000), '×', self::p(20), '=', self::z(5600)), self::sum(self::z(5000), '×', self::p(35), '=', self::z(1750))],
                [self::sum(self::z(5600), '+', self::z(1750), '=', self::z(7350, 'tax', 'key')), self::sum(self::z(7350, 'tax'), '÷', self::z(45000, 'income'), '≈', self::p(16, 'average_rate'))],
            ],
            'do' => [
                [[[20000], [27000], [32000], [17000]], $tax],
                [[[46000], [52000], [43000], [60000]],
                    fn ($income) => self::ask(['in_band', ['p' => self::p(35)['say']]], $income - 40000, [self::tax(), self::tags([['💼', self::z($income, 'income')]])],
                        self::sum(self::z($income, 'income'), '−', self::z(40000), '=', self::z($income - 40000, null, 'key')))],
                [[[50000], [46000], [42000], [60000]], $tax],
                [[[2000, 35, 45000], [1000, 20, 30000], [3000, 35, 50000], [1500, 20, 24000]],
                    fn ($raise, $rate, $income) => self::ask('raise_left', $raise * (1 - $rate / 100), [self::tax(), self::tags([['💼', self::z($income, 'income'), null, self::text('+' . self::z($raise)['say'])]])],
                        [self::sum(self::z($raise, 'rise'), '×', self::p($rate), '=', self::z($raise * $rate / 100, 'tax')), self::sum(self::z($raise, 'rise'), '−', self::z($raise * $rate / 100, 'tax'), '=', self::z($raise * (1 - $rate / 100), 'you_keep', 'key'))])],
                [[[3600, 30000], [1600, 20000], [5600, 40000], [12600, 60000]],
                    fn ($tax, $income) => self::ask('average_rate', $tax / $income * 100, self::tags([['💼', self::z($income, 'income')], ['🏛️', self::z($tax, 'tax')]]),
                        self::sum(self::z($tax, 'tax'), '÷', self::z($income, 'income'), '=', self::n($tax / $income), '=', self::p($tax / $income * 100, 'average_rate', 'key')), '%')],
            ],
        ];
    }

    /** Zedville's bands, over the exercises. */
    private static function tax(): array
    {
        return self::bar([[self::text('0 – ' . self::n(12000)['say'], 12000), 'none', self::p(0)], [self::text(self::n(12000)['say'] . ' – ' . self::n(40000)['say'], 28000), 'a', self::p(20)], [self::text('> ' . self::n(40000)['say'], 14000), 'b', self::p(35)]]);
    }

    /** What a share earns or loses, in zeds and in per cent. */
    public static function shares(): array
    {
        $change = fn (string $ask, string $word) => fn ($bought, $now) => self::ask($ask, abs($now - $bought) / $bought * 100, self::tags([['📄', self::z($bought, 'bought')], [$now > $bought ? '📈' : '📉', self::z($now, 'now')]]),
            [self::sum(self::z(max($bought, $now)), '−', self::z(min($bought, $now)), '=', self::z(abs($now - $bought), $word)), self::sum(self::z(abs($now - $bought), $word), '÷', self::z($bought, 'bought'), '=', self::p(abs($now - $bought) / $bought * 100, null, 'key'))], '%');

        return [
            'learn' => [
                [self::cols([[self::z(50), 'bought'], [self::z(60), 'now', 10]]), self::sum(self::z(60, 'now'), '−', self::z(50, 'bought'), '=', self::z(10, 'gain', 'key'))],
                [self::cols([[self::z(50), 'bought'], [self::z(60), 'now', 10]]), self::sum(self::z(10, 'gain'), '÷', self::z(50, 'bought'), '=', self::p(20, null, 'key'))],
                self::cols([[self::z(100), 'bought'], [self::z(50), self::p(-50)], [self::z(75), self::text('+' . self::p(50)['say']), 25]]),
            ],
            'do' => [
                [[[10, 50, 60], [5, 24, 30], [20, 8, 9.50], [4, 120, 135]],
                    fn ($n, $bought, $now) => self::ask('gain', $n * ($now - $bought), self::tags([['📄', self::z($bought, 'bought'), null, self::n($n, null, null, '×')], ['📈', self::z($now, 'now')]]),
                        [self::sum(self::z($now), '−', self::z($bought), '=', self::z($now - $bought, 'each')), self::sum(self::n($n, 'shares'), '×', self::z($now - $bought), '=', self::z($n * ($now - $bought), 'gain', 'key'))])],
                [[[50, 60], [40, 46], [25, 30], [80, 88]], $change('gain_percent', 'gain')],
                [[[50, 40], [20, 17], [60, 45], [80, 72]], $change('loss_percent', 'loss')],
                [[[100, 20], [200, 50], [50, 10], [400, 25]],
                    function ($bought, $percent) {
                        $low = $bought * (1 - $percent / 100);

                        return self::ask(['down_up', ['p' => self::p($percent)['say']]], $low * (1 + $percent / 100), self::tags([['📄', self::z($bought, 'bought')], ['📉', self::p(-$percent)], ['📈', self::text('+' . self::p($percent)['say'])]]),
                            [self::sum(self::z($bought), '×', self::by(1 - $percent / 100), '=', self::z($low)), self::sum(self::z($low), '×', self::by(1 + $percent / 100), '=', self::z($low * (1 + $percent / 100), 'now', 'key'))]);
                    }],
                [[[10, 30, 33, .50], [20, 15, 16, .40], [5, 80, 86, 2], [50, 12, 12.50, .30]],
                    fn ($n, $bought, $now, $dividend) => self::ask('gain_dividend', $n * ($now - $bought + $dividend), self::tags([['📄', self::z($bought, 'bought'), null, self::n($n, null, null, '×')], ['📈', self::z($now, 'now')], ['🪙', self::z($dividend, 'dividend')]]),
                        [self::sum(self::z($now - $bought, 'gain'), '+', self::z($dividend, 'dividend'), '=', self::z($now - $bought + $dividend, 'each')), self::sum(self::n($n, 'shares'), '×', self::z($now - $bought + $dividend), '=', self::z($n * ($now - $bought + $dividend), 'total', 'key'))])],
            ],
        ];
    }
}
