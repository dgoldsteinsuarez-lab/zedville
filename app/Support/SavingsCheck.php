<?php

namespace App\Support;

use App\Models\BankAccount;
use App\Models\User;
use App\Services\FinancialFreedom;
use App\Services\MonthEndPenaltyService;
use App\Services\PiggyBanks;
use App\Services\SaverService;
use App\Services\SavingsLedger;
use App\Services\ZedDirecto;
use Illuminate\Support\Facades\DB;

/**
 * FinHero Task 5, "How much have I saved?" (Daniel, 2026-12-29: "¿cómo comprobar si está ahorrando o cuánto en nivel
 * intermedio si ya no se aplica la regla de 20/30/50?"): the Intermediate's look at their savings, every month and in three
 * minutes. First their own months in a chart; then a question about saving, another one each month, with real figures or with
 * the student's own; at the end they choose the share they put aside, seeing what it leaves them.
 *
 * Here are the numbers and what is said with them; the texts are in lang/<locale>/savings_check.php and the page in
 * resources/views/finhero/task-5.blade.php.
 */
class SavingsCheck
{
    public const TASK = 'task_5';

    /** The question of each month, in the order they come (ten, a school year), with its picture. */
    public const QUESTIONS = ['families' => '🌍', 'goal' => '🎯', 'surprise' => 'washer', 'interest' => '🏦', 'small' => '☕', 'first' => '🏭', 'where' => '💰', 'prices' => '🗄️', 'early' => '⏳', 'one' => '✉️'];

    /** Where the real figures come from. */
    public const SOURCES = [
        'families' => ['OECD · Business Today, 2026', 'https://www.businesstoday.in/personal-finance/story/how-much-do-people-save-around-the-world-sweden-leads-new-zealand-and-south-africa-fall-below-zero-553429-2026-09-06'],
        'surprise' => ['Eurostat · The Brussels Times, 2026', 'https://www.brusselstimes.com/2402687/eu-faces-persistent-financial-fragility-as-nearly-30-unprepared-for-shocks'],
        'first' => ['Thaler & Benartzi · Chicago Booth', 'https://www.chicagobooth.edu/research/rustandy/social-impact-research/research-papers/2004/save-more-tomorrow-using-behavioral-economics-to-increase-employee-saving'],
        'one' => ['Soman & Zhao · World Bank', 'https://blogs.worldbank.org/en/impactevaluations/marketing-saving-fewer-goals-can-lead-to-higher-savings'],
    ];

    /** What families save of each 100 they earn (OECD, 2024; the United States and Japan 2023). The first two are seen from the start. */
    private const FAMILIES = ['de' => 11.2, 'mx' => 8.1, 'us' => 4.9, 'jp' => 0.9, 'se' => 16.0];

    /** What one may be saving for, with its price (1 Ƶ ≈ 1 €). */
    private const THINGS = ['laptop' => [650, '💻'], 'trip' => [1200, '🧳'], 'licence' => [1500, '🚗'], 'motorbike' => [3500, '🛵']];

    private const SURPRISE = ['people' => 29, 'cost' => 300];
    private const DAILY = 3;
    private const SMART = ['start' => 3.5, 'm28' => 11.6, 'm40' => 13.6];
    private const WHERE = 1000;
    private const DRAWER = ['amount' => 100, 'years' => 10, 'rise' => .03];
    private const EARLY = ['amount' => 100, 'rate' => .07, 'nia' => [25, 35], 'leo' => [35, 65]];
    private const VILLAGE = 3.5;

    /** Everything the page shows. */
    public static function of(User $user, ?BankAccount $account): array
    {
        $months = SaverService::history([$user->id])[$user->id];
        $saver = $account && Level::saver($user);

        return [
            'months' => $months,
            'share' => $saver ? SaverService::fundPercent($user, $account) : null,
            'now' => self::now($months),
            'ask' => self::ask(self::question($user), $user, $account, $months),
            'shares' => $saver ? self::shares($user, $account) : [],
        ];
    }

