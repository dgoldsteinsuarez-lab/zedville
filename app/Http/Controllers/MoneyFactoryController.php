<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\CurrencyExchange;
use App\Models\EasyActivity;
use App\Models\User;
use App\Services\BadgeCalculatorService;
use App\Services\CurrencyExchangeService;
use App\Services\EasyActivityService;
use App\Services\LedgerService;
use App\Services\MoneyFactory\Activities;
use App\Services\MoneyFactory\BanknoteJourney;
use App\Services\ParticipationService;
use App\Support\BankLevel;
use App\Support\CameFrom;
use App\Support\Hybrid;
use App\Support\Money;
use App\Support\PlacePicture;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

/**
 * The Money Factory in Financial Square (Daniel, 2026-11-02: "anunciar que
 * Zedville es la capital del mismo país llamado Zedland. En la capital se
 * imprime el dinero ... en la página inicial, simplemente, explicar qué es el
 * dinero y por qué se imprime dinero"). The first page: what money is, why
 * it's printed and how a banknote is made, and the currency exchange with its
 * live board. Two pages apart: the money supply (M1, M2, M3 - for the
 * advanced levels) and what too little or too much money does, with charts.
 * A hybrid class is only informed, not told why ("para clases híbridas, no es
 * necesario explicar, solo informar").
 */
class MoneyFactoryController extends Controller
{
    public function index(Request $request, EasyActivityService $easy)
    {
        $user = $request->user();
        $account = BankAccount::where('student_id', $user->id)->first();
        $missions = $easy->forStudent($user);
        $exchanges = $missions->where('type', 'currency_exchange')->where('done', false)->values();

        return view('education.money-factory.index', [
            'board' => CurrencyExchangeService::board(),
            'hasAccount' => (bool) $account,
            'balance' => $account ? LedgerService::currentBalance($user->id) : 0.0,
            // the missions to choose from (one is enough), and the ones that are extra: Optional, or left once one is done
            'choose' => $missions->filter(fn ($m) => !$m->done && !$m->extra && $m->position === 'required')->values(),
            'more' => $missions->filter(fn ($m) => !$m->done && ($m->extra || $m->position === 'optional'))->values(),
            'missionDone' => $easy->missionDone($user),
            'tasks' => $exchanges,
            'guessed' => $exchanges->filter(fn ($m) => Cache::has(self::guessKey($user, $m)))->pluck('id')->values(),
            'scene' => self::scene(BankLevel::advanced($user), Hybrid::on()),
            'journeyTask' => $missions->firstWhere('type', 'mf_journey'),
            'serial' => BanknoteJourney::serialFor((int) $user->id),
            'task' => (int) $request->query('task'),
            'history' => CurrencyExchange::where('user_id', $user->id)->latest('id')->limit(5)->get(),
            'advanced' => BankLevel::advanced($user),
            'hybrid' => Hybrid::on(),
            'money' => Money::style(),
            'now' => now()->getTimestamp(), // the board runs on the server's clock
            // Finish: a mission of the class, to the Dashboard and what is left to do; else, back to where the student came from
            'finishTo' => $missions->contains(fn ($m) => !$m->done) ? route('dashboard') : CameFrom::url($request, route('dashboard'), ['/education/money-factory']),
        ]);
    }

    /**
     * The places of the Money Factory's picture (Daniel, 2026-11-02: "me gustaría
     * hacerlo más visual ... la información sobre el dinero puede darse tras pinchar
     * sobre una moneda ... el tablón de cambios de divisas, a la izquierda arriba, o
     * una factoría que hace el dinero ... si el cursor pasa por un sitio darle la
     * posibilidad de abrirlo"): where each is on the picture (% across, % down),
     * its icon, and what it opens - a window (what, why, how), a part of the page
     * or a page apart. The pages apart are for the levels that have them, not for
     * hybrid classes. Each mark sits on a corner of its place, not over it. The
     * numbers fit the picture of 2026-12-22 (tools/pictures, money-factory.js): a
     * new picture needs them moved.
     */
    private const SPOTS = [
        'board' => [29.5, 15, '💱', 'money.exchange_title', '#exchange'],
        'coin' => [9.5, 45, '💰', 'money.what_title', 'what'],
        'factory' => [31.5, 39.5, '🏭', 'money.how_title', 'how'],
        'president' => [71, 45, '👩‍💼', 'money.president', 'why'],
        'scanner' => [54.5, 75, '🔎', 'money_tasks.journey.title', '#tracker'],
        'stall' => [96, 86, '🏷️', 'money.circulation_card', 'circulation'],
        'truck' => [57.5, 47, '🚚', 'money.enter_card', 'enter'],
        'vault' => [91, 31.5, '🔐', 'money.supply_card', 'supply'],
    ];

