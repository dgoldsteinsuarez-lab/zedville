<?php

// FinHero Task 26, «Insurance and the excess» (App\Services\Finhero\Pisa\InsuranceExcess). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Versicherung und Selbstbeteiligung',
    'intro' => 'Mit einer Versicherung zahlst du einen Preis, den Beitrag, und die Versicherung zahlt, wenn etwas passiert – bis auf einen Teil, den du immer selbst zahlst: die Selbstbeteiligung. Rechne aus, wer in jedem Fall was zahlt.',
    'help' => [
        'Der Beitrag ist der Preis der Versicherung. Du zahlst ihn jedes Jahr oder jeden Monat, auch wenn nichts passiert.',
        'Die Selbstbeteiligung ist der Teil jedes Schadens, den du selbst zahlst. Die Versicherung zahlt den Rest: Bei einer Reparatur für 600 Ƶ mit 100 Ƶ Selbstbeteiligung zahlst du 100 Ƶ und die Versicherung 500 Ƶ.',
        'Kostet die Reparatur weniger als die Selbstbeteiligung, zahlst du alles selbst, und die Versicherung zahlt nichts.',
        'Bei der Krankenversicherung heißt die Selbstbeteiligung oft Selbstbehalt, und oft kommt eine Zuzahlung dazu: Erst zahlst du den Selbstbehalt, dann einen Prozentsatz vom Rest. Eine Rechnung über 1.000 Ƶ mit 200 Ƶ Selbstbehalt und 20 % Zuzahlung: 200 Ƶ + 160 Ƶ = 360 Ƶ für dich.',
        'Der Beitrag hängt vom Risiko ab: Wer eher einen Schaden meldet, zahlt mehr. Ein Jahr ohne Schaden bringt oft einen Rabatt auf den Beitrag im nächsten Jahr (Schadenfreiheitsrabatt).',
        'Im echten Leben: Eine höhere Selbstbeteiligung macht den Beitrag günstiger. Leg aber genug Geld zurück, um sie zu bezahlen, wenn etwas passiert.',
    ],
    'questions' => [
        [
            'text' => 'Elif ist 17 und fährt Motorroller. Sie schließt die ZedSafe-Versicherung aus dem Bild ab. Wie hoch ist ihr Beitrag?',
            'options' => ['360 Ƶ im Jahr: der Preis der Versicherung', '250 Ƶ: der Teil jeder Reparatur, den sie selbst zahlt', '360 Ƶ: das Geld, das ihr die Versicherung jedes Jahr gibt', '250 Ƶ im Jahr: der Preis der Versicherung'],
            'why' => 'Der Beitrag ist der Preis der Versicherung: 360 Ƶ im Jahr, auch wenn sie keinen Unfall hat. Die 250 Ƶ sind die Selbstbeteiligung, der Teil jeder Reparatur, den sie selbst zahlt.',
            'alt' => 'ZedSafe-Rollerversicherung: Beitrag 360 Ƶ im Jahr für Fahrer von 16 bis 18 Jahren, Selbstbeteiligung 250 Ƶ pro Schaden, versichert Unfälle und Diebstahl, ohne Schaden 10 % weniger im nächsten Jahr.',
        ],
        [
            'text' => 'Elif fährt gegen einen Pfosten. Niemand wird verletzt, aber die Reparatur kostet 1.000 Ƶ. Wie viel zahlt die Versicherung?',
            'options' => ['Sie zahlt 750 Ƶ', 'Sie zahlt 1.000 Ƶ', 'Sie zahlt 250 Ƶ', 'Sie zahlt 640 Ƶ'],
            'why' => 'Elif zahlt die ersten 250 Ƶ, die Selbstbeteiligung. Die Versicherung zahlt den Rest: 1.000 Ƶ − 250 Ƶ = 750 Ƶ. Der Beitrag (360 Ƶ) wird nicht abgezogen: Den hat sie schon bezahlt.',
            'alt' => 'Zwei Reparaturrechnungen: Elifs Unfall, 1.000 Ƶ, und Kais Kratzer, 180 Ƶ. Die Selbstbeteiligung bei ZedSafe beträgt 250 Ƶ pro Schaden.',
        ],
        [
            'text' => 'Kai ist 16 und hat dieselbe Versicherung. Einen Kratzer an seinem Roller zu reparieren kostet 180 Ƶ. Wie viel zahlt die Versicherung?',
            'options' => ['Nichts: Kai zahlt die 180 Ƶ selbst', '180 Ƶ: alles', '250 Ƶ: die Selbstbeteiligung', '70 Ƶ'],
            'why' => 'Die Reparatur kostet weniger als die 250 Ƶ Selbstbeteiligung, also zahlt Kai alles selbst, und die Versicherung zahlt nichts. Einen Schaden zu melden lohnt sich nur, wenn er mehr kostet als die Selbstbeteiligung.',
            'alt' => 'Zwei Reparaturrechnungen: Elifs Unfall, 1.000 Ƶ, und Kais Kratzer, 180 Ƶ. Die Selbstbeteiligung bei ZedSafe beträgt 250 Ƶ pro Schaden.',
        ],
        [
            'text' => 'Sieh dir die ZedSafe-Beiträge nach Alter an. Warum zahlen Fahrer von 16 bis 18 Jahren am meisten, um denselben Roller zu versichern?',
            'options' => ['Sie haben im Durchschnitt mehr Unfälle, also rechnet die Versicherung damit, für sie mehr zu zahlen', 'Sie haben meist mehr Geld zum Ausgeben, also kann die Versicherung mehr verlangen', 'Ihre Roller sind neuer, also kosten Reparaturen mehr', 'Ein Gesetz verlangt, dass junge Leute mehr für Versicherungen zahlen'],
            'why' => 'Versicherungen legen den Beitrag nach dem Risiko fest: Eine Gruppe mit mehr Unfällen kostet die Versicherung mehr, also zahlt sie einen höheren Beitrag. Mit dem Alter und weniger Unfällen sinkt der Beitrag: 360 Ƶ, dann 240 Ƶ, dann 150 Ƶ.',
            'alt' => 'ZedSafe-Jahresbeiträge für denselben Roller: 360 Ƶ für Fahrer von 16 bis 18 Jahren, 240 Ƶ von 19 bis 24 und 150 Ƶ ab 25.',
        ],
        [
            'text' => 'Kai hat die Reparatur des Kratzers selbst bezahlt, also hat er dieses Jahr keinen Schaden gemeldet. Seine Versicherung gibt dafür einen Schadenfreiheitsrabatt. Wie hoch ist sein Beitrag im nächsten Jahr, wenn er 17 ist?',
            'options' => ['324 Ƶ im Jahr', '36 Ƶ im Jahr', '350 Ƶ im Jahr', '396 Ƶ im Jahr'],
            'why' => '10 % von 360 Ƶ sind 36 Ƶ. Im nächsten Jahr zahlt er 360 Ƶ − 36 Ƶ = 324 Ƶ. Wer kleine Reparaturen nicht meldet, behält den Rabatt.',
            'alt' => 'ZedSafe-Rollerversicherung: Beitrag 360 Ƶ im Jahr für Fahrer von 16 bis 18 Jahren, Selbstbeteiligung 250 Ƶ pro Schaden, versichert Unfälle und Diebstahl, ohne Schaden 10 % weniger im nächsten Jahr.',
        ],
        [
            'text' => 'In Zedville gibt es keine gesetzliche Krankenversicherung: Alle brauchen eine Krankenversicherung. Mit dem Grundschutz vom Rathaus brichst du dir den Arm, und die Krankenhausrechnung beträgt 800 Ƶ. Wer zahlt wie viel?',
            'options' => ['Du zahlst 590 Ƶ und die Versicherung 210 Ƶ', 'Du zahlst 500 Ƶ und die Versicherung 300 Ƶ', 'Du zahlst 240 Ƶ und die Versicherung 560 Ƶ', 'Du zahlst 90 Ƶ und die Versicherung 710 Ƶ'],
            'why' => 'Zuerst zahlst du den Selbstbehalt von 500 Ƶ. Von den übrigen 300 Ƶ zahlst du 30 %, die Zuzahlung: 90 Ƶ. Du zahlst 500 Ƶ + 90 Ƶ = 590 Ƶ, die Versicherung 800 Ƶ − 590 Ƶ = 210 Ƶ. Der Beitrag von 30 Ƶ kommt sowieso jeden Monat.',
            'alt' => 'Der Grundschutz vom Rathaus: Beitrag 30 Ƶ im Monat, Selbstbehalt 500 Ƶ pro Gesundheitsproblem, danach eine Zuzahlung von 30 % vom Rest. Eine Rechnung für einen gebrochenen Arm: 800 Ƶ.',
        ],
    ],
];
