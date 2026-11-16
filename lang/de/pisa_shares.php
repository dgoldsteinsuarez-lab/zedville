<?php

// FinHero Task 30, «What is a share?» (App\Services\Finhero\Pisa\WhatIsAShare). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Was ist eine Aktie?',
    'intro' => 'Eine Aktie ist ein kleiner Teil eines Unternehmens, und ihr Kurs steigt und fällt. Lerne, ein Diagramm mit dem Aktienkurs zu lesen, einen Gewinn oder Verlust auszurechnen und warum es klug ist, das Risiko zu streuen.',
    'help' => [
        'Eine Aktie ist ein kleiner Teil eines Unternehmens. Wenn du Aktien hast, bist du Aktionärin oder Aktionär: Dir gehört ein kleiner Teil des Unternehmens.',
        'Der Preis einer Aktie (ihr Kurs) ändert sich jeden Tag: Er steigt, wenn viele sie kaufen wollen, und fällt, wenn viele sie verkaufen wollen. Ein Liniendiagramm zeigt, wie er sich entwickelt hat.',
        'Gewinn oder Verlust = (Verkaufspreis − Kaufpreis) × Anzahl der Aktien. Beispiel: 10 Aktien für 15,00 Ƶ gekauft und für 18,00 Ƶ verkauft: (18,00 Ƶ − 15,00 Ƶ) × 10 = 30,00 Ƶ Gewinn.',
        'Änderung in % = Änderung ÷ Anfangspreis × 100. Von 40,00 Ƶ auf 44,00 Ƶ: 4,00 Ƶ ÷ 40,00 Ƶ = 0,10 = 10 %. Teile immer durch den Anfangspreis.',
        'Ein Kurs, der gestiegen ist, kann auch fallen: Frühere Anstiege sind keine Garantie für die Zukunft. Auf einem Sparkonto wird das eingezahlte Geld nicht weniger; mit Aktien kannst du einen Teil davon verlieren.',
        'Leg nicht alle Eier in einen Korb: Verteile dein Geld auf mehrere Unternehmen aus verschiedenen Branchen, und leg nur Geld an, das du nicht bald brauchst.',
    ],
    'questions' => [
        [
            'text' => 'Omar kauft eine Aktie von ZedTech. Was hat er gekauft?',
            'options' => ['Einen kleinen Teil des Unternehmens ZedTech', 'Einen Kredit an ZedTech, den die Firma mit Zinsen zurückzahlen muss', 'Einen Gutschein, um ZedTech-Produkte günstiger zu kaufen', 'Ein Sparkonto bei ZedTech mit festem Zins'],
            'why' => 'Eine Aktie ist ein kleiner Teil eines Unternehmens. Mit seiner Aktie ist Omar einer der Eigentümer von ZedTech, ein Aktionär: Läuft es für das Unternehmen gut, kann seine Aktie mehr wert sein; läuft es schlecht, weniger.',
            'alt' => 'Omars Anlage-App, Meine Aktien: ZedTech, 1 Aktie, Kurs 20,00 Ƶ.',
        ],
        [
            'text' => 'Das Diagramm zeigt den Kurs einer ZedTech-Aktie am Ende jedes Monats. Am Ende welches Monats war der Kurs am höchsten?',
            'options' => ['April', 'Juni', 'Februar', 'März'],
            'why' => 'Der April ist der höchste Punkt der Linie: 32,00 Ƶ pro Aktie.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20,00 Ƶ, Februar 24,00 Ƶ, März 18,00 Ƶ, April 32,00 Ƶ, Mai 26,00 Ƶ, Juni 25,00 Ƶ.',
        ],
        [
            'text' => 'Ana hat Ende Januar 10 ZedTech-Aktien gekauft und alle Ende April verkauft. Wie viel Gewinn hat sie gemacht? (Ohne Gebühren.)',
            'options' => ['120,00 Ƶ Gewinn', '12,00 Ƶ Gewinn', '320,00 Ƶ Gewinn', '520,00 Ƶ Gewinn'],
            'why' => 'Sie hat für 32,00 Ƶ verkauft und für 20,00 Ƶ gekauft: 12,00 Ƶ mehr pro Aktie. 10 Aktien × 12,00 Ƶ = 120,00 Ƶ.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20,00 Ƶ, Februar 24,00 Ƶ, März 18,00 Ƶ, April 32,00 Ƶ, Mai 26,00 Ƶ, Juni 25,00 Ƶ.',
        ],
        [
            'text' => 'Leo hat Ende April 10 ZedTech-Aktien gekauft und alle Ende Juni verkauft. Hat er Gewinn oder Verlust gemacht, und wie viel?',
            'options' => ['70,00 Ƶ Verlust', '70,00 Ƶ Gewinn', '7,00 Ƶ Verlust', '250,00 Ƶ Gewinn'],
            'why' => 'Er hat für 32,00 Ƶ gekauft und für 25,00 Ƶ verkauft: 7,00 Ƶ weniger pro Aktie. 10 Aktien × 7,00 Ƶ = 70,00 Ƶ Verlust. Der Kurs einer Aktie kann auch fallen.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20,00 Ƶ, Februar 24,00 Ƶ, März 18,00 Ƶ, April 32,00 Ƶ, Mai 26,00 Ƶ, Juni 25,00 Ƶ.',
        ],
        [
            'text' => 'Um wie viel Prozent hat sich der Kurs einer Aktie von Ende Januar bis Ende Juni verändert?',
            'options' => ['Er ist um 25 % gestiegen', 'Er ist um 5 % gestiegen', 'Er ist um 20 % gestiegen', 'Er ist um 125 % gestiegen'],
            'why' => 'Von 20,00 Ƶ auf 25,00 Ƶ ist er um 5,00 Ƶ gestiegen. 5,00 Ƶ ÷ 20,00 Ƶ = 0,25 = 25 %. Teile immer durch den Anfangspreis.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20,00 Ƶ, Februar 24,00 Ƶ, März 18,00 Ƶ, April 32,00 Ƶ, Mai 26,00 Ƶ, Juni 25,00 Ƶ.',
        ],
        [
            'text' => 'Welche Aussage über die ZedTech-Aktien ist RICHTIG?',
            'options' => ['Der Kurs ist in manchen Monaten gefallen: Eine Aktie kann weniger wert sein, als du bezahlt hast', 'Der Kurs wird weiter steigen, weil er von Januar bis Juni gestiegen ist', 'Aktien bringen immer mehr als ein Sparkonto', 'Der Kurs war nie niedriger als im Januar'],
            'why' => 'Die Linie fällt im März, im Mai und im Juni: Im März lag der Kurs bei 18,00 Ƶ, unter den 20,00 Ƶ vom Januar. Frühere Anstiege sind keine Garantie für die Zukunft, und Aktien können mehr bringen als ein Sparkonto, aber man kann mit ihnen auch Geld verlieren.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20,00 Ƶ, Februar 24,00 Ƶ, März 18,00 Ƶ, April 32,00 Ƶ, Mai 26,00 Ƶ, Juni 25,00 Ƶ.',
        ],
        [
            'text' => 'Sara hat 300,00 Ƶ, um Aktien zu kaufen. Welche Wahl streut das Risiko am besten?',
            'options' => ['Je 100,00 Ƶ in ZedTech, ZedFood und ZedPower', 'Alle 300,00 Ƶ in ZedTech, weil der Kurs gestiegen ist', '150,00 Ƶ in ZedTech und 150,00 Ƶ in ZedPhone', 'Alle 300,00 Ƶ in das Unternehmen mit der billigsten Aktie'],
            'why' => 'Drei Unternehmen aus drei verschiedenen Branchen: Läuft es bei einem schlecht, können die anderen das ausgleichen. ZedTech und ZedPhone sind beide Technologie-Unternehmen, deshalb steigen und fallen sie oft zusammen. Leg nicht alle Eier in einen Korb.',
            'alt' => 'Unternehmen in Zedville und der Kurs einer Aktie: ZedTech (Technologie) 25,00 Ƶ, ZedPhone (Technologie) 30,00 Ƶ, ZedFood (Lebensmittel) 10,00 Ƶ, ZedPower (Energie) 50,00 Ƶ.',
        ],
    ],
];
