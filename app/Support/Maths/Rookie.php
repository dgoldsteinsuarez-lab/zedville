<?php

namespace App\Support\Maths;

/**
 * The Rookie's maths: the price per kilo, discounts, what per cent something is and how much it has gone up, the VAT
 * inside a price, from the hours worked to the net pay, the months to a savings goal and a statement that adds up -
 * what FinHero's tasks 2, 3, 19 to 22, 24, 25 and 32 ask for.
 */
class Rookie extends Lessons
{
    /** The price of one kilo, one litre or one item, to compare packs of different sizes. */
    public static function unit(): array
    {
        $scaled = fn (string $amount, string $unit, int $times, string $ask) => fn ($i, $price) => self::ask($ask, $price * $times, self::tags([[$i, self::z($price), self::text($amount)]]),
            [self::ratio([[self::text($amount), self::z($price)], [self::text($unit), self::z($price * $times)]], [self::n($times)]), self::sum(self::z($price), '×', self::n($times), '=', self::z($price * $times, 'per_kilo', 'key'))]);

        return [
            'learn' => [
                self::tags([['🍝', self::z(.95), self::text('500 g')], ['🍝', self::z(1.70), self::text('1 kg')]]),
                self::ratio([[self::text('500 g'), self::z(.95)], [self::text('1 kg'), self::z(1.90)]], [self::n(2)]),
                [self::tags([['🫒', self::z(4.50), self::text(self::n(.75)['say'] . "\u{00A0}l")]]), self::sum(self::z(4.50), '÷', self::n(.75, null, null, 'l'), '=', self::z(6, 'per_litre', 'key'))],
            ],
            'do' => [
                [[['🍝', .95], ['🍓', 2.20], ['🍪', 1.80], ['🧀', 4.75]], $scaled('500 g', '1 kg', 2, 'per_kilo')],
                [[['☕', 3.90], ['🧈', 2.35], ['🍄', 1.45], ['🍫', 2.80]], $scaled('250 g', '1 kg', 4, 'per_kilo')],
                [[['🥚', 12, 3], ['🥛', 6, 6.60], ['🖊️', 10, 4.50], ['🧃', 3, 1.35]],
                    fn ($i, $n, $price) => self::ask('each', $price / $n, self::tags([[$i, self::z($price), null, self::n($n, null, null, '×')]]), self::sum(self::z($price), '÷', self::n($n), '=', self::z($price / $n, 'each', 'key')))],
                [[['🧃', 1.5, 'l', 2.25], ['🍊', 2, 'kg', 3.90], ['🫒', .75, 'l', 4.50], ['🥔', 5, 'kg', 6.50]],
                    fn ($i, $amount, $unit, $price) => self::ask($unit === 'l' ? 'per_litre' : 'per_kilo', $price / $amount, self::tags([[$i, self::z($price), self::n($amount, null, null, $unit)]]),
                        self::sum(self::z($price), '÷', self::n($amount, null, null, $unit), '=', self::z($price / $amount, $unit === 'l' ? 'per_litre' : 'per_kilo', 'key')))],
                [[['🍚', .5, 1.10, .75, 1.50], ['🥔', 2, 3.10, 5, 6.50], ['🧀', .25, 2.30, .4, 3.80], ['🍓', .5, 2.20, .25, 1.25]],
                    function ($i, $ka, $a, $kb, $b) {
                        $best = $a / $ka < $b / $kb ? 'a' : 'b';
                        $kilo = fn ($kg, $price, $mine) => self::sum(self::z($price), '÷', self::n($kg, null, null, 'kg'), '=', self::z(round($price / $kg, 2), 'per_kilo', $mine ? 'key' : null));

                        $pack = fn ($kg) => $kg < 1 ? self::n($kg * 1000, null, null, 'g') : self::n($kg, null, null, 'kg');

                        return self::ask('cheaper_kilo', $best, self::tags(['a' => [$i, self::z($a), $pack($ka)], 'b' => [$i, self::z($b), $pack($kb)]]),
                            [$kilo($ka, $a, $best === 'a'), $kilo($kb, $b, $best === 'b')], '');
                    }],
            ],
        ];
    }

