<?php

namespace App\Support;

/**
 * The Language School's conversations (Daniel, 2026-12-28: «escenarios hablados … normalmente, con dos personas
 * hablando y una decidiendo, con ilustraciones para que puedan entender mejor y también para saber cuál es la respuesta
 * que deben elegir … lo que importa es que aprendan el vocabulario relacionado con el dinero»). Two people talk, in
 * three pictures; in each one they stop and the student decides what happens.
 *
 * What is said is in lang/<locale>/talks.php, twice: in simple words (A2) and as people really say it. A student reads
 * it in any of the four languages, whatever the page's is. Here is who says each line, in order ('?' = the student
 * decides), and what can be chosen: its picture and its figures, the same in every language.
 *
 * Nobody says the answer before the student decides: they do the sum or look for the figure (Daniel, 2026-12-29: «es
 * demasiado obvio … pon una intervención más y pregunta»). A label shows its price big and its price per kilo small, as in
 * a shop, and the bigger pack isn't always the cheaper one.
 */
class Talks
{
    public const LEVELS = ['easy', 'full'];

    /** How many times the student decides in each. */
    public const ASKS = 3;

    /** scene => [three pictures' lines, three decisions: [the right one, [[picture, figures]...]]] */
    private const SCENES = [
        'party' => [
            ['max zoe max ? zoe', 'max zoe ? max', 'cashier zoe cashier ? zoe cashier'],
            [[0, [['i-crisps', 'pack' => [150, 'g', 1.2, 8, 'kg'], 'small' => true], ['i-crisps', 'pack' => [300, 'g', 2.7, 9, 'kg']]]],
                [1, [['🎂', 'price' => 5.9], ['🧃', 'price' => 2.8], ['🎈', 'price' => 3.9]]],
                [1, [['💳'], ['💵'], ['📱']]]],
        ],
        'match' => [
            ['mei omar mei ? omar', 'seller omar ? seller', 'seller omar ? seller omar'],
            [[1, [['i-drink', 'pack' => [500, 'ml', .7, 1.4, 'l'], 'small' => true], ['i-drink', 'pack' => [1.5, 'L', 1.9, 1.27, 'l']]]],
                [1, [['money' => [1, 1, 1]], ['money' => [5]], ['money' => [2]]]],
                [0, [['🙋'], ['👋'], ['🏷️']]]],
        ],
        'jacket' => [
            ['leo assistant leo ? assistant', 'leo assistant ? leo', 'leo assistant leo ? assistant leo'],
            [[2, [['amount' => 10], ['amount' => 15], ['amount' => 30]]],
                [0, [['🧾'], ['🛍️'], ['🪙']]],
                [1, [['💵'], ['🔄'], ['🏷️']]]],
        ],
        'account' => [
            ['nia employee nia ? employee', 'employee nia ? employee', 'employee nia ? nia employee'],
            [[1, [['📚'], ['i-identity'], ['🎫']]],
                [0, [['i-debit'], ['i-piggy']]],
                [0, [['amount' => 0], ['amount' => 4], ['amount' => 48]]]],
        ],
        'card' => [
            ['ben employee ben ? employee', 'employee ben ? ben', 'ben mei ? ben mei'],
            [[0, [['i-debit'], ['i-credit']]],
                [2, [['digits' => '1 2 3 4'], ['🎂'], ['digits' => '7 3 0 8']]],
                [0, [['i-atm-own'], ['i-atm-other']]]],
        ],
        'lost' => [
            ['lola omar lola ? omar', 'agent lola agent ? lola', 'agent lola ? agent lola'],
            [[1, [['🏠'], ['📞'], ['🥐']]],
                [2, [['👤'], ['🎂'], ['🔒']]],
                [2, [['🚌', 'price' => 1.5], ['🥐', 'price' => 3.2], ['👕', 'price' => 89]]]],
        ],
        'fraud' => [
            ['caller grandma caller max ?', 'grandma max ? grandma', 'grandma max ? grandma max'],
            [[1, [['🔢'], ['📵'], ['💳']]],
                [1, [['👋'], ['⏰'], ['🏦']]],
                [2, [['📱'], ['✉️'], ['i-back']]]],
        ],
        'bike' => [
            ['insurer ben insurer ? ben', 'insurer ben ? insurer', 'insurer mei ? insurer ben'],
            [[2, [['amount' => 6], ['amount' => 60], ['amount' => 72]]],
                [0, [['amount' => 50], ['amount' => 130], ['amount' => 180]]],
                [1, [['👍'], ['📄'], ['😡']]]],
        ],
    ];

    /** Who is at the left of each scene's three pictures: what they say is at the left too, and the others' at the right. */
    private const LEFT = [
        'party' => ['zoe', 'zoe', 'zoe'], 'match' => ['omar', 'omar', 'omar'], 'jacket' => ['leo', 'leo', 'leo'], 'account' => ['nia', 'nia', 'nia'],
        'card' => ['ben', 'ben', 'ben'], 'lost' => ['lola', 'lola', 'lola'], 'fraud' => ['caller', 'grandma', 'grandma'], 'bike' => ['ben', 'ben', 'ben'],
    ];

