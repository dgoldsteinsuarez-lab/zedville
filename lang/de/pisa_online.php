<?php

// FinHero Task 29, «Shop safely online» (App\Services\Finhero\Pisa\ShopSafelyOnline). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Sicher online einkaufen',
    'intro' => 'Online einkaufen geht schnell, aber es gibt Fakeshops und versteckte Kosten. Lerne, eine sichere Seite zu erkennen, sicher zu bezahlen und das Kleingedruckte zu lesen.',
    'help' => [
        'Bevor du deine Kartendaten eingibst, schau in die Adresszeile: Die Adresse muss mit https beginnen und ein Schloss-Symbol zeigen. Dann werden die Daten verschlüsselt übertragen.',
        'Ein Schloss-Symbol beweist nicht, dass ein Shop ehrlich ist: Auch Fakeshops können eins haben. Achte auf die anderen Warnzeichen: ein viel zu niedriger Preis, weder Adresse noch Telefonnummer, ein Countdown, der dich unter Druck setzt.',
        'Kauf nur auf deinem eigenen Handy oder Computer ein, zu Hause. Ein öffentlicher Computer, zum Beispiel in einem Internetcafé, kann alles aufzeichnen, was du eintippst.',
        'Bezahl mit einem bekannten Bezahldienst oder einer virtuellen Karte: Der Shop sieht deine Kartennummer nie. Kein Shop und keine Bank fragt dich jemals nach deiner PIN.',
        'Lies das Kleingedruckte. „Nur 1,50 Ƶ“ kann 1,50 Ƶ jeden Tag bedeuten: In einem Monat mit 30 Tagen sind das 30 × 1,50 Ƶ = 45,00 Ƶ.',
        'Wenn du deine Kartendaten auf einer falschen Seite eingegeben hast, ruf sofort deine Bank an und lass die Karte sperren: Universal Bank, 900 555 010.',
    ],
    'questions' => [
        [
            'text' => 'Kai kauft online Fußballschuhe. Welches Zeichen zeigt, dass diese Bezahlseite sicher ist?',
            'options' => ['Die Adresse beginnt mit https und hat ein Schloss-Symbol', 'Der Bezahl-Button ist groß und grün', 'Die Seite fragt auch nach der PIN der Karte', 'Der Preis steht in großer Schrift da'],
            'why' => 'https und das Schloss-Symbol zeigen, dass die Daten zwischen Kai und dem Shop verschlüsselt übertragen werden. Die Farbe eines Buttons beweist nichts, und kein Shop fragt jemals nach der PIN.',
            'alt' => 'Eine Bezahlseite. In der Adresszeile ein Schloss-Symbol und https://www.zedshop.zv/bezahlen. Fußballschuhe, 45,00 Ƶ. Bezahlen mit: Karte, ZedPay (Bezahldienst) oder Überweisung. Ein Feld für die Kartennummer und ein Button: 45,00 Ƶ bezahlen.',
        ],
        [
            'text' => 'Kai ist in einem Internetcafé und will die Schuhe dort mit seiner Karte bezahlen. Was ist am sichersten?',
            'options' => ['Warten und zu Hause bezahlen, auf seinem eigenen Handy oder Computer', 'Dort bezahlen: Die Seite des Shops hat ein Schloss-Symbol', 'Dort bezahlen und die Karte für das nächste Mal auf dem Computer speichern', 'Dort bezahlen und danach den Browser schließen'],
            'why' => 'Auf einem öffentlichen Computer kann ein verstecktes Programm laufen, das alles aufzeichnet, was du eintippst, auch auf einer Seite mit Schloss-Symbol: Das Schloss schützt die Verbindung, nicht den Computer. Kai sollte auf seinem eigenen Gerät bezahlen.',
            'alt' => 'Ein Internetcafé mit einer Reihe öffentlicher Computer. Auf einem Bildschirm ist die Bezahlseite eines Shops mit einem Schloss-Symbol zu sehen.',
        ],
        [
            'text' => 'Wieder zu Hause bezahlt Kai die Schuhe. Welche Zahlungsart ist für ihn am sichersten?',
            'options' => ['ZedPay, ein bekannter Bezahldienst: Der Shop sieht seine Kartennummer nie', 'Seine Kartennummer und auch seine PIN eingeben', 'Dem Shop ein Foto seiner Karte per Nachricht schicken', 'Vorkasse per Überweisung an einen Shop, den er nicht kennt'],
            'why' => 'Mit einem bekannten Bezahldienst (oder einer virtuellen Karte seiner Bank) bekommt der Shop seine echte Kartennummer nie. Kein Shop braucht seine PIN, ein Foto einer Karte ist leicht zu stehlen, und eine Überweisung an einen unbekannten Shop bekommt man nur schwer zurück.',
            'alt' => 'Eine Bezahlseite. In der Adresszeile ein Schloss-Symbol und https://www.zedshop.zv/bezahlen. Fußballschuhe, 45,00 Ƶ. Bezahlen mit: Karte, ZedPay (Bezahldienst) oder Überweisung. Ein Feld für die Kartennummer und ein Button: 45,00 Ƶ bezahlen.',
        ],
        [
            'text' => 'Lina sieht diese Werbung auf einer Spieleseite und schickt WITZ. Sie schickt nie STOP. Wie viel zahlt sie für die ersten 10 Tage?',
            'options' => ['Insgesamt 20,00 Ƶ', 'Insgesamt 2,00 Ƶ', 'Insgesamt 18,00 Ƶ', 'Insgesamt 12,00 Ƶ'],
            'why' => 'Im Kleingedruckten steht 2,00 Ƶ pro Tag, nicht 2,00 Ƶ einmal: 10 Tage × 2,00 Ƶ = 20,00 Ƶ. Die 2,00 Ƶ gelten nur für den ersten Tag.',
            'alt' => 'Eine Werbung: „Jeden Tag ein Witz auf dein Handy! Nur 2,00 Ƶ*. Sende WITZ an 55 210.“ Im Kleingedruckten: „*2,00 Ƶ pro Tag, bis du STOP an 55 210 sendest.“',
        ],
        [
            'text' => 'Was ist die wichtigste Lehre aus dieser Werbung?',
            'options' => ['Das Kleingedruckte lesen, bevor man zustimmt: Dort können die echten Kosten versteckt sein', 'Der Preis in großer Schrift ist immer alles, was man zahlt', 'Sich per SMS anzumelden ist immer kostenlos', 'Ein billiges Angebot kann nicht viel kosten, auch wenn man es vergisst'],
            'why' => 'In großer Schrift stand „nur 2,00 Ƶ“, aber im Kleingedruckten 2,00 Ƶ jeden Tag. In einem Monat mit 30 Tagen sind das 30 × 2,00 Ƶ = 60,00 Ƶ, bis Lina STOP sendet.',
            'alt' => 'Eine Werbung: „Jeden Tag ein Witz auf dein Handy! Nur 2,00 Ƶ*. Sende WITZ an 55 210.“ Im Kleingedruckten: „*2,00 Ƶ pro Tag, bis du STOP an 55 210 sendest.“',
        ],
        [
            'text' => 'Nora findet diesen Shop. Seine Seite hat ein Schloss-Symbol. Welche Zeichen zeigen, dass es wahrscheinlich ein Fakeshop ist?',
            'options' => ['Ein viel zu niedriger Preis, weder Adresse noch Telefonnummer und ein Countdown, der sie unter Druck setzt', 'Keine: Das Schloss-Symbol beweist, dass der Shop ehrlich ist', 'Nur der Countdown: Im Sale sind große Rabatte normal', 'Das Schloss-Symbol und https: Echte Shops benutzen so etwas nicht'],
            'why' => 'Turnschuhe für 18,00 Ƶ statt 120,00 Ƶ (85 % Rabatt), weder Adresse noch Telefonnummer für eine Beschwerde und ein Countdown, der sie zum Bezahlen drängt: Zusammen sind das die Warnzeichen eines Fakeshops. Das Schloss-Symbol zeigt nur, dass die Verbindung verschlüsselt ist: Auch Fakeshops können es haben.',
            'alt' => 'Die Seite eines Shops. In der Adresszeile ein Schloss-Symbol und https://zedsneakers-outlet.zv. Turnschuhe für 18,00 Ƶ statt 120,00 Ƶ: 85 % Rabatt. Angebot endet in 04:59. Kontakt: keine Adresse und keine Telefonnummer.',
        ],
    ],
];
