<?php

namespace App\Support;

use App\Models\User;
use App\Services\MonthlyPurchase;
use Carbon\Carbon;
use Illuminate\Support\Arr;

/**
 * «A treat every month»: the student sets up a purchase that the bank repeats every month (App\Services\MonthlyPurchase).
 * Guided, as Daniel asked of these activities (2026-12-29): what a small payment comes to in a year, on an example; what
 * happens to one that nobody cancels, tried by the student; and then their own - one of six, with what it comes to until the
 * end of the school year before they say yes.
 *
 * The texts are in lang/<locale>/game_monthly.php, the page in resources/views/education/holistonomy/monthly.blade.php and
 * the pictures in tools/pictures/scenes/monthly.txt.
 */
class Monthly
{
    /** The parts of the activity, over the page, and the screens of each one. */
    public const STEPS = ['idea' => ['nia', 'omar'], 'pick' => ['pick', 'sum'], 'check' => ['check'], 'end' => ['card']];

    /** Nia's music app, and Omar's gym, which he pays for from April to December without going. */
    public const APP = 12;
    public const GYM = ['price' => 30, 'months' => 9];

    /** Omar's question: its answers, in order, and the right one. */
    public const ASK = [['none', 'one', 'all'], 'all'];

    /** The whole activity in the student's language, ready for the page. */
    public static function all(User $user): array
    {
        $now = MonthlyPurchase::active($user->id);
        $first = $now ? $now->next_run_at : today();
        $dates = MonthlyPurchase::dates($user, $first);
        $picture = PlacePicture::url('holistonomy', 'monthly-start');

        return [
            'texts' => self::texts($now?->account_number),
            'steps' => self::STEPS,
            'ask' => self::ASK,
            'now' => $now?->account_number,
            'prices' => array_map(fn ($option) => $option[0], MonthlyPurchase::OPTIONS),
            'payments' => count($dates),
            'first' => $first->isToday() ? Hybrid::fragment(e(__('game_monthly.today'))) : self::day($first, app()->getLocale()),
            'last' => self::day(end($dates) ?: $first, app()->getLocale()),
            'pictures' => ['start' => ['src' => $picture, 'alt' => __('game_monthly.alt.start')]],
            'icons' => array_map([Icon::class, 'url'], array_map(fn ($option) => $option[1], MonthlyPurchase::OPTIONS)
                + ['month' => '🎧', 'times' => '📅', 'year' => '🧮', 'gym' => '🏋️', 'term' => '🔁']),
        ];
    }

    /** What has happened with the order, in a line for the last screen. */
    public static function result(string $what, \App\Models\Transfer $order): string
    {
        // the last payment of the school year: there is no next one
        $what = $what === 'paid' && !$order->next_run_at ? 'only' : $what;

        return Hybrid::fragment(e(Hybrid::text("game_monthly.results.$what", fn ($locale) => [
            'name' => __('game_monthly.options.' . $order->account_number, [], $locale),
            'date' => self::day($order->next_run_at ?? today(), $locale),
        ])));
    }

    /** Every text as a piece of the page (a hybrid class reads its two languages in it). */
    private static function texts(?string $now): array
    {
        $values = fn ($locale) => [
            'app' => Money::short(self::APP, 'Ƶ', $locale), 'app_year' => Money::short(12 * self::APP, 'Ƶ', $locale),
            'gym' => Money::short(self::GYM['price'], 'Ƶ', $locale), 'months' => self::GYM['months'], 'wasted' => Money::short(array_product(self::GYM), 'Ƶ', $locale),
            'now' => $now ? __('game_monthly.options.' . $now, [], $locale) : '',
        ];

        return collect(Arr::dot(trans('game_monthly', [], 'en')))->keys()->reject(fn ($key) => preg_match('/_hy$|^(alt|results)\./', $key))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_monthly.$key", $values)))])->all();
    }

    private static function day(Carbon $date, string $locale): string
    {
        return $date->copy()->locale($locale)->isoFormat('LL');
    }
}
