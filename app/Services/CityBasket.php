<?php

namespace App\Services;

use App\Models\ConsumerSurvey;
use App\Models\User;
use App\Services\Finhero\Inflation\MyBasket;

/**
 * The city basket: what one citizen pays in a whole month (Daniel, 2026-12-24:
 * "the city basket price must be a mistake": it was only the supermarket
 * shopping, Ƶ 130). It has the bills of the 7th and the average of the
 * classmates' Consumer Profile Surveys - without surveys, a typical student's.
 *
 * Like a real consumer price index, the basket stays the same and only its
 * price moves: before and after the Intermediate's price rise (PriceRise).
 */
class CityBasket
{
    /** part => [what is in it, icon]: the bills by name, the survey's lines by field */
    public const PARTS = [
        'school'    => [['School Fees', 'lunch'], '🎓'],
        'home'      => [['Rent', 'Utility - Electricity', 'Utility - Water', 'Internet'], '🏠'],
        'food'      => [['groceries'], '🛒'],
        'fun'       => [['activities', 'restaurants'], '🎬'],
        'transport' => [['transport'], '🚌'],
    ];

    /**
     * @return array{before: float, now: float, pct: float, risen: bool, since: ?\Carbon\Carbon, students: int, parts: array<string, float>}
     */
    public static function for(User $user): array
    {
        $risen = PriceRise::on($user);
        [$lines, $students] = self::shopping($user);
        $lines = PriceRise::bills() + $lines;

        $before = round(array_sum(array_column($lines, 'before')), 2);
        $after = round(array_sum(array_column($lines, 'after')), 2);

        return [
            'before'   => $before,
            'now'      => $risen ? $after : $before,
            'pct'      => $risen ? round(($after / $before - 1) * 100, 1) : 0.0,
            'risen'    => $risen,
            'since'    => $risen ? PriceRise::since($user) : null,
            'students' => $students,
            'parts'    => array_map(fn ($part) => round(array_sum(array_map(fn ($key) => $lines[$key][$risen ? 'after' : 'before'] ?? 0, $part[0])), 2), self::PARTS),
        ];
    }

    /** The class's average shopping, line by line, and how many surveys it comes from. */
    private static function shopping(User $user): array
    {
        $baskets = ConsumerSurvey::query()
            ->whereIn('user_id', User::where('sid', $user->sid)->where('grade', $user->grade)->select('id'))
            ->orderByDesc('id')->get()->groupBy('user_id')
            ->map(fn ($surveys) => PriceRise::basket(ConsumerSurvey::pickInEffect($surveys))['lines'])
            ->filter()->values();

        $lines = [];
        foreach (MyBasket::TYPICAL as $field => $typical) {
            $lines[$field] = $baskets->isEmpty()
                ? ['before' => $typical, 'after' => PriceRise::risen($typical, PriceRise::SURVEY[$field] ?? null)]
                : ['before' => round($baskets->avg(fn ($b) => $b[$field]['before'] ?? 0), 2), 'after' => round($baskets->avg(fn ($b) => $b[$field]['after'] ?? 0), 2)];
        }

        return [$lines, $baskets->count()];
    }
}