    /** What a discount saves and what is left to pay. */
    public static function discount(): array
    {
        return [
            'learn' => [
                self::bar([[self::z(12, 'you_save'), 'off', self::p(25)], [self::z(36, 'you_pay'), 'a', self::p(75)]], 4, self::z(48, 'price')),
                [self::sum(self::z(48, 'price'), '×', self::p(25), '=', self::z(12, 'you_save')), self::sum(self::z(48, 'price'), '−', self::z(12, 'you_save'), '=', self::z(36, 'you_pay', 'key'))],
                [self::bar([[self::z(12), 'off', self::p(25), true], [self::z(36), 'a', self::p(75), true]], 4), self::sum(self::z(48, 'price'), '×', self::p(75), '=', self::z(36, 'you_pay', 'key'))],
            ],
            'do' => [
                [[['🧥', 60, 20], ['👟', 80, 25], ['🎒', 35, 40], ['🎧', 50, 30]],
                    fn ($i, $price, $off) => self::ask('save', $price * $off / 100, self::tags([[$i, self::z($price, 'price'), null, self::p(-$off)]]), self::sum(self::z($price), '×', self::p($off), '=', self::z($price * $off / 100, 'you_save', 'key')))],
                [[['👕', 20, 15], ['🧢', 16, 25], ['👖', 40, 35], ['🧣', 24, 50]],
                    fn ($i, $price, $off) => self::ask('pay', $price * (1 - $off / 100), self::tags([[$i, self::z($price, 'price'), null, self::p(-$off)]]),
                        [self::sum(self::z($price), '×', self::p($off), '=', self::z($price * $off / 100, 'you_save')), self::sum(self::z($price), '−', self::z($price * $off / 100, 'you_save'), '=', self::z($price * (1 - $off / 100), 'you_pay', 'key'))])],
                [[['👕', 16], ['🧦', 8], ['📚', 12], ['🧴', 7]],
                    fn ($i, $price) => self::ask('second_half', $price * 1.5, self::tags([[$i, self::z($price)], [$i, self::z($price), null, self::p(-50)]]),
                        [self::sum(self::z($price), '÷', self::n(2), '=', self::z($price / 2, 'half')), self::sum(self::z($price), '+', self::z($price / 2), '=', self::z($price * 1.5, 'you_pay', 'key'))])],
                [[['🧥', 50, 20, 10], ['👟', 80, 25, 10], ['👖', 40, 50, 10], ['🎧', 100, 30, 20]],
                    function ($i, $price, $first, $then) {
                        $middle = $price * (1 - $first / 100);

                        return self::ask(['then_off', ['then' => self::p(-$then)['say']]], $middle * (1 - $then / 100), self::tags([[$i, self::z($price, 'price'), null, self::p(-$first)]]),
                            [self::sum(self::z($price), '−', self::z($price * $first / 100, 'you_save'), '=', self::z($middle)), self::sum(self::z($middle), '×', self::p($then), '=', self::z($middle * $then / 100, 'you_save')),
                                self::sum(self::z($middle), '−', self::z($middle * $then / 100), '=', self::z($middle * (1 - $then / 100), 'you_pay', 'key'))]);
                    }],
                [[['🧥', 60, 20, 10], ['👕', 25, 20, 8], ['👟', 90, 30, 25], ['🎒', 40, 15, 7]],
                    fn ($i, $price, $off, $less) => self::ask('better_offer', $price * $off / 100 > $less ? 'a' : 'b', self::tags(['a' => [$i, self::z($price), null, self::p(-$off)], 'b' => [$i, self::z($price), null, self::z(-$less)]]),
                        [self::sum(self::z($price), '×', self::p($off), '=', self::z($price * $off / 100, 'you_save')), self::sum(self::z(max($price * $off / 100, $less), null, 'key'), '>', self::z(min($price * $off / 100, $less)))], '')],
            ],
        ];
    }

