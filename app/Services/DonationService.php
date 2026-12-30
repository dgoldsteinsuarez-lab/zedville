<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Beneficiary;
use App\Models\CitySalary;
use App\Models\Donation;
use App\Models\Mailbox;
use App\Models\Npo;
use App\Models\SchoolClass;
use App\Models\Transfer;
use App\Models\User;
use App\Support\Hybrid;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * The monthly donation (Daniel, 2026-11-08): every student - Junior, Rookie and
 * up, hybrid classes too - chooses one of the city's charities in the bank and
 * sets up a standing order to it ("tienen que aprender a hacerlo en el banco"),
 * of 4-6% of the salary ("yo haría entre 4 y 6% del
 * sueldo"). It can't be cancelled, only moved to another charity, and it runs
 * to the end of the school year: the next one, it's set up again. Each payment
 * brings a thank-you letter: a different animal of the shelter each month, a
 * child of the orphanage... Admins assign it like the Emergency Fund (Admin >
 * level > Monthly Donation); not set up in time, the usual City Hall fine
 * (ActivityFineService).
 */
class DonationService
{
    public const KIND = 'donation';              // transfers.kind
    public const ACTIVITY = 'Monthly Donation';  // the calendar event's title
    public const KEY = 'donation';               // mba_position.activity_key
    public const MIN = 0.04;
    public const MAX = 0.06;

    /** The least and the most a month's donation may be, in whole zeds: 4% of the salary up, 6% down. */
    public static function range(): array
    {
        $salary = CitySalary::of();

        return [ceil(round(self::MIN * $salary, 6)), floor(round(self::MAX * $salary, 6))];
    }

    /** The student's standing donation, if they have one. */
    public static function active(int $userId): ?Transfer
    {
        return Transfer::where('user_id', $userId)->where('kind', self::KIND)->where('status', 'scheduled')->latest('id')->first();
    }

    /** Whether the student's class has the monthly donation now and the student hasn't set theirs up. */
    public static function waiting(?User $user): bool
    {
        return $user && $user->grade && !self::active($user->id)
            && \App\Models\CalendarEvent::where('classId', $user->grade)->where('title', self::ACTIVITY)->where('start', '<=', now())->where('end', '>', now())->exists();
    }

    /** Whether a standing donation was running in a month: what the badge of that month asks. */
    public static function ran(int $userId, Carbon $month): bool
    {
        return Transfer::where('user_id', $userId)->where('kind', self::KIND)->whereIn('status', ['scheduled', 'done'])
            ->where('created_at', '<=', $month->copy()->endOfMonth())
            ->where(fn ($q) => $q->where('status', 'scheduled')->orWhere('end_date', '>=', $month->copy()->startOfMonth()))->exists();
    }

    /** The last one that ended, to keep or change when it's set up again. */
    public static function last(int $userId): ?Transfer
    {
        return Transfer::where('user_id', $userId)->where('kind', self::KIND)->where('status', 'done')->latest('id')->first();
    }

    /**
     * The last day of the school year a date is in (the student's school's first month):
     * a donation runs until then, and the next year the student sets it up again,
     * keeping or changing it (Daniel, 2026-11-08: "el próximo año, también les daría
     * un cambio o mantener, pero deberán hacer la actividad de transferencia periódica
     * nuevamente").
     */
    public static function yearEnd(Carbon $date, ?User $user = null): Carbon
    {
        // the student's school year (App\Support\SchoolYear: each school has its own first month)
        return \App\Support\SchoolYear::endOfYear(\App\Support\SchoolYear::startMonthFor($user), $date);
    }

    /** A charity that takes donations, by its account number (dashes and spaces don't count). */
    public static function npo(?string $number): ?Npo
    {
        $digits = self::digits($number);

        return $digits === '' ? null : Npo::where('status', 1)->get()->first(fn (Npo $npo) => self::digits($npo->account_number) === $digits);
    }

    /**
     * Every charity that takes donations, to choose from: the bank shows them all with their account
     * number (Daniel, 2026-12-22: "the Bank is not giving me the Info to easy choose"; before, the
     * student had to copy a name and a number from the Donation Center first).
     */
    public static function charities(): Collection
    {
        return Npo::where('status', 1)->orderBy('sort_order')->orderBy('id')->get()
            ->filter(fn (Npo $npo) => self::digits($npo->account_number) !== '')->values();
    }

    /** A charity's picture: the small copy (public/images/npos) of the ones that came with the city, else the upload. */
    public static function picture(Npo $npo): ?string
    {
        $small = 'images/npos/' . pathinfo((string) $npo->image, PATHINFO_FILENAME) . '.jpg';

        return match (true) {
            !$npo->image => null,
            is_file(public_path($small)) => asset($small),
            default => asset('public/uploads/npos/' . $npo->image),
        };
    }

    /** The chosen charity goes to the student's beneficiaries, as in a real bank. */
    public static function remember(User $user, Npo $npo): void
    {
        if (!self::saved($user->id)->contains(fn (Beneficiary $b) => self::digits($b->account_number) === self::digits($npo->account_number))) {
            Beneficiary::create(['user_id' => $user->id, 'account_number' => trim((string) $npo->account_number),
                'name' => $npo->name, 'sid' => $user->sid, 'bank' => 'Charity']);
        }
    }

    /** The charities the student has saved as beneficiaries. */
    public static function saved(int $userId): Collection
    {
        return Beneficiary::where('user_id', $userId)->orderBy('name')->get()
            ->filter(fn (Beneficiary $b) => self::npo($b->account_number) !== null)->values();
    }

    /**
     * Sets up the standing order: every month from $first to the end of the
     * school year. The first payment goes out at once when $first is today.
     *
     * @return array{ok: bool, error?: string, transfer?: Transfer}
     */
    public function start(User $user, BankAccount $bank, Npo $npo, float $amount, Carbon $first): array
    {
        [$min, $max] = self::range();
        if ($amount < $min || $amount > $max) {
            return ['ok' => false, 'error' => 'donation_range'];
        }
        if (self::active($user->id)) {
            return ['ok' => false, 'error' => 'donation_exists'];
        }

        $transfer = Transfer::create([
            'user_id' => $user->id,
            'sid' => $bank->sid,
            'from_account' => BankTransferService::FROM_LABELS[BankTransferService::CURRENT],
            'account_number' => trim((string) $npo->account_number),
            'beneficiary_name' => $npo->name,
            'amount' => round($amount, 2),
            'type' => 'recurring',
            'kind' => self::KIND,
            'status' => 'done',
            'start_date' => $first->copy()->startOfDay(),
            'end_date' => self::yearEnd($first, $user),
            'frequency' => 'monthly',
        ]);
        // a recurring order stays scheduled after a run that failed (not enough money): it tries next month
        $result = app(BankTransferService::class)->schedule($transfer, $first->copy()->startOfDay());

        return $result + ['transfer' => $transfer->fresh()];
    }

    /** Moves the donation to another charity: the only change it allows. */
    public function moveTo(Transfer $donation, Npo $npo): void
    {
        $donation->update(['account_number' => trim((string) $npo->account_number), 'beneficiary_name' => $npo->name, 'donation_moved_at' => now()]);
    }

    /**
     * The cause of the month: the charity the class's automation is about this month, another one each
     * time (Daniel, 2026-12-22: "Donación diferentes, para evitar aburrimiento"). It is only marked among
     * the others - the student chooses - and null in a month without a donation.
     */
    public static function cause(?User $user): ?Npo
    {
        $id = $user && $user->grade ? optional(SpendingAutomation::month(SchoolClass::find($user->grade)))->npo_id : null;

        return $id ? self::charities()->firstWhere('id', $id) : null;
    }

    /**
     * That charity, for a student whose monthly donation already runs since an earlier month and goes to
     * another one: they are invited to move it, once a month and never obliged to.
     */
    public static function invitation(User $user): ?Npo
    {
        if (!($npo = self::cause($user)) || !($donation = self::active($user->id))) {
            return null;
        }
        $month = now()->startOfMonth();

        return $donation->created_at->lt($month) && !($donation->donation_moved_at && $donation->donation_moved_at->gte($month))
            && self::digits($donation->account_number) !== self::digits($npo->account_number) ? $npo : null;
    }

    /**
     * One month's donation, inside BankTransferService::execute (its
     * transaction): the money out of the current account, the Donation row and
     * the charity's letter.
     */
    public function pay(Transfer $transfer, User $sender, BankAccount $senderBank, float $amount): array
    {
        $npo = self::npo($transfer->account_number);
        if (!$npo) {
            return ['ok' => false, 'error' => 'charity_closed'];
        }
        if (LedgerService::lockedBalance($sender->id) < $amount) {
            return ['ok' => false, 'error' => 'insufficient_balance'];
        }

        LedgerService::post($sender->id, 'debit', 'Donation', $amount, 'Donation to ' . $npo->name,
            ['sid' => $senderBank->sid, 'bank_account_id' => $senderBank->id]);
        $donation = Donation::create(['user_id' => $sender->id, 'npo_name' => $npo->name, 'account_no' => trim((string) $npo->account_number), 'amount' => $amount]);
        $donation->update(['transaction_ref' => 'TXN-' . date('Y') . '-' . str_pad((string) $donation->id, 6, '0', STR_PAD_LEFT)]);

        app(ParticipationService::class)->award($sender->id, 'donation', $npo->name);
        $this->letter($sender, $npo, $amount, Donation::where('user_id', $sender->id)->where('npo_name', $npo->name)->count());

        return ['ok' => true];
    }

    /**
     * The charity's thank-you, in the reader's language when opened. $count:
     * which donation to this charity it is, so each month a different animal
     * or child writes (lang/<locale>/npo_letters.php).
     */
    private function letter(User $user, Npo $npo, float $amount, int $count): void
    {
        $data = ['npo' => self::category($npo), 'name' => $npo->name, 'amount' => $amount, 'story' => $count, 'month' => now()->format('Y-m')];

        Mailbox::create([
            'student_id' => $user->id,
            'sid' => $user->sid,
            'subject' => 'Thank you for your donation',
            'content' => Hybrid::without(fn () => view('mailbox_templates.npo-thanks', $data + ['user' => $user])->render()),
            'type' => 'primary',
            'template' => 'npo-thanks',
            'template_data' => $data,
            'read' => 0,
        ]);
    }

    /** The letters' group: animals, elderly, children, food, education, community or environment. */
    public static function category(Npo $npo): string
    {
        $category = strtolower(trim((string) $npo->category));

        return in_array($category, ['animals', 'elderly', 'children', 'food', 'education', 'community', 'environment'], true) ? $category : 'community';
    }

    private static function digits(?string $number): string
    {
        return (string) preg_replace('/\D/', '', (string) $number);
    }
}
