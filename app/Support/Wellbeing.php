<?php

namespace App\Support;

/**
 * Zedville's own articles and videos for City Hall's Wellbeing Room (Daniel, 2026-12-25: "puedes poner artículos,
 * sobre los respectivos temas, y vídeos, de páginas fiables de internet y vídeos en YouTube, enlaces, de fuentes
 * fiables"). App\Services\WellbeingRoom puts them together with the ones an admin writes.
 *
 * An article is one screen: a picture, something to try (its "tool") and three short points that say what its
 * source says, with the address of a source in the student's language: health services, UNICEF, the WHO, children's
 * hospitals and helplines, consumer advice. The words are in lang/<locale>/wellbeing.php and the pictures, made by
 * code (tools/pictures, scenes "w_<key>"), in public/images/wellbeing/<key>.webp.
 *
 * Every address was opened, and every video looked up (its channel, its length, that it may be shown in other
 * pages), in December 2026. Pages change: `php artisan wellbeing:links` says which ones no longer answer.
 */
class Wellbeing
{
    /** topic (the categories of the table wellbeing_posts) => [its icon, light, strong, ink]. */
    public const TOPICS = [
        'financial' => ['🪙', '#FFF3D6', '#F2B844', '#7A4B00'],
        'stress' => ['🌧️', '#E6EEFF', '#6C8BEF', '#2B4596'],
        'lifestyle' => ['🍏', '#E3F6E4', '#5DB86A', '#1F6B31'],
        'general' => ['🤝', '#FFE9E2', '#F07F62', '#96371C'],
    ];