    /** What per cent a part is, and by what per cent something goes up or down. */
    public static function part(): array
    {
        $part = fn ($part, $all, $words) => self::sum(self::z($part, $words[0]), '÷', self::z($all, $words[1]), '=', self::n($part / $all), '=', self::p($part / $all * 100, null, 'key'));
        $change = fn (string $ask, string $word) => fn ($i, $before, $now) => self::ask($ask, abs($now - $before) / $before * 100, self::tags([[$i, self::z($before), 'before'], [$i, self::z($now), 'now']]),
            [self::sum(self::z(max($before, $now)), '−', self::z(min($before, $now)), '=', self::z(abs($now - $before), $word)), $part(abs($now - $before), $before, [$word, 'before'])], '%');

        return [
            'learn' => [
                [self::bar([[self::z(300, 'saved'), 'a'], [self::z(1200), 'none', null, true]], 0, self::z(1500, 'salary')), self::sum(self::z(300, 'part'), '÷', self::z(1500, 'whole'), '=', self::n(.2))],
                [self::bar([[self::z(300, 'saved'), 'a', self::p(20)], [self::z(1200), 'none', null, true]], 5, self::z(1500, 'salary')), self::sum(self::n(.2), '×', self::p(100), '=', self::p(20, null, 'key'))],
                [self::cols([[self::z(2), 'before'], [self::z(2.20), 'now', .20]]), self::sum(self::z(.20, 'rise'), '÷', self::z(2, 'before'), '=', self::p(10, null, 'key'))],
            ],
            'do' => [
                [[['🛒', 200, 800], ['🎮', 90, 300], ['🚌', 45, 150], ['👕', 60, 240]],
                    fn ($i, $one, $all) => self::ask('what_percent', $one / $all * 100, self::bar([[self::z($one), 'a', null, null, $i], [self::z($all - $one), 'none', null, true]], 0, self::z($all, 'whole')), $part($one, $all, ['part', 'whole']), '%')],
                [[[300, 1500], [160, 2000], [225, 1500], [240, 2000]],
                    fn ($saved, $salary) => self::ask('saved_percent', $saved / $salary * 100, self::tags([['💼', self::z($salary, 'salary')], ['🐷', self::z($saved, 'saved')]]), $part($saved, $salary, ['saved', 'salary']), '%')],
                [[['🥖', 2, 2.20], ['🍓', 1.50, 1.80], ['☕', 4, 4.20], ['🍪', .80, 1]], $change('rise', 'rise')],
                [[['🎒', 40, 30], ['👟', 60, 48], ['🎧', 50, 35], ['👕', 20, 17]], $change('what_off', 'you_save')],
                [[['🍅', 1.60, 1.20], ['🍊', 2.50, 2.25], ['📱', 500, 450], ['⚡', 80, 64]], $change('drop', 'drop')],
            ],
        ];
    }

