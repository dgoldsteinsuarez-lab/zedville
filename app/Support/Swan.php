<?php

namespace App\Support;

use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Support\Arr;

/**
 * "Did you see it coming?": the black swan (Daniel, 2027-01-02: «¿cómo podríamos [...] hacer una actividad en holistonomía sobre
 * la idea de cisne negro?»). He turned down a flower shop, «pero el alumno no lleva una floristería», and a month without
 * salary, which would touch every other activity; the cause is his: «podría haber un hackeo de las cuentas y te sacan el
 * dinero [...] igualmente, puede ser un robo parcial por hackeo, o una inteligencia artificial bloqueó las cuentas», and so is
 * the point of it: «esto podría tener un mínimo de consecuencias personales, porque luego se desbloquea, pero no para el país».
 *
 * So the student is first a turkey, fed for a thousand days; then says what may go wrong with their money, and five days
 * without banks that weren't on anybody's list begin. One small decision a day, each with its consequence and none marked:
 * who knows what would have been best. On Friday the money is back, and the same five days are seen in the whole country.
 * Only then the name: what nobody expected, with huge consequences, and that afterwards «everybody saw coming».
 * From the Intermediate, two other animals: the white swan and Michele Wucker's grey rhino, with cases that really
 * happened, each one guessed before and after knowing what was known the day before. For the two Advance levels, the ten
 * best days of the stock market.
 *
 * It is all a copy: the account shown is the student's, as it is that day, but nothing here touches it, and nothing they
 * choose or write is sent or kept. Here are the numbers and where they come from; the texts are in lang/<locale>/
 * game_swan.php, the page in resources/views/education/holistonomy/swan.blade.php and the pictures in
 * tools/pictures/scenes/swan.txt.
 */
class Swan
{
    /** The parts of the activity, over the page, and the screens of each one. */
    public const STEPS = [
        'before' => ['start', 'turkey'],
        'list' => ['list'],
        'week' => ['block', 'mon', 'tue', 'wed', 'thu', 'fri'],
        'country' => ['country', 'lost'],
        'after' => ['paper', 'swan', 'ready'],
        'animals' => ['animals', 'both', 'virus', 'kodak', 'roses', 'web', 'market', 'mine'],
        'end' => ['end'],
    ];

    /** How long the turkey has been fed, and what it answers about tomorrow. */
    public const DAYS = 1000;
    public const START = ['sure' => '😌', 'almost' => '🙂', 'why' => '🤔'];

    /** What may go wrong with one's money in a year; the student chooses three. What really happens isn't here, and the page says so. */
    public const RISKS = ['phone' => '📱', 'card' => '💳', 'prices' => '📈', 'bill' => '🧾', 'parcel' => '📦', 'late' => '⏰'];
    public const CHOOSE = 3;

    /** Why the accounts are blocked, another reason each time, and what is left in them when part of the money is taken. */
    public const CAUSES = ['empty', 'part', 'ai'];
    public const LEFT = .4;

    /** The account of whoever has none yet, or almost nothing in it, and the cash in their pocket. */
    public const EXAMPLE = 640;
    public const ENOUGH = 100;
    public const CASH = 20;

    /** What one can do each day: [icon, what it does to the cash in the pocket]. */
    public const WEEK = [
        'mon' => ['pizza' => ['🍕', -12], 'food' => ['🥖', -9], 'tab' => ['📝', 0]],
        'tue' => ['pin' => ['🔢', 0], 'ask' => ['💬', 0], 'call' => ['📞', 0]],
        'wed' => ['run' => ['🏃', 0], 'tell' => ['📣', 0], 'stay' => ['🔎', 0]],
        'thu' => ['swap' => ['🔧', 0], 'lend' => ['🤝', -5], 'keep' => ['🙅', 0]],
        'fri' => ['all' => ['💵', 0], 'look' => ['🧾', 0], 'shop' => ['🛍️', 0]],
    ];

    /** What somebody else has charged to the account, and the most that goes when the PIN was given away. */
    public const CHARGE = 15;
    public const STOLEN = 300;

