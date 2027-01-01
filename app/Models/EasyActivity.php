<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use App\Support\MoreTime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * A Zedville mission (2026-10-29 as "easy activity"; renamed on 2026-12-22,
 * Daniel: "We need to give another name"): a short task that counts for the
 * Engagement badge. A month's Required missions are one choice: the student
 * does one (App\Support\Missions). Its type says what the student does and how the app sees it's done
 * (App\Services\EasyActivityService). Three admin sections have them, and only the Owner makes new ones:
 *   - Engagement > Bank activities: Transfer money to a friend (bank_transfer),
 *     Send the gift (bank_gift) and the built-in Who charged me this?
 *     (bank_charges: three wrong charges on a statement - Daniel, 2026-11-16,
 *     "haz las de Junior");
 *   - Money Factory (currency_exchange: change Zeds into another currency for a
 *     reason; mf_*: the Money Factory's activities, e.g. where a banknote has
 *     been - 2026-11-02), each for the levels it is for (`levels`);
 *   - Hybrid Classes > Language Activities (word_match: match words in the
 *     language the class learns with their English meaning).
 * The title is English, like every activity name in the database; students
 * see it in their language through resources/content-translations/<locale>/activities.php.
 */
class EasyActivity extends Model
{
    use OfASchool;

    /** The missions are for every school, without `sid`: only the Owner makes one. An old one of a single school stays in it. */
    public const REACH = ['sid' => 'school'];

    protected static function within(Builder $query, array $schools): void
    {
        $query->whereNull('easy_activities.sid')->orWhereIn('easy_activities.sid', $schools);
    }

    /** What an admin can choose - each type needs code that sees it's done. */
    public const TYPES = [
        'bank_transfer' => [
            'admin' => 'Bank: transfer money to another student',
            'title' => 'Transfer money to a friend',
        ],
        // the same transfer, as a birthday gift: the steps are about the name check (Verification of Payee)
        'bank_gift' => [
            'admin' => 'Bank: send a gift to a classmate (the bank checks the name against the account number)',
            'title' => 'Send the gift',
        ],
        'bank_charges' => [
            'admin' => 'Bank: who charged me this? (three wrong charges on a statement)',
            'title' => 'Who charged me this?',
            'about' => 'A statement for the month with three charges that shouldn\'t be there: a purchase charged twice, a subscription the student never took out and a card payment in a city they weren\'t in. The student finds each one and says what to do first (block the card and tell the bank). Opens in the bank.',
        ],
        'word_match' => [
            'admin' => 'Language: match the words with their English meaning',
            'title' => 'Bank words',
        ],
        'currency_exchange' => [
            'admin' => 'Money Factory: exchange Zeds into another currency',
            'title' => 'Exchange money for a trip',
        ],
        // the built-in Money Factory activities: what the admin reads about each (`about`)
        'mf_journey' => [
            'admin' => 'Money Factory: where has this banknote been?',
            'title' => 'Where has this banknote been?',
            'about' => 'Each student gets their own banknote (its serial number) and puts it in the Money Factory\'s banknote tracker. They see its month - printed, the Central Bank, Universal Bank, a cash machine, then shops and people - and answer four simple questions: how many hands, where it stayed longest, how long at one stop, who gave it to them.',
        ],
        'mf_fake' => [
            'admin' => 'Money Factory: real or fake banknote?',
            'title' => 'Real or fake banknote?',
            'about' => 'Three sets of three Zed banknotes; in each set one is fake. With the buttons Feel, Look against the light and Tilt - the euro\'s real three checks, from the European Central Bank - the student finds it, then says what to do with a banknote they think is fake.',
        ],
        'mf_history' => [
            'admin' => 'Money Factory: the story of money',
            'title' => 'The story of money',
            'about' => 'Six cards to put in order, oldest first: swapping things and shells, the first coins, paper money, cards, euro banknotes, paying with a phone. Then three simple questions (where the first coins and paper money were made, what is hard about swapping). After checking, each card says when.',
        ],
        'mf_prices' => [
            'admin' => 'Money Factory: how much is it in other currencies?',
            'title' => 'How much is it in other currencies?',
            'about' => 'A Zedville price (an ice cream, a comic, a cinema ticket, a football) and the board\'s rates: about how much it is in one currency and in Japanese yen (the wrong answers are ten times too big or too small, so an estimate is enough), which number is biggest and why.',
        ],
        'mf_roundtrip' => [
            'admin' => 'Money Factory: back from the trip (buy and sell prices)',
            'title' => 'Back from the trip: buy and sell prices',
            'about' => 'An exchange office sells a currency 2% above the board\'s rate and buys it back 2% below. The student works out what the trip money costs and what the leftover brings back, and answers why the office earns money and how to change money cheaply.',
        ],
        'mf_bigmac' => [
            'admin' => 'Money Factory: the Big Mac index',
            'title' => 'The Big Mac index',
            'about' => 'The Economist\'s Big Mac prices (July 2026) changed into Zeds with the board\'s rates: the student works out one country\'s price, finds the most expensive, and says whether the Zed is undervalued against the dollar and overvalued against the yen.',
        ],
        'mf_headlines' => [
            'admin' => 'Money Factory: headlines that move the Zed',
            'title' => 'Headlines that move the zed',
            'about' => 'Six news headlines (interest rates, tourists, exports, a safe economy, political chaos, printing money, imports): does the Zed go up or down?',
        ],
        'mf_central_bank' => [
            'admin' => 'Money Factory: central bank for a day',
            'title' => 'Central bank for a day',
            'about' => 'The student runs the Central Bank of Zedland for four years, aiming at prices rising about 2% a year: prices rising too fast, on target, a crisis, and a government that wants money to pay its bills. Each year: inflation, unemployment and growth, and a decision.',
        ],
        'mf_print_or_cut' => [
            'admin' => 'Money Factory: print money or cut spending?',
            'title' => 'Print money or cut spending?',
            'about' => 'Zedland\'s government spends 120 million and collects 100 million: the deficit, borrowing with bonds, what printing the gap does, why it tempts politicians, and the EU rule that forbids the European Central Bank to finance governments (Article 123).',
        ],
    ];

