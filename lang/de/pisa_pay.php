<?php

// FinHero Task 22, «Gross and net pay» (App\Services\Finhero\Pisa\GrossAndNet). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Brutto- und Nettolohn',
    'intro' => 'Der Bruttolohn ist das, was du verdienst, bevor etwas abgezogen wird. Der Nettolohn ist das, was nach den Abzügen, zum Beispiel der Lohnsteuer, auf deinem Konto ankommt.',
    'help' => [
        'Der Bruttolohn ist das, was du vor den Abzügen verdienst. Bei Stundenlohn: Stunden × Lohn pro Stunde, also 20 Stunden × 9,00 Ƶ = 180,00 Ƶ.',
        'Abzüge werden von deinem Bruttolohn abgezogen, bevor du ihn bekommst: die Lohnsteuer und die Sozialversicherungsbeiträge.',
        'Nettolohn = Bruttolohn − Abzüge: 1.000,00 Ƶ − 150,00 Ƶ = 850,00 Ƶ. Der Nettolohn ist das Geld, das auf deinem Konto ankommt.',
        'Um einen Abzug in % zu sehen, teile ihn durch den Bruttolohn: 150,00 Ƶ ÷ 1.000,00 Ƶ = 0,15, also 15 %.',
        'Ändert sich dein Bruttolohn und bleiben die Abzüge beim gleichen Prozentsatz, dann rechne sie vom neuen Bruttolohn neu aus.',
        'Im echten Leben: Prüf jede Gehaltsabrechnung (Stunden, Bruttolohn, Abzüge) und heb sie auf: Wer eine Wohnung mietet oder einen Kredit möchte, muss oft die letzten Gehaltsabrechnungen zeigen.',
    ],
    'questions' => [
        [
            'text' => 'Anas Bruttolohn beträgt 2.400,00 Ƶ, und ihre Abzüge betragen 600,00 Ƶ. Wie hoch ist ihr Nettolohn?',
            'options' => ['Nettolohn: 1.800,00 Ƶ', 'Nettolohn: 3.000,00 Ƶ', 'Nettolohn: 2.400,00 Ƶ', 'Nettolohn: 600,00 Ƶ'],
            'why' => 'Nettolohn = Bruttolohn − Abzüge: 2.400,00 Ƶ − 600,00 Ƶ = 1.800,00 Ƶ.',
            'alt' => 'Anas Lohn: Ihr Bruttolohn beträgt 2.400,00 Ƶ; 600,00 Ƶ davon sind Abzüge, der Rest ist ihr Nettolohn.',
        ],
        [
            'text' => 'Sara arbeitet im Zedville Café. Welche Zeile ihrer Gehaltsabrechnung ist ein Abzug?',
            'options' => ['Die Sozialversicherungsbeiträge', 'Der Bruttolohn', 'Der Nettolohn', 'Die Arbeitsstunden'],
            'why' => 'Die Sozialversicherungsbeiträge werden von ihrem Bruttolohn abgezogen, genau wie die Lohnsteuer. Der Bruttolohn ist das, was sie vor den Abzügen verdient, und der Nettolohn das, was übrig bleibt.',
            'alt' => 'Saras Gehaltsabrechnung für März im Zedville Café: 160 Stunden zu 10,00 Ƶ, Bruttolohn 1.600,00 Ƶ, Lohnsteuer −192,00 Ƶ, Sozialversicherungsbeiträge −128,00 Ƶ, Abzüge gesamt −320,00 Ƶ, Nettolohn 1.280,00 Ƶ.',
        ],
        [
            'text' => 'Omar arbeitet in einem Café an 3 Abenden pro Woche je 5 Stunden, für 8,00 Ƶ pro Stunde. Dazu bekommt er etwa 60,00 Ƶ Trinkgeld pro Woche. Wie viel Geld bekommt er in einer Woche?',
            'options' => ['180,00 Ƶ pro Woche', '120,00 Ƶ pro Woche', '100,00 Ƶ pro Woche', '124,00 Ƶ pro Woche'],
            'why' => '5 Stunden × 3 Abende = 15 Stunden. 15 × 8,00 Ƶ = 120,00 Ƶ Lohn, dazu 60,00 Ƶ Trinkgeld: 180,00 Ƶ.',
            'alt' => 'Omars Woche: je 5 Stunden am Freitag-, Samstag- und Sonntagabend für 8,00 Ƶ pro Stunde, dazu etwa 60,00 Ƶ Trinkgeld.',
        ],
        [
            'text' => 'Wie viel Prozent von Saras Bruttolohn gehen an die Lohnsteuer?',
            'options' => ['12 %', '15 %', '20 %', '8 %'],
            'why' => '192,00 Ƶ ÷ 1.600,00 Ƶ = 0,12, also 12 %. Auf 15 % kommt man, wenn man durch den Nettolohn teilt, und 20 % sind alle Abzüge zusammen.',
            'alt' => 'Saras Gehaltsabrechnung für März im Zedville Café: 160 Stunden zu 10,00 Ƶ, Bruttolohn 1.600,00 Ƶ, Lohnsteuer −192,00 Ƶ, Sozialversicherungsbeiträge −128,00 Ƶ, Abzüge gesamt −320,00 Ƶ, Nettolohn 1.280,00 Ƶ.',
        ],
        [
            'text' => 'Ab dem Intermediate behält die Jugendsteuer von Zedville an jedem Zahltag 2 % deines Gehalts ein. Dein Gehalt beträgt 3.952,40 Ƶ. Wie viel wird einbehalten, und wie viel bleibt dir?',
            'options' => ['Es werden 79,05 Ƶ einbehalten, dir bleiben 3.873,35 Ƶ', 'Es werden 7,90 Ƶ einbehalten, dir bleiben 3.944,50 Ƶ', 'Es werden 790,48 Ƶ einbehalten, dir bleiben 3.161,92 Ƶ', 'Es werden 79,05 Ƶ einbehalten, dir bleiben 4.031,45 Ƶ'],
            'why' => '2 % von 3.952,40 Ƶ sind 3.952,40 Ƶ × 0,02 = 79,05 Ƶ (gerundet). 3.952,40 Ƶ − 79,05 Ƶ = 3.873,35 Ƶ.',
            'alt' => 'Dein Girokonto bei der Universal Bank am Zahltag: Gehaltseingang +3.952,40 Ƶ, danach die Jugendsteuer (2 % einbehalten).',
        ],
        [
            'text' => 'Nächsten Monat steigt Saras Bruttolohn auf 1.800,00 Ƶ, und ihre Abzüge bleiben beim gleichen Anteil ihres Bruttolohns. Wie hoch wird ihr Nettolohn sein?',
            'options' => ['Nettolohn: 1.440,00 Ƶ', 'Nettolohn: 1.480,00 Ƶ', 'Nettolohn: 1.584,00 Ƶ', 'Nettolohn: 1.800,00 Ƶ'],
            'why' => 'Ihre Abzüge betragen 320,00 Ƶ ÷ 1.600,00 Ƶ = 20 % ihres Bruttolohns. 20 % von 1.800,00 Ƶ sind 360,00 Ƶ, also beträgt ihr Nettolohn 1.800,00 Ƶ − 360,00 Ƶ = 1.440,00 Ƶ. 1.480,00 Ƶ wären es mit den alten Abzügen.',
            'alt' => 'Saras Gehaltsabrechnung für März im Zedville Café: 160 Stunden zu 10,00 Ƶ, Bruttolohn 1.600,00 Ƶ, Lohnsteuer −192,00 Ƶ, Sozialversicherungsbeiträge −128,00 Ƶ, Abzüge gesamt −320,00 Ƶ, Nettolohn 1.280,00 Ƶ.',
        ],
    ],
];