    /** The dominoes of the country: [icon, what may fall next, in order]; the first one is down when the screen opens. */
    public const FALLS = [
        'blocked' => ['💳', null],
        'shops' => ['🏪', ['prices', 'shops', 'later']],
        'lorries' => ['🚚', ['lorries', 'hire', 'cheap']],
        'wages' => ['💼', ['more', 'banks', 'wages']],
        'spend' => ['📉', ['over', 'last']],
    ];

    /** What came back with the money, later, and what was lost for good. */
    public const LOST = ['sofa' => ['🛋️', 'back'], 'bread' => ['🥖', 'lost'], 'cinema' => ['🎬', 'lost'], 'wage' => ['💼', 'back']];

    /** What helps whatever happens, and what only seems to. */
    public const READY = ['cash' => ['💶', true], 'experts' => ['🔮', false], 'statements' => ['🧾', true], 'all' => ['🏦', false], 'two' => ['💳', true], 'never' => ['✂️', false]];

    /** What really happened: the animals that are right. The pandemic has two, and its text says who defends each one. */
    public const ANIMALS = ['white', 'grey', 'black'];
    public const CASES = ['virus' => ['white', 'grey'], 'kodak' => ['grey'], 'roses' => ['black'], 'web' => ['black']];

    /** The student's own grey rhino. */
    public const MINE = ['exam' => '📝', 'work' => '📚', 'cost' => '💸', 'talk' => '💬', 'else' => '✏️'];

    /** 100 dollars in the US stock market from 1900 to 2006, with its ten best days and without them, and what one may guess. */
    public const MARKET = ['all' => 25746, 'few' => 9008];
    public const GUESSES = [25000, 17000, 9000];

    /** Where the facts come from. */
    public const SOURCES = [
        'outage' => [['ITPro', 'https://www.itpro.com/software/millions-of-devices-bricked-and-dollar54-billion-in-losses-the-cost-of-the-crowdstrike-outage-continues-to-mount']],
        'swan' => [['University of St Andrews', 'https://mathshistory.st-andrews.ac.uk/Extras/Taleb_black_swan/']],
        'cash' => [['ECB', 'https://www.ecb.europa.eu/press/economic-bulletin/articles/2025/html/ecb.ebart202506_02~1a773e2ca3.en.html']],
        'attacks' => [['CNBC', 'https://www.cnbc.com/2016/03/10/how-a-hackers-typo-helped-stop-a-billion-dollar-bank-heist.html'],
            ['La Nación', 'https://www.nacion.com/el-pais/educacion/mep-detecta-que-al-menos-12000-docentes-sufren/WHTHSULJEBAAJIQFIV2D3KXIKU/story/']],
        'virus' => [['CDC', 'https://archive.cdc.gov/www_cdc_gov/flu/pandemic-resources/1918-commemoration/key-messages.htm'],
            ['3 Quarks Daily', 'https://3quarksdaily.com/?p=177268'],
            ['La Nación', 'https://www.lanacion.com.ar/el-mundo/coronavirus-michele-wucker-el-covid-19-fue-como-nid2512668']],
        'kodak' => [['National Inventors Hall of Fame', 'https://www.invent.org/blog/inventors/Legacy-Steve-Sasson'], ['BBC', 'https://www.bbc.com/news/business-16625725']],
        'roses' => [['PBS', 'https://www.pbs.org/newshour/world/africa-jan-june10-kenya_04-20'],
            ['Guinness World Records', 'https://www.guinnessworldrecords.com/world-records/biggest-climatic-disruption-to-air-travel-']],
        'web' => [['Newsweek', 'https://www.newsweek.com/clifford-stoll-why-web-wont-be-nirvana-185306']],
        'market' => [['IESE', 'https://blog.iese.edu/jestrada/files/2012/06/BlackSwans.pdf']],
    ];

    /** The screens with a picture, and which one; the phone and the newspaper of the others are drawn by the page. */
    private const PICTURES = ['start', 'turkey', 'mon', 'wed', 'thu', 'swan', 'virus', 'kodak', 'roses', 'web', 'mine'];