    /** This month's question: the one after those of the months when the student did the task before. */
    public static function question(User $user): string
    {
        $done = DB::table('activity_completions')->where('student_id', $user->id)->where('activity_type', self::TASK)
            ->where('completed_at', '<', now()->startOfMonth())->count();

        return array_keys(self::QUESTIONS)[$done % count(self::QUESTIONS)];
    }

    /** This month in words: what was saved, its share of the salary and how it compares with the month before. */
    private static function now(array $months): array
    {
        $now = end($months) ?: ['amount' => 0.0, 'percent' => 0.0];
        $before = $months[count($months) - 2] ?? null;
        $more = $before ? round($now['amount'] - $before['amount'], 2) : 0;
        $paid = (int) now()->format('j') >= \App\Http\Controllers\BankController::SALARY_DAY;
        $says = match (true) {
            $now['amount'] < 0 => self::say('taken_note'),
            !$paid && $now['amount'] == 0 => self::say('payday', fn () => ['day' => \App\Http\Controllers\BankController::SALARY_DAY]),
            !$before => null,
            default => self::say(abs($more) < 1 ? 'same' : ($more > 0 ? 'more' : 'less'), fn ($in) => ['amount' => Money::short(round(abs($more)), 'Ƶ', $in), 'month' => $before['month']->copy()->locale($in)->isoFormat('MMMM')]),
        };

        return [
            'title' => self::say($now['amount'] > 0 ? 'saved' : ($now['amount'] < 0 ? 'taken' : 'saved_none')),
            'amount' => zeds(abs($now['amount'])),
            'percent' => $now['amount'] > 0 ? self::say('of_salary', fn ($in) => ['percent' => Money::percent($now['percent'] / 100, $in)]) : null,
            'says' => $says,
        ];
    }

    /** What is chosen on the slider: for each share, what goes to the fund, what is left and what a year makes. */
    private static function shares(User $user, BankAccount $account): array
    {
        $salary = MonthEndPenaltyService::salary();
        $usual = FinancialFreedom::usual($user->id);
        $now = (int) round(SaverService::fundPercent($user, $account));

        return array_map(function ($percent) use ($salary, $usual, $now) {
            $aside = round($salary * $percent / 100, 2);
            $left = round($salary - $aside - ($usual ?? 0), 2);
            $values = fn ($in) => ['percent' => Money::percent($percent / 100, $in), 'amount' => Money::short($aside, 'Ƶ', $in), 'day' => \App\Http\Controllers\BankController::SALARY_DAY];

            return [
                'percent' => $percent,
                'says' => PiggyBanks::pct($percent),
                'aside' => '−' . zeds($aside),
                'left' => zeds(abs($left)),
                'short' => $left < 0,
                'year' => $percent ? self::say('year', fn ($in) => ['amount' => Money::short(round($aside * 12), 'Ƶ', $in)]) : self::say('year_none'),
                'pig' => PiggyBanks::image('saved', $percent * 2, $percent > 0), // half the salary fills it
                'button' => self::say($percent === $now ? 'keep' : ($percent ? 'set' : 'set_none'), $values),
                'done' => self::say($percent ? 'done' : 'done_none', $values),
                'day' => $percent ? self::say('done_day', $values) : null,
            ];
        }, SaverService::OPTIONS);
    }

