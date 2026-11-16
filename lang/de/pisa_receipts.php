<?php

// FinHero Task 20, «Receipts and invoices» (App\Services\Finhero\Pisa\ReceiptsAndInvoices). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Kassenbons und Rechnungen',
    'intro' => 'Ein Kassenbon zeigt, was du gerade bezahlt hast. Eine Rechnung fordert dich auf, einen Kauf oder eine Dienstleistung zu bezahlen: Lerne, beide zu lesen und auf Fehler zu prüfen.',
    'help' => [
        'Ein Kassenbon zeigt, was du gekauft hast, die SUMME und wie viel du gegeben hast. Dein Wechselgeld ist das gegebene Geld minus die Summe: 10,00 Ƶ − 6,50 Ƶ = 3,50 Ƶ.',
        'Heb deine Kassenbons auf: Sie beweisen, was du gekauft und bezahlt hast, und du brauchst sie, wenn du etwas reklamieren oder umtauschen willst.',
        'Eine Rechnung fordert dich zum Zahlen auf. Achte darauf, wer sie schickt, was du gekauft hast, die Versandkosten, den Gesamtbetrag, was schon bezahlt ist und bis wann du zahlen musst.',
        'Manche Rechnungen rechnen die Mehrwertsteuer (MwSt.) erst am Ende dazu, als % der Summe ohne MwSt. (des Nettobetrags): 10 % von 30,00 Ƶ sind 3,00 Ƶ, also zahlst du 33,00 Ƶ.',
        'Prüf jede Zeile, bevor du zahlst. Ist eine Zeile falsch, ändern sich die Summe ohne MwSt., die MwSt. und der Gesamtbetrag: Rechne sie neu aus.',
        'Im echten Leben: Zähl dein Wechselgeld direkt an der Kasse nach, und lass dir einen Kassenbon geben, wenn du keinen bekommst.',
    ],
    'questions' => [
        [
            'text' => 'Mia kauft bei Schreibwaren Zedville Sachen für die Schule. Wie viel kostet ihr Einkauf?',
            'options' => ['10,80 Ƶ insgesamt', '20,00 Ƶ insgesamt', '9,90 Ƶ insgesamt', '5,40 Ƶ insgesamt'],
            'why' => 'In der Zeile SUMME stehen 10,80 Ƶ: 3,20 Ƶ + 5,40 Ƶ + 1,30 Ƶ + 0,90 Ƶ. Die 20,00 Ƶ sind das Geld, das Mia gegeben hat.',
            'alt' => 'Ein Kassenbon von Schreibwaren Zedville: Heft 3,20 Ƶ, Federmäppchen 5,40 Ƶ, Klebestift 1,30 Ƶ, Lineal 0,90 Ƶ. Summe 10,80 Ƶ, bar bezahlt 20,00 Ƶ.',
        ],
        [
            'text' => 'Mia hat mit einem 20-Ƶ-Schein bezahlt. Wie viel Wechselgeld bekommt sie?',
            'options' => ['9,20 Ƶ Wechselgeld', '10,80 Ƶ Wechselgeld', '10,20 Ƶ Wechselgeld', '30,80 Ƶ Wechselgeld'],
            'why' => 'Wechselgeld = gegebenes Geld − Summe: 20,00 Ƶ − 10,80 Ƶ = 9,20 Ƶ.',
            'alt' => 'Ein Kassenbon von Schreibwaren Zedville: Heft 3,20 Ƶ, Federmäppchen 5,40 Ƶ, Klebestift 1,30 Ƶ, Lineal 0,90 Ƶ. Summe 10,80 Ƶ, bar bezahlt 20,00 Ƶ.',
        ],
        [
            'text' => 'Zwei Tage später geht der Reißverschluss von Mias Federmäppchen kaputt. Was macht sie am besten?',
            'options' => ['Mit dem Federmäppchen und dem Kassenbon in den Laden gehen', 'Ein neues kaufen: Nach dem Bezahlen kann der Laden nichts mehr tun', 'Ohne Kassenbon hingehen: Der Laden muss ihr glauben', 'Den Kassenbon wegwerfen: Er war nur für die Kasse'],
            'why' => 'Der Kassenbon beweist, was Mia gekauft hat, wo, wann und für wie viel. Ein Federmäppchen, das nach zwei Tagen kaputtgeht, ist mangelhaft: Mit dem Kassenbon kann der Laden es reparieren, umtauschen oder ihr das Geld zurückgeben.',
            'alt' => 'Das Federmäppchen mit kaputtem Reißverschluss neben seinem Kassenbon: Schreibwaren Zedville, 14. Mai, Federmäppchen 5,40 Ƶ. Heute ist der 16. Mai.',
        ],
        [
            'text' => 'Leo hat bei ZedSport, einem Onlineshop, Sportkleidung bestellt. Ein paar Tage später kam diese Rechnung. Warum hat ZedSport sie geschickt?',
            'options' => ['Weil Leo ZedSport für seine Bestellung bezahlen muss', 'Weil ZedSport Leo bezahlen muss', 'Weil Leo schon alles bezahlt hat', 'Weil es Werbung für neue Kleidung ist'],
            'why' => 'Eine Rechnung fordert den Käufer zum Zahlen auf. „Bereits bezahlt: 0,00 Ƶ“ zeigt, dass Leo ZedSport noch alles bezahlen muss.',
            'alt' => 'Eine Rechnung von ZedSport an Leo Santos vom 2. Juni: 2 Hoodies zu je 20,00 Ƶ (40,00 Ƶ), 1 Kappe 9,00 Ƶ, Versand 5,00 Ƶ. Summe ohne MwSt. 54,00 Ƶ, MwSt. 10 %: 5,40 Ƶ, Gesamtbetrag 59,40 Ƶ, bereits bezahlt 0,00 Ƶ. Zu zahlen: 59,40 Ƶ bis 30. Juni.',
        ],
        [
            'text' => 'Wie viel verlangt ZedSport für den Versand, und bis wann muss Leo bezahlen?',
            'options' => ['5,00 Ƶ, bis zum 30. Juni', '5,00 Ƶ, bis zum 2. Juni', '5,40 Ƶ, bis zum 30. Juni', '59,40 Ƶ, bis zum 30. Juni'],
            'why' => 'In der Zeile „Versand“ stehen 5,00 Ƶ, und in der letzten Zeile steht „Zahlbar bis 30. Juni“. Der 2. Juni ist das Datum der Rechnung, und 5,40 Ƶ sind die Mehrwertsteuer.',
            'alt' => 'Eine Rechnung von ZedSport an Leo Santos vom 2. Juni: 2 Hoodies zu je 20,00 Ƶ (40,00 Ƶ), 1 Kappe 9,00 Ƶ, Versand 5,00 Ƶ. Summe ohne MwSt. 54,00 Ƶ, MwSt. 10 %: 5,40 Ƶ, Gesamtbetrag 59,40 Ƶ, bereits bezahlt 0,00 Ƶ. Zu zahlen: 59,40 Ƶ bis 30. Juni.',
        ],
        [
            'text' => 'Leo hat nur einen Hoodie bekommen, aber die Rechnung berechnet zwei. Welche Zeilen ändern sich, wenn ZedSport sie korrigiert?',
            'options' => ['Die Hoodies, die Summe ohne MwSt., die MwSt. und der Gesamtbetrag', 'Nur die Hoodies und der Gesamtbetrag', 'Nur die Hoodies', 'Die Hoodies, der Versand und der Gesamtbetrag'],
            'why' => 'Die Hoodies sinken auf 20,00 Ƶ, also sinkt auch die Summe ohne MwSt. Die MwSt. beträgt 10 % dieser Summe: Sie ändert sich, und mit ihr der Gesamtbetrag. Der Versand bleibt gleich.',
            'alt' => 'Die Rechnung von ZedSport, die Zeile mit den Hoodies ist eingekreist: Sie berechnet 2 Hoodies, aber im Paket waren 1 Hoodie und 1 Kappe.',
        ],
        [
            'text' => 'Wie hoch müsste der richtige Gesamtbetrag sein?',
            'options' => ['37,40 Ƶ zu zahlen', '39,40 Ƶ zu zahlen', '34,00 Ƶ zu zahlen', '31,90 Ƶ zu zahlen'],
            'why' => 'Mit einem Hoodie: 20,00 Ƶ + 9,00 Ƶ + 5,00 Ƶ = 34,00 Ƶ ohne MwSt. Die MwSt. beträgt 10 %: 3,40 Ƶ. Gesamtbetrag: 34,00 Ƶ + 3,40 Ƶ = 37,40 Ƶ. Wer nur 20,00 Ƶ von 59,40 Ƶ abzieht, kommt auf 39,40 Ƶ und vergisst, dass auch die MwSt. sinkt.',
            'alt' => 'Die Rechnung von ZedSport, die Zeile mit den Hoodies ist eingekreist: Sie berechnet 2 Hoodies, aber im Paket waren 1 Hoodie und 1 Kappe.',
        ],
    ],
];
