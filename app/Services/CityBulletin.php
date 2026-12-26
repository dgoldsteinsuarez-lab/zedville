<?php

namespace App\Services;

use App\Models\Petition;
use App\Models\Referendum;
use App\Models\Transaction1;
use App\Models\User;
use App\Models\WellbeingPost;
use App\Support\Town;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * City Hall's figures (Daniel, 2026-12-24: "haz los datos del ayuntamiento reales": they were 29 citizens, a budget of
 * 53,650 z, a referendum... for every class). The city is a small town of which the class is a part (App\Support\Town;
 * Daniel, 2026-12-25: "la ciudad tiene más habitantes, casi una aldea, tienes que recalcular los datos"); the mood, the
 * votes and the petitions are the students' own.
 *
 * What the class puts into needs, wants and savings stands beside the town's from ENOUGH students on: in a class of
 * two, the average would tell each of them the other's money.
 */
class CityBulletin
{
    /** From this many students with a bank account the class's shares are shown. */
    public const ENOUGH = 5;

    /** The bills go out on the 7th: before, the month says little and last month is shown. */
    private const MONTH_READY_ON = 8;

    /** The 50/30/20 rule (FinHero task 3), to compare the city with. */
    public const RULE = ['needs' => 50, 'wants' => 30, 'savings' => 20];

    /** An article or a video is new for this many days. */
    private const NEW_DAYS = 30;

    /** How many days the result of a referendum is told in the bulletin. */
    private const RESULT_DAYS = 31;

    /**
     * @return array{
     *     month: Carbon, inhabitants: int, with_job: int, income: float, spent: float,
     *     salary: float, cost: float, left: float,
     *     split: array<string, int>, class_split: ?array<string, int>, wealth: array{fifth: int, half: int}
     * }
     */
    public function for(User $user): array
    {
        $ids = $this->students($user);
        $accounts = Transaction1::whereIn('user_id', $ids)->distinct()->pluck('user_id');
        $month = now()->day < self::MONTH_READY_ON ? now()->startOfMonth()->subMonthNoOverflow() : now()->startOfMonth();
        $town = Town::month($month, $ids->count(), PriceRise::on($user, $month) ? PriceRise::INDEX / 100 : 0.0, $month->isSameMonth(now()) ? now()->day : null);

        $salary = (float) config('zedville.monthly_salary', 3952.40);
        $cost = CityBasket::for($user)['now'];

        return [
            'month' => $month,
            'inhabitants' => Town::inhabitants($ids->count()),
            'with_job' => Town::withJob($ids->count()),
            // a town's figures: to the thousand
            'income' => round($town['income'], -3),
            'spent' => round($town['spent'], -3),
            'salary' => $salary,
            'cost' => $cost,
            'left' => round($salary - $cost, 2),
            'split' => self::shares(array_intersect_key($town, self::RULE)),
            'class_split' => $accounts->count() >= self::ENOUGH ? $this->split($accounts, $month) : null,
            'wealth' => Town::wealth(),
        ];
    }

    /**
     * What waits for the student in the Civic Chamber: the open referendums
     * without their vote and the approved petitions without their signature
     * (the same lists as EFDController::civic_chamber()).
     *
     * @return array{referendums: Collection, petitions: Collection, count: int}
     */
    public function agenda(User $user): array
    {
        $referendums = Referendum::visibleToStudent($user)->openNow()
            ->whereDoesntHave('votes', fn ($votes) => $votes->where('student_id', $user->id))
            ->orderByDesc('id')->get()->map(fn (Referendum $referendum) => $referendum->isZedvilles() ? $referendum->title() : \Illuminate\Support\Str::limit($referendum->title(), 90));
        $petitions = Petition::inStudentScope($user)->where('status', 'approved')
            ->where('created_at', '>=', now()->subMonths(3))
            ->where('created_by', '!=', $user->id)
            ->whereDoesntHave('signatures', fn ($signatures) => $signatures->where('student_id', $user->id))
            ->orderByDesc('id')->pluck('title');

        return ['referendums' => $referendums, 'petitions' => $petitions, 'count' => $referendums->count() + $petitions->count()];
    }

    /** The last referendum that closed, for a month: its question and its result; null when nobody voted. */
    public function lastReferendum(User $user): ?array
    {
        $last = Referendum::visibleToStudent($user)->over()->has('votes')
            ->where('end_date', '>=', today()->subDays(self::RESULT_DAYS)->toDateString())->where('end_date', '<=', today()->toDateString())
            ->orderByDesc('end_date')->orderByDesc('id')->first();

        return $last ? ['title' => $last->title(), 'icon' => \App\Support\ReferendumCatalogue::icon($last->key)] + $last->tally() : null;
    }

    /** What an admin added to the Wellbeing Room in the last days, for students who read in this language. */
    public function newPosts(): int
    {
        return WellbeingPost::onShow()->where('created_at', '>=', now()->subDays(self::NEW_DAYS))->count();
    }

    /** The students of the class. */
    private function students(User $user): Collection
    {
        return User::where('role', 4)->where('sid', $user->sid)->where('grade', $user->grade)->pluck('id');
    }

    private function lines(Collection $ids, Carbon $month)
    {
        return Transaction1::whereIn('user_id', $ids)
            ->whereBetween('transaction_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);
    }

    /**
     * Of every 100 zeds the class used, how many went to needs, wants and
     * savings, in the bank's own groups. Whole numbers that add up to 100.
     */
    private function split(Collection $ids, Carbon $month): ?array
    {
        $sums = array_fill_keys(array_keys(self::RULE), 0.0);
        $byCategory = $this->lines($ids, $month)->where('type', 'debit')->groupBy('category')
            ->select('category', DB::raw('sum(amount) as total'))->pluck('total', 'category');
        foreach ($byCategory as $category => $total) {
            $group = BankStatementService::GROUPS[$category] ?? null;
            if (isset($sums[$group])) {
                $sums[$group] += (float) $total;
            }
        }

        return self::shares($sums);
    }

    /** Amounts as whole percentages that add up to 100 (the largest remainders round up); null without money. */
    public static function shares(array $sums): ?array
    {
        $all = array_sum($sums);
        if ($all <= 0) {
            return null;
        }
        $exact = array_map(fn ($sum) => $sum / $all * 100, $sums);
        $whole = array_map(fn ($share) => (int) floor($share), $exact);
        $rest = array_map(fn ($share) => $share - floor($share), $exact);
        arsort($rest);
        foreach (array_slice(array_keys($rest), 0, 100 - array_sum($whole)) as $key) {
            $whole[$key]++;
        }

        return $whole;
    }
}
