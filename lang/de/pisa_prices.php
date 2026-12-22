<?php

// FinHero Task 19, «Which is cheaper?» (App\Services\Finhero\Pisa\ComparePrices): the price of one kilo, litre or item. The
// answers don't say the end price, that's the student's work (Daniel, 2026-12-22). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Was ist günstiger?',
    'intro' => 'Im Laden gibt es dasselbe Produkt in verschiedenen Größen und Packungen. Um zu wissen, was günstiger ist, vergleichst du den Preis für die gleiche Menge: ein Kilo, einen Liter oder ein Stück.',
    'help' => [
        'Vergleiche die gleiche Menge: den Preis für ein Kilo, einen Liter oder ein Stück.',
        'Teile den Preis durch die Menge: 2,25 Ƶ ÷ 1,5 Liter = 1,50 Ƶ pro Liter.',
        'Gramm und Kilo: 1.000 g = 1 kg, also sind 500 g ein halbes Kilo. Verdopple den Preis, dann hast du den Preis pro Kilo.',
        'Im Laden steht der Grundpreis – der Preis pro Kilo oder Liter – auf dem Preisschild am Regal, unter dem Preis.',
    ],
    // the step by step before the questions (finhero/quiz/prices), for question 3 of the final exam
    'steps_title' => 'Schritt für Schritt',
    'steps' => [
        'Schau dir Preis und Menge jeder Möglichkeit an.',
        'Bring die Mengen in dieselbe Einheit: 500 g = 0,5 kg.',
        'Teile den Preis durch die Menge: Das ist der Preis für eins.',
        'Vergleiche: Die kleinere Zahl ist die günstigere.',
    ],
    'formula' => ['price' => 'Preis', 'amount' => 'Menge', 'one' => 'pro Bleistift'],
    'example' => ['price' => '2,00 Ƶ', 'amount' => '8 Bleistifte', 'one' => '0,25 Ƶ'],
    'questions' => [
        [
            'text' => 'Mia braucht 2 kg Äpfel. Was ist günstiger?',
            'options' => ['Eine 2-kg-Tüte', 'Zwei 1-kg-Tüten', 'Beides kostet gleich viel', 'Eine 1-kg-Tüte'],
            'why' => 'Zwei 1-kg-Tüten kosten 2 × 2,00 Ƶ = 4,00 Ƶ, mehr als die 3,60 Ƶ der 2-kg-Tüte.',
            'alt' => 'Eine 1-kg-Tüte Äpfel für 2,00 Ƶ und eine 2-kg-Tüte für 3,60 Ƶ.',
        ],
        [
            'text' => 'Joghurts: Eine 4er-Packung kostet 2,00 Ƶ, eine 6er-Packung 2,70 Ƶ. Welche ist pro Joghurt günstiger?',
            'options' => ['Die 6er-Packung', 'Die 4er-Packung', 'Zwei 4er-Packungen', 'Beide kosten pro Joghurt gleich viel'],
            'why' => '2,00 Ƶ ÷ 4 = 0,50 Ƶ pro Joghurt und 2,70 Ƶ ÷ 6 = 0,45 Ƶ pro Joghurt. Die 6er-Packung kostet insgesamt mehr, aber jeder Joghurt ist günstiger.',
            'alt' => 'Eine 4er-Packung Joghurt für 2,00 Ƶ und eine 6er-Packung für 2,70 Ƶ.',
        ],
        [
            'text' => 'Welcher Saft ist pro Liter günstiger?',
            'options' => ['Der 1-Liter-Karton', 'Die 1,5-Liter-Flasche', 'Beide kosten pro Liter gleich viel', 'Die Flasche, aber nur, wenn du zwei kaufst'],
            'why' => '2,25 Ƶ ÷ 1,5 Liter = 1,50 Ƶ pro Liter, mehr als die 1,40 Ƶ des Kartons. Die größere Packung ist nicht immer günstiger.',
            'alt' => 'Eine 1,5-Liter-Flasche Saft für 2,25 Ƶ und ein 1-Liter-Karton für 1,40 Ƶ.',
        ],
        [
            'text' => 'Welche Packung Reis ist pro Kilo günstiger, und um wie viel?',
            'options' => ['Die 2-kg-Packung: 0,20 Ƶ weniger pro Kilo', 'Die 2-kg-Packung: 3,20 Ƶ weniger pro Kilo', 'Die 500-g-Packung: 0,20 Ƶ weniger pro Kilo', 'Die 500-g-Packung: 3,20 Ƶ weniger pro Kilo'],
            'why' => '500 g sind ein halbes Kilo, also kostet ein Kilo 1,20 Ƶ × 2 = 2,40 Ƶ. In der großen Packung: 4,40 Ƶ ÷ 2 kg = 2,20 Ƶ pro Kilo, also 0,20 Ƶ weniger.',
            'alt' => 'Eine 500-g-Packung Reis für 1,20 Ƶ und eine 2-kg-Packung für 4,40 Ƶ.',
        ],
    ],
];
