<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\BankAccount;
use App\Models\CitySalary;
use App\Models\InvestmentMove;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Support\LevelFeatures;
use App\Support\Market;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * A student's investments in Zedville's market (App\Support\Market), from the Intermediate on and while their school wants
 * them (Daniel, 2026-12-29). What was agreed:
 *  - first the emergency fund, then only a part of what is left: with a month of expenses saved, at most half of the rest;
 *  - what is rewarded is having the money spread, never having won: a reward for winning would teach to gamble.
 *
 * As in real life, the student writes how many zeds go to each of the seven places (Daniel, 2026-12-29: nobody shares out
 * their money in ten equal parts). The eggs and the baskets are only the picture: the more money, the more eggs. Whoever
 * can't invest yet has a hundred pretend zeds in the same market, so everybody follows the news with something of their own.
 *
 * The money comes out of the savings, or of the current account as it would for the Money Market (BankTransferService::
 * moneyMarketLock), and goes back to the current account, where the companies pay their dividends too.
 */
class Investments
{
    /** Each purchase and each sale costs this, whatever its size: many small ones are dear. */
    public const FEE = 1;

    /** The most eggs a basket can show. */
    public const EGGS = 10;

    /** The least that can be invested at once, and in each place; what may be invested is said in round tens. */
    public const LEAST = 50;
    public const EACH = 10;
    public const STEP = 10;

    /** Of the savings above a month of expenses, the share that may be invested. */
    public const SHARE = .5;

    /** Spread: money in this many places at least, and in none more than this % of it. */
    public const PLACES = 5;
    public const MOST = 40;

    /** The City Hall's prize for it on the day of the dividends - every quarter or every month -, from this much on. */
    public const PRIZE = ['quarter' => 25, 'month' => 10, 'half' => 10];
    public const PRIZE_FROM = 100;

    /** The pretend zeds one begins with. */
    public const PRACTICE = 100;

    /** The current account's lines (lang/<locale>/transactions.php 'lines'), and the savings accounts'. */
    public const BOUGHT = 'Investments: purchase';
    public const SOLD = 'Investments: sale';
    public const DIVIDENDS = 'Investments: dividends';
    public const SPREAD_PRIZE = 'Investments: prize for spreading them';

    /** The savings accounts it can be paid from; the Money Market charges for taking money out. */
    private const FROM = [BankTransferService::EMERGENCY, ZedDirecto::SAVINGS];

    // ── Who has it ──────────────────────────────────────────────────

    /** Whether the student can invest: their level has it and their school wants it. */
    public static function offered(?User $user): bool
    {
        return LevelFeatures::on('investments', $user) && self::wanted($user->sid);
    }

    /** Whether the bank shows it: also to whoever still has something there. */
    public static function tab(?User $user): bool
    {
        return self::offered($user) || ($user && self::has($user));
    }

    public static function wanted($school): bool
    {
        return (bool) (SchoolDomain::whereKey($school)->value('investments') ?? true);
    }

    public static function has(User $user, bool $practice = false): bool
    {
        return array_sum(array_column(self::held(self::moves($user->id, $practice)), 'units')) > 0;
    }

    // ── What they have ──────────────────────────────────────────────

    private static function moves(int $userId, bool $practice): Collection
    {
        return InvestmentMove::where('user_id', $userId)->where('practice', $practice)->orderBy('id')->get();
    }

    /** What is left of these moves: place => [units, cost]. */
    private static function held(Collection $moves): array
    {
        $held = [];
        foreach ($moves as $move) {
            $one = &$held[$move->place];
            $one ??= ['units' => 0.0, 'cost' => 0.0];
            switch ($move->kind) {
                case 'buy':
                    $one = ['units' => $one['units'] + $move->units, 'cost' => $one['cost'] + $move->cost];
                    break;
                case 'sell':
                    $one = ['units' => $one['units'] - $move->units, 'cost' => $one['cost'] - $move->cost];
                    break;
                case 'convert':
                    $one['units'] = $move->units;
            }
            unset($one);
        }

        return array_filter($held, fn ($one) => $one['units'] > .000001);
    }

