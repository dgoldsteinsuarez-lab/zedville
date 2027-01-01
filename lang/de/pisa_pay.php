<?php

// FinHero Task 22, «Gross and net pay» (App\Services\Finhero\Pisa\GrossAndNet). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Brutto- und Nettolohn',
    'intro' => 'Der Bruttolohn ist das, was du verdienst, bevor etwas abgezogen wird. Der Nettolohn ist das, was nach den Abzügen, zum Beispiel der Lohnsteuer, auf deinem Konto ankommt.',
    'help' => [
        'Der Bruttolohn ist das, was du vor den Abzügen verdienst. Bei Stundenlohn: Stunden × Lohn pro Stunde, also 20 Stunden × 9 Ƶ = 180 Ƶ.',
        'Abzüge werden von deinem Bruttolohn abgezogen, bevor du ihn bekommst: die Lohnsteuer und die Sozialversicherungsbeiträge.',
        'Nettolohn = Bruttolohn − Abzüge: 1.000 Ƶ − 150 Ƶ = 850 Ƶ. Der Nettolohn ist das Geld, das auf deinem Konto ankommt.',
        'Um einen Abzug in % zu sehen, teile ihn durch den Bruttolohn: 150 Ƶ ÷ 1.000 Ƶ = 0,15, also 15 %.',
        'Ändert sich dein Bruttolohn und bleiben die Abzüge beim gleichen Prozentsatz, dann rechne sie vom neuen Bruttolohn neu aus.',
        'Im echten Leben: Prüf jede Gehaltsabrechnung (Stunden, Bruttolohn, Abzüge) und heb sie auf: Wer eine Wohnung mietet oder einen Kredit möchte, muss oft die letzten Gehaltsabrechnungen zeigen.',
    ],
    'questions' => [
        [
            'text' => 'Anas Bruttolohn beträgt 2.400 Ƶ, und ihre Abzüge betragen 600 Ƶ. Wie hoch ist ihr Nettolohn?',
            'options' => ['Nettolohn: 1.800 Ƶ', 'Nettolohn: 3.000 Ƶ', 'Nettolohn: 2.400 Ƶ', 'Nettolohn: 600 Ƶ'],
            'why' => 'Nettolohn = Bruttolohn − Abzüge: 2.400 Ƶ − 600 Ƶ = 1.800 Ƶ.',
            'alt' => 'Anas Lohn: Ihr Bruttolohn beträgt 2.400 Ƶ; 600 Ƶ davon sind Abzüge, der Rest ist ihr Nettolohn.',
        ],
        [
            'text' => 'Sara arbeitet im Zedville Café. Welche Zeile ihrer Gehaltsabrechnung ist ein Abzug?',
            'options' => ['Die Sozialversicherungsbeiträge', 'Der Bruttolohn', 'Der Nettolohn', 'Die Arbeitsstunden'],
            'why' => 'Die Sozialversicherungsbeiträge werden von ihrem Bruttolohn abgezogen, genau wie die Lohnsteuer. Der Bruttolohn ist das, was sie vor den Abzügen verdient, und der Nettolohn das, was übrig bleibt.',
            'alt' => 'Saras Gehaltsabrechnung für März im Zedville Café: 160 Stunden zu 10 Ƶ, Bruttolohn 1.600 Ƶ, Lohnsteuer −192 Ƶ, Sozialversicherungsbeiträge −128 Ƶ, Abzüge gesamt −320 Ƶ, Nettolohn 1.280 Ƶ.',
        ],
        [
            'text' => 'Omar arbeitet in einem Café an 3 Abenden pro Woche je 5 Stunden, für 8 Ƶ pro Stunde. Dazu bekommt er etwa 60 Ƶ Trinkgeld pro Woche. Wie viel Geld bekommt er in einer Woche?',
            'options' => ['180 Ƶ pro Woche', '120 Ƶ pro Woche', '100 Ƶ pro Woche', '124 Ƶ pro Woche'],
            'why' => '5 Stunden × 3 Abende = 15 Stunden. 15 × 8 Ƶ = 120 Ƶ Lohn, dazu 60 Ƶ Trinkgeld: 180 Ƶ.',
            'alt' => 'Omars Woche: je 5 Stunden am Freitag-, Samstag- und Sonntagabend für 8 Ƶ pro Stunde, dazu etwa 60 Ƶ Trinkgeld.',
        ],
        [
            'text' => 'Wie viel Prozent von Saras Bruttolohn gehen an die Lohnsteuer?',
            'options' => ['12 %', '15 %', '20 %', '8 %'],
            'why' => '192 Ƶ ÷ 1.600 Ƶ = 0,12, also 12 %. Auf 15 % kommt man, wenn man durch den Nettolohn teilt, und 20 % sind alle Abzüge zusammen.',
            'alt' => 'Saras Gehaltsabrechnung für März im Zedville Café: 160 Stunden zu 10 Ƶ, Bruttolohn 1.600 Ƶ, Lohnsteuer −192 Ƶ, Sozialversicherungsbeiträge −128 Ƶ, Abzüge gesamt −320 Ƶ, Nettolohn 1.280 Ƶ.',
        ],
        [
            'text' => 'Ab der Stufe Intermediate behält die Jugendsteuer von Zedville an jedem Zahltag 2 % deines Gehalts ein. Wie viel wird bei einem Gehalt von 3.950 Ƶ einbehalten, und wie viel bleibt dir?',
            'options' => ['Es werden 79 Ƶ einbehalten, dir bleiben 3.871 Ƶ', 'Es werden 7,90 Ƶ einbehalten, dir bleiben 3.942,10 Ƶ', 'Es werden 790 Ƶ einbehalten, dir bleiben 3.160 Ƶ', 'Es werden 79 Ƶ einbehalten, dir bleiben 4.029 Ƶ'],
            'why' => '2 % von 3.950 Ƶ sind 3.950 Ƶ × 0,02 = 79 Ƶ. 3.950 Ƶ − 79 Ƶ = 3.871 Ƶ.',
            'alt' => 'Ein Girokonto bei der Universal Bank am Zahltag: Gehaltseingang +3.950 Ƶ, danach die Jugendsteuer (2 % einbehalten).',
        ],
        [
            'text' => 'Nächsten Monat steigt Saras Bruttolohn auf 1.800 Ƶ, und der Anteil der Abzüge am Bruttolohn bleibt gleich. Wie hoch wird ihr Nettolohn sein?',
            'options' => ['Nettolohn: 1.440 Ƶ', 'Nettolohn: 1.480 Ƶ', 'Nettolohn: 1.584 Ƶ', 'Nettolohn: 1.800 Ƶ'],
            'why' => 'Ihre Abzüge betragen 320 Ƶ ÷ 1.600 Ƶ = 20 % ihres Bruttolohns. 20 % von 1.800 Ƶ sind 360 Ƶ, also beträgt ihr Nettolohn 1.800 Ƶ − 360 Ƶ = 1.440 Ƶ. Mit den alten Abzügen kommst du auf 1.480 Ƶ.',
            'alt' => 'Saras Gehaltsabrechnung für März im Zedville Café: 160 Stunden zu 10 Ƶ, Bruttolohn 1.600 Ƶ, Lohnsteuer −192 Ƶ, Sozialversicherungsbeiträge −128 Ƶ, Abzüge gesamt −320 Ƶ, Nettolohn 1.280 Ƶ.',
        ],
    ],
];
