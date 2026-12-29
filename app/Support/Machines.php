<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * "What about my job?" (Daniel, 2026-12-29: «Después de inteligencia artificial en Holistonomía, incluir qué opinaron
 * ciertas personas cuando se inventó la rueda (quitaría trabajos) o la máquina de hacer ropa, según se explica en el
 * libro Por qué fracasan los países»).
 *
 * A journey through eight inventions. At each stop the student is somebody who has to decide, or guesses what happened,
 * and then hears what was really said: Vespasian and his crane, Elizabeth I and the stocking machine, the tailors of
 * Paris, Gandhi, the telephone operators and the clerks of the banks. The last one is theirs: artificial intelligence.
 * It begins and ends with the same question - do machines take jobs away? - and what they answered first.
 *
 * Here are the figures and their sources; the texts are in lang/<locale>/game_machines.php, the page in
 * resources/views/education/holistonomy/machines.blade.php and the pictures in tools/pictures/scenes/machines.txt.
 */
class Machines
{
    /** The stops of the journey, in order, with the picture of each on the line. */
    public const STOPS = ['start' => '🛞', 'rome' => '🏛️', 'lee' => '🧦', 'paris' => '🧵', 'india' => '🧶', 'phones' => '☎️', 'bank' => '🏧', 'today' => '🤖'];

    /** Every screen in order, and the stop it belongs to. */
    public const SCREENS = ['start' => 'start', 'rome' => 'rome', 'lee' => 'lee', 'frames' => 'lee', 'paris' => 'paris', 'india' => 'india', 'phones' => 'phones',
        'bank' => 'bank', 'today' => 'today', 'world' => 'today', 'end' => null, 'card' => null];

    /** What can be answered at each one, with its picture. */
    public const OPTIONS = [
        'start' => ['take' => '😟', 'make' => '🌱', 'both' => '⚖️'],
        'rome' => ['yes' => '🏗️', 'no' => '🍞'],
        'lee' => ['more' => null, 'poor' => null, 'never' => null],
        'frames' => ['none' => null, 'some' => null, 'many' => null],
        'paris' => ['break' => '🔨', 'learn' => '🎓', 'share' => '💰'],
        'india' => ['car' => '🚗', 'sew' => '🪡', 'phone' => '☎️'],
        'phones' => ['young' => '👩‍🎓', 'staff' => '👩‍💼', 'senate' => '👴'],
        'bank' => ['less' => null, 'same' => null, 'more' => null],
        'today' => ['ban' => '🚫', 'free' => '🤷', 'help' => '🤝'],
        'mine' => ['learn' => '📚', 'all' => '🌍', 'help' => '🤝'],
    ];

    /** What is known to have happened, where there is something to guess. */
    public const RIGHT = ['lee' => 'poor', 'frames' => 'many', 'india' => 'sew', 'phones' => 'staff', 'bank' => 'more'];

    /** The stocking machines of Great Britain in 1812 (28,608 or 29,595, depending on the count), a stocking per thousand. */
    public const FRAMES = 29;

    /** The hours it took to sew a shirt by hand and by machine: 14 h 26 min and 1 h 16 min, measured in 1861. */
    public const SHIRT = ['hand' => 14.43, 'machine' => 1.27];

    /** Who serves customers in the banks of the United States: just under 300,000, about 600,000 and 347,400; one person for every 50,000. */
    public const BANK = [1970 => 300000, 2010 => 600000, 2024 => 347400];
    public const EACH = 50000;

    /** The three guesses about 2010, in people of 50,000. */
    public const GUESSES = ['less' => 2, 'same' => 6, 'more' => 12];

    /** Millions of jobs that big companies expect to appear and to disappear by 2030; one person for every ten million. */
    public const WORLD = ['new' => 170, 'gone' => 92];

    /** The idea of the end, by level. */
    private const IDEA = [1 => 'tech', 2 => 'tech', 3 => 'destruction', 4 => 'destruction', 5 => 'structural'];