    /** The VAT that is added to a price, and the one it already has inside. */
    public static function vat(): array
    {
        $add = fn ($i, $price, $rate, $ask) => self::ask($ask, $ask === 'vat_of' ? $price * $rate / 100 : $price * (1 + $rate / 100), self::tags([[$i, self::z($price, 'without_vat')], ['🏛️', self::p($rate, 'vat')]]),
            $ask === 'vat_of' ? self::sum(self::z($price), '×', self::p($rate), '=', self::z($price * $rate / 100, 'vat', 'key'))
                : [self::sum(self::z($price), '×', self::p($rate), '=', self::z($price * $rate / 100, 'vat')), self::sum(self::z($price), '+', self::z($price * $rate / 100, 'vat'), '=', self::z($price * (1 + $rate / 100), 'with_vat', 'key'))]);
        $inside = fn ($i, $without, $rate, $ask) => self::ask($ask, $ask === 'without_vat' ? $without : $without * $rate / 100, self::tags([[$i, self::z($without * (1 + $rate / 100), 'with_vat')], ['🏛️', self::p($rate, 'vat')]]),
            [self::sum(self::z($without * (1 + $rate / 100)), '÷', self::by(1 + $rate / 100), '=', self::z($without, 'without_vat', $ask === 'without_vat' ? 'key' : null)),
                ...($ask === 'without_vat' ? [] : [self::sum(self::z($without * (1 + $rate / 100)), '−', self::z($without), '=', self::z($without * $rate / 100, 'vat', 'key'))])]);

        return [
            'learn' => [
                [self::bar([[self::z(30, 'without_vat'), 'a', self::p(100)], [self::z(3, 'vat'), 'b', self::p(10)]], 0, self::z(33, 'with_vat')), self::sum(self::z(30), '×', self::p(10), '=', self::z(3, 'vat'))],
                [self::bar([[self::z(30), 'a', self::p(100)], [self::z(3), 'b', self::p(10)]], 0, self::p(110)), self::sum(self::z(30, 'without_vat'), '×', self::by(1.1), '=', self::z(33, 'with_vat', 'key'))],
                [self::bar([[self::z(30, 'without_vat'), 'a', self::p(100)], [self::z(3, 'vat'), 'b', self::p(10)]], 0, self::text(self::z(33)['say'] . ' = ' . self::p(110)['say'])), self::sum(self::z(33, 'with_vat'), '÷', self::by(1.1), '=', self::z(30, 'without_vat', 'key'))],
            ],
            'do' => [
                [[['🎒', 50, 10], ['👟', 80, 10], ['🎸', 120, 10], ['👖', 35, 10]], fn ($i, $price, $rate) => $add($i, $price, $rate, 'vat_of')],
                [[['🎧', 100, 21], ['🧥', 50, 21], ['📱', 200, 21], ['📚', 20, 21]], fn ($i, $price, $rate) => $add($i, $price, $rate, 'with_vat')],
                [[['🧦', 10, 10], ['🎒', 40, 10], ['👟', 60, 10], ['🧢', 25, 10]], fn ($i, $price, $rate) => $inside($i, $price, $rate, 'without_vat')],
                [[['🎧', 100, 21], ['🧥', 50, 21], ['📱', 200, 21], ['👕', 30, 21]], fn ($i, $price, $rate) => $inside($i, $price, $rate, 'vat_inside')],
                [[['👕', 2, 15, 5], ['📚', 3, 20, 10], ['👟', 1, 45, 5], ['🧦', 4, 10, 10]],
                    function ($i, $n, $price, $delivery) {
                        $sum = $n * $price + $delivery;

                        return self::ask('invoice', $sum * 1.1, self::rows([[$i, self::text($n . "\u{00A0}×\u{00A0}" . self::z($price)['say'])], ['🚚', self::z($delivery, 'delivery')], ['🏛️', self::p(10, 'vat')]]),
                            [self::sum(self::n($n), '×', self::z($price), '+', self::z($delivery, 'delivery'), '=', self::z($sum, 'without_vat')), self::sum(self::z($sum), '×', self::by(1.1), '=', self::z($sum * 1.1, 'with_vat', 'key'))]);
                    }],
            ],
        ];
    }

