<?php

// «Broken windows»: what is read before voting on it (resources/views/education/city-hall/_windows-story.blade.php).
// Its question is in referendums.php, its letters in mail.php ('vandalism') and its numbers in App\Services\BrokenWindows.

return [
    'steps' => ['Das Experiment', 'Die Idee', 'Zedville', 'Deine Stimme'],
    'next' => 'Weiter',
    'back' => 'Zurück',
    'vote' => 'Zum Stimmzettel',
    'again' => 'Noch einmal lesen',
    'cars' => [
        'title' => '1969: zwei verlassene Autos',
        'bronx' => 'Bronx, New York',
        'bronx_say' => 'Schon bald nahmen Leute Teile dieses Autos mit.',
        'palo' => 'Palo Alto, Kalifornien',
        'palo_say' => 'Mehr als eine Woche lang rührte niemand dieses Auto an.',
        'ask' => 'Dann schlug der Forscher selbst mit einem Hammer auf das zweite Auto. Was taten die Leute?',
        'a' => [
            'join' => 'Sie zerstörten es auch',
            'fix' => 'Sie reparierten es',
            'none' => 'Sie ließen es in Ruhe',
        ],
        'say' => 'Bald machten andere mit. Wenn etwas schon kaputt ist, scheint es weniger schlimm, noch mehr zu zerstören.',
    ],
    'idea' => [
        'title' => '„Zerbrochene Fenster“',
        'say' => '1982 schrieben zwei Forscher: Ein kaputtes Fenster, das niemand repariert, zeigt, dass es allen egal ist, und bald gibt es mehr davon.',
        'metro' => 'Von 1984 bis 1989 probierte es die New Yorker U-Bahn aus: Ein Zug mit neuem Graffiti fuhr erst wieder, wenn er sauber war.',
        'doubt' => 'Sank dadurch die Kriminalität? Fachleute sind sich nicht einig. Sie sank auch in Städten, die das nicht taten.',
    ],
    'bill' => [
        'title' => 'Und in Zedville?',
        'say' => 'Der Bürgermeister will alle Schäden sofort reparieren, wie New York bei seinen Zügen.',
        'lamps' => ':n Laternen',
        'benches' => ':n Bänke',
        'shelter' => 'Ein Wartehäuschen',
        'walls' => 'Wände reinigen',
        'each' => 'je :n Ƶ',
        'total' => 'Insgesamt',
        'split' => ':total für :residents Einwohner: je :fee, einmalig.',
    ],
    'choice' => [
        'title' => 'Bei dieser Abstimmung geht es um dein Geld',
        'yes' => 'Mehr Stimmen für Ja',
        'yes_say' => 'Alle zahlen :fee, auch wer mit Nein stimmt. Die Stadt repariert alles.',
        'no' => 'Mehr Stimmen für Nein oder Gleichstand',
        'no_say' => 'Jetzt zahlst du nichts. Die Schäden bleiben und könnten auch dein Zuhause treffen.',
    ],
    'alt' => [
        'bronx' => 'Ein Auto ohne Räder, mit einer Tür auf dem Boden und Glasscherben, in einer Straße mit Backsteinhäusern.',
        'palo' => 'Dasselbe Auto, unversehrt, in einer ruhigen Straße mit Gärten.',
        'metro' => 'Jemand reinigt einen U-Bahn-Zug von Graffiti.',
        'broken' => 'Eine Wand mit Graffiti, eine kaputte Laterne und eine kaputte Bank.',
    ],
];