    /**
     * A question with its three options, which one is right, what is said then and its chart. A row of the chart is [what it is,
     * [[its size, its colour]…], its figure, when it is seen]: from the start (true), as a "?" until the answer (null) or
     * only after it (false).
     */
    public static function ask(string $key, User $user, ?BankAccount $account, array $months): array
    {
        $now = end($months)['amount'] ?? 0;
        // whoever saved nothing this month counts with a tenth of the salary
        $monthly = $now >= 50 ? round($now) : round(MonthEndPenaltyService::salary() / 10);
        $one = self::{$key}($user, $account, $months, (float) $monthly);
        $rows = $one['rows'] ?? [];
        $most = max(1, ...array_map(fn ($row) => array_sum(array_column($row[1], 0)), $rows), ...[$one['mark'][0] ?? 0]);
        $values = $one['values'] ?? fn () => [];

        return [
            'key' => $key,
            'picture' => Icon::url(self::QUESTIONS[$key]),
            'q' => self::say("ask.$key.q", $values),
            'options' => $one['options'],
            'right' => $one['right'],
            'a' => $one['a'] ?? self::say("ask.$key.a", $values),
            // hybrid classes are told, not explained
            'then' => Hybrid::on() ? null : ($one['then'] ?? self::say("ask.$key.then", $values)),
            'chart' => self::say("ask.$key.chart", $values),
            'legend' => array_map(fn ($name) => self::say("ask.$key.$name"), $one['legend'] ?? []),
            'dots' => $one['dots'] ?? null,
            'mark' => isset($one['mark']) ? ['at' => round(100 * $one['mark'][0] / $most, 1), 'icon' => $one['mark'][1]] : null,
            'rows' => array_map(fn ($row) => [
                'name' => $row[0],
                'parts' => array_map(fn ($part) => [round(100 * $part[0] / $most, 1), $part[1]], $row[1]),
                'says' => $row[2],
                'seen' => $row[3],
            ], $rows),
            'source' => self::SOURCES[$key] ?? null,
        ];
    }

    private static function families(User $user, ?BankAccount $account, array $months): array
    {
        $row = fn ($code) => [self::say("countries.$code"), [[self::FAMILIES[$code], 'plain']], Money::percent(round(self::FAMILIES[$code]) / 100), in_array($code, ['de', 'mx']) ?: null];
        $mine = collect($months)->pluck('percent')->last(fn ($percent) => $percent > 0);

        return [
            'options' => array_map(fn ($code) => self::say("countries.$code"), ['us', 'jp', 'se']),
            'right' => 2,
            'rows' => [...($mine ? [[self::say('you'), [[$mine, 'own']], Money::percent(round($mine) / 100), true]] : []), ...array_map($row, array_keys(self::FAMILIES))],
        ];
    }

    private static function goal(User $user, ?BankAccount $account, array $months, float $monthly): array
    {
        $takes = fn ($price, $each) => (int) ceil($price / $each);
        // something that takes between three and six months, or the nearest
        $thing = collect(self::THINGS)->map(fn ($one) => $takes($one[0], $monthly))->sortBy(fn ($n) => abs($n - 4))->keys()->first();
        [$price, $icon] = self::THINGS[$thing];
        $n = $takes($price, $monthly);
        $salary = MonthEndPenaltyService::salary();
        $more = round($monthly + $salary * .05);
        $options = $n > 2 ? [$n - 2, $n, $n + 3] : [$n, $n + 2, $n + 5];
        $named = fn ($count, $in = null) => trans_choice('savings_check.months', $count, ['n' => $count], $in);
        $values = fn ($in) => ['thing' => __("savings_check.things.$thing", [], $in), 'price' => Money::short($price, 'Ƶ', $in), 'amount' => Money::short($monthly, 'Ƶ', $in), 'n' => $named($n, $in), 'more' => Money::short($more, 'Ƶ', $in), 'm' => $named($takes($price, $more), $in)];
        $rows = collect(range(1, min($n, 6)))->map(function ($i) use ($n, $monthly, $price) {
            $month = $i === 6 && $n > 6 ? $n : $i; // a long one: the first five and the last

            return [self::say('month', fn () => ['n' => $month]), [[min($price * 1.12, $month * $monthly), $month === $n ? 'own' : 'plain']], Money::short($month * $monthly), $month === 1 ?: false];
        });

        return [
            'values' => $values,
            'a' => $takes($price, $more) < $n ? null : self::say('ask.goal.a_same', $values),
            'options' => array_map(fn ($count) => self::piece($named($count)), $options),
            'right' => array_search($n, $options, true),
            'rows' => $rows->all(),
            'mark' => [$price, Icon::url($icon)],
        ];
    }