    /** From the hours to the gross pay, and from the gross to the net. */
    public static function pay(): array
    {
        return [
            'learn' => [
                [self::tags([['🕐', self::n(20, 'hours')], ['💵', self::z(11, 'per_hour')]]), self::sum(self::n(20), '×', self::z(11), '=', self::z(220, 'gross', 'key'))],
                self::bar([[self::z(1260, 'net'), 'a'], [self::z(150, 'tax'), 'b'], [self::z(90, 'social'), 'c']], 0, self::z(1500, 'gross')),
                self::rows([['💼', self::z(1500, 'gross')], ['🏛️', self::z(-150, 'tax')], ['🏥', self::z(-90, 'social')]], self::z(1260, 'net')),
            ],
            'do' => [
                [[[8, 12], [15, 11], [20, 10.50], [6, 13]],
                    fn ($hours, $rate) => self::ask('gross', $hours * $rate, self::tags([['🕐', self::n($hours, 'hours')], ['💵', self::z($rate, 'per_hour')]]), self::sum(self::n($hours, 'hours'), '×', self::z($rate, 'per_hour'), '=', self::z($hours * $rate, 'gross', 'key')))],
                [[[6, 11, 14], [4, 12, 9.50], [5, 11, 17], [8, 10, 12.50]],
                    fn ($hours, $rate, $tips) => self::ask('earn', $hours * $rate + $tips, self::tags([['🕐', self::n($hours, 'hours')], ['💵', self::z($rate, 'per_hour')], ['🪙', self::z($tips, 'tips')]]),
                        [self::sum(self::n($hours, 'hours'), '×', self::z($rate, 'per_hour'), '=', self::z($hours * $rate)), self::sum(self::z($hours * $rate), '+', self::z($tips, 'tips'), '=', self::z($hours * $rate + $tips, 'total', 'key'))])],
                [[[1500, 150, 90], [1200, 96, 72], [2000, 260, 120], [1800, 198, 108]],
                    fn ($gross, $tax, $social) => self::ask('net', $gross - $tax - $social, self::rows([['💼', self::z($gross, 'gross')], ['🏛️', self::z(-$tax, 'tax')], ['🏥', self::z(-$social, 'social')]]),
                        self::sum(self::z($gross, 'gross'), '−', self::z($tax, 'tax'), '−', self::z($social, 'social'), '=', self::z($gross - $tax - $social, 'net', 'key')))],
                [[[1000, 15], [1600, 20], [1400, 10], [2200, 25]],
                    fn ($gross, $percent) => self::ask('net', $gross * (1 - $percent / 100), self::rows([['💼', self::z($gross, 'gross')], ['🏛️', self::p(-$percent, 'deductions')]]),
                        [self::sum(self::z($gross), '×', self::p($percent), '=', self::z($gross * $percent / 100, 'deductions')), self::sum(self::z($gross, 'gross'), '−', self::z($gross * $percent / 100, 'deductions'), '=', self::z($gross * (1 - $percent / 100), 'net', 'key'))])],
                [[[1500, 4], [1200, 5], [2000, 3], [1800, 2.5]],
                    fn ($salary, $rise) => self::ask(['raise', ['p' => self::p($rise)['say']]], $salary * (1 + $rise / 100), self::tags([['💼', self::z($salary, 'salary'), null, self::text('+' . self::p($rise)['say'])]]),
                        [self::sum(self::z($salary), '×', self::p($rise), '=', self::z($salary * $rise / 100, 'rise')), self::sum(self::z($salary), '+', self::z($salary * $rise / 100, 'rise'), '=', self::z($salary * (1 + $rise / 100), 'now', 'key'))])],
            ],
        ];
    }