    /**
     * What a student has on a day, place by place and all together.
     *
     * @return array{places: array, value: float, cost: float, gain: float, dividends: float, prizes: float, shares: array<string, int>, eggs: array<string, int>, count: int, spread: bool, heavy: ?string, since: ?Carbon}
     */
    public static function portfolio(User $user, bool $practice = false, ?Carbon $day = null): array
    {
        self::changePace($user);
        $day ??= Carbon::now();
        $pace = Market::pace($user);
        $moves = self::moves($user->id, $practice);
        $places = [];
        foreach (self::held($moves) as $place => $one) {
            $price = Market::price($place, $pace, $day);
            $places[$place] = ['units' => $one['units'], 'cost' => round($one['cost'], 2), 'price' => $price, 'value' => round($one['units'] * $price, 2)];
        }
        // in the market's own order, not in the one they were bought
        $places = array_replace(array_intersect_key(array_flip(array_keys(Market::PLACES)), $places), $places);
        $values = array_map(fn ($one) => $one['value'], $places);
        $shares = self::parts($values, 100);
        $value = round(array_sum(array_column($places, 'value')), 2);
        $cost = round(array_sum(array_column($places, 'cost')), 2);

        return [
            'places' => $places,
            'value' => $value,
            'cost' => $cost,
            'gain' => round($value - $cost, 2),
            'dividends' => round($moves->where('kind', 'dividend')->sum('amount'), 2),
            'prizes' => round($moves->where('kind', 'prize')->sum('amount'), 2),
            'shares' => $shares,
            'eggs' => self::eggs($values),
            'count' => count($places),
            'spread' => self::spread($values),
            'heavy' => max($shares ?: [0]) > self::MOST ? array_search(max($shares), $shares, true) : null,
            'since' => optional($moves->firstWhere('kind', 'buy'))->moved_at,
        ];
    }

    /** What the investments made with real zeds are worth today: part of what a student has saved. */
    public static function worth(int $userId): float
    {
        $user = User::find($userId);

        return $user && InvestmentMove::where('user_id', $userId)->where('practice', false)->exists() ? self::portfolio($user)['value'] : 0.0;
    }

    /** Values as whole parts of a number - 100 for their % -; what is left over goes to whoever is nearest to one more. */
    public static function parts(array $values, int $of): array
    {
        $whole = array_sum($values);
        if ($whole <= 0) {
            return array_map(fn () => 0, $values);
        }
        $exact = array_map(fn ($value) => $of * $value / $whole, $values);
        $parts = array_map(fn ($share) => (int) floor($share + 1e-9), $exact);
        $rest = [];
        foreach ($exact as $place => $share) {
            $rest[$place] = $share - $parts[$place];
        }
        arsort($rest);
        foreach (array_slice(array_keys($rest), 0, $of - array_sum($parts)) as $place) {
            $parts[$place]++;
        }

        return $parts;
    }

    /** The eggs each basket shows: more for whoever has more of the money, and one at least. */
    public static function eggs(array $values): array
    {
        $whole = array_sum($values);

        return array_map(fn ($value) => $value > 0 ? max(1, (int) round(self::EGGS * $value / $whole)) : 0, $values);
    }

    /** Whether this money is spread, by the same whole % the page shows. */
    public static function spread(array $values): bool
    {
        return count(array_filter($values, fn ($value) => $value > 0)) >= self::PLACES && max(self::parts($values, 100)) <= self::MOST;
    }

    /** What a piece of news does to money shared out like this, in %. */
    public static function effect(array $values, string $story): float
    {
        $moves = Market::moves($story);
        $whole = array_sum($values) ?: 1;

        return round(array_sum(array_map(fn ($place) => ($values[$place] ?? 0) / $whole * $moves[$place], array_keys($moves))), 1);
    }

    /** What the student has in each place today: real zeds, else the practice ones, else nothing. */
    public static function own(User $user): array
    {
        $values = fn ($practice) => array_map(fn ($one) => $one['value'], self::portfolio($user, $practice)['places']);

        return $values(false) ?: $values(true);
    }

    // ── How much they may invest ────────────────────────────────────

