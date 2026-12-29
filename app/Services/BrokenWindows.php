<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Emergency;
use App\Models\Mailbox;
use App\Models\Referendum;
use App\Models\User;
use App\Models\VandalismEffect;
use App\Support\Hybrid;
use App\Support\Level;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * «Broken windows», the only referendum that changes the students' money (Daniel, 2026-12-29: «está habiendo vandalismo en la
 * ciudad ... el alcalde quiere quitar inmediatamente los grafitis y arreglar los desperfectos, pero necesita que cada
 * ciudadano vote, la mayoría simple gana ... en caso de que voten en contra, en un mes, el vandalismo llegará a sus casas y
 * romperán algo que deberán resarcir»; and then «vale, 50 zeds, tiene efecto real ... si votan que no, tendrán una
 * consecuencia con un gasto mayor»).
 *
 * With more votes for the yes, everyone in the class pays FEE once, a week after the last day - also who voted no, as with a
 * tax. Without them - a tie too: the plan needs a majority - something is broken in each student's home within the month,
 * and repairing it always costs more than FEE. A letter says why it has probably happened: the theory is debated, so it
 * never says «because». If nobody voted, nothing happens.
 *
 * A Rookie's damage is taken from the current account. An Intermediate's is one of their two unexpected expenses of the year
 * (EmergencyService), so that they choose how to pay it and it isn't one more.
 *
 * 1,200 residents by 50 Ƶ are the 60,000 Ƶ of BILL. Prices checked in December 2026: a street lamp 1,200 € and a new bus
 * shelter 12,000 € (autofacil.es), a bench 400 to 2,500 € (diariodeleon.es), the glass of a window from 100 € (habitissimo.es).
 */
class BrokenWindows
{
    /** Its question (App\Support\ReferendumCatalogue). */
    public const KEY = 'windows';

    public const FEE = 50.0;

    /** What the city repairs: picture => how many and what each one costs. */
    public const BILL = ['lamps' => ['💡', 15, 1200], 'benches' => ['🪑', 20, 600], 'shelter' => ['🚌', 1, 12000], 'walls' => ['🧽', 1, 18000]];

    public const RESIDENTS = 1200;

    /** What is broken at home => what repairing it costs. Their names are EmergencyService's, 'vandal_...'. */
    public const DAMAGE = ['vandal_window' => 180.0, 'vandal_lock' => 150.0, 'vandal_door' => 120.0];

    /** The current account's line for the city's repairs (lang/<locale>/transactions.php 'lines'). */
    public const LINE = 'City repairs voted in the referendum';

    /** The kind of an effect that is the city's repairs and not a damage. */
    public const REPAIRS = 'repairs';

    public const TEMPLATE = 'vandalism';

    /** Days after the last one to vote: the repairs are paid (a referendum ends with the month, and the salary comes on the 6th)... */
    private const PAY_AFTER = 7;

    /** ...and something is broken at home, each student on their own day. */
    private const DAMAGE_AFTER = [8, 20];

    /** A result has its effect for this many days: whoever comes back later has nothing to pay. */
    private const DAYS = 62;

    public static function bill(): int
    {
        return (int) array_sum(array_map(fn ($line) => $line[1] * $line[2], self::BILL));
    }

    /** The closed ones that this student's class voted on, not yet older than DAYS. */
    private static function over(User $student): Collection
    {
        if (!$student->grade) {
            return collect();
        }

        return Referendum::visibleToStudent($student)->where('key', self::KEY)->over()
            ->whereBetween('end_date', [today()->subDays(self::DAYS)->toDateString(), today()->subDay()->toDateString()])->get();
    }

    /** What a closed referendum brings: 'yes', the city repairs; 'no', something is broken at home; null with no votes. */
    public static function outcome(Referendum $referendum): ?string
    {
        return ['yes' => 'yes', 'no' => 'no', 'tie' => 'no'][$referendum->tally()['result']] ?? null;
    }

    /** The day the city's repairs are paid. */
    public static function payDay(Referendum $referendum): Carbon
    {
        return $referendum->end_date->copy()->startOfDay()->addDays(self::PAY_AFTER);
    }

    /** The day something is broken in this student's home: always the same one for them. */
    private static function damageDay(Referendum $referendum, User $student): Carbon
    {
        [$from, $to] = self::DAMAGE_AFTER;

        return $referendum->end_date->copy()->startOfDay()->addDays($from + self::seed($referendum, $student, 'day') % ($to - $from + 1));
    }

    public static function kindFor(Referendum $referendum, User $student): string
    {
        return array_keys(self::DAMAGE)[self::seed($referendum, $student, 'kind') % count(self::DAMAGE)];
    }

    private static function seed(Referendum $referendum, User $student, string $what): int
    {
        return crc32("windows:$what:{$referendum->id}:{$student->id}");
    }

