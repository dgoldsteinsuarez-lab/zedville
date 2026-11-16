<?php

// FinHero Task 25, «Reach your savings goal» (App\Services\Finhero\Pisa\SavingsGoal). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Erreiche dein Sparziel',
    'intro' => 'Um ein Sparziel zu erreichen, musst du wissen, wie viel du schon gespart hast, wie viel noch fehlt und wie viel du jede Woche oder jeden Monat zur Seite legen kannst. Dann kannst du ausrechnen, wie lange es dauert.',
    'help' => [
        'Insgesamt gespart: Zähl zusammen, was du jeden Monat gespart hast. Durchschnitt: Teil die Summe durch die Zahl der Monate.',
        'Was noch fehlt: der Preis deines Ziels − das, was du schon gespart hast.',
        'Die Zeit, die du brauchst: was noch fehlt ÷ was du jeden Monat (oder jede Woche) sparst. Geht es nicht genau auf, rundest du auf: ein Monat mehr.',
        'Beispiel: ein Ziel von 300,00 Ƶ, 120,00 Ƶ gespart und 40,00 Ƶ im Monat: (300,00 Ƶ − 120,00 Ƶ) ÷ 40,00 Ƶ = 4,5, also 5 Monate.',
        'Mit einem Job: dein Verdienst pro Woche = Stunden × Stundenlohn + Trinkgeld. Wenn du einen Teil davon sparst: 25 % von 80,00 Ƶ = 20,00 Ƶ pro Woche.',
        'Spar zuerst: Leg dein Geld am Zahltag zur Seite, bevor du etwas ausgibst. Ein Ziel mit Preis und Datum erreichst du leichter.',
    ],
    'questions' => [
        [
            'text' => 'Lucas spart für ein Fahrrad. Das Diagramm zeigt, wie viel er jeden Monat gespart hat. In welchem Monat hat er am meisten gespart?',
            'options' => ['Im Mai', 'Im Juni', 'Im März', 'Im Januar'],
            'why' => 'Der Mai hat den höchsten Balken: 65,00 Ƶ, mehr als jeder andere Monat.',
            'alt' => 'Balkendiagramm, was Lucas jeden Monat gespart hat: Januar 35,00 Ƶ, Februar 25,00 Ƶ, März 40,00 Ƶ, April 30,00 Ƶ, Mai 65,00 Ƶ, Juni 45,00 Ƶ.',
        ],
        [
            'text' => 'Wie viel hat Lucas in diesen sechs Monaten insgesamt gespart?',
            'options' => ['240,00 Ƶ insgesamt', '65,00 Ƶ insgesamt', '200,00 Ƶ insgesamt', '40,00 Ƶ insgesamt'],
            'why' => 'Zähl die sechs Balken zusammen: 35 + 25 + 40 + 30 + 65 + 45 = 240, also 240,00 Ƶ.',
            'alt' => 'Balkendiagramm, was Lucas jeden Monat gespart hat: Januar 35,00 Ƶ, Februar 25,00 Ƶ, März 40,00 Ƶ, April 30,00 Ƶ, Mai 65,00 Ƶ, Juni 45,00 Ƶ.',
        ],
        [
            'text' => 'Wie viel hat Lucas im Durchschnitt pro Monat gespart?',
            'options' => ['40,00 Ƶ pro Monat', '48,00 Ƶ pro Monat', '45,00 Ƶ pro Monat', '240,00 Ƶ pro Monat'],
            'why' => 'Durchschnitt = Summe ÷ Zahl der Monate: 240,00 Ƶ ÷ 6 = 40,00 Ƶ pro Monat. Wenn du durch 5 teilst (48,00 Ƶ), lässt du einen Monat weg.',
            'alt' => 'Balkendiagramm, was Lucas jeden Monat gespart hat: Januar 35,00 Ƶ, Februar 25,00 Ƶ, März 40,00 Ƶ, April 30,00 Ƶ, Mai 65,00 Ƶ, Juni 45,00 Ƶ.',
        ],
        [
            'text' => 'Das Fahrrad, das Lucas haben will, kostet 420,00 Ƶ. Ab jetzt spart er jeden Monat 45,00 Ƶ. Wie viele Monate braucht er noch, um es zu kaufen?',
            'options' => ['4 Monate', '10 Monate', '5 Monate', '3 Monate'],
            'why' => 'Ihm fehlen noch 420,00 Ƶ − 240,00 Ƶ = 180,00 Ƶ. 180,00 Ƶ ÷ 45,00 Ƶ = 4 Monate. Wenn du vergisst, was er schon gespart hat, kommst du auf 10 Monate.',
            'alt' => 'Lucas\' Ziel: ein Fahrrad für 420,00 Ƶ.',
        ],
        [
            'text' => 'Kai arbeitet zwei Abende pro Woche in einem Café. Sieh dir die Angaben zu seinem Job an. Wie viel verdient er in einer Woche, mit Trinkgeld?',
            'options' => ['90,00 Ƶ pro Woche', '72,00 Ƶ pro Woche', '54,00 Ƶ pro Woche', '108,00 Ƶ pro Woche'],
            'why' => '2 Abende × 4 Stunden = 8 Stunden. 8 × 9,00 Ƶ = 72,00 Ƶ. Dazu 18,00 Ƶ Trinkgeld: 72,00 Ƶ + 18,00 Ƶ = 90,00 Ƶ.',
            'alt' => 'Kais Job im Café Luna: 2 Abende pro Woche, 4 Stunden pro Abend, 9,00 Ƶ pro Stunde und 18,00 Ƶ Trinkgeld pro Woche.',
        ],
        [
            'text' => 'Kai spart 40 % von allem, was er jede Woche verdient, mit Trinkgeld. Wie viele Wochen braucht er, um 720,00 Ƶ für eine Reise zu sparen?',
            'options' => ['20 Wochen', '25 Wochen', '8 Wochen', '10 Wochen'],
            'why' => 'Er verdient 90,00 Ƶ pro Woche und spart 40 % davon: 90,00 Ƶ × 40 ÷ 100 = 36,00 Ƶ. 720,00 Ƶ ÷ 36,00 Ƶ = 20 Wochen. Ohne Trinkgeld würde er nur 28,80 Ƶ pro Woche sparen und 25 Wochen brauchen.',
            'alt' => 'Kais Job im Café Luna: 2 Abende pro Woche, 4 Stunden pro Abend, 9,00 Ƶ pro Stunde und 18,00 Ƶ Trinkgeld pro Woche.',
        ],
    ],
];