    /**
     * First a month of expenses saved; then, at most half of what is above it, counting what is already invested.
     *
     * @return array{month: float, savings: float, missing: float, ready: bool, limit: float, room: int, accounts: array<string, array{balance: float, lock: ?string, most: int}>}
     */
    public static function room(User $user, ?BankAccount $account = null): array
    {
        $account ??= BankAccount::where('student_id', $user->id)->first();
        $month = FinancialFreedom::usual($user->id) ?? round(CitySalary::of() * (1 - config('zedville.emargency_fund_persentage', 20) / 100), 2);
        $savings = $account ? SavingsLedger::total($account) : 0.0;
        $cost = round(array_sum(array_column(self::held(self::moves($user->id, false)), 'cost')), 2);
        $limit = max(0.0, round(self::SHARE * ($savings + $cost - $month), 2));
        $room = self::step($limit - $cost);

        $accounts = [];
        if ($account) {
            foreach (self::FROM as $key) {
                if (SavingsLedger::isOpen($account, $key)) {
                    $accounts[$key] = ['balance' => SavingsLedger::balance($account, $key), 'lock' => null];
                }
            }
            // mm_locked_day, _tasks or _activities, said in its own words: invest_locked_...
            $lock = app(BankTransferService::class)->moneyMarketLock($user);
            $accounts[BankTransferService::CURRENT] = ['balance' => max(0.0, round(LedgerService::currentBalance($user->id), 2)),
                'lock' => $lock ? 'invest_' . substr($lock, 3) : null];
            foreach ($accounts as $key => $one) {
                $accounts[$key]['most'] = $one['lock'] ? 0 : min($room, self::step($one['balance'] - self::FEE));
            }
        }

        return [
            'month' => $month,
            'savings' => $savings,
            'missing' => max(0.0, round($month - $savings, 2)),
            'ready' => $savings >= $month,
            'limit' => $limit,
            'room' => $room >= self::LEAST ? $room : 0,
            'accounts' => $accounts,
        ];
    }

    private static function step(float $amount): int
    {
        return max(0, self::STEP * (int) floor(($amount + 1e-9) / self::STEP));
    }

    // ── Buying and selling ──────────────────────────────────────────

    /** How many whole zeds go to each place, without the empty ones; null if they aren't that. */
    public static function tidy(array $zeds): ?array
    {
        $tidy = [];
        foreach (array_keys(Market::PLACES) as $place) {
            $n = $zeds[$place] ?? 0;
            if (!is_numeric($n) || (int) $n != $n || $n < 0) {
                return null;
            }
            $tidy[$place] = (int) $n;
        }

        return array_filter($tidy) ?: null;
    }

    /** Invests these zeds, so many in each place. Null when done, else why not (a flash.* key). */
    public function buy(User $user, array $zeds, string $from): ?string
    {
        if (!self::offered($user)) {
            return 'invest_not_yours';
        }
        $zeds = self::tidy($zeds);
        if (!$zeds || min($zeds) < self::EACH) {
            return 'invest_each';
        }
        $amount = array_sum($zeds);
        if ($amount < self::LEAST) {
            return 'invest_amount';
        }
        self::changePace($user);

        return DB::transaction(function () use ($user, $zeds, $amount, $from) {
            $account = BankAccount::where('student_id', $user->id)->lockForUpdate()->first();
            if (!$account) {
                return 'account_not_found';
            }
            $room = self::room($user, $account);
            if (!$room['ready']) {
                return 'invest_fund';
            }
            if ($amount > $room['room']) {
                return 'invest_too_much';
            }
            $source = $room['accounts'][$from] ?? null;
            if (!$source || $source['lock']) {
                return $source['lock'] ?? 'invest_account';
            }
            $paid = $amount + self::FEE;
            if ($from === BankTransferService::CURRENT) {
                if (LedgerService::lockedBalance($user->id) < $paid) {
                    return 'insufficient_balance';
                }
                LedgerService::post($user->id, 'debit', 'Own Transfer', $paid, self::BOUGHT, ['sid' => $account->sid, 'bank_account_id' => $account->id]);
            } else {
                if (SavingsLedger::balance($account, $from) < $paid) {
                    return 'insufficient_balance';
                }
                SavingsLedger::post($account, $from, 'debit', 'Own Transfer', $paid, self::BOUGHT);
            }
            $this->fill($user, $zeds, $amount, false, $from);

            return null;
        });
    }

    /** The whole zeds of practice money there are to share out: the first hundred, or what they are worth today. */
    public static function pretend(array $portfolio): int
    {
        return (int) round($portfolio['value'] ?: self::PRACTICE);
    }

