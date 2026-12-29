<?php

namespace App\Support;

/**
 * Zedville's own referendums (Daniel, 2026-12-24: "haz 3 al año, pero haz 6 por si una clase está dos años
 * haciendo un nivel ... Zedville los pone, lo que haga el tutor es su decisión"). Each level has three months
 * of its year with one, and two questions for each (three in the months with vandalism): the first, and another for a class that stays a second year.
 *
 * On the ballot there is only the question and how things are today: what would happen with a Yes and with a
 * No, and a real place that tried it, are read after voting ("los referéndums deben estar escritos para el
 * voto, después de votar, pueden leer las consecuencias de tal voto"). The result changes nothing in the city, but for
 * 'windows' (Daniel, 2026-12-29: «tiene efecto real, sí, los sustituye»): the Rookies' and the Intermediates' «Broken
 * windows», whose result is paid (App\Services\BrokenWindows). It takes the place of its month's first question, which
 * goes to the next year; whoever voted on it as a Rookie gets another one in the Intermediate. The Advance's 'prevent' is
 * about vandalism too, without a charge.
 *
 * Each question is a decision, not a test with one good answer (Daniel, 2026-12-25: "que no suenen a suposiciones,
 * sino a verdaderas preguntas de decisión"): it says what the city would do and, if that costs something, who pays;
 * "today" shows what is at stake on the other side. And it works in any country and for any religion: the shops
 * open on public holidays, not on Sundays.
 *
 * The texts are in lang/<locale>/referendums.php, 'items': no question has a right answer - each side wins
 * something and pays something - and every real case was checked in December 2026 in the source given here.
 */
class ReferendumCatalogue
{
    /** The level (grade_levels.sort_order) => the month of its year => [first year, second year, third year if there is one]. */
    public const LEVELS = [
        1 => [2 => ['bags', 'lights'], 5 => ['saturdays', 'deposit'], 9 => ['cash', 'cents']],
        2 => [2 => ['burgers', 'holidays'], 4 => ['windows', 'pension', 'baby'], 8 => ['bus', 'pool']],
        3 => [2 => ['wages', 'bread'], 5 => ['windows', 'storm', 'scooters'], 9 => ['scholarships', 'flat']],
        4 => [2 => ['prevent', 'stadium', 'interest'], 6 => ['water', 'toll'], 9 => ['donors', 'books']],
        5 => [1 => ['metro', 'olympics'], 4 => ['sugar', 'solar'], 8 => ['internet', 'bikes']],
    ];