    /** The picture (public/images/money-factory/scene.*, or the drawing until there is one) and its places. */
    private static function scene(bool $advanced, bool $hybrid): array
    {
        $pages = ['circulation' => !$hybrid, 'enter' => $advanced && !$hybrid, 'supply' => $advanced && !$hybrid];
        $spots = [];
        foreach (self::SPOTS as $key => [$x, $y, $icon, $label, $open]) {
            if (isset($pages[$open]) && !$pages[$open]) {
                continue;
            }
            $spots[$key] = ['x' => $x, 'y' => $y, 'icon' => $icon, 'label' => __($label),
                'open' => isset($pages[$open]) ? route('education.money-factory.' . $open) : $open];
        }

        return ['spots' => $spots, 'image' => PlacePicture::url('money-factory')];
    }

    public function supply()
    {
        return view('education.money-factory.money-supply');
    }

    public function circulation()
    {
        return view('education.money-factory.circulation');
    }

    /** How money gets into the economy, and politicians who print it (advanced, 2026-11-02). */
    public function enter()
    {
        return view('education.money-factory.how-money-enters');
    }

    /** How far a guess can be from the real amount and still be right. */
    public const GUESS_RANGE = 0.10;

    /** Remembers that a student has made their guess for this month's run of an exchange mission. */
    private static function guessKey(User $user, EasyActivity $mission): string
    {
        return "exchange-guess:{$user->id}:{$mission->id}:" . now()->format('Y-m');
    }

    /**
     * The guess before an exchange mission (Daniel, 2026-12-22: "as it's too easy,
     * let them write a guess before doing the easy task, with a short help and a
     * range within it's right and get an extra point"): about how much the Zeds
     * are in the other currency. One guess per mission; within 10 % it earns a
     * participation point (while the month's 15 aren't full).
     */
    public function guess(Request $request, EasyActivityService $easy, ParticipationService $points)
    {
        $data = $request->validate(['task' => ['required', 'integer'], 'guess' => ['required', 'numeric', 'min:0']],
            ['task.*' => __('money.error'), 'guess.*' => __('money.guess_number')]);
        $user = $request->user();
        $mission = $easy->forStudent($user, 'currency_exchange')->firstWhere('id', (int) $data['task']) ?? abort(404);

        $real = CurrencyExchangeService::quote($mission->currency(), (float) $mission->min_amount)['foreign'];
        $right = abs((float) $data['guess'] - $real) <= $real * self::GUESS_RANGE;
        $first = Cache::add(self::guessKey($user, $mission), true, now()->addMonth());
        $point = $right && $first && !$mission->done && $points->award((int) $user->id, 'exchange_guess', (string) $mission->id);

        return response()->json([
            'right' => $right,
            'point' => $point,
            'text' => __($right ? ($point ? 'money.guess_right_point' : 'money.guess_right') : 'money.guess_wrong',
                ['foreign' => self::foreign($real, $mission->currency())]),
        ]);
    }