    private static function surprise(User $user, ?BankAccount $account): array
    {
        $fund = $account && SavingsLedger::isOpen($account, 'emergency') ? SavingsLedger::balance($account, 'emergency') : 0;
        $covers = (int) floor(max(0, $fund) / self::SURPRISE['cost']);

        return [
            'options' => ['9', '29', '59'],
            'right' => 1,
            'dots' => self::SURPRISE['people'],
            'then' => self::say('ask.surprise.' . ($covers > 1 ? 'then' : ($covers ? 'then_one' : 'then_none')), fn ($in) => ['n' => $covers, 'cost' => Money::short(self::SURPRISE['cost'], 'Ƶ', $in)]),
        ];
    }

    private static function interest(User $user, ?BankAccount $account, array $months, float $monthly): array
    {
        $rate = SavingsLedger::rate('money_market', $user);
        $bank = fn ($years) => self::grown($monthly, $rate, $years) - $monthly * 12 * $years;
        $round = fn ($amount) => round($amount, $amount >= 1000 ? -2 : -1);
        $zeds = fn ($amount) => Money::short($amount);

        return [
            'values' => fn ($in) => ['amount' => Money::short($monthly, 'Ƶ', $in), 'rate' => Money::percent($rate, $in), 'bank' => Money::short($round($bank(10)), 'Ƶ', $in)],
            'options' => array_map(fn ($part) => $zeds($round($bank(10) * $part)), [.3, .6, 1]),
            'right' => 2,
            'legend' => ['own', 'bank'],
            'rows' => array_map(fn ($years) => [
                self::say($years === 1 ? 'one_year' : 'n_years', fn () => ['n' => $years]),
                [[$monthly * 12 * $years, 'plain'], [$bank($years), 'own']],
                '+' . $zeds($round($bank($years))), $years === 10 ? null : true,
            ], [1, 5, 10]),
        ];
    }

    private static function small(): array
    {
        $rows = ['day' => 1, 'week' => 7, 'month' => 30, 'year' => 365];
        $year = self::DAILY * 365;

        return [
            'values' => fn ($in) => ['daily' => Money::short(self::DAILY, 'Ƶ', $in), 'year' => Money::short($year, 'Ƶ', $in)],
            'options' => array_map(fn ($amount) => Money::short($amount), [365, $year, 3000]),
            'right' => 1,
            'rows' => array_map(fn ($name, $days) => [self::say("ask.small.$name"), [[self::DAILY * $days, $name === 'year' ? 'own' : 'plain']], Money::short(self::DAILY * $days), $name === 'year' ? null : true], array_keys($rows), $rows),
        ];
    }

    private static function first(): array
    {
        return [
            'values' => fn ($in) => ['start' => Money::percent(self::SMART['start'] / 100, $in), 'end' => Money::percent(self::SMART['m40'] / 100, $in)],
            'options' => array_map(fn ($percent) => self::say('the_percent', fn ($in) => ['percent' => Money::percent($percent / 100, $in)]), [4, 7, self::SMART['m40']]),
            'right' => 2,
            'rows' => array_map(fn ($when, $percent) => [self::say("ask.first.$when"), [[$percent, $when === 'm40' ? 'own' : 'plain']], Money::percent($percent / 100), $when === 'start' ?: null], array_keys(self::SMART), self::SMART),
        ];
    }

    private static function where(User $user): array
    {
        $places = ['emergency' => SavingsLedger::rate('emergency'), 'money_market' => SavingsLedger::rate('money_market', $user)];
        $places = ZedDirecto::open($user) ? ['zd' => SavingsLedger::rate('zd_savings')] + $places : $places + ['drawer' => 0.0];
        $name = fn ($place, $in = null) => in_array($place, ['zd', 'drawer']) ? __("savings_check.ask.where.$place", [], $in) : __("bank_ui.$place", [], $in);
        $best = array_search(max($places), $places, true);

        return [
            'values' => fn ($in) => ['amount' => Money::short(self::WHERE, 'Ƶ', $in), 'place' => $name($best, $in), 'gain' => Money::short(self::WHERE * $places[$best], 'Ƶ', $in)],
            'options' => array_map(fn ($place) => self::piece($name($place)), array_keys($places)),
            'right' => array_search($best, array_keys($places), true),
            'rows' => array_map(fn ($place, $rate) => [self::piece($name($place)), [[max(1, self::WHERE * $rate), $place === $best ? 'own' : 'plain']], '+' . Money::short(self::WHERE * $rate), null], array_keys($places), $places),
        ];
    }

