<?php

namespace App\Support;

/**
 * The Kiosk (Daniel, 2026-12-29: «diferentes actividades para desarrollar su pensamiento crítico y reconocer sesgos y
 * manipulación»): three newspapers of Zedland, one close to each of the two parties and one that is close to none
 * («el periódico debería tener otro nombre que su partido político»), and two kinds of activities:
 *
 *  - «Is there a bias?», bias-1 to bias-5: four very short stories each. Does it lean to one side? With which trick,
 *    out of three? And then the whole picture: the figures that were missing and the story told without the trick.
 *  - «Who wrote it?», line-1 to line-3: what each party believes, and then four stories to give to their newspaper.
 *
 * The parties are invented and equally right and wrong: both newspapers use six tricks and publish three fair stories, and
 * each party has an argument and a weak point. The words are in lang/<language>/kiosk.php; here is what is the same
 * in every language. They govern the country, not the city: the Mayor is of neither.
 */
class Kiosk
{
    /** party => [its newspaper, its colour in the charts (apart for colour-blind eyes too), its sign] */
    public const PARTIES = ['opportunity' => ['free', '#D9701E', '🗝️'], 'solidarity' => ['public', '#5B4BC4', '🤲']];

    /** newspaper => its party, or null for the neutral one */
    public const PAPERS = ['free' => 'opportunity', 'public' => 'solidarity', 'daily' => null];

    public const TRICKS = ['compare', 'since', 'size', 'percent', 'axis', 'loaded', 'opinion', 'headline', 'oneside', 'onecase', 'cause', 'buried'];

    /** activity => its four stories, in order */
    public const BIAS = [
        'bias-1' => ['poverty', 'bus', 'summer', 'library'],
        'bias-2' => ['pocket', 'robberies', 'shops', 'case'],
        'bias-3' => ['doctor', 'tourists', 'salaries', 'homes'],
        'bias-4' => ['youth', 'rubbish', 'steady', 'road'],
        'bias-5' => ['everyone', 'budget', 'school', 'light'],
    ];

    public const LINE = [
        'line-1' => ['tax', 'lunch', 'trains', 'police'],
        'line-2' => ['wage', 'company', 'rent', 'grants'],
        'line-3' => ['clinic', 'fortune', 'spending', 'strike'],
    ];

    /** The steps of the elections before the vote (App\Services\Elections). */
    public const CAMPAIGN = ['campaign', 'pay', 'debate'];

    /** The debate: question => [the party whose answer uses a trick, the trick, the three to choose from]; one each. */
    public const DEBATE = ['health' => ['solidarity', 'loaded', ['loaded', 'axis', 'onecase']], 'jobs' => ['opportunity', 'size', ['buried', 'opinion', 'size']]];

    /** topic => the newspaper that wrote what is shown */
    public const TOPICS = [
        'tax' => 'free', 'lunch' => 'public', 'trains' => 'daily', 'police' => 'free',
        'wage' => 'public', 'company' => 'free', 'rent' => 'daily', 'grants' => 'public',
        'clinic' => 'free', 'fortune' => 'public', 'spending' => 'daily', 'strike' => 'daily',
    ];

    /** story => [its newspaper, its trick, the three to choose from, its chart: [unit, the values, who governed]]; a fair one has only the first */
    private const STORIES = [
        'poverty' => ['public', 'compare', ['compare', 'onecase', 'loaded'], ['%', [14, 14, 10, 11], 'ssoo']],
        'bus' => ['daily'],
        'summer' => ['free', 'cause', ['buried', 'cause', 'percent'], ['', [62000, 59000, 55000, 52000], 'ssoo']],
        'library' => ['public'],
        'pocket' => ['free', 'loaded', ['loaded', 'since', 'axis'], ['%', [4, 96]]],
        'robberies' => ['public', 'percent', ['axis', 'percent', 'buried'], ['', [1, 2]]],
        'shops' => ['free'],
        'case' => ['free', 'onecase', ['onecase', 'percent', 'since'], ['', [2, 998]]],
        'doctor' => ['public', 'since', ['cause', 'loaded', 'since'], ['', [22, 20, 10, 15], 'ssoo']],
        'tourists' => ['daily'],
        'salaries' => ['free', 'axis', ['axis', 'oneside', 'onecase'], ['Ƶ', [2000, 2040]]],
        'homes' => ['public'],
        'youth' => ['public', 'opinion', ['opinion', 'percent', 'onecase']],
        'rubbish' => ['free', 'headline', ['since', 'headline', 'onecase']],
        'steady' => ['daily'],
        'road' => ['public', 'oneside', ['axis', 'percent', 'oneside'], ['%', [62, 30, 8]]],
        'everyone' => ['free', 'size', ['size', 'onecase', 'axis'], ['Ƶ', [2, 60]]],
        'budget' => ['daily'],
        'school' => ['public', 'buried', ['percent', 'buried', 'axis']],
        'light' => ['free'],
    ];

