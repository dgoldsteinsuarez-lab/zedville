<?php

namespace App\Support\Maths;

/**
 * Five problems, one of each PISA level, from the easiest to the hardest: one sum; a division to compare; several
 * steps with a percentage; what a longer loan costs; and whether changing a loan is worth it when it has a fee -
 * after the OECD's description of each level of financial literacy. They are for every level of Zedville.
 */
class Pisa extends Lessons
{
    public static function steps(): array
    {
        return [
            'learn' => [
                self::tags([['🔍', self::text('1'), 'read'], ['🧩', self::text('2'), 'choose'], ['🧮', self::text('3'), 'work_out'], ['✅', self::text('4'), 'check']]),
                self::tags([['📅', self::n(12, 'months'), self::n(1, 'year')], ['⚖️', self::n(1000, null, null, 'g'), self::n(1, null, null, 'kg')], ['📅', self::n(52, 'weeks'), self::n(1, 'year')]]),
                [self::tags([['📱', self::z(49.90, 'per_month')], ['📅', self::n(12, 'months')]]), self::sum(self::n(12), '×', self::z(49.90), '≈', self::n(12), '×', self::z(50), '=', self::z(600, 'about', 'key'))],
            ],
            'do' => [
                [[['🎬', 3, 8.50], ['🚌', 4, 1.60], ['🍔', 2, 7.90], ['🎳', 5, 6.50]],
                    fn ($i, $n, $price) => self::ask(['pisa_friends', ['n' => $n]], $n * $price, self::tags([[$i, self::z($price, 'each')]]), self::sum(self::n($n), '×', self::z($price), '=', self::z($n * $price, 'total', 'key')))],
                [[['🍅', 2.10, 3, 5.70], ['🍊', 1.60, 5, 7.50], ['🥔', 1.40, 4, 6], ['🍎', 2.40, 2, 5]],
                    fn ($i, $loose, $kg, $bag) => self::ask('pisa_bag', $bag / $kg < $loose ? 'b' : 'a', self::tags(['a' => [$i, self::z($loose), self::n(1, null, null, 'kg')], 'b' => ['🛍️', self::z($bag), self::n($kg, null, null, 'kg')]]),
                        [self::sum(self::z($bag), '÷', self::n($kg, null, null, 'kg'), '=', self::z($bag / $kg, 'per_kilo', $bag / $kg < $loose ? 'key' : null)), self::sum(self::z(min($loose, $bag / $kg), null, 'key'), '<', self::z(max($loose, $bag / $kg)))], '')],
                [[[3, 4, 11, 28, 400], [2, 5, 12, 20, 350], [4, 3, 10, 40, 480], [2, 6, 11, 18, 300]],
                    function ($days, $hours, $rate, $tips, $goal) {
                        $week = $days * $hours * $rate + $tips;

                        return self::ask(['pisa_weeks', ['days' => $days, 'hours' => $hours, 'half' => self::p(50)['say']]], $goal / ($week / 2), self::tags([['💵', self::z($rate, 'per_hour')], ['🪙', self::z($tips, 'tips_week')], ['🎯', self::z($goal, 'goal')]]),
                            [self::sum(self::n($days), '×', self::n($hours), '×', self::z($rate), '+', self::z($tips), '=', self::z($week, 'per_week')), self::sum(self::z($week), '÷', self::n(2), '=', self::z($week / 2, 'you_save')), self::sum(self::z($goal, 'goal'), '÷', self::z($week / 2), '=', self::n($goal / ($week / 2), 'weeks', 'key'))], 'weeks');
                    }],
                [[[1800, 160, 12, 86, 24], [2400, 212, 12, 113, 24], [900, 155, 6, 81, 12], [3000, 266, 12, 141, 24]],
                    function ($borrowed, $a, $ma, $b, $mb) {
                        return self::ask(['pisa_longer', ['amount' => self::z($borrowed)['say']]], $b * $mb - $a * $ma, self::tags([['📄', self::z($a, 'per_month'), self::n($ma, 'months')], ['📄', self::z($b, 'per_month'), self::n($mb, 'months')]]),
                            [self::sum(self::z($a), '×', self::n($ma, 'months'), '=', self::z($a * $ma)), self::sum(self::z($b), '×', self::n($mb, 'months'), '=', self::z($b * $mb)), self::sum(self::z($b * $mb), '−', self::z($a * $ma), '=', self::z($b * $mb - $a * $ma, 'more_interest', 'key'))]);
                    }],
                [[[5000, 12, 8, 150], [8000, 10, 7, 200], [4000, 15, 9, 180], [6000, 11, 8, 100]],
                    function ($owe, $old, $new, $fee) {
                        [$a, $b] = [$owe * $old / 100, $owe * $new / 100];

                        return self::ask('pisa_switch', $a - $b - $fee, self::tags([['💳', self::z($owe, 'you_owe'), self::p($old, 'a_year')], ['🏦', self::p($new, 'a_year'), self::z($fee, 'fee')]]),
                            [self::sum(self::z($owe), '×', self::p($old), '=', self::z($a, 'before')), self::sum(self::z($owe), '×', self::p($new), '=', self::z($b, 'now')), self::sum(self::z($a), '−', self::z($b), '−', self::z($fee, 'fee'), '=', self::z($a - $b - $fee, 'you_save', 'key'))]);
                    }],
            ],
        ];
    }
}
