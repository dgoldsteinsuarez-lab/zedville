<?php
namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

class ConsumerSurvey extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    protected $fillable = [
        'user_id',
        'sid',
        'diet',
        'groceries',
        'basket_cost',
        'lunch',
        'transport',
        'activities',
        'restaurants',
        'total_cost',
        'survey_month',
    ];

    protected $casts = [
        'groceries' => 'array',
    ];

    /**
     * The empty record "Skip for now" leaves in Citizen Activation step 5
     * (no diet, nothing spent). It only lets activation continue - the
     * student hasn't answered the survey yet (Daniel, 2026-10-23).
     */
    public function isSkipped(): bool
    {
        return $this->diet === null && (float) $this->total_cost == 0.0;
    }

    /*
     * "Your first month in Zedville" (Daniel, 2026-10-23): every answer is a
     * Need or a Want, and the mix gives the student a consumer type at the
     * end - the bridge to the Needs, Wants & Savings Match.
     */

    /** Every way to school is a need, up to what the bus costs: the rest of a taxi's price is comfort, a want. */
    public const TAXI = 240;

    public const BUS = 80;

    /** A month's transport as [need, want]. */
    public static function transportParts(float $transport): array
    {
        $want = $transport == self::TAXI ? self::TAXI - self::BUS : 0;

        return [round($transport - $want, 2), (float) $want];
    }

    /**
     * The survey's lines as the bank charges them (BankController::chargeMonthlyShopping, ConsumerSurveyController):
     * [description, what finds it in the ledger, amount, category]. A taxi is two lines, its need and its want
     * (Daniel, 2026-12-25: "Is the consumer profile accurate?"), so the student's budget says the same as this profile.
     *
     * @param array{groceries?: float, lunch?: float, transport?: float, activities?: float, restaurants?: float} $amounts as the student pays them
     */
    public function bankLines(array $amounts): array
    {
        $amounts += ['groceries' => 0, 'lunch' => 0, 'transport' => 0, 'activities' => 0, 'restaurants' => 0];
        [, $comfort] = self::transportParts((float) $this->transport);
        // the Intermediate's prices rise the taxi's two parts alike (App\Services\PriceRise)
        $comfort = $comfort > 0 ? round($amounts['transport'] * $comfort / (float) $this->transport, 2) : 0;

        return [
            ['Grocery – ' . ucfirst((string) $this->diet), 'Grocery – %', $amounts['groceries'], 'Needs'],
            ['School Lunch', 'School Lunch', $amounts['lunch'], 'Needs'],
            ['Transportation', 'Transportation', round($amounts['transport'] - $comfort, 2), 'Needs'],
            [self::COMFORT, self::COMFORT, $comfort, 'Wants'],
            ['Activities & Hobbies', 'Activities & Hobbies', $amounts['activities'], 'Wants'],
            ['Eating Out', 'Eating Out', $amounts['restaurants'], 'Wants'],
        ];
    }

    /** The ledger's line for what a taxi costs more than the bus. */
    public const COMFORT = 'Taxi instead of the bus';

    /** Amounts per Need/Want and the total, from a survey or from submitted answers. */
    public static function needsWants(float $basket, float $lunch, float $transport, float $activities, float $restaurants): array
    {
        $wants = $activities + $restaurants + self::transportParts($transport)[1];
        $total = $basket + $lunch + $transport + $activities + $restaurants;

        return ['needs' => round($total - $wants, 2), 'wants' => round($wants, 2), 'total' => round($total, 2)];
    }

    /**
     * The student's consumer type: cruiser (always takes a taxi), foodie or
     * explorer (wants are 35%+ of the month - eating out vs. paid
     * activities), smart saver (wants under 15%), else balanced.
     */
    public static function profileType(float $basket, float $lunch, float $transport, float $activities, float $restaurants): string
    {
        $split = self::needsWants($basket, $lunch, $transport, $activities, $restaurants);
        $share = $split['total'] > 0 ? $split['wants'] / $split['total'] : 0;

        if ($transport == self::TAXI) {
            return 'cruiser';
        }
        if ($share >= 0.35) {
            return $restaurants >= $activities ? 'foodie' : 'explorer';
        }

        return $share < 0.15 ? 'saver' : 'balanced';
    }

    /** The type and Need/Want split of this survey, with its texts in the student's language. */
    public function profile(): array
    {
        $values = [(float) $this->basket_cost, (float) $this->lunch, (float) $this->transport, (float) $this->activities, (float) $this->restaurants];
        $type = self::profileType(...$values);

        return ['type' => $type] + self::needsWants(...$values) + (array) __('surveys.types.' . $type) + ['month' => $this->month()];
    }

    /**
     * The student's whole month against their salary: the bills of the 7th, the survey's lines - each with its need
     * and its want part - and what is left (Daniel, 2026-12-25: "SO much in Wants?": the bar only counted the survey,
     * without the bills, and the whole taxi as a want).
     *
     * @return array{rows: array, needs: float, wants: float, total: float, left: float, salary: float, pct: array{needs: int, wants: int, left: int}}
     */
    public function month(): array
    {
        $user = User::find($this->user_id);
        $risen = \App\Services\PriceRise::on($user) ? 'after' : 'before';
        $lines = \App\Services\PriceRise::basket($this)['lines'];
        $amount = fn (string $field) => (float) ($lines[$field][$risen] ?? 0);
        $names = __('surveys.wizard');
        $items = collect(is_array($this->groceries) ? $this->groceries : (json_decode((string) $this->groceries, true) ?: []))
            ->pluck('name')->filter()->map(fn ($name) => \App\Support\ContentTranslations::get('products', $name))->implode(', ');
        $taxi = (float) $this->transport == self::TAXI;
        $comfort = $taxi ? round($amount('transport') * (self::TAXI - self::BUS) / self::TAXI, 2) : 0.0;
        $bus = round($amount('transport') - $comfort, 2);

        $rows = [
            ['label' => __('surveys.month.bills'), 'detail' => __('surveys.month.bills_are'), 'need' => round(array_sum(array_column(\App\Services\PriceRise::bills(), $risen)), 2), 'want' => null],
            ['label' => $names['groceries'], 'detail' => $items, 'need' => $amount('groceries'), 'want' => null],
            ['label' => $names['school_lunch'], 'detail' => '', 'need' => $amount('lunch'), 'want' => null],
            ['label' => $names['transport'], 'detail' => $taxi ? __('surveys.month.taxi', ['bus' => zeds($bus), 'extra' => zeds($comfort)]) : '', 'need' => $bus, 'want' => $comfort ?: null],
            ['label' => $names['activities'], 'detail' => '', 'need' => null, 'want' => $amount('activities')],
            ['label' => $names['eating_out'], 'detail' => '', 'need' => null, 'want' => $amount('restaurants')],
        ];
        $needs = round(array_sum(array_column($rows, 'need')), 2);
        $wants = round(array_sum(array_column($rows, 'want')), 2);
        $salary = self::salaryFor((int) $this->user_id);
        $whole = max($salary, $needs + $wants, 1);
        $pct = ['needs' => (int) round($needs / $whole * 100), 'wants' => (int) round($wants / $whole * 100)];

        return ['rows' => $rows, 'needs' => $needs, 'wants' => $wants, 'total' => round($needs + $wants, 2),
            'left' => max(0, round($salary - $needs - $wants, 2)), 'salary' => $salary, 'pct' => $pct + ['left' => max(0, 100 - $pct['needs'] - $pct['wants'])]];
    }

    /**
     * The salary the survey compares against: the student's latest one, else the city's
     * (CitySalary). Only a salary line counts: any other income (an opening gift of Ƶ 300) made the
     * month look like 100% of the salary (Daniel's test, 2026-12-22).
     */
    public static function salaryFor(int $userId): float
    {
        return (float) (\App\Models\Transaction1::where('user_id', $userId)->where('category', 'Income')->where('type', 'credit')
            ->where('description', 'like', '%Salary%')->latest('id')->value('amount') ?: CitySalary::of());
    }

    /** First day of the month this survey is for (`survey_month` is "Oct-2026"). */
    public function monthStart(): ?\Carbon\Carbon
    {
        try {
            return \Carbon\Carbon::createFromFormat('!M-Y', (string) $this->survey_month)->startOfMonth();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /*
     * Daniel, 2026-10-23: a student may do the survey once per calendar
     * month - it's the only way to change their diet - and a survey done
     * during a month applies from the next month. The very first one (in
     * Citizen Activation, or the first after skipping it there) applies
     * straight away.
     */

    /** The survey in effect this month: the latest one for this month or earlier. */
    public static function inEffect(int $userId): ?self
    {
        return static::pickInEffect(static::where('user_id', $userId)->orderByDesc('id')->get());
    }

    /** The same among one student's surveys already looked up (App\Services\CityBasket: a whole class). */
    public static function pickInEffect(\Illuminate\Support\Collection $surveys): ?self
    {
        $thisMonth = now()->startOfMonth();

        return $surveys
            ->filter(fn ($s) => !$s->monthStart() || $s->monthStart()->lte($thisMonth))
            ->sortByDesc(fn ($s) => [optional($s->monthStart())->timestamp ?? 0, $s->id])
            ->first();
    }

    /** Has the student already answered the survey this calendar month? */
    public static function doneThisMonth(int $userId): bool
    {
        return static::where('user_id', $userId)
            ->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)
            ->get()->contains(fn ($s) => !$s->isSkipped());
    }

    /**
     * The month a new survey goes into: this month while the student has
     * no answered survey yet (only nothing or a skipped one), else next
     * month.
     */
    public static function targetMonthFor(int $userId): \Carbon\Carbon
    {
        $answered = static::where('user_id', $userId)->get()->contains(fn ($s) => !$s->isSkipped());

        return $answered ? now()->startOfMonth()->addMonth() : now()->startOfMonth();
    }
}
