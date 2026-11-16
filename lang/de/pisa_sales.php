<?php

// FinHero Task 21, «Sales and discounts» (App\Services\Finhero\Pisa\Discounts). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Rabatte und Sonderangebote',
    'intro' => 'Bei Rabattaktionen sinken die Preise um einen Prozentsatz oder um einen festen Betrag. Rechne aus, was du wirklich zahlst, bevor du dich entscheidest.',
    'help' => [
        'Fang mit 10 % an: 10 % von 30,00 Ƶ sind 3,00 Ƶ. Dann sind 20 % 6,00 Ƶ und 5 % 1,50 Ƶ.',
        'Reduzierter Preis = Preis − Rabatt: Bei 20 % Rabatt sind das 30,00 Ƶ − 6,00 Ƶ = 24,00 Ƶ.',
        'Um „20 % Rabatt“ mit „5 Ƶ Rabatt“ zu vergleichen, rechne in beiden Fällen den Endpreis aus: Vergleiche die Preise, nicht die Zahlen auf den Schildern.',
        '„Zweites Teil zum halben Preis“: Zähl beide Preise zusammen und teile durch 2. Zwei Teile zu je 10,00 Ƶ kosten 10,00 Ƶ + 5,00 Ƶ = 15,00 Ƶ, also 7,50 Ƶ pro Stück: 25 % Rabatt, nicht 50 %.',
        'Zwei Prozentsätze nacheinander darf man nicht einfach addieren: Der zweite wird vom neuen Preis berechnet.',
        'Ein Rabatt spart dir nur Geld, wenn du die Sache sowieso gebraucht hättest. In der EU muss bei einer Preisermäßigung der alte Preis der niedrigste Preis des Ladens aus den letzten 30 Tagen sein.',
    ],
    'questions' => [
        [
            'text' => 'Der Rucksack ist um 50 % reduziert. Was kostet er jetzt?',
            'options' => ['Er kostet 20,00 Ƶ', 'Er kostet 30,00 Ƶ', 'Er kostet 35,00 Ƶ', 'Er kostet 10,00 Ƶ'],
            'why' => '50 % sind die Hälfte: Die Hälfte von 40,00 Ƶ sind 20,00 Ƶ.',
            'alt' => 'Zwei Preisschilder mit Rabatt: ein Rucksack für 40,00 Ƶ mit 50 % Rabatt und eine Jacke für 60,00 Ƶ mit 15 % Rabatt.',
        ],
        [
            'text' => 'Die Jacke kostet 60,00 Ƶ und ist mit 15 % Rabatt im Angebot. Was ist der reduzierte Preis?',
            'options' => ['Sie kostet 51,00 Ƶ', 'Sie kostet 45,00 Ƶ', 'Sie kostet 54,00 Ƶ', 'Sie kostet 9,00 Ƶ'],
            'why' => '10 % von 60,00 Ƶ sind 6,00 Ƶ und 5 % sind 3,00 Ƶ, also sind 15 % 9,00 Ƶ. Reduzierter Preis: 60,00 Ƶ − 9,00 Ƶ = 51,00 Ƶ.',
            'alt' => 'Zwei Preisschilder mit Rabatt: ein Rucksack für 40,00 Ƶ mit 50 % Rabatt und eine Jacke für 60,00 Ƶ mit 15 % Rabatt.',
        ],
        [
            'text' => 'Dieselben Kopfhörer sind in zwei Läden reduziert. Laden A: 80,00 Ƶ mit 20 % Rabatt. Laden B: 75,00 Ƶ mit 15,00 Ƶ Rabatt. Wo sind sie günstiger?',
            'options' => ['In Laden B, um 4,00 Ƶ', 'In Laden A, um 4,00 Ƶ', 'Sie kosten gleich viel', 'In Laden A, weil 20 mehr ist als 15'],
            'why' => 'Laden A: 20 % von 80,00 Ƶ sind 16,00 Ƶ, also kosten sie 80,00 Ƶ − 16,00 Ƶ = 64,00 Ƶ. Laden B: 75,00 Ƶ − 15,00 Ƶ = 60,00 Ƶ. In Laden B sind sie 4,00 Ƶ günstiger.',
            'alt' => 'Dieselben Kopfhörer in zwei Läden: in Laden A 80,00 Ƶ mit 20 % Rabatt, in Laden B 75,00 Ƶ mit 15,00 Ƶ Rabatt.',
        ],
        [
            'text' => 'T-Shirts kosten je 12,00 Ƶ, und das zweite gibt es zum halben Preis. Nora kauft zwei. Wie viel zahlt sie, und was kostet jedes wirklich?',
            'options' => ['18,00 Ƶ insgesamt: 9,00 Ƶ pro Stück', '12,00 Ƶ insgesamt: 6,00 Ƶ pro Stück', '24,00 Ƶ insgesamt: 12,00 Ƶ pro Stück', '18,00 Ƶ insgesamt: 6,00 Ƶ pro Stück'],
            'why' => 'Das erste kostet 12,00 Ƶ und das zweite 6,00 Ƶ: insgesamt 18,00 Ƶ. 18,00 Ƶ ÷ 2 = 9,00 Ƶ pro Stück, also 25 % Rabatt auf jedes T-Shirt, nicht 50 %.',
            'alt' => 'T-Shirts für je 12,00 Ƶ mit einem Schild: zweites T-Shirt zum halben Preis.',
        ],
        [
            'text' => 'Ein Videospiel kostet 50,00 Ƶ. Im Januar steigt sein Preis um 10 %. Im Juli sinkt er um 10 %. Was kostet es im Juli?',
            'options' => ['Es kostet 49,50 Ƶ', 'Es kostet 50,00 Ƶ', 'Es kostet 45,00 Ƶ', 'Es kostet 55,00 Ƶ'],
            'why' => '10 % mehr: 50,00 Ƶ + 5,00 Ƶ = 55,00 Ƶ. Dann: 10 % von 55,00 Ƶ sind 5,50 Ƶ, also 55,00 Ƶ − 5,50 Ƶ = 49,50 Ƶ. Die zweiten 10 % werden von einem höheren Preis berechnet, deshalb sind sie mehr als 5,00 Ƶ.',
            'alt' => 'Ein Videospiel: jetzt 50,00 Ƶ, im Januar 10 % mehr und im Juli 10 % weniger.',
        ],
        [
            'text' => 'Turnschuhe kosten 70,00 Ƶ. Auf dem Preisschild stehen 20 % Rabatt, und an der Kasse gibt es noch einmal 10 % auf den reduzierten Preis. Wie viel zahlt Kai, und wie viel Rabatt ist das insgesamt?',
            'options' => ['50,40 Ƶ: 28 % Rabatt', '49,00 Ƶ: 30 % Rabatt', '56,00 Ƶ: 20 % Rabatt', '63,00 Ƶ: 10 % Rabatt'],
            'why' => 'Mit 20 % Rabatt: 70,00 Ƶ − 14,00 Ƶ = 56,00 Ƶ. Dann: 10 % von 56,00 Ƶ sind 5,60 Ƶ, also 56,00 Ƶ − 5,60 Ƶ = 50,40 Ƶ. Kai spart 19,60 Ƶ, das sind 28 % von 70,00 Ƶ, nicht 30 %.',
            'alt' => 'Turnschuhe für 70,00 Ƶ mit einem Schild „20 % Rabatt“, und an der Kasse ein Hinweis: zusätzlich 10 % Rabatt.',
        ],
    ],
];