    /**
     * key => [topic, what the student does in it, the colour behind its picture, the right answer (only "choose"),
     * and in each language the name and the address of its source].
     *
     * The tools: "turn" three cards, "choose" an answer, "slide" a value, "breathe" with the circle, "say" a
     * sentence, "fill" an hour (App\Support\Wellbeing::FILL).
     */
    private const ARTICLES = [
        'home' => ['financial', 'turn', '#FFD98A', null, [
            'en' => ['Kids Help Phone', 'https://kidshelpphone.ca/get-info/what-you-can-do-if-money-tight-home/'],
            'es' => ['Children’s Minnesota', 'https://www.childrensmn.org/educationmaterials/kids/article/12273/problemas-de-dinero/'],
            'fr' => ['Jeunesse, J’écoute', 'https://jeunessejecoute.ca/information/quoi-faire-budget-familial-serre/'],
            'de' => ['147.ch, Pro Juventute', 'https://www.147.ch/de/article/familie/geldsorgen-wenn-das-geld-nicht-reicht/'],
        ]],
        'wait' => ['financial', 'choose', '#F9B4A6', 'b', [
            'en' => ['University of Rochester', 'https://www.urmc.rochester.edu/eap/news-and-events/blog/april-2025/tame-your-impulsive-spending'],
            'es' => ['Finanzas para Todos', 'https://www.finanzasparatodos.es/la-psicologia-del-gasto-por-que-compras-cosas-que-no-necesitas'],
            'fr' => ['Institut national de la consommation', 'https://www.inc-conso.fr/content/stop-aux-achats-impulsifs-reprenez-le-controle-de-votre-consommation'],
            'de' => ['Arbeiterkammer Vorarlberg', 'https://vbg.arbeiterkammer.at/akblog/konsum/konsum-jugend-durchblick-behalten.html'],
        ]],
        'games' => ['financial', 'slide', '#C4B2F5', null, [
            'en' => ['Childline', 'https://www.childline.org.uk/info-advice/bullying-abuse-safety/online-mobile-safety/online-gaming/'],
            'es' => ['PantallasAmigas', 'https://www.pantallasamigas.net/microtransacciones-videojuegos-informativo-padres-madres-jovenes/'],
            'fr' => ['ciao.ch', 'https://www.ciao.ch/articles/jeux-video-et-argent-vraiment-free-to-play/'],
            'de' => ['Saferinternet.at', 'https://www.saferinternet.at/news-detail/kostenfalle-in-game-kaeufe-neues-quiz'],
        ]],

        'breathe' => ['stress', 'breathe', '#A9D8F5', null, [
            'en' => ['NHS', 'https://www.nhs.uk/mental-health/self-help/guides-tools-and-activities/breathing-exercises-for-stress/'],
            'es' => ['Nemours KidsHealth', 'https://www.nemours.org/es/kidshealth/teens/articles/meditation.html'],
            'fr' => ['Fil santé jeunes', 'https://www.filsantejeunes.com/se-detendre-les-techniques-5818'],
            'de' => ['feel-ok.ch', 'https://www.feel-ok.ch/de_CH/jugendliche/themen/stress/start/atmen/atmenuebungen.cfm'],
        ]],
        'exam' => ['stress', 'choose', '#B9C6F7', 'b', [
            'en' => ['Childline', 'https://www.childline.org.uk/info-advice/school-college-and-work/school-college/exam-stress/'],
            'es' => ['Nemours KidsHealth', 'https://www.nemours.org/es/kidshealth/teens/articles/test-anxiety.html'],
            'fr' => ['Fil santé jeunes', 'https://www.filsantejeunes.com/se-detendre-pendant-la-periode-des-examens-5816'],
            'de' => ['Rat auf Draht', 'https://www.rataufdraht.at/themenubersicht/schule/prufungsangst'],
        ]],
        'ask' => ['stress', 'say', '#F7C6D8', null, [
            'en' => ['Childline', 'https://www.childline.org.uk/info-advice/bullying-abuse-safety/getting-help/asking-adult-help/'],
            'es' => ['Nemours KidsHealth', 'https://www.nemours.org/es/kidshealth/teens/articles/talk-to-parents.html'],
            'fr' => ['Jeunesse, J’écoute', 'https://jeunessejecoute.ca/information/comment-parler-a-un-adulte-de-ce-qui-te-preoccupe/'],
            'de' => ['Nummer gegen Kummer', 'https://www.nummergegenkummer.de/'],
        ]],

        'sleep' => ['lifestyle', 'slide', '#41569E', null, [
            'en' => ['Nemours KidsHealth', 'https://www.nemours.org/kidshealth/teens/articles/how-much-sleep.html'],
            'es' => ['Nemours KidsHealth', 'https://www.nemours.org/es/kidshealth/teens/articles/how-much-sleep.html'],
            'fr' => ['Fil santé jeunes', 'https://www.filsantejeunes.com/sommeil-une-histoire-dado-21651'],
            'de' => ['feel-ok.ch', 'https://www.feel-ok.ch/de_CH/jugendliche/themen/stress/start/schlafprobleme/infos_und_tipps/schlafqualitaet_verbessern.cfm'],
        ]],
        'move' => ['lifestyle', 'fill', '#A6DDB4', null, [
            'en' => ['World Health Organization', 'https://www.who.int/news-room/fact-sheets/detail/physical-activity'],
            'es' => ['Organización Mundial de la Salud', 'https://www.who.int/es/news-room/fact-sheets/detail/physical-activity'],
            'fr' => ['Organisation mondiale de la Santé', 'https://www.who.int/fr/news-room/fact-sheets/detail/physical-activity'],
            'de' => ['Gesundheit.gv.at', 'https://www.gesundheit.gv.at/leben/bewegung/gesund-durch-sport/bewegungsempfehlungen-jugendliche.html'],
        ]],
        'screens' => ['lifestyle', 'slide', '#F4DDA6', null, [
            'en' => ['Nemours KidsHealth', 'https://www.nemours.org/kidshealth/teens/articles/reboot.html'],
            'es' => ['Asociación Española de Pediatría', 'https://www.aeped.es/enfamilia/salud-en-familia/fomo-en-infancia-y-adolescencia-miedo-a-perderse-algo'],
            'fr' => ['Jeunesse, J’écoute', 'https://jeunessejecoute.ca/information/detox-numerique/'],
            'de' => ['Saferinternet.at', 'https://www.saferinternet.at/news-detail/entspannte-vorweihnachtszeit-unsere-tipps-fuer-handypausen-im-advent'],
        ]],

        'compare' => ['general', 'turn', '#F6B2CC', null, [
            'en' => ['YoungMinds', 'https://www.youngminds.org.uk/young-person/blog/comparing-yourself-to-others-how-to-stop-it-bringing-you-down/'],
            'es' => ['UNICEF', 'https://www.unicef.org/argentina/historias/crecer-online-reflexiones-navegacion-mas-consciente'],
            'fr' => ['ciao.ch', 'https://www.ciao.ch/articles/lestime-de-soi-se-construit/'],
            'de' => ['147.ch, Pro Juventute', 'https://www.147.ch/de/artikel/mental-health-and-selbstfuersorge/selbstvertrauen-staerken-tipps-fuer-jugendliche/'],
        ]],
        'friend' => ['general', 'choose', '#9AD9CF', 'b', [
            'en' => ['Childline', 'https://www.childline.org.uk/info-advice/friends-relationships-sex/friends/helping-friend/'],
            'es' => ['UNICEF', 'https://www.unicef.org/lac/conoce-tres-claves-para-apoyar-tus-amigos-y-amigas-con-su-salud-mental'],
            'fr' => ['Jeunesse, J’écoute', 'https://jeunessejecoute.ca/information/comment-aider-un-ami-traverser-une-periode-difficile/'],
            'de' => ['147.ch, Pro Juventute', 'https://www.147.ch/de/article/freundschaften-und-liebe/freunde-haben-probleme-so-kannst-du-helfen/'],
        ]],
        'bully' => ['general', 'choose', '#FFC08F', 'c', [
            'en' => ['UNICEF', 'https://www.unicef.org/stories/how-to-stop-cyberbullying'],
            'es' => ['UNICEF', 'https://www.unicef.org/es/end-violence/ciberacoso-que-es-y-como-detenerlo'],
            'fr' => ['UNICEF', 'https://www.unicef.fr/convention-droits-enfants/protection/maltraitances-infantiles/harcelement-et-violence-lecole/'],
            'de' => ['klicksafe', 'https://www.klicksafe.de/cybermobbing'],
        ]],
    ];