    /** Two different people work at the bank. */
    private const FACES = ['account' => ['employee' => 'clerk'], 'card' => ['employee' => 'adviser']];

    /** @return string[] */
    public static function keys(): array
    {
        return array_keys(self::SCENES);
    }

    /** Who says each line of each picture: [['max', 'zoe', 'max', '?', 'zoe'], ...]. */
    public static function script(string $scene): array
    {
        return array_map(fn ($part) => explode(' ', $part), self::SCENES[$scene][0]);
    }

    /** The right option of each decision, from 0. */
    public static function right(string $scene): array
    {
        return array_column(self::SCENES[$scene][1], 0);
    }

    /** What the page needs to play it at a level: the pictures, who speaks and the right answers, and the texts in each language. */
    public static function play(string $scene, string $level): array
    {
        $cast = collect(self::script($scene))->flatten()->unique()->reject(fn ($who) => $who === '?')->values();

        return [
            'script' => self::script($scene),
            'left' => self::LEFT[$scene],
            'right' => self::right($scene),
            'pictures' => array_map(fn ($part) => PlacePicture::url('language-school', $scene . '-' . $part), [1, 2, 3]),
            'faces' => $cast->mapWithKeys(fn ($who) => [$who => PlacePicture::url('language-school', 'f-' . (self::FACES[$scene][$who] ?? $who))])->all(),
            'texts' => collect(config('zedville.languages'))->keys()->mapWithKeys(fn ($language) => [$language => self::texts($scene, $level, $language)])->all(),
        ];
    }

    /** Everything the conversation says in one language, as HTML: the lines (with their key words), the decisions and the words. */
    public static function texts(string $scene, string $level, string $language): array
    {
        $all = trans('talks.scenes.' . $scene, [], $language);
        $who = trans('talks.who', [], $language);
        $column = array_search($level, self::LEVELS, true);

        return [
            'who' => collect(self::script($scene))->flatten()->unique()->reject(fn ($one) => $one === '?')->mapWithKeys(fn ($one) => [$one => $who[$one] ?? ucfirst($one)])->all(),
            'lines' => array_map(fn ($line) => self::html($line[$column], $language), $all['lines']),
            'ask' => array_map(fn ($ask) => array_map(fn ($text) => self::html($text, $language), $ask), $all['ask']),
            'options' => array_map(fn ($options, $decision) => array_map(fn ($text, $option) => self::option($text, $option, $language), $options, $decision[1]), $all['options'], self::SCENES[$scene][1]),
            'words' => $all['words'],
        ];
    }

    /** "The <1 budget> is {20}": the amount as the language writes it, and the first key word as a button. */
    private static function html(string $text, string $language): string
    {
        return preg_replace('/&lt;(\d) (.+?)&gt;/', '<span class="zt-word" role="button" tabindex="0" data-word="$1">$2</span>', e(self::amounts($text, $language)));
    }

    private static function amounts(string $text, string $language): string
    {
        return preg_replace_callback('/\{([\d.]+)\}/', fn ($m) => Money::short((float) $m[1], 'Ƶ', $language), $text);
    }

    /** An option: what it says (a | is where a long word may be cut on a phone), a note, its picture and the figures of its label. */
    private static function option(string|array $text, array $look, string $language): array
    {
        [$label, $note] = str_replace('|', "\u{00AD}", array_pad((array) $text, 2, ''));
        $picture = $look[0] ?? null;
        $tag = [];
        if (isset($look['pack'])) {
            [$size, $unit, $price, $each, $per] = $look['pack'];
            $tag = [self::price($price, $language), Money::plain($size, 1, $language) . "\u{00A0}" . $unit, self::price($each, $language) . trans('shop.unit.per.' . $per, [], $language)];
        } elseif (isset($look['price'])) {
            $tag = [self::price($look['price'], $language)];
        }

        return [
            'label' => self::amounts($label, $language) ?: (isset($look['amount']) ? Money::short($look['amount'], 'Ƶ', $language) : ''),
            'big' => isset($look['amount']),
            'note' => self::amounts($note, $language),
            'picture' => $picture ? (str_starts_with($picture, 'i-') ? PlacePicture::url('language-school', $picture) : Icon::url($picture)) : null,
            'small' => $look['small'] ?? false,
            'money' => $look['money'] ?? [],
            'digits' => $look['digits'] ?? null,
            'tag' => $tag,
        ];
    }

    /** A price as a label in a shop writes it, always with its cents. */
    private static function price(float $amount, string $language): string
    {
        return str_replace(Money::number(1, 0, $language), Money::number($amount, 2, $language), Money::short(1, 'Ƶ', $language));
    }
}