    /** key => [picture, what it is about (for the tutor), the real case's source and its address]. */
    private const ITEMS = [
        'bags' => ['🛍️', 'A small price can change a habit', 'GOV.UK, 2026',
            'https://www.gov.uk/government/publications/carrier-bag-charge-summary-of-data-in-england/single-use-plastic-carrier-bags-charge-data-for-england-2025-to-2026'],
        'lights' => ['🎉', 'Opportunity cost: choosing one thing means giving up another', 'Ville de Paris, 2024',
            'https://www.paris.fr/dossiers/10-ans-de-budget-participatif-178'],
        'saturdays' => ['📚', 'Public services: everyone pays, some use them', 'New York City Council, 2024',
            'https://council.nyc.gov/press/2024/07/14/2643/'],
        'deposit' => ['🍾', 'Money back as a reason to recycle', 'Interreg Europe',
            'https://www.interregeurope.eu/good-practices/lithuanians-deposit-system'],
        'cash' => ['💳', 'Cash or card', 'Sveriges Riksbank, 2026',
            'https://www.riksbank.se/en-gb/payments--cash/payments-in-sweden/payments-report-2026/developments-in-the-payments-market/payment-habits-in-sweden/'],
        'cents' => ['🪙', 'What money costs to make', 'Government of Canada, 2013',
            'https://www.canada.ca/en/news/archive/2013/02/government-canada-royal-canadian-mint-bid-farewell-canadian-penny.html'],

        'burgers' => ['🍔', 'Advertising and what we want', 'London School of Hygiene & Tropical Medicine, 2022',
            'https://www.lshtm.ac.uk/newsevents/news/2022/transport-londons-junk-food-advertising-restrictions-linked-reductions-high'],
        'holidays' => ['🛒', 'Opening hours and workers\' rest', 'Massachusetts Election Statistics, 1994',
            'https://electionstats.state.ma.us/ballot_questions/view/5873'],
        'pension' => ['👵', 'Saving for old age: free choice or a rule', 'Central Provident Fund, Singapore',
            'https://www.cpf.gov.sg/member/infohub/educational-resources/new-cpf-contribution-rates-for-senior-workers'],
        'baby' => ['👶', 'Everyone starts with some savings', 'GOV.UK, 2026',
            'https://www.gov.uk/government/news/almost-3-million-young-adults-are-quids-in-after-claiming-child-trust-fund'],
        'bus' => ['🚌', 'Nothing is free: who pays for it?', 'European Commission, 2022',
            'https://urban-mobility-observatory.transport.ec.europa.eu/news-events/news/luxembourgs-experience-free-public-transport-2022-07-19_en'],
        'pool' => ['🏊', 'A monthly fee or paying for each visit', 'American Economic Review, 2006',
            'https://ideas.repec.org/a/aea/aecrev/v96y2006i3p694-719.html'],

        'wages' => ['📈', 'Wages and inflation', 'International Monetary Fund, 2023',
            'https://www.imf.org/en/Publications/selected-issues-papers/Issues/2023/03/03/Wage-Indexation-and-International-Competitiveness-in-Belgium-An-Uneasy-Coexistence-Belgium-530512'],
        'bread' => ['🍞', 'Price caps', 'International Monetary Fund, 2023',
            'https://www.imf.org/-/media/files/publications/selected-issues-papers/2023/english/sipea2023004.pdf'],
        'windows' => ['🪟', 'Broken windows: repair now or later. This result is paid: Ƶ 50 with a Yes, more with a No', 'Sloan-Howitt & Kelling, 1990',
            'https://popcenter.asu.edu/sites/default/files/171-sloan-howitt_kelling-subway_graffiti_in_new_york_city_.pdf'],
        'prevent' => ['🌳', 'Vandalism: watching or preventing with the same money', 'PNAS, 2018',
            'https://pubmed.ncbi.nlm.nih.gov/29483246/'],

        'storm' => ['🌊', 'Sharing a risk among everyone', 'La Moncloa, 2026',
            'https://www.lamoncloa.gob.es/info-dana/paginas/2026/210926-datos-seguimiento-actuaciones-gobierno.aspx'],
        'scooters' => ['🛴', 'Compulsory insurance', 'Autohaus, 2026',
            'https://www.autohaus.de/nachrichten/schadenbusiness/versicherungsproblem-leihscooter-ruecksichtslose-nutzer-und-hohe-schadenquote-3888740'],
        'scholarships' => ['🎓', 'Higher taxes, more public services', 'SU (Denmark), 2027 · OECD, 2026',
            'https://www.su.dk/satser/videregaaende-uddannelser-satser-for-su-til-udeboende'],
        'flat' => ['⚖️', 'The same tax for all, or more from who earns more', 'Information Commissioner\'s Office',
            'https://ico.org.uk/for-the-public/ico-40/poll-tax/'],

        'stadium' => ['🏟️', 'Public debt', 'CBC News, 2006',
            'https://www.cbc.ca/news/canada/montreal/quebec-s-big-owe-stadium-debt-is-over-1.602530'],
        'interest' => ['💸', 'Limits on interest rates', 'Financial Conduct Authority, 2017',
            'https://www.fca.org.uk/publication/documents/infographic-fca-regulation-high-cost-short-term-credit.pdf'],
        'water' => ['💧', 'Prices that save a scarce resource', 'ScienceDaily, 2014',
            'https://www.sciencedaily.com/releases/2014/02/140220095007.htm'],
        'toll' => ['🚦', 'Externalities: paying for the traffic we cause', 'KTH, 2014',
            'https://swopec.hhs.se/ctswps/abs/ctswps2014_007.htm'],
        'donors' => ['🎁', 'Tax incentives', 'National Bureau of Economic Research, 2024',
            'https://www.nber.org/system/files/working_papers/w32737/w32737.pdf'],
        'books' => ['📖', 'Who keeps a tax cut?', 'Tax Policy Associates, 2023',
            'https://taxpolicy.org.uk/ebooks'],

        'metro' => ['🚇', 'Opportunity cost in a city\'s budget', 'HistoryLink',
            'https://www.historylink.org/File/3961'],
        'olympics' => ['🏅', 'Big events: what they bring and what they cost', 'Stadt München, 2025 · Statistikamt Nord, 2015',
            'https://www.muenchen.de/aktuell/olympia-buergerentscheid-klare-mehrheit-fuer-olympiabewerbung'],
        'sugar' => ['🥤', 'Taxes on what harms our health', 'Health Affairs, 2017',
            'https://pmc.ncbi.nlm.nih.gov/articles/PMC5442881'],
        'solar' => ['☀️', 'Subsidies', 'Umweltbundesamt, 2026 · Bundesnetzagentur, 2022',
            'https://www.umweltbundesamt.de/indikator-anteil-erneuerbare-am'],
        'internet' => ['📡', 'Monopoly and competition', 'Arcep, 2014',
            'https://en.arcep.fr/news/press-releases/view/n/arcep-publishes-an-index-of-mobile-service-prices-in-france-from-2010-to-2013.html'],
        'bikes' => ['🚲', 'Tariffs', 'American Economic Association, 2020',
            'https://www.aeaweb.org/research/washing-machines-2018-tariffs-effect'],
    ];

    public static function has(?string $key): bool
    {
        return isset(self::ITEMS[$key ?? '']);
    }

    /** @return string[] every question, level by level */
    public static function keys(): array
    {
        return array_keys(self::ITEMS);
    }

    /** The level's months, each with its two or three questions. @return array<int, string[]> */
    public static function months(int $level): array
    {
        return self::LEVELS[$level] ?? [];
    }

    public static function icon(?string $key): string
    {
        return self::ITEMS[$key ?? ''][0] ?? '🗳️';
    }

    /** What it is about, for the tutor (Admin is in English). */
    public static function about(string $key): string
    {
        return self::ITEMS[$key][1];
    }

    /** @return array{0: string, 1: string} the real case's source and its address */
    public static function source(string $key): array
    {
        return array_slice(self::ITEMS[$key], 2);
    }

    /** Whose question it is, from its text in English (as a class's calendar has it); null for a tutor's own. */
    public static function keyOf(string $question): ?string
    {
        static $keys = null;
        $keys ??= collect(self::keys())->mapWithKeys(fn ($key) => [self::text($key, 'en')['q'] => $key])->all();

        return $keys[$question] ?? null;
    }

    /**
     * A question's texts in the reader's language - or in $locale -: 'q' the question, 'now' how things are
     * today, 'yes' and 'no' [what is won, what it costs], 'yes_not' and 'no_not' an option that isn't for each
     * of them, 'where' and 'real' the place that tried it.
     */
    public static function text(string $key, ?string $locale = null): array
    {
        return __('referendums.items.' . $key, [], $locale);
    }
}