    public function exchange(Request $request)
    {
        $range = __('money.amount_range', ['min' => zeds(CurrencyExchangeService::MIN), 'max' => zeds(CurrencyExchangeService::MAX)]);
        $data = $request->validate([
            'currency' => ['required', Rule::in(array_keys(CurrencyExchangeService::ECB_RATES))],
            'amount' => ['required', 'numeric', 'min:' . CurrencyExchangeService::MIN, 'max:' . CurrencyExchangeService::MAX],
            'at' => ['nullable', 'integer'], // the second of the rate the student confirmed
        ], ['amount.*' => $range, 'currency.*' => __('money.error'), 'at.*' => __('money.error')]);

        $user = $request->user();
        if (!BankAccount::where('student_id', $user->id)->exists()) {
            return response()->json(['message' => __('money.no_account')], 422);
        }
        $at = isset($data['at']) ? Carbon::createFromTimestamp((int) $data['at']) : null;
        $exchange = CurrencyExchangeService::exchange($user, $data['currency'], round((float) $data['amount'], 2), $at);
        if (!$exchange) {
            return response()->json(['message' => __('money.not_enough')], 422);
        }

        $easy = app(EasyActivityService::class);

        return response()->json([
            'text' => __('money.done_text', [
                'foreign' => self::foreign($exchange->foreign_amount, $exchange->currency),
                'total' => zeds($exchange->zeds + $exchange->commission),
            ]),
            'balance' => LedgerService::currentBalance($user->id),
            'line' => [
                'date' => $exchange->created_at->locale(app()->getLocale())->shortDay(),
                'zeds' => zeds($exchange->zeds),
                'foreign' => self::foreign($exchange->foreign_amount, $exchange->currency),
            ],
            'done' => $easy->forStudent($user, 'currency_exchange')->where('done', true)->pluck('id')->values(),
            'missionDone' => $easy->missionDone($user),
        ]);
    }

    /** Each stop's picture on the tracker. */
    private const STOP_ICONS = [
        'factory' => '🏭', 'central' => '🏛️', 'bank' => '🏦', 'machine' => '🏧', 'person' => '🧑', 'you' => '⭐',
        'bakery' => '🥖', 'supermarket' => '🛒', 'city-mall' => '🛍️', 'bus-station' => '🚌', 'restaurants' => '🍽️',
        'sports-center' => '⚽', 'gas-station' => '⛽',
    ];

    /**
     * The banknote tracker (Daniel, 2026-11-02): a serial number's month, stop by
     * stop. For the student's own note, the questions too (without the answers).
     */
    public function tracker(Request $request, EasyActivityService $easy)
    {
        $serial = BanknoteJourney::normalize($request->query('serial'));
        if (!$serial) {
            return response()->json(['message' => __('money_tasks.journey.invalid')], 422);
        }
        $user = $request->user();
        $own = $serial === BanknoteJourney::serialFor((int) $user->id);
        $task = $own ? $easy->forStudent($user, 'mf_journey')->first() : null;
        $stops = BanknoteJourney::stops($serial);

        return response()->json([
            'serial' => $serial,
            'title' => __('money_tasks.journey.journey_of', ['serial' => $serial]),
            'stops' => array_map(fn ($stop, $i) => [
                'icon' => self::STOP_ICONS[$stop['key']] ?? self::STOP_ICONS[$stop['kind']] ?? '•',
                'kind' => $stop['kind'],
                'name' => BanknoteJourney::label($stop),
                'date' => $stop['at']->copy()->locale(app()->getLocale())->shortDay() . ', ' . $stop['at']->format('H:i'),
                'stayed' => $stop['kind'] === 'you' ? __('money_tasks.journey.now') : __('money_tasks.journey.stayed', ['time' => BanknoteJourney::duration($stop['hours'])]),
                // how it went on to the next stop: "Paid a teacher for a private lesson."
                'passed' => BanknoteJourney::passed($stop, $stops[$i + 1] ?? null),
            ], $stops, array_keys($stops)),
            'average' => __('money_tasks.journey.average', ['time' => BanknoteJourney::average($stops)]),
            'questions' => $task ? array_map(fn ($q) => ['text' => $q['text'], 'options' => $q['options']], BanknoteJourney::questions($serial)) : [],
            'done' => (bool) ($task->done ?? false),
        ]);
    }

