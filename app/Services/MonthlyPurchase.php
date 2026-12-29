<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Transfer;
use App\Models\User;
use Carbon\Carbon;

/**
 * The monthly purchase (Daniel, 2026-12-29: «si ya hacen frecuentemente una compra, hacerla a partir de un mes recurrente
 * para añadir más actividades divertidas»): from the sixth month of a Junior's or a Rookie's first year, instead of two more
 * Spending activities the student chooses one thing they enjoy and the bank pays for it every month (the game «A treat
 * every month», App\Support\Monthly).
 *
 * It is a standing order like the donation's (DonationService): the first payment goes out at once, one that finds no money
 * is tried again the next month, and it ends with the school year. Meanwhile it can be changed for another one, not cancelled.
 */
class MonthlyPurchase
{
    public const KIND = 'purchase';           // transfers.kind; the option is in transfers.account_number
    public const LINE = 'Monthly purchase: '; // the bank's line, in English as they all are (App\Support\TransactionText)

    /** option => [zeds a month, icon, its name in the bank's line]: what each really costs a month in Spain, looked up on 2026-12-29. */
    public const OPTIONS = [
        'cinema' => [18, '🎬', 'Cinema pass'],
        'dance' => [35, '💃', 'Dance class'],
        'pool' => [40, '🏊', 'Swimming pool'],
        'art' => [50, '🎨', 'Art workshop'],
        'climbing' => [58, '🧗', 'Climbing wall'],
        'guitar' => [60, '🎸', 'Guitar lessons'],
    ];

    /** The student's monthly purchase, if they have one. */
    public static function active(int $userId): ?Transfer
    {
        return Transfer::where('user_id', $userId)->where('kind', self::KIND)->where('status', 'scheduled')->latest('id')->first();
    }

    /** An option's name in the reader's language, from the one of the bank's line. */
    public static function translated(string $name): string
    {
        $option = collect(self::OPTIONS)->search(fn ($one) => $one[2] === $name);

        return $option ? __('game_monthly.options.' . $option) : $name;
    }

    /** The days it is paid from one on, to the end of the student's school year. @return Carbon[] */
    public static function dates(User $user, Carbon $first): array
    {
        $dates = [];
        $end = DonationService::yearEnd($first, $user)->endOfDay();
        for ($date = $first->copy()->startOfDay(); $date->lte($end); $date = BankTransferService::advance($date, 'monthly')) {
            $dates[] = $date;
        }

        return $dates;
    }

    /**
     * Sets it up, or changes the one there is for another from its next payment on.
     *
     * @return array{0: string, 1: Transfer} what has happened - paid, failed (no money: next month), changed or kept -, and the order
     */
    public function choose(User $user, BankAccount $bank, string $option): array
    {
        [$price, , $name] = self::OPTIONS[$option];
        $values = ['account_number' => $option, 'beneficiary_name' => $name, 'amount' => $price];
        if ($order = self::active($user->id)) {
            $same = $order->account_number === $option;
            $order->update($values);

            return [$same ? 'kept' : 'changed', $order];
        }

        $order = Transfer::create($values + [
            'user_id' => $user->id, 'sid' => $bank->sid, 'from_account' => BankTransferService::FROM_LABELS[BankTransferService::CURRENT],
            'type' => 'recurring', 'kind' => self::KIND, 'status' => 'done', 'frequency' => 'monthly',
            'start_date' => today(), 'end_date' => DonationService::yearEnd(today(), $user),
        ]);
        $result = app(BankTransferService::class)->schedule($order, today());

        return [$result['ok'] ? 'paid' : 'failed', $order->fresh()];
    }

    /** One month's payment, inside BankTransferService::execute (its transaction). */
    public function pay(Transfer $order, BankAccount $bank, float $amount): array
    {
        if (LedgerService::lockedBalance($order->user_id) < $amount) {
            return ['ok' => false, 'error' => 'insufficient_balance'];
        }
        LedgerService::post($order->user_id, 'debit', 'Wants', $amount, self::LINE . $order->beneficiary_name, ['sid' => $bank->sid, 'bank_account_id' => $bank->id]);

        return ['ok' => true];
    }
}