    /** How long a savings goal takes. */
    public static function goal(): array
    {
        $months = function ($i, $goal, $saved, $each) {
            $missing = $goal - $saved;
            $exact = $missing / $each;
            $needed = (float) ceil(round($exact, 4));

            return self::ask('months', $needed, self::tags([[$i, self::z($goal, 'goal')], ['🐷', self::z($saved, 'saved')], ['📅', self::z($each, 'per_month')]]),
                [self::sum(self::z($goal), '−', self::z($saved), '=', self::z($missing, 'missing')),
                    $needed === round($exact, 4) ? self::sum(self::z($missing), '÷', self::z($each), '=', self::n($needed, 'months', 'key')) : self::sum(self::z($missing), '÷', self::z($each), abs($exact - round($exact, 1)) < .001 ? '=' : '≈', self::n(round($exact, 1)), '→', self::n($needed, 'months', 'key'))], 'months');
        };

        return [
            'learn' => [
                self::bar([[self::z(120, 'saved'), 'a'], [self::z(180, 'missing'), 'none']], 0, self::z(300, 'goal')),
                self::jumps([self::z(120, 'saved'), self::z(160), self::z(200), self::z(240), self::z(280), self::z(320)], array_fill(0, 5, self::z(40))),
                [self::tags([['🎯', self::z(180, 'missing')], ['📅', self::z(40, 'per_month')]]), self::sum(self::z(180), '÷', self::z(40), '=', self::n(4.5), '→', self::n(5, 'months', 'key'))],
            ],
            'do' => [
                [[['🚲', 240, 60, 30], ['🎸', 80, 20, 15], ['🎧', 90, 30, 20], ['🛹', 75, 15, 12]], $months],
                [[['🚲', 300, 120, 40], ['📱', 250, 40, 50], ['🏄', 200, 35, 45], ['🎮', 350, 60, 80]], $months],
                [[['✈️', 240, 6], ['📱', 180, 4], ['🚲', 270, 9], ['🎸', 150, 5]],
                    fn ($i, $goal, $n) => self::ask('per_month', $goal / $n, self::tags([[$i, self::z($goal, 'goal')], ['📅', self::n($n, 'months')]]), self::sum(self::z($goal, 'goal'), '÷', self::n($n, 'months'), '=', self::z($goal / $n, 'per_month', 'key')))],
                [[[20, 35, 25, 40], [15, 30, 25, 10], [50, 20, 35, 35], [40, 10, 30, 20]],
                    function (...$saved) {
                        $values = array_map(fn ($one) => self::z($one), $saved);

                        return self::ask('average', array_sum($saved) / 4, self::cols(array_map(fn ($one, $i) => [self::z($one), self::n($i + 1)], $saved, array_keys($saved))),
                            [self::sum($values[0], '+', $values[1], '+', $values[2], '+', $values[3], '=', self::z(array_sum($saved), 'total')), self::sum(self::z(array_sum($saved)), '÷', self::n(4, 'months'), '=', self::z(array_sum($saved) / 4, 'average', 'key'))]);
                    }],
                [[['🎧', 90, 60, 25], ['📱', 200, 80, 50], ['📚', 70, 50, 20], ['👟', 96, 40, 30]],
                    fn ($i, $goal, $week, $percent) => self::ask(['weeks', ['p' => self::p($percent)['say']]], $goal / ($week * $percent / 100), self::tags([[$i, self::z($goal, 'goal')], ['💼', self::z($week, 'per_week')]]),
                        [self::sum(self::z($week), '×', self::p($percent), '=', self::z($week * $percent / 100, 'per_week')), self::sum(self::z($goal, 'goal'), '÷', self::z($week * $percent / 100), '=', self::n($goal / ($week * $percent / 100), 'weeks', 'key'))], 'weeks')],
            ],
        ];
    }

