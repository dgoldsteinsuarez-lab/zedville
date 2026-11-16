<?php

// FinHero Task 31, «The 50/30/20 rule, made easy», the Junior's (App\Services\Finhero\Pisa\EasyBudgetRule).
// Each question's right option comes first: the page mixes them for each student.
return [
    'title' => 'Die 50/30/20-Regel, ganz einfach',
    'intro' => 'Eine einfache Art, dein Geld aufzuteilen: die Hälfte für das, was du brauchst, etwas weniger als ein Drittel für das, was du dir wünschst, und ein Teil zum Sparen. Mit 100 Ƶ: 50 Ƶ, 30 Ƶ und 20 Ƶ.',
    'help' => [
        'Bedürfnisse: was du immer bezahlen musst, zum Beispiel Wohnung, Essen und Rechnungen.',
        'Wünsche: was dir gefällt, worauf du aber verzichten könntest, zum Beispiel Kino oder ein neues Videospiel.',
        'Sparen: was du für später oder für Unerwartetes zurücklegst.',
        'Mit 100 Ƶ: 50 Ƶ für Bedürfnisse, 30 Ƶ für Wünsche und 20 Ƶ zum Sparen. 50 + 30 + 20 = 100.',
        'Mit 200 Ƶ verdoppelt sich alles: 100 Ƶ, 60 Ƶ und 40 Ƶ.',
    ],
    'questions' => [
        [
            'text' => 'Was davon ist ein Bedürfnis?',
            'options' => ['Das Essen für die Woche', 'Eine Kinokarte', 'Ein neues Videospiel', 'Markenturnschuhe'],
            'why' => 'Auf Essen kann man nicht verzichten; der Rest sind Wünsche.',
        ],
        [
            'text' => 'Was davon ist ein Wunsch?',
            'options' => ['Das Trikot deiner Lieblingsmannschaft', 'Die Stromrechnung', 'Die Miete', 'Die Busfahrkarte zur Schule'],
            'why' => 'Das Trikot ist schön, aber du könntest darauf verzichten. Der Rest muss bezahlt werden.',
        ],
        [
            'text' => 'Mit 100 Ƶ: Wie viel geht nach der 50/30/20-Regel an die Bedürfnisse?',
            'options' => ['50 Ƶ', '30 Ƶ', '20 Ƶ', '100 Ƶ'],
            'why' => '50 % von 100 Ƶ sind 50 Ƶ.',
        ],
        [
            'text' => 'Mit 100 Ƶ: Wie viel sparst du nach der 50/30/20-Regel?',
            'options' => ['20 Ƶ', '30 Ƶ', '50 Ƶ', '10 Ƶ'],
            'why' => '20 % von 100 Ƶ sind 20 Ƶ.',
        ],
        [
            'text' => 'Lucía hat 200 Ƶ. Wie viel kann sie nach der 50/30/20-Regel für Wünsche ausgeben?',
            'options' => ['60 Ƶ', '30 Ƶ', '100 Ƶ', '40 Ƶ'],
            'why' => '200 Ƶ sind doppelt so viel wie 100 Ƶ, also verdoppelt sich auch der Teil für Wünsche: 2 × 30 Ƶ = 60 Ƶ.',
        ],
        [
            'text' => 'Pablo hatte 100 Ƶ und hat 70 Ƶ für Wünsche ausgegeben. Was ist das Problem?',
            'options' => ['Für Bedürfnisse und Sparen bleiben nur 30 Ƶ', 'Keins: Er kann es ausgeben, wie er will', 'Er hat zu viel gespart', 'Für Bedürfnisse bleiben 70 Ƶ'],
            'why' => 'Nach der Regel sind 30 Ƶ für Wünsche. Mit 70 Ƶ Ausgaben bleiben nur 30 Ƶ für Bedürfnisse (50 Ƶ) und Sparen (20 Ƶ), die zusammen 70 Ƶ brauchen.',
        ],
    ],
];