    /**
     * key => [topic, icon on its cover, and in each language the address on YouTube, the seconds, the channel and
     * the language that is spoken, and another icon if that video needs one]. TED-Ed's have subtitles made by
     * people in the four languages.
     */
    private const VIDEOS = [
        'want' => ['financial', '🎰', [
            'en' => ['juO4zxsjSjw', 276, 'TED-Ed', 'en'],
            'es' => ['juO4zxsjSjw', 276, 'TED-Ed', 'en'],
            'fr' => ['DWeBrVdYTbI', 102, '1 jour, 1 question', 'fr', '📺'],
            'de' => ['sRezJTqnuxA', 574, 'WDR neuneinhalb', 'de'],
        ]],
        'thanks' => ['financial', '🎁', [
            'en' => ['WPPPFqsECz0', 601, 'Kurzgesagt', 'en'],
            'es' => ['THuE1d4knEw', 568, 'En Pocas Palabras – Kurzgesagt', 'es'],
            'fr' => ['cTKq45oFvJU', 579, 'Tout Simplement – Kurzgesagt', 'fr'],
            'de' => ['HGKn3iUA5M0', 558, 'Dinge Erklärt – Kurzgesagt', 'de'],
        ]],
        'stress' => ['stress', '🧠', [
            'en' => ['WuyPuH9ojCE', 256, 'TED-Ed', 'en'],
            'es' => ['ErwsvIqoRyI', 260, 'Sé Curioso — TED-Ed', 'es'],
            'fr' => ['WuyPuH9ojCE', 256, 'TED-Ed', 'en'],
            'de' => ['WuyPuH9ojCE', 256, 'TED-Ed', 'en'],
        ]],
        'calm' => ['stress', '🎯', [
            'en' => ['CqgmozFr_GM', 268, 'TED-Ed', 'en'],
            'es' => ['MJ1ugTF7XUU', 257, 'Sé Curioso — TED-Ed', 'es'],
            'fr' => ['CqgmozFr_GM', 268, 'TED-Ed', 'en'],
            'de' => ['CqgmozFr_GM', 268, 'TED-Ed', 'en'],
        ]],
        'night' => ['lifestyle', '🌙', [
            'en' => ['gedoSfZvBgE', 345, 'TED-Ed', 'en'],
            'es' => ['viA1ZK5ud7A', 350, 'Sé Curioso — TED-Ed', 'es'],
            'fr' => ['4yggy1N3jQ8', 102, '1 jour, 1 question', 'fr'],
            'de' => ['gedoSfZvBgE', 345, 'TED-Ed', 'en'],
        ]],
        'steps' => ['lifestyle', '👣', [
            'en' => ['75d_29QWELk', 690, 'Kurzgesagt', 'en'],
            'es' => ['LOWDFWI7BSw', 691, 'En Pocas Palabras – Kurzgesagt', 'es'],
            'fr' => ['DjwxOH3N-gc', 689, 'Tout Simplement – Kurzgesagt', 'fr'],
            'de' => ['OSk0AUT4_8o', 657, 'Dinge Erklärt – Kurzgesagt', 'de'],
        ]],
        'together' => ['general', '✋', [
            'en' => ['rgMwh5Fnp3I', 258, 'UNESCO', 'en'],
            'es' => ['vfMB6H00OP0', 61, 'UNESCO', 'es'],
            'fr' => ['UlsNj315roU', 258, 'UNESCO', 'fr'],
            'de' => ['omFGSh6Sr3Y', 192, 'planet schule, ARD', 'de'],
        ]],
        'friends' => ['general', '🎈', [
            'en' => ['I9hJ_Rux9y0', 729, 'Kurzgesagt', 'en'],
            'es' => ['mWfW4Rnltew', 718, 'En Pocas Palabras – Kurzgesagt', 'es'],
            'fr' => ['trg06GQ3VkU', 756, 'Tout Simplement – Kurzgesagt', 'fr'],
            'de' => ['HYuqC13LZ1Q', 947, 'Dinge Erklärt – Kurzgesagt', 'de'],
        ]],
    ];

