<?php

namespace App\Support;

use App\Http\Controllers\Admin\EngagementActivityController;
use App\Services\BadgeCalculatorService;

/**
 * The school years the automation has (App\Services\SpendingAutomation, App\Services\AutomationActivities).
 *
 * Daniel, 2026-12-25: «¿crees que después de dos años de Rookie el alumno puede sacar la mejor nota en PISA?
 * Deberíamos hacer el segundo año de Rookie con un peso mayor en PISA ... si solo es un año de Rookie, habría que
 * enfocarse más en sacar la mejor nota en PISA, incluyendo PISA y las matemáticas necesarias». So the Rookie has three
 * courses: the first year of two (the everyday money), the second year (PISA) and an only year with both. And
 * «podríamos hacer una automatización, como la de 30 minutos, pero para 45 y 60 minutos, es decir, con dos o tres
 * entradas al mes»: each course is for 30, 45 or 60 minutes a month, in one, two or three visits.
 *
 * In MONTHS each activity has the minutes a month from which it is Required; with less time, and with 0, it is
 * Optional. They go in the order they are done: what teaches a thing, before what practises it, and a PISA round
 * after its topic (PisaRounds). What doesn't fit in a visit goes to the next one (AutomationActivities::share).
 * Whatever the time, a month has three Optional ones at least (month()).
 *
 * With the same minutes, a class that does the two years meets nothing Required twice, but for the ones that are
 * different each time (AGAIN). The PISA rounds go from the easier ones in the first year to the harder in the second:
 * with 60 minutes, the two years have the twenty-one.
 *
 * The Language School's conversations go with their months (Daniel, 2026-12-29: «la Automation puedes hacer cada 3
 * meses y algunas en optativas»): Optional for everybody and, every three months, Required for a class that reads in
 * simple words or mixed with English; something to play of that month is then Optional in its place (TALKS). The Kiosk's
 * newspapers are Required every two or three months, and the elections in the middle of the Rookie's second year (Daniel, the same day).
 *
 * A new game goes in as Optional and moves nothing (Daniel, 2027-01-02, about the black swan: «no hace falta que cambies
 * trade routes, deja esto para todos como opcional»).
 *
 * And half a year (Daniel, 2026-12-26: «si empiezo con una escuela o grado a partir de febrero, solo el segundo
 * semestre, ¿cómo podríamos hacerlo?»): the essentials in five or six months. When a class has fewer months than its
 * course, the last one is still the course's last, which leaves time for the final exam (numbers()).
 */
class AutomationCourses
{
    public const FIRST = 'first';
    public const PISA = 'pisa';
    public const ONLY = 'only';
    public const HALF = 'semester';

    /** Minutes a month => visits. */
    public const VISITS = [30 => 1, 45 => 2, 60 => 3];

    /** With this many class months or fewer until the school year ends, a class does half a year. */
    public const HALF_MONTHS = 6;

    /** Level (its order) => course => [its name, what it is]. */
    private const COURSES = [
        1 => [
            self::FIRST => ['The whole school year', 'Everyday money, step by step.'],
            self::HALF => ['Half a school year', 'For a class that begins in the second semester: the essentials of the year, in five or six months.'],
        ],
        2 => [
            self::FIRST => ['First year of two', 'Everyday money: the bank, the budget, saving, prices and bills. PISA begins with the easier topics.'],
            self::PISA => ['Second year, with PISA', 'For a class that has done the first year: pay and taxes, loans, insurance, shares and frauds, each with its maths and its PISA practice.'],
            self::ONLY => ['The only year, with PISA', 'For a class that is a Rookie for one year: the budget and the bank, and from the second month on, PISA with the maths it needs.'],
            self::HALF => ['Half a school year, with PISA', 'For a class that begins in the second semester: the budget, prices, pay, bills, loans and frauds, in five or six months. PISA begins at 45 minutes a month, and with 60 there is more of it.'],
        ],
    ];