    /** The practice money, all of it: shared out for the first time, or changed at today's prices. */
    public function practise(User $user, array $zeds): ?string
    {
        if (!$zeds = self::tidy($zeds)) {
            return 'invest_whole';
        }
        self::changePace($user);

        return DB::transaction(function () use ($user, $zeds) {
            User::whereKey($user->id)->lockForUpdate()->first();   // one at a time: a double click
            $now = self::portfolio($user, true);
            if (array_sum($zeds) !== self::pretend($now)) {
                return 'invest_whole';
            }
            foreach ($now['places'] as $place => $one) {
                $this->write($user, 'sell', $place, ['units' => $one['units'], 'price' => $one['price'], 'amount' => $one['value'], 'cost' => $one['cost'], 'practice' => true]);
            }
            // what it had gained or lost stays: only its place changes
            $this->fill($user, $zeds, $now['value'] ?: self::PRACTICE, true, null, $now['cost'] ?: self::PRACTICE);

            return null;
        });
    }

    /** Sells what there is in a basket, or half of it. */
    public function sell(User $user, string $place, bool $half = false): ?string
    {
        self::changePace($user);

        return DB::transaction(function () use ($user, $place, $half) {
            $account = BankAccount::where('student_id', $user->id)->lockForUpdate()->first();
            $one = self::portfolio($user)['places'][$place] ?? null;
            if (!$account || !$one) {
                return 'invest_nothing';
            }
            $part = $half ? .5 : 1;
            $amount = round($one['value'] * $part, 2);
            if ($amount <= self::FEE) {
                return 'invest_small';
            }
            $this->write($user, 'sell', $place, ['units' => $half ? round($one['units'] / 2, 6) : $one['units'], 'price' => $one['price'],
                'amount' => $amount, 'cost' => round($one['cost'] * $part, 2), 'fee' => self::FEE, 'account' => BankTransferService::CURRENT]);
            LedgerService::post($user->id, 'credit', 'Own Transfer', round($amount - self::FEE, 2), self::SOLD, ['sid' => $account->sid, 'bank_account_id' => $account->id]);

            return null;
        });
    }

    /** Puts an amount into the places, in the proportion of these zeds. */
    private function fill(User $user, array $zeds, float $amount, bool $practice, ?string $from, ?float $cost = null): void
    {
        $pace = Market::pace($user);
        $fee = $practice ? 0 : self::FEE;
        $whole = array_sum($zeds);
        foreach ($zeds as $place => $n) {
            $part = round($amount * $n / $whole, 2);
            $price = Market::price($place, $pace);
            $this->write($user, 'buy', $place, ['units' => round($part / $price, 6), 'price' => $price, 'amount' => $part,
                'cost' => round(($cost ?? $amount) * $n / $whole, 2), 'fee' => $fee, 'account' => $from, 'practice' => $practice]);
            $fee = 0;   // once for the whole purchase
        }
    }

    private function write(User $user, string $kind, ?string $place, array $values): InvestmentMove
    {
        $pace = Market::pace($user);

        return InvestmentMove::create($values + ['user_id' => $user->id, 'kind' => $kind, 'place' => $place, 'practice' => false,
            'pace' => $pace, 'period' => Market::period($pace), 'moved_at' => now()]);
    }

    // ── What the market does by itself ──────────────────────────────

    /**
     * A student who changes to a level whose market goes faster (Market::PACES) keeps what they have at what it is worth: the
     * same zeds, in shares of the new prices.
     */
    private static function changePace(User $user): void
    {
        $pace = Market::pace($user);
        $last = InvestmentMove::where('user_id', $user->id)->whereIn('kind', ['buy', 'sell', 'convert'])->orderByDesc('id')->value('pace');
        if (!$last || $last === $pace) {
            return;
        }
        DB::transaction(function () use ($user, $pace) {
            User::whereKey($user->id)->lockForUpdate()->first();
            foreach ([false, true] as $practice) {
                $moves = self::moves($user->id, $practice);
                $before = optional($moves->whereIn('kind', ['buy', 'sell', 'convert'])->last())->pace;
                if (!$before || $before === $pace) {
                    continue;
                }
                foreach (self::held($moves) as $place => $one) {
                    $value = $one['units'] * Market::price($place, $before);
                    $price = Market::price($place, $pace);
                    InvestmentMove::create(['user_id' => $user->id, 'practice' => $practice, 'kind' => 'convert', 'place' => $place,
                        'units' => round($value / $price, 6), 'price' => $price, 'amount' => round($value, 2), 'pace' => $pace,
                        'period' => Market::period($pace), 'moved_at' => now()]);
                }
            }
        });
    }