    /** The admin sections and the types each one makes. */
    public const SECTIONS = [
        'transfer' => ['bank_transfer', 'bank_gift', 'bank_charges'],
        'language' => ['word_match'],
        'money_factory' => ['currency_exchange', 'mf_journey', 'mf_fake', 'mf_history', 'mf_prices', 'mf_roundtrip', 'mf_bigmac', 'mf_headlines', 'mf_central_bank', 'mf_print_or_cut'],
    ];

    /** Built-in activities: one each, made by a migration - admins assign them, they don't write them. */
    public const BUILT_IN = ['mf_journey', 'mf_fake', 'mf_history', 'mf_prices', 'mf_roundtrip', 'mf_bigmac', 'mf_headlines', 'mf_central_bank', 'mf_print_or_cut', 'bank_charges'];

    /** The transfers that count: to a friend, or a gift (App\Services\EasyActivityService::transferMade). */
    public const TRANSFERS = ['bank_transfer', 'bank_gift'];

    /** Languages a word match can teach (the class languages besides English). */
    public const LANGUAGES = ['es' => 'Spanish', 'fr' => 'French', 'de' => 'German'];

    /** A month's missions as one activity: what a fine or a pending one is called (App\Support\CalendarTitle). */
    public const MISSION = 'Zedville mission';

    /** Calendar titles start with this (see App\Support\CalendarTitle). */
    public const CALENDAR_PREFIX = 'easy-';

    /** What its key begins with where it is given to a class (mba_position.activity_key). */
    private const KEY_PREFIX = 'easy_';

    protected $fillable = ['type', 'title', 'min_amount', 'language', 'content', 'levels', 'sid', 'created_by'];

    // levels: the grade levels it is for, null for every level (App\Support\AdminLevel)
    protected $casts = ['min_amount' => 'float', 'content' => 'array', 'levels' => 'array'];

    public static function sectionOf(string $type): string
    {
        foreach (self::SECTIONS as $section => $types) {
            if (in_array($type, $types, true)) {
                return $section;
            }
        }

        return 'transfer';
    }

    public function section(): string
    {
        return self::sectionOf($this->type);
    }

    /**
     * activity_completions.activity_type and mba_position.activity_key. The
     * key is the only link: mba_position.activity_id belongs to the spending
     * activities (a foreign key to `activities`).
     */
    public function key(): string
    {
        return self::KEY_PREFIX . $this->id;
    }

    /** The activity id in an "easy_<id>" key. */
    public static function idFromKey(?string $key): ?int
    {
        return preg_match('/^' . self::KEY_PREFIX . '(\d+)$/', (string) $key, $m) ? (int) $m[1] : null;
    }

    public function calendarTitle(): string
    {
        return self::CALENDAR_PREFIX . $this->title;
    }

    public function studentTitle(): string
    {
        return ct('activities', $this->title);
    }

    /** Where the student does it. */
    public function studentUrl(): string
    {
        return match ($this->type) {
            'bank_transfer', 'bank_gift' => route('bank.transfer', ['to' => 'friend']),
            // a built-in activity on the Money Factory's engine that lives in the bank
            'bank_charges' => route('bank.activity', \App\Services\MoneyFactory\Activities::ALL[$this->type]['slug']),
            'word_match' => route('easy.words', $this),
            'currency_exchange' => route('education.money-factory', ['task' => $this->id]) . '#exchange',
            'mf_journey' => route('education.money-factory', ['task' => $this->id]) . '#tracker',
            default => route('education.money-factory.activity', \App\Services\MoneyFactory\Activities::ALL[$this->type]['slug']),
        };
    }

    /** The button that starts it: a transfer in the bank, or "Do it". */
    public function startLabel(): string
    {
        return in_array($this->type, self::TRANSFERS, true) ? __('engagement.easy_start') : __('money.task_do');
    }

