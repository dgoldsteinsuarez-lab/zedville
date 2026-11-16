<?php

// FinHero Task 24, «Read your bank statement» (App\Services\Finhero\Pisa\ReadTheStatement). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Lies deinen Kontoauszug',
    'intro' => 'Dein Kontoauszug zeigt alles Geld, das auf dein Konto gekommen ist, alles, was abgegangen ist, und wie viel noch da ist. Lies ihn jeden Monat: Er zeigt dir, wohin dein Geld geht und was du an Gebühren zahlst.',
    'help' => [
        'Der Kontostand ist das Geld, das auf dem Konto ist. Alter Kontostand + Eingänge − Ausgänge = neuer Kontostand.',
        'Eingänge: Lohn, Zinsen und Geld, das man dir schickt. Ausgänge: Zahlungen, Überweisungen und Gebühren.',
        'Eine Gebühr steht oft in einer eigenen Zeile, direkt nach der Buchung, für die sie anfällt. Such alle Zeilen mit Gebühren und zähl sie zusammen: 3 Gebühren von 2,00 Ƶ = 6,00 Ƶ.',
        'Für den Kontostand nach neuen Buchungen gehst du vom letzten Kontostand aus: 500,00 Ƶ + 200,00 Ƶ Eingang − 50,00 Ƶ Ausgang − 1,00 Ƶ Gebühr = 649,00 Ƶ.',
        'Wenn du für jede Überweisung eine Gebühr zahlst, sind weniger, aber größere Überweisungen günstiger: eine Gebühr im Monat statt vier.',
        'Prüf deinen Kontoauszug jeden Monat: Du siehst, was dich jede Leistung kostet, und entdeckst Zahlungen, die du nicht gemacht hast. Die Preise deiner Bank stehen in ihrem Preis- und Leistungsverzeichnis.',
    ],
    'questions' => [
        [
            'text' => 'Das ist Saras Kontoauszug für März. Wie viel Geld hat sie am Ende des Monats auf ihrem Konto?',
            'options' => ['Sie hat 2.447,20 Ƶ', 'Sie hat 1.150,40 Ƶ', 'Sie hat 2.562,80 Ƶ', 'Sie hat 2,80 Ƶ'],
            'why' => 'Der neue Kontostand unten ist das Geld, das am Monatsende auf dem Konto ist: 2.447,20 Ƶ. 1.150,40 Ƶ war der alte Kontostand am Anfang, und 2.562,80 Ƶ sind alle Eingänge zusammen.',
            'alt' => 'Kontoauszug von Universal Bank für März, Saras Girokonto. Alter Kontostand: 1.150,40 Ƶ. Am 4., 11., 18. und 25. März: 640,00 Ƶ Lohn als Eingang, dann eine Überweisung von 90,00 Ƶ an Tom und 1,50 Ƶ Überweisungsgebühr als Ausgänge. Am 15. März 900,00 Ƶ Miete als Ausgang, am 31. März 2,80 Ƶ Zinsen als Eingang. Eingänge insgesamt: 2.562,80 Ƶ, Ausgänge insgesamt: 1.266,00 Ƶ. Neuer Kontostand: 2.447,20 Ƶ.',
        ],
        [
            'text' => 'Jede Woche schickt Sara ihrem Bruder Tom 90,00 Ƶ, und ihre Bank berechnet für jede Überweisung eine Gebühr. Wie viel hat sie im März an Überweisungsgebühren bezahlt?',
            'options' => ['6,00 Ƶ Gebühren', '1,50 Ƶ Gebühren', '4,50 Ƶ Gebühren', '360,00 Ƶ Gebühren'],
            'why' => 'Es gibt 4 Zeilen „Überweisungsgebühr“ mit 1,50 Ƶ: 4 × 1,50 Ƶ = 6,00 Ƶ. 360,00 Ƶ ist das Geld, das sie Tom geschickt hat (4 × 90,00 Ƶ), nicht die Gebühren.',
            'alt' => 'Kontoauszug von Universal Bank für März, Saras Girokonto. Alter Kontostand: 1.150,40 Ƶ. Am 4., 11., 18. und 25. März: 640,00 Ƶ Lohn als Eingang, dann eine Überweisung von 90,00 Ƶ an Tom und 1,50 Ƶ Überweisungsgebühr als Ausgänge. Am 15. März 900,00 Ƶ Miete als Ausgang, am 31. März 2,80 Ƶ Zinsen als Eingang. Eingänge insgesamt: 2.562,80 Ƶ, Ausgänge insgesamt: 1.266,00 Ƶ. Neuer Kontostand: 2.447,20 Ƶ.',
        ],
        [
            'text' => 'Was bedeutet die Zeile „Zinsen“ vom 31. März?',
            'options' => ['Die Bank hat Sara 2,80 Ƶ für das Geld auf ihrem Konto gezahlt', 'Die Bank hat Sara eine Gebühr von 2,80 Ƶ berechnet', 'Sara hat 2,80 Ƶ Zinsen für einen Kredit gezahlt', 'Tom hat Sara 2,80 Ƶ zurückgeschickt'],
            'why' => 'Die 2,80 Ƶ stehen in der Spalte „Eingänge“: Sie sind auf Saras Konto gekommen. Zinsen sind das, was dir die Bank dafür zahlt, dass dein Geld bei ihr liegt. Bei einem Kredit ist es umgekehrt: Da zahlst du die Zinsen.',
            'alt' => 'Die letzten Zeilen von Saras Kontoauszug: am 25. März eine Überweisung von 90,00 Ƶ an Tom und 1,50 Ƶ Überweisungsgebühr in der Spalte „Ausgänge“; am 31. März 2,80 Ƶ Zinsen in der Spalte „Eingänge“.',
        ],
        [
            'text' => 'Sara bekommt ihren Lohn jede Woche. Wie viel Lohn hat sie im März bekommen?',
            'options' => ['2.560,00 Ƶ Lohn', '640,00 Ƶ Lohn', '2.562,80 Ƶ Lohn', '2.447,20 Ƶ Lohn'],
            'why' => 'Es gibt 4 Zeilen „Lohn“ mit 640,00 Ƶ: 4 × 640,00 Ƶ = 2.560,00 Ƶ. In der Summe der Spalte „Eingänge“, 2.562,80 Ƶ, sind auch die 2,80 Ƶ Zinsen enthalten.',
            'alt' => 'Kontoauszug von Universal Bank für März, Saras Girokonto. Alter Kontostand: 1.150,40 Ƶ. Am 4., 11., 18. und 25. März: 640,00 Ƶ Lohn als Eingang, dann eine Überweisung von 90,00 Ƶ an Tom und 1,50 Ƶ Überweisungsgebühr als Ausgänge. Am 15. März 900,00 Ƶ Miete als Ausgang, am 31. März 2,80 Ƶ Zinsen als Eingang. Eingänge insgesamt: 2.562,80 Ƶ, Ausgänge insgesamt: 1.266,00 Ƶ. Neuer Kontostand: 2.447,20 Ƶ.',
        ],
        [
            'text' => 'Am 1. April bekommt Sara ihren Lohn von 640,00 Ƶ und schickt Tom wie immer 90,00 Ƶ. Sonst zahlt sie an diesem Tag nichts. Wie viel Geld hat sie am Ende des 1. April auf ihrem Konto? Denk daran, was jede Überweisung kostet.',
            'options' => ['Sie hat 2.995,70 Ƶ', 'Sie hat 2.997,20 Ƶ', 'Sie hat 2.355,70 Ƶ', 'Sie hat 3.177,20 Ƶ'],
            'why' => 'Geh vom neuen Kontostand im März aus: 2.447,20 Ƶ + 640,00 Ƶ − 90,00 Ƶ − 1,50 Ƶ (die Überweisungsgebühr) = 2.995,70 Ƶ, ihr neuer Kontostand. Ohne die Gebühr kämst du auf 2.997,20 Ƶ.',
            'alt' => 'Kontoauszug von Universal Bank für März, Saras Girokonto. Alter Kontostand: 1.150,40 Ƶ. Am 4., 11., 18. und 25. März: 640,00 Ƶ Lohn als Eingang, dann eine Überweisung von 90,00 Ƶ an Tom und 1,50 Ƶ Überweisungsgebühr als Ausgänge. Am 15. März 900,00 Ƶ Miete als Ausgang, am 31. März 2,80 Ƶ Zinsen als Eingang. Eingänge insgesamt: 2.562,80 Ƶ, Ausgänge insgesamt: 1.266,00 Ƶ. Neuer Kontostand: 2.447,20 Ƶ.',
        ],
        [
            'text' => 'Sara schickt Tom viermal im Monat 90,00 Ƶ, wie im März. Sie möchte viel weniger Gebühren zahlen und ihm trotzdem 360,00 Ƶ im Monat schicken. Was sollte sie tun, und wie viel würde sie in einem Jahr sparen?',
            'options' => ['Einmal im Monat 360,00 Ƶ schicken: Sie spart 54,00 Ƶ im Jahr', 'Einmal im Monat 360,00 Ƶ schicken: Sie spart 72,00 Ƶ im Jahr', 'Zweimal pro Woche 45,00 Ƶ schicken: Sie spart 54,00 Ƶ im Jahr', 'Einmal im Monat 360,00 Ƶ schicken: Sie spart 4,50 Ƶ im Jahr'],
            'why' => 'Laut den Preisen für ihr Konto kostet jede Überweisung 1,50 Ƶ, egal wie hoch der Betrag ist. Jetzt zahlt sie 4 Gebühren im Monat: 6,00 Ƶ. Schickt sie das Geld einmal im Monat, zahlt sie nur 1 Gebühr: 1,50 Ƶ. Sie spart 4,50 Ƶ im Monat × 12 = 54,00 Ƶ im Jahr. Zweimal pro Woche wären mehr Gebühren, nicht weniger.',
            'alt' => 'Universal Bank, Preise für Saras Konto: Jede Überweisung kostet 1,50 Ƶ, egal wie hoch der Betrag ist; Geldeingänge und der monatliche Kontoauszug sind kostenlos.',
        ],
    ],
];