    /**
     * The dividends of this piece of news, once its day has come, to whoever had the shares that morning; and the City Hall's
     * prize to whoever had their money spread. Both once: every night (App\Console\Kernel) and when the page opens.
     *
     * @return array{dividends: float, prize: float} what has just been paid with real zeds
     */
    public static function payDue(User $user, ?Carbon $now = null): array
    {
        $now ??= Carbon::now();
        $paid = ['dividends' => 0.0, 'prize' => 0.0];
        $pace = Market::pace($user);
        $period = Market::period($pace, $now);
        $day = Market::payday($pace, $period);
        if ($now->lt($day) || !InvestmentMove::where('user_id', $user->id)->where('moved_at', '<', $day)->exists()) {
            return $paid;
        }
        self::changePace($user);

        foreach ([false, true] as $practice) {
            DB::transaction(function () use ($user, $practice, $pace, $period, $day, &$paid) {
                User::whereKey($user->id)->lockForUpdate()->first();
                $moves = self::moves($user->id, $practice);
                // a level changed since then has only given their shares other prices
                $had = self::held($moves->filter(fn ($move) => $move->moved_at->lt($day) || $move->kind === 'convert'));
                $given = $moves->where('period', $period)->where('pace', $pace);
                $sum = 0.0;
                foreach ($had as $place => $one) {
                    $amount = round($one['units'] * Market::dividend($place, $pace, $period), 2);
                    if ($amount > 0 && !$given->where('kind', 'dividend')->where('place', $place)->count()) {
                        InvestmentMove::create(['user_id' => $user->id, 'practice' => $practice, 'kind' => 'dividend', 'place' => $place, 'units' => $one['units'],
                            'price' => Market::dividend($place, $pace, $period), 'amount' => $amount, 'pace' => $pace, 'period' => $period, 'moved_at' => now()]);
                        $sum += $amount;
                    }
                }
                if ($practice) {
                    return;
                }
                $bank = ['sid' => $user->sid, 'bank_account_id' => BankAccount::where('student_id', $user->id)->value('id')];
                if ($sum > 0) {
                    LedgerService::post($user->id, 'credit', 'Dividends', round($sum, 2), self::DIVIDENDS, $bank);
                    $paid['dividends'] = round($sum, 2);
                }
                $values = [];
                foreach ($had as $place => $one) {
                    $values[$place] = $one['units'] * Market::price($place, $pace, $day);
                }
                if ($values && array_sum($values) >= self::PRIZE_FROM && self::spread($values) && !$given->where('kind', 'prize')->count()) {
                    InvestmentMove::create(['user_id' => $user->id, 'kind' => 'prize', 'amount' => self::PRIZE[$pace], 'pace' => $pace, 'period' => $period, 'moved_at' => now()]);
                    LedgerService::post($user->id, 'credit', 'Bonus', self::PRIZE[$pace], self::SPREAD_PRIZE, $bank);
                    app(ParticipationService::class)->award($user->id, 'investments_spread', $pace . $period);
                    $paid['prize'] = self::PRIZE[$pace];
                }
            });
        }

        return $paid;
    }

    /** Every night: dividends and prizes, and the day a piece of news comes, a notice to whoever follows the market. */
    public static function daily(?Carbon $now = null): void
    {
        $now ??= Carbon::now();
        $ids = InvestmentMove::distinct()->pluck('user_id');
        User::whereIn('id', $ids)->where('role', 4)->each(function (User $user) use ($now) {
            try {
                self::payDue($user, $now);
                self::tell($user, $now);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Investments failed for user', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            }
        });
    }

    /** «News in the market», once for each piece, in its first week. */
    private static function tell(User $user, Carbon $now): void
    {
        $pace = Market::pace($user);
        $period = Market::period($pace, $now);
        $begins = Market::begins($pace, $period);
        if (!self::offered($user) || $begins->diffInDays($now) > 7 || !self::own($user)
            || AppNotification::where('user_id', $user->id)->where('type', 'market_news')->where('created_at', '>=', $begins)->exists()) {
            return;
        }
        app(NotificationService::class)->log($user->id, 'Bank Account', 'market_news', 'Market News', Market::story($pace, $period), 'trending-up', 'blue');
    }
}