    /** A bank statement that adds up, forwards and backwards. */
    public static function statement(): array
    {
        return [
            'learn' => [
                self::rows([['🏦', self::z(320, 'opening')], ['💼', self::plus(900, 'salary')], ['🏠', self::z(-410, 'rent')], ['🛒', self::z(-95.50, 'shopping')]]),
                self::rows([['🏦', self::text('', null, null, 'opening'), self::z(320)], ['💼', self::plus(900, 'salary'), self::z(1220)], ['🏠', self::z(-410, 'rent'), self::z(810)], ['🛒', self::z(-95.50, 'shopping'), self::z(714.50)]], null, ['movement', 'balance']),
                self::sum(self::z(714.50, 'closing'), '+', self::z(95.50), '+', self::z(410), '−', self::z(900), '=', self::z(320, 'opening', 'key')),
            ],
            'do' => [
                [[[250, 400, 180], [120, 85, 40.50], [600, 150, 325], [75, 230, 90]],
                    fn ($open, $in, $out) => self::ask('closing', $open + $in - $out, self::rows([['🏦', self::z($open, 'opening')], ['💼', self::plus($in, 'salary')], ['🛒', self::z(-$out, 'shopping')]]),
                        self::sum(self::z($open, 'opening'), '+', self::z($in), '−', self::z($out), '=', self::z($open + $in - $out, 'closing', 'key')))],
                [[[400, 1200, 580, 210.50, 2], [150, 900, 450, 120, 1.50], [820, 1100, 600, 345, 3], [60, 1000, 500, 175.50, 2.50]],
                    fn ($open, $in, $rent, $shop, $fee) => self::ask('closing', $open + $in - $rent - $shop - $fee, self::rows([['🏦', self::z($open, 'opening')], ['💼', self::plus($in, 'salary')], ['🏠', self::z(-$rent, 'rent')], ['🛒', self::z(-$shop, 'shopping')], ['🧾', self::z(-$fee, 'fee')]]),
                        [self::sum(self::z($open), '+', self::z($in), '=', self::z($open + $in)), self::sum(self::z($open + $in), '−', self::z($rent), '−', self::z($shop), '−', self::z($fee), '=', self::z($open + $in - $rent - $shop - $fee, 'closing', 'key'))])],
                [[[150, 200, 50], [90, 300, 120], [410, 250, 160], [35, 500, 385]],
                    fn ($open, $in, $out) => self::ask('opening', $open, self::rows([['💼', self::plus($in, 'salary')], ['🛒', self::z(-$out, 'shopping')], ['🏦', self::z($open + $in - $out, 'closing')]]),
                        self::sum(self::z($open + $in - $out, 'closing'), '+', self::z($out), '−', self::z($in), '=', self::z($open, 'opening', 'key')))],
                [[[60, 45, 80, 1.50], [120, 35, 50, 2], [25, 90, 40, .75], [200, 65, 30, 1.25]],
                    fn ($a, $b, $c, $fee) => self::ask('fees', 3 * $fee, self::rows([['📤', self::z(-$a, 'transfer')], ['🧾', self::z(-$fee, 'fee')], ['📤', self::z(-$b, 'transfer')], ['🧾', self::z(-$fee, 'fee')], ['📤', self::z(-$c, 'transfer')], ['🧾', self::z(-$fee, 'fee')]]),
                        self::sum(self::n(3), '×', self::z($fee, 'fee'), '=', self::z(3 * $fee, 'total', 'key')))],
                [[[580, 142.50, 900, 30], [450, 96, 1000, 25.50], [610, 188.40, 1200, 45], [520, 73.25, 850, 60]],
                    fn ($rent, $shop, $in, $gift) => self::ask('went_out', $rent + $shop + $gift, self::rows([['🏠', self::z(-$rent, 'rent')], ['💼', self::plus($in, 'salary')], ['🛒', self::z(-$shop, 'shopping')], ['📤', self::z(-$gift, 'transfer')]]),
                        self::sum(self::z($rent), '+', self::z($shop), '+', self::z($gift), '=', self::z($rent + $shop + $gift, 'total', 'key')))],
            ],
        ];
    }