    /** What the student does, step by step, in their language. */
    public function steps(): array
    {
        return match ($this->type) {
            'bank_transfer' => [
                __('engagement.easy_transfer_step1'),
                $this->min_amount
                    ? __('engagement.easy_transfer_step2_min', ['amount' => zeds($this->min_amount)])
                    : __('engagement.easy_transfer_step2'),
                __('engagement.easy_transfer_step3'),
            ],
            // the gift: the name and the account number must match, or the bank keeps the money
            'bank_gift' => [
                $this->min_amount ? __('engagement.easy_gift_step1', ['amount' => zeds($this->min_amount)]) : __('engagement.easy_gift_step1_any'),
                __('engagement.easy_gift_step2'),
                __('engagement.easy_gift_step3'),
            ],
            'bank_charges' => [
                __('money_tasks.charges.task'),
                __('money_tasks.charges.task_go'),
            ],
            'word_match' => array_values(array_filter([
                __('engagement.words_intro'),
                $this->content['instructions'] ?? null,
            ])),
            // the reason, then the task - a hybrid class only the task (Daniel,
            // 2026-11-02: "para clases híbridas, no es necesario explicar, solo informar")
            'currency_exchange' => array_values(array_filter([
                \App\Support\Hybrid::on() ? null : ct('activities', $this->content['reason'] ?? null),
                __('money.task_go'),
                $this->exchangeTask(),
            ])),
            // the student's own banknote (Daniel, 2026-11-02: "Puedes darle un billete y decirles que lo pongan en una sección de Money Factory")
            'mf_journey' => [
                __('money_tasks.journey.task_note', ['serial' => \App\Services\MoneyFactory\BanknoteJourney::serialFor((int) auth()->id())]),
                __('money_tasks.journey.task_go'),
            ],
            // the other Money Factory activities: what to do, and where
            default => [
                __('money_tasks.' . \App\Services\MoneyFactory\Activities::ALL[$this->type]['key'] . '.task'),
                __('money_tasks.task_go'),
            ],
        };
    }

    /** An exchange activity's currency (ISO code). */
    public function currency(): ?string
    {
        return $this->content['currency'] ?? null;
    }

    /** "Exchange Ƶ 100.00 into US dollars." */
    public function exchangeTask(): string
    {
        return \App\Support\Hybrid::text('money.task_text', fn ($l) => ['amount' => zeds($this->min_amount), 'into' => __('money.into.' . $this->currency(), [], $l)]);
    }

    /** A word match's pairs: [word in the language, English meaning]. */
    public function pairs(): array
    {
        return array_values($this->content['pairs'] ?? []);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type]['admin'] ?? $this->type;
    }

    /**
     * The missions running today for a class, each with `position` (required/optional) and `from`/`until` from its
     * assignment; for a student, `until` is their own last day (App\Support\MoreTime) and `run` the month they are of.
     */
    public static function runningFor(?int $classId, string|array|null $type = null, ?int $studentId = null): Collection
    {
        $more = MoreTime::of($studentId);

        return self::assignedTo($classId, $type, fn ($q) => $q->where(fn ($q) => $q->whereNull('start_date')->orWhereDate('start_date', '<=', today())))
            ->map(function ($activity) use ($more) {
                $activity->run = $activity->month();
                $activity->until = $more->until($activity->calendarTitle(), $activity->until, $activity->position === 'required');

                return $activity;
            })
            ->filter(fn ($activity) => !$activity->until || $activity->until >= today()->toDateString())
            ->values();
    }

    /** A class's Required missions whose last day is in a month ("2026-12"): the student does one of them. */
    public static function choiceOf(?int $classId, string $month): Collection
    {
        return self::assignedTo($classId, null, fn ($q) => $q->where('required', 1))
            ->filter(fn ($activity) => $activity->month() === $month)
            ->values();
    }

    /** "2026-12": the month of the class's last day (one without a last day is this month's). */
    public function month(): string
    {
        return $this->run ?? ($this->until ? \Carbon\Carbon::parse($this->until)->format('Y-m') : now()->format('Y-m'));
    }

    private static function assignedTo(?int $classId, string|array|null $type, callable $which): Collection
    {
        if (!$classId) {
            return collect();
        }

        $assignments = $which(DB::table('mba_position')
            ->where('cid', $classId)
            ->where('activity_key', 'like', 'easy\_%'))
            ->get();

        $activities = self::whereIn('id', $assignments->map(fn ($row) => self::idFromKey($row->activity_key))->filter())
            ->when($type, fn ($q) => $q->whereIn('type', (array) $type))
            ->get()
            ->keyBy('id');

        return $assignments
            ->filter(fn ($row) => isset($activities[self::idFromKey($row->activity_key)]))
            ->map(function ($row) use ($activities) {
                $activity = clone $activities[self::idFromKey($row->activity_key)];
                $activity->position = $row->required ? 'required' : 'optional';
                $activity->from = $row->start_date;
                $activity->until = $row->end_date;

                return $activity;
            })
            ->sortBy('id')
            ->values();
    }
}