    /**
     * The months of the course (1 is its first) with a Spending activity: ten minutes that the PISA courses give to PISA. In a
     * first year, the ones of months 6 and 8 are one purchase that the bank repeats (Daniel, 2026-12-29; App\Services\MonthlyPurchase):
     * it is set up in month 6 with the game «A treat every month», and month 8 has a game more.
     */
    private const SPENDING = [self::FIRST => [2, 4], self::PISA => [2, 6], self::ONLY => [4, 8], self::HALF => [3]];

    /** The months with a donation, each time another cause: whoever has no monthly donation sets it up; whoever has one may move it. */
    private const DONATIONS = [1, 5, 9];
    private const DONATIONS_HALF = [1, 4];

    /** The courses of a class with no account yet: its first visit goes on opening it. */
    private const NEW = [self::FIRST, self::ONLY, self::HALF];

    /** What isn't a set of exercises to do once: different each time, or a choice. */
    public const AGAIN = [self::FUND, self::MATCH, self::BASKET, self::FRIEND, 'learn:game-domino', 'learn:game-routes'];

    /** Of the FinHero tasks, the ones where a month's money is sorted, added up or compared; the others are questions. */
    private const PLAYED = [self::FUND, self::MATCH, self::BASKET, 'task:task_1', 'task:task_2', 'task:task_3', 'task:task_4'];

    // ── The activities that are given by their own screens ──────────

    public const FUND = 'emeaccount';
    public const MATCH = 'mba';
    public const BASKET = EngagementActivityController::SUBSTITUTE_GOODS;
    public const FRIEND = 'mission:Transfer money to a friend';
    public const GIFT = 'mission:Send the gift';
    private const CHARGES = 'mission:Who charged me this?';
    private const NEW_YORK = 'mission:Pocket money for New York';
    private const PARIS = 'mission:A weekend in Paris';
    private const LONDON = 'mission:Football tournament in London';
    private const TOKYO = 'mission:Visiting a pen friend in Tokyo';
    private const ALPS = 'mission:Ski day in the Swiss Alps';
    private const CANADA = 'mission:Summer camp in Canada';
    private const FAKE = 'mission:Real or fake banknote?';
    private const HISTORY = 'mission:The story of money';
    private const PRICES = 'mission:How much is it in other currencies?';
    private const JOURNEY = 'mission:Where has this banknote been?';

    /** What completes a month's Optional ones when more time makes most of its own Required, each month the next three. */
    private const MORE = [self::NEW_YORK, self::BASKET, self::FAKE, self::PARIS, self::MATCH, self::HISTORY, self::LONDON, self::FRIEND,
        self::PRICES, self::TOKYO, self::JOURNEY, self::ALPS, self::CANADA];

    /**
     * A visit to the city every month, another one each time and always Optional (Daniel, 2026-12-29: «en Opcionales, para
     * que vean todo lo que hay en la página ... actividades para descubrir la ciudad»; App\Support\CityVisits).
     */
    private const CITY = ['learn:city-street', 'learn:city-closet', 'learn:city-posters', 'learn:city-wellbeing'];

    /**
     * The months, one of every three, whose conversation is Required for a class that reads in simple words or mixed with
     * English, and what is Optional in its place, so that the month still fits in its minutes: never what teaches
     * something that comes later (the maths of the excess, in month 6, is also in that month's Library module).
     */
    private const TALKS = [
        1 => [
            self::FIRST => [3 => ['learn:game-later'], 6 => ['learn:game-hours'], 9 => ['learn:game-machines']],
            self::HALF => [3 => [self::CHARGES], 6 => ['learn:game-later']],
        ],
        2 => [
            self::FIRST => [3 => [self::PRICES], 6 => ['learn:game-hours'], 9 => ['learn:game-pact']],
            self::PISA => [3 => [self::TOKYO, self::LONDON], 6 => ['learn:maths-excess'], 9 => [self::HISTORY, self::FAKE]],
            self::ONLY => [2 => [self::MATCH], 5 => [self::PARIS, self::NEW_YORK], 8 => [self::CHARGES]],
            self::HALF => [3 => [self::PRICES, self::TOKYO], 6 => [self::HISTORY, self::FAKE]],
        ],
    ];

