<?php

namespace App\Support;

/**
 * What a student learns by playing and practising, one activity each (Daniel, 2026-12-25): the Holistonomy
 * games («puedes presentarlo como juegos con sus nombres»), the maths lessons («matemáticas por niveles para
 * saber resolver las actividades»), the graphs of the IB economics course, the PISA practice by topic and - since
 * 2026-12-28 - the conversations about money of the Language School (App\Support\Talks) and, since the 29th, the four visits
 * to the city (App\Support\CityVisits), the two activities of the investments (App\Support\MarketNews) and the Kiosk's
 * newspapers (App\Support\Kiosk).
 *
 * A key ("game-domino", "maths-percent", "graphs-2_1") is also the title of the activity on the class's
 * calendar, where App\Services\LearningActivities puts it; its name in each language is in lang/<locale>/
 * learning.php (the graphs' are their topics', in graphs.php; the PISA rounds', in pisa_rounds.php). An activity is
 * made of pieces and is done after some of them: three rows of dominoes, the exercises of a lesson, some questions
 * about a topic's graphs, the two activities of a PISA round.
 */
class Learning
{
    public const KINDS = ['game', 'maths', 'graphs', 'pisa', 'talk', 'city', 'invest', 'news'];

    /** key => [the levels it is for (grade_levels.sort_order), minutes, how many pieces make it done, its picture] */
    private const GAMES = [
        'game-domino' => [[1, 2, 3, 4, 5], 6, 3, 'game-domino'],
        'game-routes' => [[1, 2, 3, 4, 5], 8, 2, 'game-routes'],
        'game-tariff' => [[3, 4, 5], 8, 3, 'game-tariff'],
        'game-share' => [[3, 4, 5], 8, 4, 'chip'],
        'game-patent' => [[3, 4, 5], 8, 3, 'game-patent'],
        'game-mine' => [[3, 4, 5], 10, 1, 'ore'],
        'game-pact' => [[1, 2, 3, 4, 5], 12, 1, 'game-pact'],
        'game-hours' => [[1, 2, 3, 4, 5], 8, 1, 'game-hours'],
        'game-cost' => [[1, 2, 3, 4, 5], 8, 1, 'game-cost'],
        // vandalism without a vote (App\Support\Cases): the Junior's bill and the Economist's proof
        'game-stop' => [[1], 7, 1, 'game-stop'],
        'game-proof' => [[5], 8, 1, 'game-proof'],
        // sets up a purchase in the bank (App\Services\MonthlyPurchase): from the Intermediate on, that money is for saving
        'game-monthly' => [[1, 2], 6, 1, 'game-monthly'],
        'game-later' => [[1, 2, 3, 4, 5], 10, 1, 'game-later'],
        // for a Rookie, only when their class has it: at the end of the second year (App\Support\AutomationCourses)
        'game-freedom' => [[3, 4, 5], 7, 1, 'game-freedom'],
        'game-bubble' => [[3, 4, 5], 6, 1, 'game-bubble'],
        'game-machines' => [[1, 2, 3, 4, 5], 8, 1, 'game-machines'],
        'game-swan' => [[1, 2, 3, 4, 5], 12, 1, 'game-swan'],
    ];

    /** The parts of Holistonomy's menu (named in holistonomy.parts) and the games of each. */
    public const PARTS = [
        'world' => ['game-domino', 'game-routes', 'game-tariff', 'game-mine'],
        'firms' => ['game-share', 'game-patent', 'game-pact', 'game-machines'],
        'choose' => ['game-hours', 'game-cost', 'game-monthly'],
        'future' => ['game-later', 'game-freedom', 'game-bubble', 'game-swan'],
        'city' => ['game-stop', 'game-proof'],
    ];

    /** The investments', from the Intermediate: key => [minutes, icon]. The news is another one every quarter or every month. */
    private const INVEST = ['invest-start' => [7, '🧺'], 'invest-news' => [4, '📰']];

    private static ?array $all = null;

    /** @return array<string, object{key: string, kind: string, levels: int[], minutes: int, needs: int, picture: ?string}> */
    public static function all(?string $kind = null): array
    {
        // the calendar asks for them once per event; each one gets its own, that pages write on
        $some = array_map(fn ($one) => clone $one, array_filter(self::catalogue(), fn ($one) => !$kind || $one->kind === $kind));
        if (!$kind || $kind === 'pisa') {
            // a round is as long as the activities the admin has on; with none, it isn't there
            $on = PisaRounds::levels();
            foreach ($some as $key => $one) {
                if ($one->kind === 'pisa' && !$one->needs = count($on[substr($key, 5)] ?? [])) {
                    unset($some[$key]);
                }
            }
        }

        return $some;
    }

    private static function catalogue(): array
    {
        return self::$all ??= self::make();
    }