    /** What something really costs: what you pay every month, what it costs to use, and when the dearer one pays off. */
    public static function cost(): array
    {
        $years = fn ($n, $word = 'years', $tone = null) => self::n($n, $n === 1 ? 'year' : $word, $tone);
        $machine = fn ($icon, $price, $use) => [$icon, self::z($price, 'price'), self::z($use, 'power_year')];
        $all = fn ($price, $use, $n, $key = null) => self::sum(self::z($price, 'price'), '+', self::z($use), '×', $years($n), '=', self::z($price + $use * $n, 'total', $key));
        $off = fn ($cheap, $more, $dear, $less) => [self::sum(self::z($dear), '−', self::z($cheap), '=', self::z($dear - $cheap, 'dearer')), self::sum(self::z($more), '−', self::z($less), '=', self::z($more - $less, 'saves_year')),
            self::sum(self::z($dear - $cheap, 'dearer'), '÷', self::z($more - $less, 'saves_year'), '=', $years(($dear - $cheap) / ($more - $less), 'years', 'key'))];

        return [
            'learn' => [
                [self::tags([['🎵', self::z(10, 'per_month')], ['📅', self::n(12, 'months')]]), self::sum(self::z(10, 'per_month'), '×', self::n(12, 'months'), '=', self::z(120, 'a_year', 'key'))],
                [self::tags([$machine('washer', 400, 60), ['📅', $years(10)]]), $all(400, 60, 10, 'key')],
                [self::tags([$machine('washer', 400, 60), $machine('washer', 520, 40)]), self::sum(self::z(120, 'dearer'), '÷', self::z(20, 'saves_year'), '=', $years(6, 'years', 'key'))],
            ],
            'do' => [
                [[['🎵', 9.50, 12], ['📱', 14, 24], ['🎮', 8, 18], ['🏋️', 25, 12]],
                    fn ($i, $month, $n) => self::ask('total', $month * $n, self::tags([[$i, self::z($month, 'per_month')], ['📅', self::n($n, 'months')]]), self::sum(self::z($month, 'per_month'), '×', self::n($n, 'months'), '=', self::z($month * $n, 'total', 'key')))],
                [[['washer', 450, 55, 10], ['📺', 320, 25, 8], ['💡', 6, 4, 5], ['🚗', 9000, 1500, 6]],
                    fn ($i, $price, $use, $n) => self::ask(['years_cost', ['n' => $n]], $price + $use * $n, self::tags([$i === '🚗' ? [$i, self::z($price, 'price'), self::z($use, 'costs_year')] : $machine($i, $price, $use), ['📅', $years($n)]]), $all($price, $use, $n, 'key'))],
                [[[400, 60, 520, 40, 10], [300, 50, 400, 40, 5], [500, 80, 700, 50, 8], [250, 35, 330, 25, 6]],
                    function ($pa, $ua, $pb, $ub, $n) use ($machine, $all) {
                        $a = $pa + $ua * $n < $pb + $ub * $n;

                        return self::ask(['cheaper_years', ['n' => $n]], $a ? 'a' : 'b', self::tags(['a' => $machine('washer', $pa, $ua), 'b' => $machine('washer', $pb, $ub)]), [$all($pa, $ua, $n, $a ? 'key' : null), $all($pb, $ub, $n, $a ? null : 'key')], '');
                    }],
                [[[300, 50, 400, 30], [500, 80, 740, 50], [250, 40, 310, 25], [350, 45, 440, 35]],
                    fn ($cheap, $more, $dear, $less) => self::ask('pays_off', ($dear - $cheap) / ($more - $less), self::tags([$machine('washer', $cheap, $more), $machine('washer', $dear, $less)]), $off($cheap, $more, $dear, $less), 'years')],
                [[[10], [5], [3], [8]],
                    fn ($rate) => self::ask('year_rate', $rate * 12, self::tags([['💸', self::p($rate, 'per_month')], ['📅', self::n(12, 'months')]]), self::sum(self::p($rate, 'per_month'), '×', self::n(12, 'months'), '=', self::p($rate * 12, 'a_year', 'key')), '%')],
            ],
        ];
    }

    /** Money that comes in, with its sign. */
    private static function plus(float $amount, string $word): array
    {
        $value = self::z($amount, $word);

        return ['say' => '+' . $value['say']] + $value;
    }
}