    /**
     * Level => course => month of the course => activity => from how many minutes a month it is Required (0: never).
     * A school year has ten: months 11 and 12, for a school that has them, only have Spending 4. The Spending activity, Spending 4 and the donation of the same months are
     * SpendingAutomation's; the final exams, about twenty minutes in the last month, are opened by hand (Exam
     * Results). Several Required missions are one choice (App\Support\Missions). Nothing is Required two months
     * running (Daniel, 2026-12-25: nothing boring), and each visit has something to play or to do, not only theory
     * (isPlayed(); 2026-12-26: «que no sea todo teoría, sino también contenido entretenido ... una buena mezcla»).
     */
    private const MONTHS = [
        1 => [
            self::FIRST => [
                1 => [self::FUND => 30, self::FRIEND => 30, 'library:lib_junior_1' => 45, 'learn:pisa-phonepay' => 60, self::BASKET => 45, self::NEW_YORK => 0],
                2 => ['task:task_1' => 30, 'learn:maths-change' => 30, self::MATCH => 30, 'library:lib_junior_2' => 45, self::PARIS => 45, 'learn:pisa-receipts' => 60, self::BASKET => 0, self::FRIEND => 0],
                3 => ['task:task_2' => 30, 'library:lib_junior_3' => 30, 'learn:game-later' => 30, 'learn:talk-match' => 0, 'learn:pisa-budget' => 45, self::LONDON => 60, self::TOKYO => 60, 'learn:maths-unit' => 60, self::MATCH => 0, self::FRIEND => 0],
                4 => ['learn:maths-round' => 30, self::BASKET => 30, 'learn:game-stop' => 45, self::FRIEND => 0, 'library:lib_junior_4' => 45, 'task:task_19' => 0, 'learn:pisa-prices' => 60, self::TOKYO => 0, self::ALPS => 0, self::CANADA => 0, 'learn:news-bias-1' => 30],
                5 => ['library:lib_junior_5' => 30, 'task:task_31' => 30, 'learn:maths-percent' => 30, self::ALPS => 30, self::CANADA => 30, 'learn:maths-discount' => 45, 'learn:game-domino' => 45, 'task:task_21' => 60, self::MATCH => 60, 'learn:talk-jacket' => 0, 'learn:maths-part' => 0, self::FRIEND => 0],
                6 => ['learn:game-monthly' => 30, 'learn:maths-interest' => 30, 'learn:game-hours' => 30, 'learn:talk-account' => 0, 'library:lib_junior_6' => 45, 'learn:maths-goal' => 45, 'learn:pisa-saving' => 60, self::FRIEND => 60, self::BASKET => 0, self::CANADA => 0, self::FAKE => 0],
                7 => ['library:lib_junior_7' => 30, self::CHARGES => 0, 'learn:game-pact' => 30, 'task:task_24' => 45, 'learn:maths-statement' => 60, self::BASKET => 60, 'library:lib_rookie_4' => 0, self::FRIEND => 0, self::FAKE => 0, self::HISTORY => 0, 'learn:news-line-1' => 30],
                8 => ['task:task_4' => 30, 'library:lib_junior_8' => 30, 'learn:pisa-bills' => 45, 'learn:game-cost' => 30, self::PRICES => 0, 'library:lib_rookie_5' => 60, 'learn:talk-lost' => 0, self::MATCH => 0, self::BASKET => 0, self::FRIEND => 60],
                9 => ['library:lib_junior_9' => 30, self::HISTORY => 30, self::FAKE => 30, 'learn:game-machines' => 30, 'learn:talk-fraud' => 0, 'library:lib_int_8' => 45, 'learn:pisa-pin' => 45, 'learn:maths-vat' => 60, self::MATCH => 60, self::BASKET => 0, self::NEW_YORK => 0, self::LONDON => 0],
                10 => ['library:lib_junior_10' => 30, 'learn:maths-currency' => 30, self::JOURNEY => 30, self::GIFT => 30, 'learn:maths-pisa' => 45, 'learn:game-routes' => 60, 'learn:game-swan' => 0, 'task:task_32' => 0, self::BASKET => 60, self::MATCH => 0, self::LONDON => 0, self::PRICES => 0, 'learn:news-bias-2' => 30],
            ],
            // five months, and a sixth one for the schools that have it
            self::HALF => [
                1 => [self::FUND => 30, self::FRIEND => 30, 'library:lib_junior_1' => 45, 'learn:pisa-phonepay' => 60, self::BASKET => 45, 'learn:talk-account' => 0, self::NEW_YORK => 0],
                2 => ['library:lib_junior_2' => 30, 'task:task_1' => 30, 'learn:maths-change' => 30, self::PARIS => 30, 'learn:maths-round' => 45, 'task:task_19' => 45, self::MATCH => 30, 'learn:pisa-budget' => 60, 'learn:talk-match' => 0, self::BASKET => 0],
                3 => ['library:lib_junior_7' => 30, self::CHARGES => 30, 'learn:talk-jacket' => 0, 'learn:maths-percent' => 45, 'learn:maths-discount' => 45, self::BASKET => 60, 'learn:pisa-bills' => 60, 'library:lib_junior_8' => 0, self::FRIEND => 0],
                4 => ['library:lib_junior_5' => 30, 'task:task_31' => 30, self::ALPS => 30, self::CANADA => 30, 'learn:maths-interest' => 45, 'learn:maths-goal' => 45, 'learn:game-hours' => 30, 'library:lib_junior_6' => 60, 'task:task_4' => 60, 'learn:talk-party' => 0, 'learn:game-pact' => 0, 'learn:pisa-saving' => 0, 'library:lib_junior_4' => 0],
                5 => ['library:lib_junior_9' => 30, self::FAKE => 30, self::HISTORY => 30, 'learn:game-routes' => 45, 'learn:maths-currency' => 30, self::MATCH => 60, 'task:task_32' => 45, 'library:lib_int_8' => 60, 'learn:pisa-pin' => 0, 'learn:pisa-prices' => 0, self::PRICES => 0, 'learn:game-stop' => 0, 'learn:game-swan' => 0, 'learn:news-bias-1' => 30],
                6 => ['library:lib_junior_10' => 30, self::GIFT => 30, 'library:lib_junior_3' => 45, 'learn:game-cost' => 60, 'learn:game-later' => 30, 'learn:talk-fraud' => 0, 'learn:maths-statement' => 60, self::BASKET => 30, 'task:task_24' => 0, 'learn:maths-pisa' => 0, 'learn:game-machines' => 0, self::JOURNEY => 0, 'learn:news-line-1' => 0],
            ],
        ],
        2 => [
            self::FIRST => [
                1 => [self::FUND => 30, self::FRIEND => 30, 'library:task_5' => 45, 'learn:pisa-phonepay' => 60, self::BASKET => 45, 'learn:talk-account' => 0, self::NEW_YORK => 0],
                2 => ['task:task_1' => 30, 'library:task_1' => 30, self::MATCH => 30, 'learn:pisa-budget' => 45, self::HISTORY => 60, self::BASKET => 0, self::FRIEND => 0],
                3 => ['task:task_2' => 30, 'library:task_2' => 30, 'task:task_19' => 30, 'learn:pisa-prices' => 45, self::PRICES => 45, 'learn:talk-party' => 0, 'learn:maths-unit' => 60, 'learn:game-domino' => 60, 'library:lib_rookie_3' => 0, self::PARIS => 0],
                4 => ['library:task_3' => 30, 'task:task_25' => 30, self::TOKYO => 45, self::LONDON => 45, self::MATCH => 45, 'learn:pisa-saving' => 60, 'learn:maths-goal' => 0, 'library:lib_rookie_2' => 0, self::FRIEND => 0],
                5 => ['task:task_3' => 30, 'library:task_4' => 30, 'learn:maths-part' => 30, 'learn:maths-discount' => 45, self::ALPS => 45, self::CANADA => 45, 'learn:pisa-secondhand' => 60, self::BASKET => 0, 'task:task_21' => 0, 'learn:news-bias-1' => 30],
                6 => ['library:task_6' => 30, 'learn:game-monthly' => 30, 'learn:game-hours' => 30, 'learn:talk-jacket' => 0, 'learn:maths-vat' => 45, self::FAKE => 45, self::JOURNEY => 45, 'learn:pisa-invoices' => 60, 'task:task_20' => 0, self::FRIEND => 0],
                7 => ['library:task_8' => 30, 'learn:maths-statement' => 30, self::CHARGES => 30, 'library:lib_rookie_4' => 45, self::BASKET => 45, 'library:lib_rookie_5' => 60, 'learn:game-swan' => 0, 'learn:game-routes' => 0, 'task:task_24' => 0, 'task:task_23' => 0, 'learn:news-line-1' => 30],
                8 => ['task:task_4' => 30, 'library:task_7' => 30, 'learn:game-cost' => 30, self::FRIEND => 30, 'learn:pisa-bills' => 45, 'learn:pisa-print' => 60, 'learn:talk-match' => 0, self::MATCH => 0, self::BASKET => 0, self::HISTORY => 0, self::PRICES => 0],
                9 => ['task:task_32' => 30, self::PARIS => 30, self::NEW_YORK => 30, 'learn:game-pact' => 30, 'learn:talk-card' => 0, 'learn:maths-pisa' => 45, 'learn:pisa-phone' => 60, self::MATCH => 60, self::PRICES => 0, self::TOKYO => 0, self::JOURNEY => 0],
                10 => ['learn:game-routes' => 60, 'learn:game-domino' => 0, 'learn:pisa-receipts' => 45, self::BASKET => 60, 'learn:game-machines' => 0, self::MATCH => 0, self::GIFT => 0, self::LONDON => 0, 'learn:news-bias-2' => 30],
            ],
            self::PISA => [
                1 => ['learn:pisa-statement' => 30, 'library:lib_rookie_1' => 30, self::FRIEND => 30, 'learn:game-later' => 45, 'task:task_22' => 60, self::MATCH => 60, 'learn:talk-account' => 0, self::BASKET => 0, 'task:task_24' => 0],
                2 => ['learn:maths-pay' => 30, 'library:lib_int_14' => 30, 'learn:game-tariff' => 45, 'task:task_28' => 60, self::PARIS => 60, self::NEW_YORK => 60, self::FRIEND => 0, self::HISTORY => 0, 'learn:news-line-2' => 0],
                3 => ['learn:maths-bands' => 30, 'learn:pisa-pay' => 30, self::TOKYO => 30, self::LONDON => 30, 'learn:talk-lost' => 0, 'library:lib_int_3' => 45, 'learn:game-domino' => 45, 'learn:maths-index' => 60, self::BASKET => 60, 'learn:maths-goal' => 0],
                4 => ['library:lib_int_12' => 30, 'learn:pisa-loans' => 30, self::PRICES => 30, self::JOURNEY => 30, 'learn:maths-loan' => 45, self::MATCH => 45, 'learn:game-patent' => 60, 'task:task_27' => 0, self::FRIEND => 0],
                5 => ['learn:news-election' => 30, 'learn:maths-cost' => 30, 'learn:pisa-passes' => 30, self::FRIEND => 45, 'learn:pisa-total' => 45, self::BASKET => 60, 'learn:game-machines' => 60, self::GIFT => 0, 'learn:talk-match' => 0, 'task:task_21' => 0, self::ALPS => 0],
                6 => ['library:lib_int_11' => 30, 'learn:maths-excess' => 30, 'learn:talk-bike' => 0, 'learn:game-mine' => 45, 'library:lib_int_13' => 60, self::CHARGES => 60, 'task:task_26' => 0, self::HISTORY => 0],
                7 => ['learn:pisa-insurance' => 30, 'library:lib_int_8' => 30, self::FRIEND => 30, 'learn:pisa-pin' => 45, self::MATCH => 45, 'learn:game-domino' => 60, 'learn:game-pact' => 0, 'task:task_29' => 0, self::PARIS => 0, self::LONDON => 0],
                8 => ['library:lib_int_10' => 30, 'learn:pisa-risk' => 30, self::BASKET => 0, 'learn:game-share' => 45, 'learn:pisa-online' => 60, self::ALPS => 60, self::CANADA => 60, 'learn:maths-shares' => 0, 'task:task_30' => 0, 'learn:news-bias-3' => 30],
                9 => ['learn:maths-compound' => 30, 'learn:pisa-scams' => 30, self::HISTORY => 30, self::FAKE => 30, 'learn:talk-fraud' => 0, 'library:lib_int_4' => 45, 'learn:game-domino' => 45, 'task:task_17' => 60, self::MATCH => 60, 'learn:game-swan' => 0, self::BASKET => 0],
                // Daniel, 2026-12-29: «libertad financiera ... se tendría que añadir al segundo año ... al final»
                10 => ['learn:game-freedom' => 30, 'learn:pisa-debt' => 45, 'task:task_7' => 60, self::FRIEND => 60, self::BASKET => 0, 'learn:game-routes' => 0, self::LONDON => 0, 'learn:news-bias-4' => 0],
            ],
            self::ONLY => [
                1 => [self::FUND => 30, self::FRIEND => 30, 'library:task_5' => 45, self::BASKET => 45, 'learn:maths-discount' => 60, 'learn:talk-account' => 0, self::NEW_YORK => 0, 'learn:maths-change' => 0],
                2 => ['task:task_1' => 30, 'library:task_1' => 30, self::MATCH => 30, 'learn:talk-party' => 0, 'learn:pisa-budget' => 30, 'learn:pisa-phonepay' => 45, 'learn:maths-unit' => 60, self::HISTORY => 60, self::FAKE => 60, 'task:task_19' => 0, self::FRIEND => 0],
                3 => ['task:task_2' => 30, 'library:lib_rookie_3' => 30, 'learn:maths-pay' => 30, self::FRIEND => 30, 'learn:pisa-prices' => 45, 'learn:game-later' => 60, 'library:task_2' => 0, 'library:lib_rookie_1' => 0, 'task:task_22' => 0, 'task:task_21' => 0],
                4 => ['library:lib_int_14' => 30, 'learn:maths-cost' => 30, 'learn:maths-bands' => 45, self::ALPS => 0, self::CANADA => 0, 'learn:game-pact' => 60, 'learn:game-routes' => 0, 'task:task_28' => 0, 'task:task_25' => 0, self::MATCH => 0, 'learn:news-bias-1' => 45],
                5 => ['learn:pisa-pay' => 30, 'library:task_4' => 30, self::PARIS => 30, self::NEW_YORK => 30, 'learn:talk-jacket' => 0, self::MATCH => 45, 'learn:pisa-total' => 60, self::BASKET => 60, 'learn:maths-part' => 0, 'library:lib_rookie_2' => 0],
                6 => ['learn:pisa-passes' => 30, 'learn:maths-loan' => 30, 'learn:game-hours' => 30, 'learn:maths-compound' => 45, self::TOKYO => 45, self::LONDON => 45, 'learn:game-machines' => 60, 'library:lib_int_12' => 0, 'task:task_27' => 0, 'learn:pisa-saving' => 0],
                7 => ['library:task_8' => 30, 'learn:pisa-loans' => 30, self::FRIEND => 30, 'learn:pisa-debt' => 45, self::MATCH => 0, 'learn:maths-statement' => 60, self::BASKET => 60, 'learn:talk-lost' => 0, 'task:task_24' => 0, 'library:lib_rookie_5' => 0, 'learn:news-line-1' => 30],
                8 => ['library:lib_int_8' => 30, self::CHARGES => 30, 'learn:talk-fraud' => 0, 'learn:pisa-pin' => 45, 'learn:pisa-statement' => 60, 'learn:game-domino' => 60, 'learn:game-swan' => 0, 'learn:pisa-print' => 0, 'task:task_29' => 0, self::BASKET => 0],
                9 => ['library:lib_int_11' => 30, 'learn:pisa-scams' => 30, self::PRICES => 30, self::JOURNEY => 30, 'learn:game-cost' => 45, 'learn:game-patent' => 0, 'learn:pisa-insurance' => 60, self::MATCH => 60, 'learn:talk-bike' => 0, 'learn:maths-excess' => 0, 'learn:game-tariff' => 0, 'library:lib_int_10' => 0, 'learn:news-election' => 0],
                10 => [self::GIFT => 0, 'learn:maths-pisa' => 45, 'learn:pisa-risk' => 60, self::BASKET => 60, 'learn:game-freedom' => 0, 'learn:game-routes' => 0, self::FRIEND => 0, self::LONDON => 0, 'learn:news-bias-2' => 30],
            ],
            // the last one is the exam's: with five months, the fifth is left out
            self::HALF => [
                1 => [self::FUND => 30, self::FRIEND => 30, 'library:task_5' => 45, 'learn:pisa-phonepay' => 60, self::BASKET => 45, 'learn:talk-account' => 0, self::NEW_YORK => 0],
                2 => ['task:task_2' => 30, 'learn:pisa-budget' => 60, 'task:task_1' => 30, 'library:lib_rookie_3' => 30, 'learn:pisa-prices' => 45, self::MATCH => 30, 'learn:talk-party' => 0, 'library:task_1' => 0, 'learn:maths-unit' => 0, 'learn:maths-discount' => 0, 'learn:maths-part' => 0],
                3 => ['library:lib_rookie_1' => 30, self::PRICES => 30, self::TOKYO => 30, 'learn:talk-jacket' => 0, 'learn:maths-pay' => 45, 'learn:maths-bands' => 45, 'learn:game-tariff' => 60, 'learn:pisa-pay' => 0, 'library:lib_int_14' => 0, 'task:task_32' => 0, 'library:task_4' => 0],
                4 => ['library:task_8' => 30, self::CHARGES => 30, self::GIFT => 30, 'library:lib_int_12' => 45, 'learn:game-later' => 30, 'learn:game-patent' => 60, 'learn:pisa-loans' => 60, 'learn:maths-loan' => 0, 'learn:maths-compound' => 0, 'task:task_24' => 0],
                5 => ['library:lib_int_11' => 30, self::BASKET => 30, self::PARIS => 0, self::LONDON => 0, 'learn:maths-excess' => 45, 'learn:game-hours' => 30, 'learn:pisa-insurance' => 60, 'learn:talk-bike' => 0, 'learn:maths-statement' => 0, 'library:lib_rookie_2' => 0, self::FRIEND => 0, 'learn:news-bias-1' => 30],
                6 => [self::FAKE => 30, self::HISTORY => 30, 'learn:talk-fraud' => 0, 'library:lib_int_8' => 45, 'learn:game-cost' => 60, self::MATCH => 0, 'learn:pisa-pin' => 60, 'learn:maths-pisa' => 0, 'learn:pisa-scams' => 0, 'learn:game-pact' => 0, 'learn:game-machines' => 0, 'learn:game-swan' => 0, 'learn:game-routes' => 0, 'learn:news-line-1' => 0],
            ],
        ],
    ];