    /** The activities of "One hour a day on the move" and their minutes. */
    public const FILL = ['a' => 15, 'b' => 10, 'c' => 25, 'd' => 20, 'e' => 5, 'f' => 30];

    /** Helplines for children and young people, country by country (Child Helpline International). */
    public const HELPLINES = 'https://childhelplineinternational.org/child-network-landing-page/find-a-child-helpline/';

    /** @return string[] */
    public static function articles(?string $topic = null): array
    {
        return self::keys(self::ARTICLES, $topic);
    }

    /** @return string[] */
    public static function videos(?string $topic = null): array
    {
        return self::keys(self::VIDEOS, $topic);
    }

    private static function keys(array $items, ?string $topic): array
    {
        return array_keys($topic === null ? $items : array_filter($items, fn ($item) => $item[0] === $topic));
    }

    /** The name with which an article or a video is switched off: "article:sleep", "video:night". */
    public static function exists(string $name): bool
    {
        [$type, $key] = array_pad(explode(':', $name, 2), 2, '');

        return isset(['article' => self::ARTICLES, 'video' => self::VIDEOS][$type][$key]);
    }

    /**
     * One article. Without a locale, its words are the page's: a hybrid class gets the short ones in two languages
     * and the source in English, which is the language it reads long texts in.
     */
    public static function article(string $key, ?string $locale = null): array
    {
        [$topic, $tool, $colour, $right, $sources] = self::ARTICLES[$key];
        $words = __('wellbeing.items.' . $key, [], $locale);
        [$source, $url] = $sources[self::reads($locale)];

        return compact('key', 'topic', 'tool', 'colour', 'right', 'words', 'source', 'url') + [
            'title' => $words['title'],
            'english' => Hybrid::on() && $locale === null ? __("wellbeing.items.$key.title", [], 'en') : null,
            // its picture is a poster with the title on it, in one language like the ones of the poster room
            'poster' => Posters::dress(__("wellbeing.items.$key.title", [], $locale ?? app()->getLocale()), "images/wellbeing/$key", $colour),
            'options' => array_values(array_filter(['a', 'b', 'c'], fn ($option) => isset($words[$option]) && $tool !== 'fill')),
            'lang' => self::reads($locale),
        ];
    }

    /** One video in the student's language or, if there is none, in English with subtitles in it. */
    public static function video(string $key, ?string $locale = null): array
    {
        [$topic, $icon, $versions] = self::VIDEOS[$key];
        $subtitles = $locale ?? app()->getLocale();
        [$id, $seconds, $channel, $spoken, $own] = $versions[self::reads($locale)] + [4 => null];

        return compact('key', 'topic', 'id', 'channel', 'spoken') + [
            'title' => __('wellbeing.videos.' . $key, [], $locale),
            'icon' => Icon::url($own ?? $icon),
            'length' => sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60),
            'subtitled' => $spoken !== $subtitles,
            'embed' => self::player($id, $subtitles),
            'watch' => 'https://www.youtube.com/watch?v=' . $id,
        ];
    }

    /** Every address of Zedville's own ones: "article:sleep es" => "https://…" (App\Console\Commands\CheckWellbeingLinks). */
    public static function addresses(): array
    {
        $all = ['helplines' => self::HELPLINES];
        foreach (self::ARTICLES as $key => [, , , , $sources]) {
            foreach ($sources as $language => [, $url]) {
                $all["article:$key $language"] = $url;
            }
        }
        foreach (self::VIDEOS as $key => [, , $versions]) {
            foreach ($versions as $language => [$id]) {
                $all["video:$key $language"] = 'https://www.youtube.com/watch?v=' . $id;
            }
        }

        return $all;
    }

    /** The player that leaves no cookies before it is played, with the subtitles on if they are needed. */
    public static function player(string $id, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return 'https://www.youtube-nocookie.com/embed/' . $id . '?' . http_build_query([
            'autoplay' => 1, 'rel' => 0, 'hl' => $locale, 'cc_lang_pref' => $locale, 'cc_load_policy' => 1,
        ]);
    }

    /** The id of a video in any address of YouTube; null if it isn't one. */
    public static function youtubeId(?string $url): ?string
    {
        return preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([\w-]{11})(?![\w-])~', (string) $url, $found) ? $found[1] : null;
    }

    /** The language in which the student reads and watches something long. */
    private static function reads(?string $locale): string
    {
        $locale ??= Hybrid::on() ? 'en' : app()->getLocale();

        return in_array($locale, ['en', 'es', 'fr', 'de'], true) ? $locale : 'en';
    }
}