    /** The answers about the student's own banknote. */
    public function trackerAnswers(Request $request, EasyActivityService $easy)
    {
        $data = $request->validate(['answers' => ['required', 'array'], 'answers.*' => ['nullable', 'integer']]);
        $result = $easy->journeyAnswered($request->user(), $data['answers']);
        $wrong = count(array_filter($result['right'], fn ($ok) => !$ok));

        return response()->json($result + [
            'message' => $wrong ? trans_choice('money_tasks.some_wrong', $wrong, ['count' => $wrong]) : __('money_tasks.all_right'),
        ]);
    }

    /**
     * A Money Factory activity's page (Daniel, 2026-11-02: the ideas "en Admin,
     * bajo Money Factory, pero los alumnos lo harán en Educational Finance
     * Department"): what to look at, and the student's own questions.
     */
    public function activity(Request $request, EasyActivityService $easy, string $slug)
    {
        $type = Activities::typeOfSlug($slug) ?? abort(404);
        $user = $request->user();
        $activity = Activities::ALL[$type];
        // the bank's activity on this engine has its page in the bank, the others at the Money Factory
        $inBank = ($activity['place'] ?? null) === 'bank';
        abort_unless($inBank === $request->routeIs('bank.*'), 404);

        return view('education.money-factory.activity', [
            'back' => $inBank ? [route('bank.index'), __('money_tasks.back_to_bank')] : [route('education.money-factory'), __('money.back_to_factory')],
            'answersUrl' => route($inBank ? 'bank.activity.answers' : 'education.money-factory.activity.answers', $slug),
            'type' => $type,
            'key' => $activity['key'],
            'slug' => $slug,
            'icon' => $activity['icon'],
            'advanced' => $activity['advanced'],
            'title' => EasyActivity::where('type', $type)->first()?->studentTitle() ?? __('money_tasks.' . $activity['key'] . '.title'),
            'task' => $task = $easy->forStudent($user, $type)->first(),
            'stage' => Activities::stage($type, (int) $user->id),
            'questions' => Activities::forPage(Activities::questions($type, (int) $user->id)),
            'hybrid' => Hybrid::on(),
            'ownCounts' => $this->ownCounts($request),
            'finishTo' => $task ? route('dashboard') : CameFrom::url($request, $inBank ? route('bank.index') : route('education.money-factory')),
        ]);
    }

    /**
     * Whether an activity done on the student's own counts towards Gold: in a
     * month with no Optional activity on their class calendar (Daniel,
     * 2026-11-02: "Oro si hace otras actividades no asignadas, pero si hay
     * opcionales, no").
     */
    private function ownCounts(Request $request): bool
    {
        return app(BadgeCalculatorService::class)->getOptionalAssigned((int) $request->user()->id, now()->month, now()->year) === 0;
    }

    /** The answers to an activity's questions: right or not, why (once right), and done. */
    public function activityAnswers(Request $request, EasyActivityService $easy, string $slug)
    {
        $type = Activities::typeOfSlug($slug) ?? abort(404);
        $inBank = (Activities::ALL[$type]['place'] ?? null) === 'bank';
        abort_unless($inBank === $request->routeIs('bank.*'), 404);
        $data = $request->validate(['answers' => ['required', 'array']]);
        $result = $easy->quizAnswered($request->user(), $type, $data['answers']);
        $wrong = count(array_filter($result['right'], fn ($ok) => !$ok));
        // a hybrid class is only told right or not ("no es necesario explicar, solo informar")
        $why = Hybrid::on() ? [] : array_map(fn ($q, $ok) => $ok ? ($q['why'] ?? null) : null,
            Activities::questions($type, (int) $request->user()->id), $result['right']);
        $countsForGold = $result['own'] && $this->ownCounts($request);

        return response()->json($result + [
            'why' => $why,
            'message' => $wrong ? trans_choice('money_tasks.some_wrong', $wrong, ['count' => $wrong])
                : ($result['done'] ? __('money_tasks.all_right') : __($countsForGold ? 'money_tasks.all_right_own' : 'money_tasks.all_right_practice')),
        ]);
    }

    /** "94.96 USD" the way the student's language writes numbers. */
    public static function foreign(float $amount, string $code): string
    {
        return CurrencyExchangeService::amount($amount, $code);
    }
}