    /** Where what is said comes from. */
    public const SOURCES = [
        'start' => [['Wikipedia', 'https://en.wikipedia.org/wiki/Ljubljana_Marshes_Wheel']],
        'rome' => [['Suetonius', 'https://lexundria.com/suet_ves/18/r']],
        'lee' => [['MIT', 'https://betterworld.mit.edu/spectrum/issues/fall-2017/how-do-governments-shape-the-course-of-innovation'], ['Timothy Taylor', 'https://conversableeconomist.com/2019/03/13/the-story-of-william-lee-and-his-knitting-machine/']],
        'frames' => [['Wikipedia', 'https://en.wikipedia.org/wiki/Stocking_frame'], ['The National Archives', 'https://www.nationalarchives.gov.uk/md/education/teaching-resources/why-did-the-luddites-protest/']],
        'paris' => [['Science Museum', 'https://collection.sciencemuseumgroup.org.uk/objects/co8640037/copy-of-barthelemy-thimonniers-chain-stitch-sewing-machine'], ['Smithsonian', 'https://www.gutenberg.org/files/32677/32677.txt'], ['ILO', 'https://webapps.ilo.org/infostories/en-GB/Stories/discrimination/garment-gender']],
        'india' => [['Young India, 1924', 'https://www.mkgandhi.org/voiceoftruth/machinery.php']],
        'phones' => [['Feigenbaum & Gross, 2024', 'https://econpapers.repec.org/RePEc:nbr:nberwo:28061'], ['US Senate', 'https://www.senate.gov/artandhistory/senate-stories/senators-balk-at-dial-telephones.htm']],
        'bank' => [['IMF', 'https://www.imf.org/external/pubs/ft/fandd/2015/03/bessen.htm'], ['BLS', 'https://www.bls.gov/ooh/office-and-administrative-support/tellers.htm']],
        'world' => [['World Economic Forum, 2025', 'https://www.weforum.org/press/2025/01/future-of-jobs-report-2025-78-million-new-job-opportunities-by-2030-but-urgent-upskilling-needed-to-prepare-workforces/']],
    ];

    /** The picture of each screen (public/images/holistonomy/machines-*); the ones without their own keep the one before. */
    public const PICTURES = ['start' => 'wheel', 'rome' => 'rome', 'lee' => 'queen', 'frames' => 'frames', 'paris' => 'paris', 'india' => 'india', 'phones' => 'phones', 'bank' => 'bank', 'today' => 'today', 'end' => 'end'];

    /**
     * Who speaks over each picture: what they say (bubble.*) and where their head is, in percent of it (across, down).
     * Before the student answers, or only after it, when their sentence is the answer. Whoever speaks before goes on
     * unless somebody else does after.
     */
    public const SPEAKERS = [
        'start' => ['before' => ['start', 26.8, 49]],
        'rome' => ['after' => ['rome', 17, 44]],
        'lee' => ['after' => ['lee', 21.6, 45]],
        'frames' => ['before' => ['frames', 20.3, 48]],
        'paris' => ['before' => ['paris', 73, 48]],
        'india' => ['after' => ['india', 38.4, 52]],
        'phones' => ['before' => ['phones', 94, 49], 'after' => ['operator', 34.4, 48]],
        'bank' => ['before' => ['bank', 74.7, 43]],
        'today' => ['before' => ['today', 20.5, 48]],
    ];

    /** The seven of the last picture, from left to right: what each one says and where they are. */
    public const VOICES = ['start' => 9, 'rome' => 23, 'lee' => 37, 'paris' => 51.5, 'operator' => 65, 'mine' => 78.5, 'robot' => 91];

    /** The whole activity in the student's language, ready for the page. */
    public static function all(?int $level): array
    {
        return [
            'texts' => self::texts(),
            'screens' => self::SCREENS,
            'right' => self::RIGHT,
            'speakers' => self::SPEAKERS,
            'voices' => self::VOICES,
            'bank' => array_map(fn ($people) => (int) round($people / self::EACH), self::BANK),
            'guesses' => self::GUESSES,
            'world' => array_map(fn ($millions) => (int) round($millions / 10), self::WORLD),
            'idea' => self::IDEA[$level] ?? 'tech',
            'pictures' => collect(self::PICTURES)->map(fn ($file, $one) => ['src' => PlacePicture::url('holistonomy', "machines-$file"), 'alt' => __("game_machines.alt.$one")])->all(),
            'icons' => array_map([Icon::class, 'url'], self::STOPS + array_filter(Arr::dot(self::OPTIONS)) + ['sock' => '🧦', 'person' => '🧑‍💼']),
        ];
    }

    /** Every text as a piece of the page (a hybrid class reads its two languages in it). */
    private static function texts(): array
    {
        return collect(Arr::dot(trans('game_machines', [], 'en')))->keys()->reject(fn ($key) => str_ends_with($key, '_hy') || str_starts_with($key, 'alt.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(__("game_machines.$key")))])->all();
    }
}