    /** Pays or breaks what is due for a student: when they come in, and every night (Kernel). How many. */
    public static function settle(User $student): int
    {
        $done = 0;
        foreach (self::over($student) as $referendum) {
            $done += (int) self::apply($referendum, $student);
        }

        return $done;
    }

    private static function apply(Referendum $referendum, User $student): bool
    {
        $outcome = self::outcome($referendum);
        $account = BankAccount::where('student_id', $student->id)->first();
        $day = $outcome === 'yes' ? self::payDay($referendum) : self::damageDay($referendum, $student);
        $end = $referendum->end_date->copy()->endOfDay();
        if (!$outcome || !$account || today()->lt($day) || $student->created_at->gt($end) || ($account->created_at && $account->created_at->gt($end))) {
            return false; // nobody pays for a vote held before they were a citizen with an account
        }
        if (VandalismEffect::where(['referendum_id' => $referendum->id, 'user_id' => $student->id])->exists()) {
            return false;
        }
        $kind = $outcome === 'yes' ? self::REPAIRS : self::kindFor($referendum, $student);
        $amount = $outcome === 'yes' ? self::FEE : self::DAMAGE[$kind];
        try {
            DB::transaction(function () use ($referendum, $student, $kind, $amount) {
                // the row first: two pages opened at once can't charge it twice
                $effect = VandalismEffect::create(['referendum_id' => $referendum->id, 'user_id' => $student->id, 'kind' => $kind, 'amount' => $amount]);
                if ($kind !== self::REPAIRS && self::choosesHowToPay($student)) {
                    $effect->update(['emergency_id' => self::emergency($student, $kind, $amount)->id]);
                } else {
                    self::take($student, $amount, $kind === self::REPAIRS ? self::LINE : EmergencyService::LINES[$kind], $referendum);
                }
                if ($kind !== self::REPAIRS) {
                    self::letter($student, $effect);
                }
            });
        } catch (QueryException $e) {
            if (VandalismEffect::where(['referendum_id' => $referendum->id, 'user_id' => $student->id])->exists()) {
                return false;
            }
            throw $e;
        }

        return true;
    }

    /** An Intermediate whose level has unexpected expenses: theirs has its page, with the ways to pay it. */
    private static function choosesHowToPay(User $student): bool
    {
        return Level::saver($student) && EmergencyService::settings(EmergencyService::levelId($student))['enabled']
            && !EmergencyService::open($student->id);
    }

    private static function emergency(User $student, string $kind, float $amount): Emergency
    {
        return Emergency::create([
            'user_id' => $student->id, 'sid' => $student->sid, 'number' => 2, 'month_in_level' => IntermediateClassService::studentMonth($student) ?: 0,
            'kind' => $kind, 'cost' => $amount, 'amount' => $amount, 'arrived_at' => now(),
            'due_on' => now()->addDays(EmergencyService::DAYS - 1)->toDateString(),
        ]);
    }

    /** From the current account and, without the money, into overdraft: like an unexpected expense that isn't paid. */
    private static function take(User $student, float $amount, string $line, Referendum $referendum): void
    {
        $account = BankAccount::where('student_id', $student->id)->lockForUpdate()->first();
        $meta = ['referendum' => $referendum->id];
        if (BankTransferService::balance($account, BankTransferService::CURRENT) >= $amount) {
            LedgerService::post($student->id, 'debit', 'Needs', $amount, $line, ['sid' => $student->sid, 'bank_account_id' => $account->id, 'meta' => $meta]);
        } else {
            Overdraft::charge($student, $amount, $line, $meta);
        }
    }

    private static function letter(User $student, VandalismEffect $effect): void
    {
        $data = ['effect' => $effect->id];
        Mailbox::create([
            'student_id' => $student->id,
            'sid' => $student->sid,
            'subject' => 'Vandalism has reached your home',
            'content' => Hybrid::without(fn () => view('mailbox_templates.' . self::TEMPLATE, $data + ['user' => $student])->render()),
            'type' => 'primary',
            'template' => self::TEMPLATE,
            'template_data' => $data,
            'read' => 0,
        ]);
    }

    /**
     * Whether what was broken at home, or is about to be, takes the place of the student's second unexpected expense of the
     * year (EmergencyService::dueNow): the vote is in month 5, and that expense in month 6 or 8.
     */
    public static function replacesEmergency(User $student): bool
    {
        if (!$student->grade) {
            return false;
        }

        return VandalismEffect::where('user_id', $student->id)->whereNotNull('emergency_id')->where('created_at', '>=', now()->subMonthsNoOverflow(4))->exists()
            || self::over($student)->contains(fn ($referendum) => self::outcome($referendum) === 'no' && today()->lt(self::damageDay($referendum, $student)));
    }
}