    /** The whole activity in the student's language, ready for the page. */
    public static function all(User $user, ?int $level): array
    {
        // the animals from the Intermediate, the stock market for the two Advance levels; whoever has no level sees it all
        $level = $level ?: 5;
        $steps = self::STEPS;
        if ($level < 3) {
            unset($steps['animals']);
        } elseif ($level < 4) {
            $steps['animals'] = array_values(array_diff($steps['animals'], ['market']));
        }
        $screens = array_merge(...array_values($steps));
        $picture = fn ($one) => ['src' => PlacePicture::url('holistonomy', "swan-$one"), 'alt' => __("game_swan.alt.$one")];
        $balance = self::balance($user);

        return [
            'texts' => self::texts($balance),
            'steps' => $steps,
            'animals' => $level >= 3,
            'refute' => $level >= 4,
            'causes' => self::CAUSES,
            'balance' => $balance,
            'left' => (int) round($balance * self::LEFT),
            'cash' => self::CASH,
            'moves' => array_map(fn ($day) => array_map(fn ($one) => $one[1], $day), self::WEEK),
            'charge' => self::CHARGE,
            'stolen' => self::stolen($balance),
            'choose' => self::CHOOSE,
            'falls' => array_keys(self::FALLS),
            'lost' => array_map(fn ($one) => $one[1], self::LOST),
            'ready' => array_map(fn ($one) => $one[1], self::READY),
            'cases' => self::CASES,
            'pictures' => collect(self::PICTURES)->intersect($screens)->mapWithKeys(fn ($one) => [$one => $picture($one)])->all(),
            'creatures' => $level >= 3 ? collect(self::ANIMALS)->mapWithKeys(fn ($one) => [$one => $picture($one)])->all() : [],
            'icons' => array_map([Icon::class, 'url'], self::START + self::RISKS + self::MINE + [
                'pocket' => '👛', 'shut' => '🔒', 'back' => '🔓', 'bank' => '🏦', 'term' => '📌', 'asks' => '❓', 'own' => '✏️',
            ]),
        ];
    }

    /** What the copy of the account has: the student's own balance, without cents, or an example when there is too little to lose. */
    public static function balance(User $user): int
    {
        $balance = (int) floor((float) BankAccount::where('student_id', $user->id)->value('primary_savings_account_amount'));

        return $balance >= self::ENOUGH ? $balance : self::EXAMPLE;
    }

    /** What goes with the PIN: never more than half of what there is. */
    public static function stolen(int $balance): int
    {
        return min(self::STOLEN, intdiv($balance, 2));
    }

    /** The icon of something, by its place: Swan::icon(self::WEEK['mon']['pizza']). */
    public static function icon(array $one): ?string
    {
        return Icon::url($one[0]);
    }

    /**
     * Every text as a piece of the page (a hybrid class reads its two languages in it). What the page counts goes in as
     * #name; in the English of a hybrid class as #en:name, because "Ƶ 11" is written there in English.
     */
    private static function texts(int $balance): array
    {
        $values = function (string $locale) use ($balance) {
            $zeds = fn ($amount) => Money::short($amount, 'Ƶ', $locale);
            $counted = fn ($name) => ($locale === app()->getLocale() ? '#' : '#en:') . $name;

            return [
                'days' => Money::number(self::DAYS, 0, $locale), 'had' => $zeds(self::CASH),
                'pizza' => $zeds(-self::WEEK['mon']['pizza'][1]), 'food' => $zeds(-self::WEEK['mon']['food'][1]), 'lend' => $zeds(-self::WEEK['thu']['lend'][1]),
                'charge' => $zeds(self::CHARGE), 'stolen' => $zeds(self::stolen($balance)),
                'cash' => $counted('cash'), 'n' => $counted('n'), 'all' => $counted('all'),
            ];
        };

        return collect(Arr::dot(trans('game_swan', [], 'en')))->keys()->reject(fn ($key) => str_ends_with($key, '_hy') || str_starts_with($key, 'alt.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_swan.$key", $values)))])->all();
    }
}
