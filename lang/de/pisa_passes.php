<?php

// FinHero Task 32, «Which is cheaper? 2» (App\Services\Finhero\Pisa\ComparePasses): tickets, memberships and
// big packs, by how much they are really used. Each question's right option comes first: the page mixes them
// for each student. 'alt' describes its picture.
return [
    'title' => 'Was ist günstiger? 2',
    'intro' => 'Fahrkarten, Abos, Mitgliedschaften und große Packungen: Was am günstigsten ist, hängt davon ab, wie oft du es wirklich nutzt.',
    'help' => [
        'Fahrkarten, Abos und Mitgliedschaften: Rechne aus, was jede Möglichkeit für die Zeit kostet, in der du sie wirklich nutzt, und vergleiche die Summen.',
        'Wann lohnt sich ein Abo? Teile seinen Preis durch den Preis eines Einzelfahrscheins: 45,00 Ƶ ÷ 2,50 Ƶ = 18 Fahrten. Ab mehr als 18 Fahrten im Monat ist das Abo günstiger.',
        'Pro Kilo am günstigsten ist nicht immer der beste Kauf: Kauf nur, was du auch verbrauchst.',
    ],
    // the step by step before the questions (finhero/quiz/passes)
    'steps_title' => 'Schritt für Schritt',
    'steps' => [
        'Überleg, wie oft oder wie lange du es wirklich nutzt.',
        'Rechne aus, was jede Möglichkeit dafür kostet.',
        'Vergleiche die Summen: Die kleinere ist die günstigere.',
    ],
    'formula' => ['price' => 'eine Karte', 'amount' => 'wie oft du gehst', 'one' => 'insgesamt'],
    'example' => ['price' => '8,00 Ƶ', 'amount' => '3 Filme', 'one' => '24,00 Ƶ'],
    'questions' => [
        [
            'text' => 'Omar fährt diesen Monat 7-mal mit dem Bus. Welche Fahrkarte ist für ihn am günstigsten?',
            'options' => ['Einzelfahrscheine', 'Die 10er-Karte', 'Die Monatskarte', 'Alle kosten gleich viel'],
            'why' => '7 × 2,50 Ƶ = 17,50 Ƶ, weniger als die 10er-Karte (21,00 Ƶ) und die Monatskarte (45,00 Ƶ).',
            'alt' => 'Busse in Zedville: Ein Einzelfahrschein kostet 2,50 Ƶ, eine 10er-Karte 21,00 Ƶ und eine Monatskarte 45,00 Ƶ.',
        ],
        [
            'text' => 'Erdbeeren: Eine 250-g-Schale kostet 1,50 Ƶ, eine 1-kg-Kiste 4,00 Ƶ. Leo braucht nur 250 g für einen Kuchen, und Erdbeeren werden nach zwei Tagen schlecht. Was kauft er am besten?',
            'options' => ['Die 250-g-Schale', 'Die 1-kg-Kiste, weil das Kilo günstiger ist', 'Vier 250-g-Schalen', 'Die 1-kg-Kiste, und den Rest wegwerfen'],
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
