<?php

// FinHero Task 30, «What is a share?» (App\Services\Finhero\Pisa\WhatIsAShare). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Was ist eine Aktie?',
    'intro' => 'Eine Aktie ist ein kleiner Teil eines Unternehmens, und ihr Kurs steigt und fällt. Lerne, ein Diagramm mit dem Aktienkurs zu lesen, einen Gewinn oder Verlust auszurechnen und warum es klug ist, das Risiko zu streuen.',
    'help' => [
        'Eine Aktie ist ein kleiner Teil eines Unternehmens. Wenn du Aktien hast, bist du Aktionärin oder Aktionär: Dir gehört ein kleiner Teil des Unternehmens.',
        'Der Preis einer Aktie (ihr Kurs) ändert sich jeden Tag: Er steigt, wenn viele sie kaufen wollen, und fällt, wenn viele sie verkaufen wollen. Ein Liniendiagramm zeigt, wie er sich entwickelt hat.',
        'Gewinn oder Verlust = (Verkaufspreis − Kaufpreis) × Anzahl der Aktien. Beispiel: 10 Aktien für 15 Ƶ gekauft und für 18 Ƶ verkauft: (18 Ƶ − 15 Ƶ) × 10 = 30 Ƶ Gewinn.',
        'Änderung in % = Änderung ÷ Anfangspreis × 100. Von 40 Ƶ auf 44 Ƶ: 4 Ƶ ÷ 40 Ƶ = 0,10 = 10 %. Teile immer durch den Anfangspreis.',
        'Ein Kurs, der gestiegen ist, kann auch fallen: Frühere Anstiege sind keine Garantie für die Zukunft. Auf einem Sparkonto wird das eingezahlte Geld nicht weniger; mit Aktien kannst du einen Teil davon verlieren.',
        'Leg nicht alle Eier in einen Korb: Verteile dein Geld auf mehrere Unternehmen aus verschiedenen Branchen, und leg nur Geld an, das du nicht bald brauchst.',
    ],
    'questions' => [
        [
            'text' => 'Omar kauft eine Aktie von ZedTech. Was hat er gekauft?',
            'options' => ['Einen kleinen Teil des Unternehmens ZedTech', 'Einen Kredit an ZedTech, den die Firma mit Zinsen zurückzahlen muss', 'Einen Gutschein, um ZedTech-Produkte günstiger zu kaufen', 'Ein Sparkonto bei ZedTech mit festem Zins'],
            'why' => 'Eine Aktie ist ein kleiner Teil eines Unternehmens. Mit seiner Aktie ist Omar einer der Eigentümer von ZedTech, ein Aktionär: Läuft es für das Unternehmen gut, kann seine Aktie mehr wert sein; läuft es schlecht, weniger.',
            'alt' => 'Omars Anlage-App, Meine Aktien: ZedTech, 1 Aktie, Kurs 20 Ƶ.',
        ],
        [
            'text' => 'Das Diagramm zeigt den Kurs einer ZedTech-Aktie am Ende jedes Monats. Am Ende welches Monats war der Kurs am höchsten?',
            'options' => ['April', 'Juni', 'Februar', 'März'],
            'why' => 'Der April ist der höchste Punkt der Linie: 32 Ƶ pro Aktie.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20 Ƶ, Februar 24 Ƶ, März 18 Ƶ, April 32 Ƶ, Mai 26 Ƶ, Juni 25 Ƶ.',
        ],
        [
            'text' => 'Ana hat Ende Januar 10 ZedTech-Aktien gekauft und alle Ende April verkauft. Wie viel Gewinn hat sie gemacht? (Ohne Gebühren.)',
            'options' => ['120 Ƶ Gewinn', '12 Ƶ Gewinn', '320 Ƶ Gewinn', '520 Ƶ Gewinn'],
            'why' => 'Sie hat für 32 Ƶ verkauft und für 20 Ƶ gekauft: 12 Ƶ mehr pro Aktie. 10 Aktien × 12 Ƶ = 120 Ƶ.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20 Ƶ, Februar 24 Ƶ, März 18 Ƶ, April 32 Ƶ, Mai 26 Ƶ, Juni 25 Ƶ.',
        ],
        [
            'text' => 'Leo hat Ende April 10 ZedTech-Aktien gekauft und alle Ende Juni verkauft. Hat er Gewinn oder Verlust gemacht, und wie viel?',
            'options' => ['70 Ƶ Verlust', '70 Ƶ Gewinn', '7 Ƶ Verlust', '250 Ƶ Gewinn'],
            'why' => 'Er hat für 32 Ƶ gekauft und für 25 Ƶ verkauft: 7 Ƶ weniger pro Aktie. 10 Aktien × 7 Ƶ = 70 Ƶ Verlust. Der Kurs einer Aktie kann auch fallen.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20 Ƶ, Februar 24 Ƶ, März 18 Ƶ, April 32 Ƶ, Mai 26 Ƶ, Juni 25 Ƶ.',
        ],
        [
            'text' => 'Um wie viel Prozent hat sich der Kurs einer Aktie von Ende Januar bis Ende Juni verändert?',
            'options' => ['Er ist um 25 % gestiegen', 'Er ist um 5 % gestiegen', 'Er ist um 20 % gestiegen', 'Er ist um 125 % gestiegen'],
            'why' => 'Von 20 Ƶ auf 25 Ƶ ist er um 5 Ƶ gestiegen. 5 Ƶ ÷ 20 Ƶ = 0,25 = 25 %. Teile immer durch den Anfangspreis.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20 Ƶ, Februar 24 Ƶ, März 18 Ƶ, April 32 Ƶ, Mai 26 Ƶ, Juni 25 Ƶ.',
        ],
        [
            'text' => 'Welche Aussage über die ZedTech-Aktien ist RICHTIG?',
            'options' => ['Der Kurs ist in manchen Monaten gefallen: Eine Aktie kann weniger wert sein, als du bezahlt hast', 'Der Kurs wird weiter steigen, weil er von Januar bis Juni gestiegen ist', 'Aktien bringen immer mehr als ein Sparkonto', 'Der Kurs war nie niedriger als im Januar'],
            'why' => 'Die Linie fällt im März, im Mai und im Juni: Im März lag der Kurs bei 18 Ƶ, unter den 20 Ƶ vom Januar. Frühere Anstiege sind keine Garantie für die Zukunft, und Aktien können mehr bringen als ein Sparkonto, aber man kann mit ihnen auch Geld verlieren.',
            'alt' => 'Liniendiagramm des Kurses einer ZedTech-Aktie am Ende jedes Monats: Januar 20 Ƶ, Februar 24 Ƶ, März 18 Ƶ, April 32 Ƶ, Mai 26 Ƶ, Juni 25 Ƶ.',
        ],
        [
            'text' => 'Sara hat 300 Ƶ, um Aktien zu kaufen. Welche Wahl streut das Risiko am besten?',
            'options' => ['Je 100 Ƶ in ZedTech, ZedFood und ZedPower', 'Alle 300 Ƶ in ZedTech, weil der Kurs gestiegen ist', '150 Ƶ in ZedTech und 150 Ƶ in ZedPhone', 'Alle 300 Ƶ in das Unternehmen mit der billigsten Aktie'],
            'why' => 'Drei Unternehmen aus drei verschiedenen Branchen: Läuft es bei einem schlecht, können die anderen das ausgleichen. ZedTech und ZedPhone sind beide Technologie-Unternehmen, deshalb steigen und fallen sie oft zusammen. Leg nicht alle Eier in einen Korb.',
            'alt' => 'Unternehmen in Zedville und der Kurs einer Aktie: ZedTech (Technologie) 25 Ƶ, ZedPhone (Technologie) 30 Ƶ, ZedFood (Lebensmittel) 10 Ƶ, ZedPower (Energie) 50 Ƶ.',
        ],
    ],
];