    /** A level's courses: course => name. */
    public static function names(int $levelOrder): array
    {
        return array_map(fn ($course) => $course[0], self::COURSES[$levelOrder] ?? []);
    }

    /** What a course is, in a line. */
    public static function about(int $levelOrder, string $course): string
    {
        return self::COURSES[$levelOrder][$course][1] ?? '';
    }

    /** The one asked for if the level has it; if not, the first one. */
    public static function of(int $levelOrder, ?string $course): string
    {
        return isset(self::COURSES[$levelOrder][(string) $course]) ? (string) $course : self::FIRST;
    }

    /**
     * A month of a course for so many minutes a month: activity => required|optional, in the order they are done.
     * It always has the Optional ones that the Platinum badge needs: with fewer, nobody in the class could win it.
     * $simple: for a class that reads in simple words or mixed with English (TALKS).
     */
    public static function month(int $levelOrder, string $course, int $n, int $minutes, bool $simple = false): array
    {
        $month = array_map(fn (int $from) => $from && $from <= $minutes ? 'required' : 'optional', self::MONTHS[$levelOrder][$course][$n] ?? []);
        if ($simple && ($instead = self::TALKS[$levelOrder][$course][$n] ?? null)) {
            foreach ($month as $code => $place) {
                $month[$code] = self::isTalk($code) ? 'required' : (in_array($code, $instead, true) ? 'optional' : $place);
            }
        }
        if ($month) {
            $month[self::CITY[($n - 1) % count(self::CITY)]] = 'optional';
        }
        $missing = $month ? BadgeCalculatorService::OPTIONAL_THRESHOLDS['PLATINUM'] - count(array_keys($month, 'optional', true)) : 0;
        for ($i = 3 * ($n - 1); $missing > 0; $i++) {
            $code = self::MORE[$i % count(self::MORE)];
            if (!isset($month[$code])) {
                $month[$code] = 'optional';
                $missing--;
            }
        }

        return $month;
    }