    /** story => where the newspaper's own chart begins, when that is the trick */
    private const CUT = ['salaries' => [1990, 2045]];

    /** Its activities, by their name in the address: "bias-1". @return string[] */
    public static function keys(): array
    {
        return array_merge(array_keys(self::BIAS), array_keys(self::LINE));
    }

    /** The stories of an activity: they are also its pieces. @return string[] */
    public static function pieces(string $activity): array
    {
        return self::BIAS[$activity] ?? self::LINE[$activity] ?? [];
    }

    /** The stories of «Is there a bias?», ready for the page. @return array<string, object> */
    public static function stories(string $activity): array
    {
        return collect(self::BIAS[$activity] ?? [])->mapWithKeys(fn ($key) => [$key => self::story($key)])->all();
    }

    private static function story(string $key): object
    {
        [$paper, $trick, $options, $chart] = self::STORIES[$key] + [null, null, [], null];
        $text = __('kiosk.stories.' . $key);

        return (object) [
            'key' => $key, 'paper' => $paper, 'trick' => $trick, 'options' => $options,
            'head' => $text['head'], 'lines' => $text['lines'], 'why' => $text['why'], 'fair' => $text['fair'] ?? null,
            'title' => $text['chart'] ?? null,
            'bars' => $chart ? self::bars($chart, $text['bars'], 0, max($chart[1])) : [],
            // the chart the newspaper printed, cut at the bottom so that a little looks like a lot
            'cut' => isset(self::CUT[$key]) ? self::bars($chart, $text['bars'], ...self::CUT[$key]) : [],
            'floor' => isset(self::CUT[$key]) ? self::value(self::CUT[$key][0], $chart[0]) : null,
        ];
    }

    /** @return array<int, object{label: string, value: string, height: float, party: ?string}> heights in percent of the tallest */
    private static function bars(array $chart, array $labels, float $from, float $to): array
    {
        [$unit, $values] = $chart;
        $who = ['s' => 'solidarity', 'o' => 'opportunity'];

        return collect($values)->map(fn ($value, $i) => (object) [
            'label' => $labels[$i], 'value' => self::value($value, $unit), 'height' => round(100 * ($value - $from) / ($to - $from), 1),
            'party' => isset($chart[2]) ? $who[$chart[2][$i]] : null,
        ])->all();
    }

    private static function value(float $value, string $unit): string
    {
        return match ($unit) {
            '%' => Money::percent($value / 100),
            'Ƶ' => Money::short($value),
            default => Money::number($value, 0),
        };
    }

    /** The stories of «Who wrote it?». @return array<string, object> */
    public static function topics(string $activity): array
    {
        return collect(self::LINE[$activity] ?? [])->mapWithKeys(fn ($key) => [$key => (object) (__('kiosk.topics.' . $key) + ['key' => $key, 'paper' => self::TOPICS[$key]])])->all();
    }

    /** The tricks of an activity, in the order they come. @return string[] */
    public static function tricksOf(string $activity): array
    {
        return array_values(array_filter(array_map(fn ($key) => self::STORIES[$key][1] ?? null, self::BIAS[$activity] ?? [])));
    }

    /** What a story uses, by the stories a student has done: their album of tricks. @return string[] */
    public static function found(array $stories): array
    {
        return array_values(array_intersect(self::TRICKS, array_map(fn ($key) => self::STORIES[$key][1] ?? null, $stories)));
    }

    /** What a page writes of a text with { }: the words between them are where the trick shows. */
    public static function marked(string $text): string
    {
        return strtr(e($text), ['{' => '<mark>', '}' => '</mark>']);
    }

    /** For the tests: every story as it is kept. */
    public static function raw(): array
    {
        return self::STORIES;
    }
}
