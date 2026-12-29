<?php

// „Handelswege“: Ein Laden bestellt ein Produkt, und seine Teile müssen auf der ganzen Welt gekauft werden (App\Support\TradeRoutes).
// _hy: was eine Hybridklasse in ihren zwei Sprachen statt des längeren Textes liest.
return [
    'pick' => 'Was möchtest du herstellen?',
    'pick_sub' => 'Kauf die Teile auf der ganzen Welt und lass sie pünktlich ankommen.',
    'names' => ['lipstick' => 'Einen Lippenstift', 'spread' => 'Eine Nuss-Nougat-Creme', 'jeans' => 'Eine Jeans', 'phone' => 'Ein Handy'],

    // die Bestellung
    'order' => 'Ein Laden ruft dich an',
    'want' => ['lipstick' => 'Ich brauche :thousand Lippenstifte', 'spread' => 'Ich brauche :thousand Gläser Nuss-Nougat-Creme', 'jeans' => 'Ich brauche :hundred Jeans', 'phone' => 'Ich brauche ein neues Handy'],
    'pays' => 'Er zahlt',
    'limit' => 'Frist',
    'factory' => ['lipstick' => 'Fabrik in Italien', 'spread' => 'Fabrik in Kanada', 'jeans' => 'Stoff und Nähen in Bangladesch', 'phone' => 'Zusammenbau in Indien'],
    'you' => 'Du kaufst die Teile. Was übrig bleibt, gehört dir.',
    'you_hy' => 'Kauf die Teile: Was übrig bleibt, gehört dir.',
    'begin' => 'Anfangen',

    // jedes Teil
    'part' => 'Teil :n von :all',
    'parts' => ['wax' => 'Carnaubawachs', 'red' => 'Karminrot', 'tube' => 'Plastikhülse', 'cocoa' => 'Kakao', 'sugar' => 'Zucker', 'nuts' => 'Haselnüsse', 'cotton' => 'Baumwolle', 'dye' => 'Blauer Farbstoff', 'zip' => 'Reißverschluss', 'chip' => 'Chip', 'screen' => 'Bildschirm', 'magnets' => 'Magnete'],
    'about' => [
        'wax' => 'Damit schmilzt der Lippenstift nicht.', 'red' => 'Es kommt von einem Insekt, das auf Kakteen lebt.', 'tube' => 'Sie ist das teuerste Teil.',
        'cocoa' => 'Er wächst nur in der Nähe des Äquators, wo es heiß ist und viel regnet.', 'cocoa_hy' => 'Er wächst nur in der Nähe des Äquators.', 'sugar' => 'Er füllt fast das halbe Glas!', 'nuts' => 'Sie geben der Creme ihren Geschmack.',
        'cotton' => 'Bangladesch kauft fast seine ganze Baumwolle in anderen Ländern.', 'cotton_hy' => 'Bangladesch kauft sie fast ganz in anderen Ländern.', 'dye' => 'Es ist Indigo, das Blau der Jeans.', 'zip' => 'Schau auf die Buchstaben auf deinem.',
        'chip' => 'Er ist das Gehirn des Handys.', 'screen' => 'Südkorea und China stellen fast alle her.', 'magnets' => 'Mit ihnen klingt und vibriert das Handy.',
    ],
    'where' => 'Wo kaufst du? Tippe und vergleiche.',
    'where_hy' => 'Tippe auf ein Land und vergleiche.',
    'where_one' => 'Es gibt nur einen Ort. Tippe darauf und sieh dir den Weg an.',
    'where_one_hy' => 'Tippe auf das Land und sieh dir den Weg an.',
    'why' => [
        'wax' => ['BR' => 'Die Palme wächst nur hier.'],
        'red' => ['PE' => 'Von hier kommt weltweit das meiste.', 'MX' => 'Schon die Azteken benutzten es hier.', 'ES' => 'Am nächsten und am teuersten.'],
        'tube' => ['CN' => 'Am billigsten und am weitesten weg.', 'TR' => 'Nicht teuer und nicht weit weg.', 'DE' => 'Gleich nebenan, aber mit hohen Löhnen.'],
        'cocoa' => ['CI' => 'Das Land, das am meisten anbaut.', 'GH' => 'Sein Nachbar, fast zum gleichen Preis.', 'EC' => 'Ein Kakao mit viel Aroma.'],
        'sugar' => ['BR' => 'Das Land, das am meisten Zucker verkauft.', 'MX' => 'Näher und schneller.'],
        'nuts' => ['TR' => 'Zwei von drei auf der Welt kommen von hier.', 'US' => 'Fast alle wachsen in Oregon.', 'IT' => 'Die aus dem Piemont sind berühmt.'],
        'cotton' => ['BR' => 'Das Land, das am meisten Baumwolle verkauft.', 'BJ' => 'Nichts verkauft dieses Land mehr.', 'IN' => 'Gleich nebenan.'],
        'dye' => ['CN' => 'Indigo aus einer Fabrik.', 'IN' => 'Indigo aus einer Pflanze, wie früher.'],
        'zip' => ['CN' => 'Der billigste.', 'JP' => 'YKK stellt sie her: Steht das auf deinem?'],
        'chip' => ['KR' => 'Billiger, aber ein Tag mehr.', 'TW' => 'Stellt 7 von 10 der modernsten Chips her.'],
        'screen' => ['CN' => 'Billiger, aber ein Tag mehr.', 'KR' => 'Teurer, aber früher da.'],
        'magnets' => ['CN' => 'Stellt 94 von 100 auf der Welt her.', 'JP' => 'Eines der wenigen Länder, die auch welche herstellen.'],
    ],
    'buy' => 'Kaufen',

    // immer zu sehen: das Geld und der Kalender
    'days' => ':n Tage',
    'one_day' => '1 Tag',
    'day' => 'Tag :n',
    'shop' => 'Der Laden zahlt',
    'left' => 'Für dich',
    'arrives' => 'Ankunft',

    // alles gekauft
    'ready' => 'Alles gekauft!',
    'slowest' => 'Die Teile reisen gleichzeitig: Man muss auf das langsamste warten.',
    'change' => 'Tippe auf ein Teil, um es zu ändern.',
    'on_time' => 'Ankunft an Tag :n, pünktlich.',
    'late' => ':n Tage zu spät: Du bekommst :less weniger.',
    'late_one' => 'Einen Tag zu spät: Du bekommst :less weniger.',
    'cancel' => ':n Tage zu spät: Der Laden will die Ware nicht mehr.',
    'send' => 'Bestellung abschicken',

    // was schiefgeht
    'news' => 'Eilmeldung!',
    'event' => ['lipstick' => 'Ein Schiff blockiert den Suezkanal!', 'spread' => 'Frost in der Türkei!', 'jeans' => 'Indien verkauft keine Baumwolle mehr!', 'phone' => 'China verlangt eine Genehmigung für Magnete!'],
    'event_say' => [
        'lipstick' => 'Deine Hülsen müssen um Afrika herumfahren: 12 Tage mehr.', 'spread' => 'Ein Drittel der Haselnüsse ist verloren, und der Preis steigt auf der ganzen Welt.',
        'jeans' => 'Es behält sie für die eigenen Fabriken. Niemand weiß, wie lange.', 'jeans_hy' => 'Niemand weiß, wie lange.',
        'phone' => 'Die Genehmigung dauert etwa 45 Tage, und dein Handy braucht einen Magneten für :one.', 'phone_hy' => 'Die Genehmigung dauert etwa 45 Tage.',
    ],
    'safe' => [
        'lipstick' => 'Deine Hülsen kommen dort nicht vorbei. In der Nähe zu kaufen war teurer, und heute schützt es dich.', 'lipstick_hy' => 'Deine Hülsen kommen dort nicht vorbei.',
        'jeans' => 'Deine Baumwolle kommt nicht aus Indien: Sie ist weiter unterwegs.', 'phone' => 'Deine Magnete kommen aus Japan. Du hast :two mehr bezahlt, und heute geht es mit deinem Handy weiter.', 'phone_hy' => 'Deine Magnete kommen aus Japan.',
    ],
    'do' => 'Was machst du?',
    'choices' => [
        'lipstick' => ['wait' => 'Auf das Schiff warten', 'plane' => 'Die Hülsen mit dem Flugzeug schicken'], 'spread' => ['pay' => 'Den neuen Preis zahlen', 'fewer' => 'Weniger Haselnüsse nehmen'],
        'jeans' => ['wait' => 'Auf Indien warten', 'recycled' => 'Recycelte Baumwolle nehmen'], 'phone' => ['wait' => 'Auf die Genehmigung warten', 'design' => 'Ein Handy ohne Magnete entwickeln'],
    ],
    'buy_in' => ['BR' => 'In Brasilien kaufen', 'JP' => 'In Japan kaufen', 'TR' => 'In der Türkei kaufen', 'US' => 'In den USA kaufen'],
    'unknown' => 'Welcher Tag?',
    'then' => [
        'lipstick' => ['wait' => 'Am billigsten, aber der Laden wartet nicht.', 'switch' => 'Es kostet mehr und kommt früher an.', 'plane' => 'Es fliegt über das Problem hinweg: schnell, aber teuer.'],
        'spread' => ['pay' => 'Du verdienst weniger, aber der Geschmack bleibt gleich.', 'switch' => 'Auch dort ist der Preis gestiegen, aber weniger.', 'fewer' => 'Heute verdienst du mehr. Wenn deine Kunden es merken, kommen sie morgen nicht wieder.', 'fewer_hy' => 'Heute verdienst du mehr, aber vielleicht merken es deine Kunden.'],
        'jeans' => ['wait' => 'Du hattest Glück: Es dauerte nur eine Woche.', 'switch' => 'Mehr Tage auf dem Meer, aber sie kommt an.', 'recycled' => 'Sie wird dort aus alter Kleidung gemacht.'],
        'phone' => ['wait' => 'Das ganze Handy wartet auf ein Teil für :one.', 'switch' => 'Nur :two mehr, und es geht weiter.', 'design' => 'Eine gute Idee für nächstes Jahr, nicht für heute.'],
    ],
    'real' => [
        'lipstick' => 'Im März 2021 blockierte das Schiff Ever Given den Kanal sechs Tage lang. Mehr als 400 Schiffe mussten warten.',
        'spread' => '2025 gab es in der Türkei Frost. Haselnüsse stiegen von 8 auf 18 Dollar pro Kilo. 2026 sank der Preis wieder.',
        'jeans' => 'Indien machte das am 5. März 2012. Bangladesch kaufte dort fast die Hälfte seiner Baumwolle. Eine Woche später verkaufte Indien wieder.',
        'phone' => 'Im Mai 2025 stand eine Autofabrik von Ford eine Woche lang still, weil sie keine Magnete hatte.',
    ],
    'watch' => 'Den Weg ansehen',

    // der Weg und was übrig bleibt
    'trip' => 'Deine Bestellung ist unterwegs',
    'making' => 'Die Fabrik arbeitet',
    'earn' => 'Du verdienst :zeds!',
    'lose' => 'Du verlierst :zeds',
    'rows' => ['pays' => 'Der Laden zahlt', 'late' => 'Für die Verspätung', 'work' => 'Die Fabrik', 'parts' => 'Die Teile', 'event' => 'Der Zwischenfall'],
    'best' => 'Du konntest :zeds verdienen. Versuchst du es noch einmal?',
    'best_hy' => 'Du konntest :zeds verdienen.',
    'most' => 'Mehr war nicht möglich.',

    // ein Land allein
    'alone' => ['lipstick' => 'Und wenn Italien alles machen würde?', 'spread' => 'Und wenn Kanada alles machen würde?', 'jeans' => 'Und wenn die USA alles machen würden?', 'phone' => 'Und wenn die USA alles machen würden?'],
    'ask' => ['time' => 'Wie lange würde es dauern?', 'money' => 'Was würde es kosten?'],
    'guess' => ['days' => '40 Tage', 'months' => '4 Monate', 'years' => '2 Jahre'],
    'world' => 'Auf der ganzen Welt gekauft',
    'only' => ['lipstick' => 'Nur Italien', 'spread' => 'Nur Kanada', 'jeans' => 'Nur die USA', 'phone' => 'Nur die USA'],
    'time' => ['lipstick' => '4 Monate', 'spread' => '6 Jahre', 'jeans' => '5 Monate', 'phone' => 'mehr als 3 Jahre'],
    'how' => [
        'lipstick' => 'Man müsste die Insekten züchten, ein anderes Wachs testen und die Gussform für die Hülsen bauen.', 'lipstick_hy' => 'Man müsste Insekten züchten und Gussformen bauen.',
        'spread' => 'Der Kakao bräuchte ein geheiztes Gewächshaus. Und ein Haselnussbaum trägt erst nach sechs Jahren Nüsse.', 'spread_hy' => 'Der Kakao bräuchte ein geheiztes Gewächshaus.',
        'jeans' => 'Baumwolle kostet in Texas gleich viel. Teuer ist das Nähen: Dort verdient man viel mehr.', 'jeans_hy' => 'Teuer ist das Nähen: Dort verdient man viel mehr.',
        'phone' => 'Man müsste neue Fabriken bauen. Allein die für Chips dauert 38 Monate.', 'phone_hy' => 'Man müsste neue Fabriken bauen.',
    ],
    'real_alone' => [
        'lipstick' => '2009 baute ein Student ganz allein einen Toaster, vom Eisen bis zum Plastik. Er brauchte neun Monate und 1.187 Pfund. Im Laden kostete er 4.',
        'spread' => '1776 sagte es der Ökonom Adam Smith über Wein: Mit Gewächshäusern könnte auch Schottland ihn herstellen, aber er würde 30-mal so viel kosten.',
        'jeans' => 'Eine Fabrik in Oklahoma näht ihre Jeans dort: Jede kostet sie mehr als 66 Dollar. Die in Bangladesch genähte verkauft sie für 40.',
        'phone' => '2025 rechnete es ein Experte für ein iPhone aus, das nur in den USA hergestellt wird: 3.500 Dollar statt 1.000.',
    ],

    // was man mitnimmt
    'idea' => [
        'chain' => 'Billig und weit weg oder teuer und nah?', 'special' => 'Jedes Land verkauft, was es am besten kann', 'absolute' => 'Jedes Land verkauft, was es am besten kann',
        'labour' => 'Baumwolle kostet fast überall gleich viel', 'comparative' => 'Baumwolle kostet fast überall gleich viel', 'neck' => 'Ein Teil für :one kann ein Handy für :whole aufhalten',
    ],
    'idea_say' => [
        'chain' => 'Viele Unternehmen kaufen an zwei Orten, falls einer ausfällt.',
        'special' => 'Kanada kauft den Kakao dort, wo er wächst. Alles selbst zu machen würde etwa fünfmal so viel kosten.', 'special_hy' => 'Alles selbst zu machen würde etwa fünfmal so viel kosten.',
        'absolute' => 'Kanada kauft den Kakao dort, wo er wächst. Alles selbst zu machen würde etwa fünfmal so viel kosten.', 'absolute_hy' => 'Alles selbst zu machen würde etwa fünfmal so viel kosten.',
        'labour' => 'Den Unterschied macht, was die Menschen fürs Nähen verdienen. Das schafft Arbeit in Bangladesch und billige Kleidung auf der ganzen Welt, aber viele Löhne sind sehr niedrig.', 'labour_hy' => 'Den Unterschied macht, was die Menschen fürs Nähen verdienen.',
        'comparative' => 'Den Unterschied macht, was die Menschen fürs Nähen verdienen. Das schafft Arbeit in Bangladesch und billige Kleidung auf der ganzen Welt, aber viele Löhne sind sehr niedrig.', 'comparative_hy' => 'Den Unterschied macht, was die Menschen fürs Nähen verdienen.',
        'neck' => 'Deshalb suchen Unternehmen für alles, was nicht fehlen darf, mehr als einen Verkäufer.', 'neck_hy' => 'Deshalb ist es besser, mehr als einen Verkäufer zu haben.',
    ],
    'term' => ['chain' => 'Lieferkette', 'special' => 'Spezialisierung', 'absolute' => 'Absoluter Kostenvorteil', 'labour' => 'Arbeitskosten', 'comparative' => 'Komparativer Kostenvorteil', 'neck' => 'Engpass'],
    'term_say' => [
        'chain' => 'Der ganze Weg eines Produkts, von seinen Teilen bis in den Laden.', 'special' => 'Das machen, was man am besten kann, und den Rest kaufen.',
        'absolute' => 'Etwas mit weniger Mitteln herstellen als die anderen.', 'labour' => 'Was die Menschen kosten, die ein Produkt herstellen.',
        'comparative' => 'Das machen, wofür man am wenigsten aufgeben muss. In den USA fehlt jede Stunde Nähen bei Dingen, die mehr wert sind.', 'comparative_hy' => 'Das machen, wofür man am wenigsten aufgeben muss.',
        'neck' => 'Die engste Stelle, die alles andere bremst.',
    ],
    'other' => 'Ein anderes Produkt',
    'approx' => 'Die Preise sind ungefähre Werte.',

    'places' => ['BD' => 'Bangladesch', 'BJ' => 'Benin', 'BR' => 'Brasilien', 'CA' => 'Kanada', 'CI' => 'Elfenbeinküste', 'CN' => 'China', 'DE' => 'Deutschland', 'EC' => 'Ecuador', 'ES' => 'Spanien', 'GH' => 'Ghana', 'IN' => 'Indien', 'IT' => 'Italien', 'JP' => 'Japan', 'KR' => 'Südkorea', 'MX' => 'Mexiko', 'PE' => 'Peru', 'TR' => 'Türkei', 'TW' => 'Taiwan', 'US' => 'USA'],
    'alt' => [
        'call' => 'Eine Ladenbesitzerin telefoniert in ihrem Laden mit leeren Regalen.', 'full' => 'Ein Lieferant bringt die Kisten und die Ladenbesitzerin jubelt: Der Laden ist voll.', 'late' => 'Der Laden ist noch leer. Die Kunden fragen nach, und die Ladenbesitzerin schaut sie an, neben einer Uhr.',
        'suez' => 'Ein riesiges Schiff steckt quer im Suezkanal. Die anderen warten in einer Reihe.', 'frost' => 'Eine Person mit Haselnüssen in den Händen, zwischen vereisten Haselnussbäumen.', 'cotton' => 'Ein Wachmann hält eine Käuferin auf. Dahinter liegt ein Lager voller Baumwolle.',
        'magnet' => 'Ein Fließband steht still: Den Handys fehlt ein rundes Teil, und die Kiste ist leer.', 'alone_lipstick' => 'Ein Junge wartet neben einer Sanduhr, zwischen Kakteen voller roter Insekten.',
        'alone_spread' => 'Kakaobäume in einem geheizten Gewächshaus, mitten im Schnee.', 'alone_jeans' => 'Eine Person näht allein eine Jeans. Auf dem Etikett stehen 66 Dollar.', 'alone_phone' => 'Eine Handyfabrik im Bau, mit Kränen und einem Bagger.',
    ],
];