    /** Whether an activity is something to play or to do, and not a lesson or its questions: a visit with none of them is all theory. */
    public static function isPlayed(string $code): bool
    {
        return in_array($code, self::PLAYED, true) || str_starts_with($code, 'mission:') || str_starts_with($code, 'learn:game-') || str_starts_with($code, 'learn:news-') || self::isTalk($code);
    }

    /** A conversation of the Language School: two people talk and the student decides what happens. */
    private static function isTalk(string $code): bool
    {
        return str_starts_with($code, 'learn:talk-');
    }

    /** The months of a course whose conversation is Required for a class that reads in simple words or mixed with English. @return int[] */
    public static function talksIn(int $levelOrder, string $course): array
    {
        return array_keys(self::TALKS[$levelOrder][$course] ?? []);
    }

    /** The months of a course with a Spending activity. @return int[] */
    public static function spendingIn(string $course): array
    {
        return self::SPENDING[$course] ?? self::SPENDING[self::FIRST];
    }

    /** The months of a course with a donation. @return int[] */
    public static function donationIn(string $course): array
    {
        return $course === self::HALF ? self::DONATIONS_HALF : self::DONATIONS;
    }

    /** A course's last month with activities. */
    public static function last(int $levelOrder, string $course): int
    {
        return max(array_keys(self::MONTHS[$levelOrder][$course] ?? [0 => []]));
    }

    /**
     * Which months of the course a class's next months are, after the ones it has had. If the school year ends before
     * the course does, the last one is the course's last all the same: it has less in it, because of the final exam.
     *
     * @return int[]
     */
    public static function numbers(int $levelOrder, string $course, int $months, int $after = 0): array
    {
        $numbers = $months > 0 ? range($after + 1, $after + $months) : [];
        if ($after + $months > 1 && self::hasExam($levelOrder) && $numbers && end($numbers) < self::last($levelOrder, $course)) {
            $numbers[$months - 1] = self::last($levelOrder, $course);
        }

        return $numbers;
    }

    /** The course for a class that begins with so many class months left in its school year. */
    public static function suggested(int $levelOrder, int $months): string
    {
        return $months <= self::HALF_MONTHS ? self::of($levelOrder, self::HALF) : self::FIRST;
    }

    /** Whether the course's last month has the level's final exam: the Junior's is for a class that stays a second year. */
    public static function hasExam(int $levelOrder): bool
    {
        return $levelOrder > 1;
    }

    /** Whether the class opens its accounts in the course's first month. */
    public static function isNew(string $course): bool
    {
        return in_array($course, self::NEW, true);
    }
}