    private static function prices(User $user): array
    {
        ['amount' => $amount, 'years' => $years, 'rise' => $rise] = self::DRAWER;
        $worth = fn ($rate) => round($amount * ((1 + $rate) / (1 + $rise)) ** $years);
        $rate = SavingsLedger::rate('money_market', $user);
        $today = fn ($value) => self::say('ask.prices.today', fn ($in) => ['amount' => Money::short($value, 'Ƶ', $in)]);

        return [
            'values' => fn ($in) => ['amount' => Money::short($amount, 'Ƶ', $in), 'rise' => Money::percent($rise, $in), 'years' => $years, 'rate' => Money::percent($rate, $in), 'bank' => Money::short($worth($rate), 'Ƶ', $in)],
            'options' => [self::say('ask.prices.same'), $today($worth(0)), $today(round($amount * (1 + $rise) ** $years, -1))],
            'right' => 1,
            'rows' => [
                [self::say('ask.prices.now'), [[$amount, 'plain']], Money::short($amount), true],
                [self::say('ask.prices.drawer', fn () => ['years' => $years]), [[$worth(0), 'under']], Money::short($worth(0)), null],
                [self::say('ask.prices.in_bank', fn () => ['years' => $years]), [[$worth($rate), 'own']], Money::short($worth($rate)), false],
            ],
        ];
    }

    private static function early(): array
    {
        ['amount' => $amount, 'rate' => $rate] = self::EARLY;
        $row = function ($who) use ($amount, $rate) {
            [$from, $until] = self::EARLY[$who];
            $put = $amount * 12 * ($until - $from);
            $has = self::grown($amount, $rate, $until - $from) * (1 + $rate / 12) ** (12 * (self::EARLY['leo'][1] - $until));

            return [
                [self::say("ask.early.{$who}_put"), [[$put, 'plain']], Money::short($put), true],
                [self::say("ask.early.{$who}_has"), [[$has, 'own']], Money::short(round($has, -3)), null],
            ];
        };

        return [
            'values' => fn ($in) => ['amount' => Money::short($amount, 'Ƶ', $in), 'rate' => Money::percent($rate, $in)],
            'options' => ['Nia', 'Leo', self::say('ask.early.both')],
            'right' => 0,
            'rows' => [...$row('nia'), ...$row('leo')],
        ];
    }

    private static function one(): array
    {
        return [
            'values' => fn ($in) => ['start' => Money::percent(self::VILLAGE / 100, $in)],
            'options' => array_map(fn ($goals) => self::say("ask.one.$goals"), ['none', 'single', 'three']),
            'right' => 1,
            'rows' => [
                [self::say('ask.one.without'), [[self::VILLAGE, 'plain']], Money::percent(self::VILLAGE / 100), true],
                [self::say('ask.one.with'), [[self::VILLAGE * 3, 'own']], self::say('ask.one.triple'), null],
            ],
        ];
    }

    /** What putting $monthly aside every month makes in some years, with interest every month. */
    private static function grown(float $monthly, float $rate, int $years): float
    {
        return $monthly * ((1 + $rate / 12) ** (12 * $years) - 1) / ($rate / 12);
    }

    /** A text as a piece of the page; $values gets the language, as each one writes numbers and names its own way. */
    private static function say(string $key, ?callable $values = null): string
    {
        return self::piece(Hybrid::text("savings_check.$key", $values ?? fn () => []));
    }

    private static function piece(string $text): string
    {
        return Hybrid::fragment(e($text));
    }
}
