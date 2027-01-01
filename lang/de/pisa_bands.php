<?php

// FinHero Task 28, «Income tax in bands» (App\Services\Finhero\Pisa\TaxBands). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Die Einkommensteuer in Stufen',
    'intro' => 'In der Stufe Intermediate ist die Jugendsteuer von Zedville eine einfache Steuer mit einem einzigen Satz, für alle gleich. Erwachsene zahlen in Zedville Einkommensteuer in Stufen: Der erste Teil des Einkommens ist steuerfrei, und jeder Steuersatz gilt nur für den Teil des Einkommens, der in seiner Stufe liegt.',
    'help' => [
        'Steuerfreier Betrag: Die ersten 12.000 Ƶ des Einkommens sind bei allen steuerfrei, auch wenn sie mehr verdienen.',
        'Teile das Einkommen auf die Stufen auf und wende jeden Steuersatz nur auf den Teil in seiner Stufe an.',
        'Beispiel, 45.000 Ƶ: nichts auf die ersten 12.000 Ƶ; 20 % von 28.000 Ƶ = 5.600 Ƶ; 35 % der letzten 5.000 Ƶ = 1.750 Ƶ. Steuer: 7.350 Ƶ.',
        'Der Durchschnittssteuersatz ist die ganze Steuer ÷ das ganze Einkommen: 7.350 Ƶ ÷ 45.000 Ƶ ≈ 16 %. Er ist immer niedriger als der höchste Satz, den man zahlt (der Grenzsteuersatz).',
        'Eine Gehaltserhöhung wird nur mit dem Satz der Stufe besteuert, in die sie fällt. Du behältst also immer einen Teil davon: Mit einer Gehaltserhöhung hast du nie weniger Geld.',
        'Im echten Leben: Was vom Gehalt einbehalten wird, ist eine Vorauszahlung. Die Steuererklärung rechnet die echte Steuer aus: Du bekommst zurück, was du zu viel gezahlt hast, oder zahlst nach, was fehlt. Die deutsche Einkommensteuer hat übrigens keine festen Stufen wie Zedville: Nach dem Grundfreibetrag steigt der Steuersatz gleitend an.',
    ],
    'questions' => [
        [
            'text' => 'Leo verdient dieses Jahr 12.500 Ƶ. Auf welchen Teil seines Einkommens zahlt er Einkommensteuer?',
            'options' => ['Nur auf 500 Ƶ: Die ersten 12.000 Ƶ sind steuerfrei', 'Auf alle 12.500 Ƶ, weil er mehr als 12.000 Ƶ verdient', 'Auf nichts: Sein Einkommen ist klein', 'Auf 12.000 Ƶ'],
            'why' => 'Die ersten 12.000 Ƶ sind bei allen steuerfrei, auch wenn sie mehr verdienen. Leo zahlt nur auf 12.500 Ƶ − 12.000 Ƶ = 500 Ƶ Steuer: 20 % davon sind 100 Ƶ.',
            'alt' => 'Die Einkommensteuer für Erwachsene in Zedville, in drei Stufen: bis 12.000 Ƶ: 0 % (steuerfrei); von 12.000 Ƶ bis 40.000 Ƶ: 20 %; über 40.000 Ƶ: 35 %.',
        ],
        [
            'text' => 'Mia verdient dieses Jahr 20.000 Ƶ. Wie viel Einkommensteuer zahlt sie?',
            'options' => ['Sie zahlt 1.600 Ƶ', 'Sie zahlt 4.000 Ƶ', 'Sie zahlt 8.000 Ƶ', 'Sie zahlt 2.400 Ƶ'],
            'why' => 'Die ersten 12.000 Ƶ sind steuerfrei. Die übrigen 20.000 Ƶ − 12.000 Ƶ = 8.000 Ƶ liegen in der Stufe mit 20 %: 20 % von 8.000 Ƶ = 1.600 Ƶ.',
            'alt' => 'Die Einkommensteuer für Erwachsene in Zedville, in drei Stufen: bis 12.000 Ƶ: 0 % (steuerfrei); von 12.000 Ƶ bis 40.000 Ƶ: 20 %; über 40.000 Ƶ: 35 %.',
        ],
        [
            'text' => 'Sara hat dieses Jahr 32.000 Ƶ verdient. Im Lauf des Jahres wurden von ihrem Gehalt 5.000 Ƶ für das Finanzamt einbehalten. Was steht in ihrer Steuererklärung?',
            'options' => ['Ihre Steuer beträgt 4.000 Ƶ, also bekommt sie 1.000 Ƶ zurück', 'Ihre Steuer beträgt 6.400 Ƶ, also zahlt sie 1.400 Ƶ nach', 'Ihre Steuer beträgt 5.000 Ƶ: Das Einbehaltene ist ihre Steuer', 'Ihre Steuer beträgt 4.000 Ƶ, also zahlt sie 4.000 Ƶ nach'],
            'why' => 'Ihre Steuer: 32.000 Ƶ − 12.000 Ƶ = 20.000 Ƶ in der Stufe mit 20 %, also 20 % von 20.000 Ƶ = 4.000 Ƶ. Sie hat schon 5.000 Ƶ vorausgezahlt, deshalb erstattet ihr das Finanzamt 5.000 Ƶ − 4.000 Ƶ = 1.000 Ƶ.',
            'alt' => 'Saras Steuererklärung vom Finanzamt: Einkommen 32.000 Ƶ, im Jahr einbehalten 5.000 Ƶ; die Steuer und die Erstattung oder Nachzahlung sind noch auszurechnen.',
        ],
        [
            'text' => 'Omar verdient dieses Jahr 60.000 Ƶ. Wie viel Einkommensteuer zahlt er?',
            'options' => ['Er zahlt 12.600 Ƶ', 'Er zahlt 21.000 Ƶ', 'Er zahlt 16.800 Ƶ', 'Er zahlt 5.600 Ƶ'],
            'why' => 'Nichts auf die ersten 12.000 Ƶ. Von 12.000 Ƶ bis 40.000 Ƶ sind es 28.000 Ƶ mit 20 %: 5.600 Ƶ. Über 40.000 Ƶ sind es 20.000 Ƶ mit 35 %: 7.000 Ƶ. Zusammen: 5.600 Ƶ + 7.000 Ƶ = 12.600 Ƶ.',
            'alt' => 'Die Einkommensteuer für Erwachsene in Zedville, in drei Stufen: bis 12.000 Ƶ: 0 % (steuerfrei); von 12.000 Ƶ bis 40.000 Ƶ: 20 %; über 40.000 Ƶ: 35 %.',
        ],
        [
            'text' => 'Wie hoch ist Omars Durchschnittssteuersatz: seine ganze Steuer ÷ sein ganzes Einkommen?',
            'options' => ['21 %', '35 %', '27,5 %', '20 %'],
            'why' => '12.600 Ƶ ÷ 60.000 Ƶ = 0,21, also 21 %. Das ist viel weniger als sein höchster Satz von 35 %, weil seine ersten 40.000 Ƶ mit 0 % und 20 % besteuert werden.',
            'alt' => 'Die Einkommensteuer für Erwachsene in Zedville, in drei Stufen: bis 12.000 Ƶ: 0 % (steuerfrei); von 12.000 Ƶ bis 40.000 Ƶ: 20 %; über 40.000 Ƶ: 35 %.',
        ],
        [
            'text' => 'Omar bekommt eine Gehaltserhöhung von 2.000 Ƶ im Jahr. Wie viel Einkommensteuer zahlt er mehr?',
            'options' => ['700 Ƶ mehr', '420 Ƶ mehr', '400 Ƶ mehr', 'Jetzt wird sein ganzes Einkommen mit 35 % besteuert'],
            'why' => 'Die zusätzlichen 2.000 Ƶ liegen alle über 40.000 Ƶ, in der Stufe mit 35 %: 35 % von 2.000 Ƶ = 700 Ƶ. Der Rest seines Einkommens wird wie vorher besteuert. Von der Erhöhung behält er 1.300 Ƶ: Mit einer Gehaltserhöhung hat man nie weniger Geld.',
            'alt' => 'Die Einkommensteuer für Erwachsene in Zedville, in drei Stufen: bis 12.000 Ƶ: 0 % (steuerfrei); von 12.000 Ƶ bis 40.000 Ƶ: 20 %; über 40.000 Ƶ: 35 %.',
        ],
    ],
];
