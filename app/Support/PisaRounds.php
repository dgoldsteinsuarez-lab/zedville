<?php

namespace App\Support;

use App\Models\CurriculumItem;
use Illuminate\Support\Collection;

/**
 * The PISA practice by topic (Daniel, 2026-12-25: «deberíamos hacer el segundo año de Rookie con un peso mayor en
 * PISA ... incluyendo PISA y las matemáticas necesarias»): twenty-one rounds, each with two of the practice's
 * activities - the easier one first - and three things to know before them (lang/<locale>/pisa_rounds.php), so that
 * nothing is asked that Zedville hasn't said. A round is an activity of App\Support\Learning ("pisa-prices"): it can
 * be given to a class, by hand or by the automation, and it is done once its activities have been handed in, with
 * any mark, since the month it was given for began.
 *
 * An activity knows its round by curriculum_items.pisa_round. The migration and PisaPracticeContentSeeder write it
 * from the titles here, so a title changed in the admin panel doesn't take the activity out of its round.
 */
class PisaRounds
{
    /** The list's four columns, with their names for Admin (the students' are in lang). */
    public const GROUPS = ['buy' => 'Buying', 'plan' => 'Planning', 'bank' => 'The bank', 'risk' => 'Debt and risk'];

    /**
     * Round => [its column, its picture, minutes, its activities, the maths lessons it needs, where else Zedville
     * teaches it (codes of App\Services\AutomationActivities), and the Junior's own modules about it].
     */
    private const ROUNDS = [
        'prices' => ['buy', '🏷️', 13, ['Sunny Fruit Stall', 'Zedville Bus Fares'], ['unit'], ['library:lib_rookie_3', 'task:task_19']],
        'receipts' => ['buy', '🧾', 13, ["Kai's Corner Shop Receipt", 'Rania Checks Her Receipt'], ['change'], ['library:lib_rookie_4', 'task:task_20']],
        'invoices' => ['buy', '📄', 10, ['The Nimbus Sportswear Invoice', 'The Invoice Mistake'], ['vat'], ['library:lib_rookie_4', 'task:task_20']],
        'secondhand' => ['buy', '🔁', 13, ["The School's Second-Hand Market", 'Selling a Console Online'], ['part'], ['library:lib_int_13']],
        'passes' => ['buy', '🚲', 10, ['ZedRide Bike Sharing', 'Monthly or Yearly Membership?'], ['cost'], ['task:task_32']],
        'total' => ['buy', 'washer', 13, ['Cheap or Efficient Washing Machine?', 'The Real Cost of a Fridge'], ['cost'], []],

        'budget' => ['plan', '⚖️', 12, ["Lina's Week with 50 Zeds", 'Moving into a Shared Flat'], ['round'], ['library:task_1', 'task:task_2'], ['library:lib_junior_2', 'task:task_2']],
        'bills' => ['plan', '🚗', 10, ['Who Pays the Phone Bill?', 'Running a Family Car'], [], ['library:task_7', 'library:task_8'], ['library:lib_junior_7', 'library:lib_junior_8']],
        'phone' => ['plan', '📱', 12, ['Choosing a Phone Plan', 'Pay Before or Pay After?'], ['cost'], ['library:lib_rookie_5']],
        'saving' => ['plan', '🎯', 12, ['Saving for a Holiday', 'Saving for a Bike'], ['goal'], ['library:lib_rookie_2', 'task:task_25']],
        'pay' => ['plan', '💼', 13, ["Nora's Pay Slip", 'Zedville Income Tax'], ['pay', 'bands'], ['library:lib_rookie_1', 'task:task_22', 'library:lib_int_14', 'task:task_28']],

        'phonepay' => ['bank', '💸', 13, ['Amara Pays with Her Phone', 'Paying with a Phone App'], [], ['library:task_5'], ['library:lib_junior_1']],
        'pin' => ['bank', '💳', 12, ['A New Bank Card', "A Strange Message from the 'Bank'"], [], ['library:lib_int_8']],
        'statement' => ['bank', '🏦', 10, ["Reading Mr Ruiz's Bank Statement", 'The Next Day on the Statement'], ['statement'], ['library:lib_rookie_4', 'task:task_24']],
        'online' => ['bank', '🛒', 12, ['Same Jacket, Two Online Shops', 'Buying Online at a Café'], [], ['library:lib_int_13', 'task:task_29']],
        'scams' => ['bank', '🕵️', 12, ['A Call Asking for Donations', 'Too Good to Be True?'], ['compound'], ['library:lib_int_8']],

        'print' => ['risk', '🔍', 12, ['A Free Month That Renews by Itself', 'The Sticker Pack Offer'], ['cost'], ['library:lib_rookie_5', 'task:task_23']],
        'loans' => ['risk', '🤝', 12, ['A Laptop on Finance', 'A Loan for a Sound System'], ['loan'], ['library:lib_int_12', 'task:task_27']],
        'debt' => ['risk', '⛓️', 13, ['Buy Now, Pay Later', 'Should Tom Switch His Loan?'], ['loan'], ['library:lib_int_12', 'task:task_27']],
        'insurance' => ['risk', '🛡️', 13, ["Protecting Kenji's New Bike", 'Scooter Insurance'], ['excess'], ['library:lib_int_11', 'task:task_26']],
        'risk' => ['risk', '📈', 13, ['ZedTech Share Price', 'An Unexpected Vet Bill'], ['shares', 'cost'], ['library:lib_int_10', 'task:task_30']],
    ];

    /** @return array<string, object{key: string, group: string, icon: string, minutes: int, titles: string[], maths: string[], taught: string[], junior: string[]}> */
    public static function all(): array
    {
        return collect(self::ROUNDS)->map(fn ($one, $key) => (object) ['key' => $key, 'group' => $one[0], 'icon' => $one[1], 'minutes' => $one[2],
            'titles' => $one[3], 'maths' => $one[4], 'taught' => $one[5], 'junior' => $one[6] ?? []])->all();
    }

    public static function get(string $round): ?object
    {
        return self::all()[$round] ?? null;
    }

    /** The round of an activity by its title, for the migration and the seeder. */
    public static function ofTitle(string $title): ?string
    {
        return collect(self::ROUNDS)->search(fn ($one) => in_array($title, $one[3], true)) ?: null;
    }

    /** A round's activities that are switched on, the easier one first, with how many questions each has. */
    public static function items(string $round): Collection
    {
        return self::on()->where('pisa_round', $round)->with('pisaLevel')->withCount('questions')->get()
            ->sortBy(fn (CurriculumItem $item) => [(int) optional($item->pisaLevel)->sort_order, (int) $item->sort_order, $item->id])->values();
    }

    /** round => the PISA levels of its activities that are switched on: one for each activity, from the lowest ("<1", "4"). */
    public static function levels(): array
    {
        return self::on()->whereNotNull('pisa_round')->with('pisaLevel')->get()->groupBy('pisa_round')
            ->map(fn (Collection $items) => $items->sortBy(fn ($item) => (int) optional($item->pisaLevel)->sort_order)
                ->map(fn ($item) => $item->pisaLevel ? PisaPath::badge($item->pisaLevel) : '')->values()->all())->all();
    }

    private static function on()
    {
        return CurriculumItem::where('is_active', true)->where('is_real_exam', false);
    }
}