    private static function make(): array
    {
        $all = [];
        foreach (self::GAMES as $key => [$levels, $minutes, $needs, $picture]) {
            $all[$key] = (object) ['key' => $key, 'kind' => 'game', 'levels' => $levels, 'minutes' => $minutes, 'needs' => $needs,
                'picture' => PlacePicture::url('holistonomy', $picture)];
        }
        foreach (Maths::all() as $slug => $lesson) {
            $all['maths-' . $slug] = (object) ['key' => 'maths-' . $slug, 'kind' => 'maths', 'levels' => $lesson->levels, 'minutes' => $lesson->minutes,
                'needs' => Maths::EXERCISES, 'picture' => Icon::url($lesson->icon)];
        }
        $picture = Icon::url('📈');
        foreach (Graphs::topics() as $topic) {
            $all['graphs-' . $topic] = (object) ['key' => 'graphs-' . $topic, 'kind' => 'graphs', 'levels' => [4, 5], 'minutes' => 6, 'needs' => Graphs::NEEDS, 'picture' => $picture];
        }
        foreach (PisaRounds::all() as $round => $one) {
            $all['pisa-' . $round] = (object) ['key' => 'pisa-' . $round, 'kind' => 'pisa', 'levels' => [1, 2, 3, 4, 5], 'minutes' => $one->minutes,
                'needs' => count($one->titles), 'picture' => Icon::url($one->icon)];
        }
        foreach (Talks::keys() as $scene) {
            $all['talk-' . $scene] = (object) ['key' => 'talk-' . $scene, 'kind' => 'talk', 'levels' => [1, 2, 3, 4, 5], 'minutes' => 5,
                'needs' => Talks::ASKS, 'picture' => PlacePicture::url('language-school', $scene . '-s')];
        }
        foreach (CityVisits::KEYS as $key => [$minutes, $icon]) {
            $all[$key] = (object) ['key' => $key, 'kind' => 'city', 'levels' => [1, 2, 3, 4, 5], 'minutes' => $minutes, 'needs' => 1, 'picture' => Icon::url($icon)];
        }
        foreach (Kiosk::keys() as $name) {
            $all['news-' . $name] = (object) ['key' => 'news-' . $name, 'kind' => 'news', 'levels' => [1, 2, 3, 4, 5], 'minutes' => 5,
                'needs' => count(Kiosk::pieces($name)), 'picture' => PlacePicture::url('kiosk', strtok($name, '-'))];
        }
        $all['news-election'] = (object) ['key' => 'news-election', 'kind' => 'news', 'levels' => [1, 2, 3, 4, 5], 'minutes' => 7,
            'needs' => count(Kiosk::CAMPAIGN) + 1, 'picture' => PlacePicture::url('kiosk', 'election')];
        foreach (self::INVEST as $key => [$minutes, $icon]) {
            $all[$key] = (object) ['key' => $key, 'kind' => 'invest', 'levels' => [3, 4, 5], 'minutes' => $minutes, 'needs' => 1, 'picture' => Icon::url($icon)];
        }

        return $all;
    }

    public static function get(?string $key): ?object
    {
        if (!$one = self::catalogue()[(string) $key] ?? null) {
            return null;
        }
        $one = clone $one;
        if ($one->kind === 'pisa' && !$one->needs = PisaRounds::items(substr($key, 5))->count()) {
            return null;
        }

        return $one;
    }

    /** Whether a calendar title is one of these. */
    public static function is(?string $title): bool
    {
        return (bool) preg_match('/^(' . implode('|', self::KINDS) . ')-/', (string) $title);
    }

    /** Its own name: "The domino effect". */
    public static function name(string $key): string
    {
        return __(self::nameKey($key));
    }

    private static function nameKey(string $key): string
    {
        [$kind, $name] = explode('-', $key, 2);

        return match ($kind) {
            'graphs' => 'graphs.topics.' . $name,
            'pisa' => 'pisa_rounds.names.' . $name,
            default => 'learning.names.' . $key,
        };
    }

    /** Its name on the calendar and the boards, with the place it is in: "Holistonomy: The domino effect". */
    public static function title(string $key): string
    {
        [$kind] = explode('-', $key, 2);

        return isset(self::catalogue()[$key]) ? Hybrid::text('learning.title.' . $kind, fn ($locale) => ['name' => __(self::nameKey($key), [], $locale)]) : $key;
    }

    /** What the student does in it, in one line. */
    public static function what(string $key): string
    {
        [$kind] = explode('-', $key, 2);

        return __('learning.what.' . (in_array($kind, ['graphs', 'pisa'], true) ? $kind : $key));
    }

    public static function url(string $key): ?string
    {
        $one = self::get($key);

        return match (optional($one)->kind) {
            'game' => route('holistonomy.game', substr($key, 5)),
            'maths' => route('academy.maths.lesson', substr($key, 6)),
            'graphs' => route('academy.graphs.topic', substr($key, 7)),
            'pisa' => route('pisa.round', substr($key, 5)),
            'talk' => route('academy.talks.talk', substr($key, 5)),
            'city' => CityVisits::url($key),
            'invest' => route('invest.' . substr($key, 7)),
            'news' => $key === 'news-election' ? route('kiosk.election') : route('kiosk.play', substr($key, 5)),
            default => null,
        };
    }

    /** The pieces a page may say are done; the maths, the graphs and PISA say it themselves, once the server has marked them. */
    public static function pieces(string $key): array
    {
        if (str_starts_with($key, 'talk-')) {
            // the three decisions of a conversation
            return array_map('strval', range(1, Talks::ASKS));
        }
        if (str_starts_with($key, 'news-')) {
            // the vote itself is App\Services\Elections'
            return $key === 'news-election' ? Kiosk::CAMPAIGN : Kiosk::pieces(substr($key, 5));
        }

        return match ($key) {
            'game-domino' => Dominoes::keys(),
            'game-routes' => TradeRoutes::keys(),
            'game-tariff' => Tariffs::keys(),
            'game-share' => Shares::keys(),
            'game-patent' => Patents::keys(),
            'game-monthly' => [], // done when the bank has the order (HolistonomyController::order)
            default => ['end'],
        };
    }
}
