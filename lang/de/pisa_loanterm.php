<?php

// FinHero Task 27, «Longer loan, more interest» (App\Services\Finhero\Pisa\LoanTerms). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Längerer Kredit, mehr Zinsen',
    'intro' => 'Ein Kredit über mehr Monate hat eine kleinere Rate, aber du zahlst länger Zinsen, deshalb kostet er insgesamt mehr. Schau auf die Gesamtkosten, bevor du wählst – und bevor du zu einem anderen Kredit wechselst.',
    'help' => [
        'Insgesamt zurückgezahlt = Rate × Anzahl der Monate. Zinsen = insgesamt zurückgezahlt − geliehener Betrag.',
        'Beispiel mit 8 % effektivem Jahreszins und 1.000 Ƶ: über 6 Monate 170,44 Ƶ im Monat × 6 = 1.022,64 Ƶ, also 22,64 Ƶ Zinsen; über 12 Monate 86,86 Ƶ im Monat × 12 = 1.042,32 Ƶ, also 42,32 Ƶ Zinsen.',
        'Eine kleinere Rate heißt nicht, dass der Kredit günstiger ist: Vergleiche die Gesamtkosten und den effektiven Jahreszins, nicht die Rate.',
        'Willst du zu einem günstigeren Kredit wechseln, zähle alle seine Kosten zusammen (Zinsen und Gebühren) und vergleiche sie mit dem, was du zahlst, wenn du bleibst.',
        'Lies vor dem Wechsel deinen Vertrag: Wer einen Kredit früher zurückzahlt, muss oft eine Entschädigung zahlen (die Vorfälligkeitsentschädigung).',
        'Im echten Leben: Wähle die kürzeste Laufzeit, deren Rate du jeden Monat ohne Probleme zahlen kannst.',
    ],
    'questions' => [
        [
            'text' => 'Lucas leiht sich 2.700 Ƶ für eine Musikanlage. Die Bank bietet ihm 12 oder 24 Monate an, mit demselben effektiven Jahreszins von 8 %. Welche Monatsrate ist kleiner, und warum?',
            'options' => ['24 Monate: 121,77 Ƶ, weil der Kredit auf mehr Monate verteilt wird', '12 Monate: 234,52 Ƶ, weil der Kredit kürzer ist', '24 Monate: 121,77 Ƶ, weil die Bank für lange Kredite weniger Zinsen verlangt', 'Beide sind gleich, weil der effektive Jahreszins gleich ist'],
            'why' => 'Dieselben 2.700 Ƶ werden in 24 statt in 12 Raten zurückgezahlt, also ist jede kleiner: 121,77 Ƶ statt 234,52 Ƶ. Der effektive Jahreszins ist gleich: Die Bank verlangt nicht weniger Zinsen.',
            'alt' => 'Kreditangebot über 2.700 Ƶ mit 8 % effektivem Jahreszins. 12 Monate: 234,52 Ƶ im Monat, insgesamt 2.814,24 Ƶ zurück. 24 Monate: 121,77 Ƶ im Monat, insgesamt 2.922,48 Ƶ zurück.',
        ],
        [
            'text' => 'Wie viel Zinsen zahlt Lucas insgesamt, wenn er 24 Monate wählt?',
            'options' => ['222,48 Ƶ Zinsen', '2.922,48 Ƶ Zinsen', '432,00 Ƶ Zinsen', '216,00 Ƶ Zinsen'],
            'why' => '121,77 Ƶ × 24 = 2.922,48 Ƶ insgesamt zurück. Minus die geliehenen 2.700 Ƶ: 222,48 Ƶ Zinsen. Das ist weniger als 8 % von 2.700 Ƶ für 2 Jahre (432 Ƶ), weil er jeden Monat etwas weniger schuldet.',
            'alt' => 'Kreditangebot über 2.700 Ƶ mit 8 % effektivem Jahreszins. 12 Monate: 234,52 Ƶ im Monat, insgesamt 2.814,24 Ƶ zurück. 24 Monate: 121,77 Ƶ im Monat, insgesamt 2.922,48 Ƶ zurück.',
        ],
        [
            'text' => 'Lucas kann höchstens 250 Ƶ im Monat zahlen. Welche Laufzeit ist für ihn besser?',
            'options' => ['12 Monate: Die Rate passt in seine 250 Ƶ, und er zahlt 108,24 Ƶ weniger Zinsen', '24 Monate: Die Rate passt in seine 250 Ƶ, und er zahlt 108,24 Ƶ weniger Zinsen', '12 Monate: Die Rate passt in seine 250 Ƶ, und er zahlt 112,75 Ƶ weniger Zinsen', '24 Monate: Eine kleinere Rate ist am Ende immer günstiger'],
            'why' => '12 Monate: 2.814,24 Ƶ − 2.700 Ƶ = 114,24 Ƶ Zinsen. 24 Monate: 222,48 Ƶ. Beide Raten passen in seine 250 Ƶ, aber mit 12 Monaten zahlt er 222,48 Ƶ − 114,24 Ƶ = 108,24 Ƶ weniger. (112,75 Ƶ ist nur der Unterschied zwischen den Raten.)',
            'alt' => 'Kreditangebot über 2.700 Ƶ mit 8 % effektivem Jahreszins. 12 Monate: 234,52 Ƶ im Monat, insgesamt 2.814,24 Ƶ zurück. 24 Monate: 121,77 Ƶ im Monat, insgesamt 2.922,48 Ƶ zurück.',
        ],
        [
            'text' => 'Ana schuldet noch 5.000 Ƶ aus einem Kredit mit 11 % Zinsen im Jahr, Restlaufzeit 2 Jahre. Eine andere Bank bietet ihr 7 % im Jahr an, mit einer einmaligen Gebühr von 250 Ƶ für den Wechsel. Rechne die Zinsen einfach wie im Bild (jedes Jahr Zinssatz × 5.000 Ƶ): Wie viel spart sie mit dem Wechsel?',
            'options' => ['Sie spart 150 Ƶ', 'Sie spart 400 Ƶ', 'Sie spart 200 Ƶ', 'Nichts: Der Wechsel kostet sie 50 Ƶ mehr'],
            'why' => 'Wenn sie bleibt: 11 % von 5.000 Ƶ = 550 Ƶ im Jahr, 1.100 Ƶ in 2 Jahren. Wenn sie wechselt: 7 % von 5.000 Ƶ = 350 Ƶ im Jahr, 700 Ƶ in 2 Jahren, plus 250 Ƶ Gebühr: 950 Ƶ. Sie spart 1.100 Ƶ − 950 Ƶ = 150 Ƶ, viel weniger, als der Unterschied von 4 Prozentpunkten vermuten lässt.',
            'alt' => 'Ana schuldet noch 5.000 Ƶ, Restlaufzeit 2 Jahre. Ihre Bank: 11 % Zinsen pro Jahr, keine Gebühr. Andere Bank: 7 % pro Jahr und eine Gebühr von 250 Ƶ, nur einmal. Einfach gerechnet: jedes Jahr Zinssatz × 5.000 Ƶ.',
        ],
        [
            'text' => 'Was sollte Ana vor dem Wechsel noch prüfen?',
            'options' => ['Ob ihre Bank eine Gebühr verlangt, wenn sie den Kredit früher zurückzahlt', 'Nichts weiter: Ein niedrigerer Zinssatz spart immer Geld', 'Nur, ob die neue Rate kleiner ist', 'Ob die neue Bank ihr bei der Unterschrift ein Geschenk macht'],
            'why' => 'Für den Wechsel muss sie ihren alten Kredit früher zurückzahlen, und dafür verlangen viele Verträge eine Vorfälligkeitsentschädigung. Eine versteckte Gebühr kann die Ersparnis auffressen: Man sollte die Gesamtkosten fürs Bleiben und fürs Wechseln vergleichen, mit allen Gebühren.',
            'alt' => 'Ana schuldet noch 5.000 Ƶ, Restlaufzeit 2 Jahre. Ihre Bank: 11 % Zinsen pro Jahr, keine Gebühr. Andere Bank: 7 % pro Jahr und eine Gebühr von 250 Ƶ, nur einmal. Einfach gerechnet: jedes Jahr Zinssatz × 5.000 Ƶ.',
        ],
        [
            'text' => 'Ana liest ihren Vertrag: Wer den Kredit früher zurückzahlt, zahlt 1 % der Restschuld. Wie viel spart sie mit dem Wechsel, wenn sie auch diese Gebühr mitrechnet?',
            'options' => ['Sie spart 100,00 Ƶ', 'Sie spart 150,00 Ƶ', 'Sie spart 200,00 Ƶ', 'Sie spart 148,50 Ƶ'],
            'why' => '1 % der 5.000 Ƶ, die sie noch schuldet, sind 50 Ƶ. Die Ersparnis war 150 Ƶ: 150 Ƶ − 50 Ƶ = 100 Ƶ. Der Wechsel lohnt sich noch, aber weniger. (148,50 Ƶ kommt heraus, wenn man 1 % vom falschen Betrag nimmt.)',
            'alt' => 'Ein Ausschnitt aus Anas Kreditvertrag: „9. Vorzeitige Rückzahlung. Vorfälligkeitsentschädigung: 1 % der Restschuld.“',
        ],
    ],
];
