<?php

// FinHero Task 19, «Which is cheaper?» (App\Services\Finhero\Pisa\ComparePrices). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Was ist günstiger?',
    'intro' => 'Im Laden gibt es dasselbe Produkt in verschiedenen Größen und Packungen. Um zu wissen, was günstiger ist, vergleichst du den Preis für die gleiche Menge: ein Kilo, einen Liter oder ein Stück.',
    'help' => [
        'Vergleiche die gleiche Menge: den Preis für ein Kilo, einen Liter oder ein Stück.',
        'Teile den Preis durch die Menge: 2,25 Ƶ ÷ 1,5 Liter = 1,50 Ƶ pro Liter.',
        'Gramm und Kilo: 1.000 g = 1 kg, also sind 500 g ein halbes Kilo. Verdopple den Preis, dann hast du den Preis pro Kilo.',
        'Fahrkarten, Abos und Mitgliedschaften: Rechne aus, was jede Möglichkeit für die Zeit kostet, in der du sie wirklich nutzt, und vergleiche die Summen.',
        'Pro Kilo am günstigsten ist nicht immer der beste Kauf: Kauf nur, was du auch verbrauchst.',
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
            'options' => ['Eine 2-kg-Tüte: 3,60 Ƶ', 'Zwei 1-kg-Tüten: 4,00 Ƶ', 'Beides kostet gleich viel', 'Zwei 1-kg-Tüten: 2,00 Ƶ'],
            'why' => 'Zwei 1-kg-Tüten kosten 2 × 2,00 Ƶ = 4,00 Ƶ, mehr als die 3,60 Ƶ der 2-kg-Tüte.',
            'alt' => 'Eine 1-kg-Tüte Äpfel für 2,00 Ƶ und eine 2-kg-Tüte für 3,60 Ƶ.',
        ],
        [
            'text' => 'Joghurts: Eine 4er-Packung kostet 2,00 Ƶ, eine 6er-Packung 2,70 Ƶ. Welche ist pro Joghurt günstiger?',
            'options' => ['Die 6er-Packung: 0,45 Ƶ pro Joghurt', 'Die 4er-Packung: 0,50 Ƶ pro Joghurt', 'Die 4er-Packung, weil sie weniger kostet', 'Beide kosten pro Joghurt gleich viel'],
            'why' => '2,00 Ƶ ÷ 4 = 0,50 Ƶ pro Joghurt und 2,70 Ƶ ÷ 6 = 0,45 Ƶ pro Joghurt. Die 6er-Packung kostet insgesamt mehr, aber jeder Joghurt ist günstiger.',
            'alt' => 'Eine 4er-Packung Joghurt für 2,00 Ƶ und eine 6er-Packung für 2,70 Ƶ.',
        ],
        [
            'text' => 'Welcher Saft ist pro Liter günstiger?',
            'options' => ['Der 1-Liter-Karton: 1,40 Ƶ pro Liter', 'Die 1,5-Liter-Flasche: 1,50 Ƶ pro Liter', 'Die 1,5-Liter-Flasche, weil sie größer ist', 'Beide kosten pro Liter gleich viel'],
            'why' => '2,25 Ƶ ÷ 1,5 Liter = 1,50 Ƶ pro Liter, mehr als die 1,40 Ƶ des Kartons. Die größere Packung ist nicht immer günstiger.',
            'alt' => 'Eine 1,5-Liter-Flasche Saft für 2,25 Ƶ und ein 1-Liter-Karton für 1,40 Ƶ.',
        ],
        [
            'text' => 'Omar fährt diesen Monat 7-mal mit dem Bus. Welche Fahrkarte ist für ihn am günstigsten?',
            'options' => ['Einzelfahrscheine: insgesamt 17,50 Ƶ', 'Die 10er-Karte: 21,00 Ƶ', 'Die Monatskarte: 45,00 Ƶ', 'Alle kosten gleich viel'],
            'why' => '7 × 2,50 Ƶ = 17,50 Ƶ, weniger als die 10er-Karte (21,00 Ƶ) und die Monatskarte (45,00 Ƶ).',
            'alt' => 'Busse in Zedville: Ein Einzelfahrschein kostet 2,50 Ƶ, eine 10er-Karte 21,00 Ƶ und eine Monatskarte 45,00 Ƶ.',
        ],
        [
            'text' => 'Was kostet ein Kilo Reis in jeder Packung?',
            'options' => ['500-g-Packung: 2,40 Ƶ pro Kilo; 2-kg-Packung: 2,20 Ƶ pro Kilo', '500-g-Packung: 0,60 Ƶ pro Kilo; 2-kg-Packung: 2,20 Ƶ pro Kilo', '500-g-Packung: 1,20 Ƶ pro Kilo; 2-kg-Packung: 4,40 Ƶ pro Kilo', '500-g-Packung: 2,40 Ƶ pro Kilo; 2-kg-Packung: 8,80 Ƶ pro Kilo'],
            'why' => '500 g sind ein halbes Kilo, also kostet ein Kilo 1,20 Ƶ × 2 = 2,40 Ƶ. In der großen Packung: 4,40 Ƶ ÷ 2 kg = 2,20 Ƶ pro Kilo.',
            'alt' => 'Eine 500-g-Packung Reis für 1,20 Ƶ und eine 2-kg-Packung für 4,40 Ƶ.',
        ],
        [
            'text' => 'Erdbeeren: Eine 250-g-Schale kostet 1,50 Ƶ, eine 1-kg-Kiste 4,00 Ƶ. Leo braucht nur 250 g für einen Kuchen, und Erdbeeren werden nach zwei Tagen schlecht. Was kauft er am besten?',
            'options' => ['Die 250-g-Schale: 1,50 Ƶ', 'Die 1-kg-Kiste, weil das Kilo günstiger ist', 'Vier 250-g-Schalen', 'Die 1-kg-Kiste, und den Rest wegwerfen'],
            'why' => 'Die Kiste ist pro Kilo günstiger (4,00 Ƶ statt 6,00 Ƶ), aber Leo würde 4,00 Ƶ zahlen und 750 g wegwerfen. Mit der Schale für 1,50 Ƶ hat er genau, was er braucht.',
            'alt' => 'Eine 250-g-Schale Erdbeeren für 1,50 Ƶ und eine 1-kg-Kiste für 4,00 Ƶ.',
        ],
        [
            'text' => 'Das Fitnessstudio ZedFit kostet 30,00 Ƶ im Monat oder 300,00 Ƶ im Jahr, auf einmal bezahlt. Tom geht 8 Monate hin und zieht dann in eine andere Stadt. Was ist für ihn günstiger, und wie viel spart er?',
            'options' => ['Monatlich zahlen: Er spart 60,00 Ƶ', 'Der Jahresbeitrag: Er spart 60,00 Ƶ', 'Monatlich zahlen: Er spart 300,00 Ƶ', 'Beides kostet gleich viel'],
            'why' => '8 Monate × 30,00 Ƶ = 240,00 Ƶ. Der Jahresbeitrag kostet 300,00 Ƶ, auch wenn er nur 8 Monate hingeht: 300,00 Ƶ − 240,00 Ƶ = 60,00 Ƶ. Der Jahresbeitrag lohnt sich erst ab mehr als 10 Monaten.',
            'alt' => 'Das Fitnessstudio ZedFit: 30,00 Ƶ im Monat oder 300,00 Ƶ im Jahr.',
        ],
    ],
];
