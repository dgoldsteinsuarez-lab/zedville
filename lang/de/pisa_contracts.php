<?php

// FinHero Task 23, «Contracts and safe giving» (App\Services\Finhero\Pisa\ContractsAndGiving). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Verträge und sicheres Spenden',
    'intro' => 'Wer einen Vertrag unterschreibt, muss ihn bis zum Ende erfüllen, auch wenn er das, wofür er zahlt, nicht mehr nutzt. Und wenn du Geld an eine Hilfsorganisation spendest, wählst du dafür einen sicheren Weg.',
    'help' => [
        'Wer einen Vertrag unterschreibt, muss ihn erfüllen. Verspricht jemand anderes zu zahlen, ändert das nichts daran, wer zahlen muss.',
        'Was ein Vertrag insgesamt kostet: der Preis pro Monat × die Zahl der Monate + das, was du am Anfang zahlst. Zum Beispiel: 12,00 Ƶ × 18 Monate = 216,00 Ƶ, plus 30,00 Ƶ am Anfang = 246,00 Ƶ.',
        'Wenn du zurückgibst, was du bekommen hast, zum Beispiel ein Handy, endet der Vertrag nicht. Im Vertrag steht, wie man ihn vorzeitig beenden kann und was das kostet.',
        'Bevor du zu einem günstigeren Angebot wechselst, rechne alles zusammen: was das vorzeitige Ende des alten Vertrags kostet + die neuen Monatskosten. Vergleiche das mit dem, was du beim alten Vertrag noch zahlen musst.',
        'Spende an eine Hilfsorganisation nur über ihre offizielle Website, die du selbst suchst, oder per Überweisung oder Dauerauftrag auf das Konto, das dort steht.',
        'Gib deine Kartennummer, die 3 Ziffern auf der Rückseite oder deine PIN nie jemandem, der dich anruft. Wenn du es schon getan hast, ruf sofort deine Bank an und lass die Karte sperren.',
    ],
    'questions' => [
        [
            'text' => 'Nora unterschreibt diesen Vertrag mit einem Fitnessstudio. Wer muss den Monatsbeitrag zahlen?',
            'options' => ['Nora, weil sie ihn unterschrieben hat', 'Das Fitnessstudio, weil es den Vertrag geschrieben hat', 'Niemand, in den Monaten, in denen Nora nicht hingeht', 'Alle, die mit Nora ins Fitnessstudio gehen'],
            'why' => 'Wer einen Vertrag unterschreibt, verpflichtet sich, ihn zu erfüllen. Nora hat unterschrieben, also zahlt sie 12 Monate lang jeden Monat 20,00 Ƶ, auch in den Monaten, in denen sie nicht hingeht.',
            'alt' => 'Ein Fitnessstudio-Vertrag für Nora Lind: 20,00 Ƶ im Monat, 12 Monate lang, von Nora unterschrieben.',
        ],
        [
            'text' => 'Leo ist zu jung, um einen Handyvertrag zu unterschreiben. Deshalb hat sein Vater Omar diesen Vertrag für ihn unterschrieben. Leo hat versprochen, die Rechnungen selbst zu bezahlen, aber seit zwei Monaten hat er nichts bezahlt. Wer muss ZedMobile bezahlen?',
            'options' => ['Omar, weil er den Vertrag unterschrieben hat', 'Leo, weil er das Handy benutzt', 'Der Laden, der das Handy verkauft hat', 'Niemand, weil Leo zu jung ist'],
            'why' => 'Omar hat unterschrieben. Also ist er der Kunde von ZedMobile und muss zahlen. Leos Versprechen ist eine Sache zwischen Leo und seinem Vater, nicht mit ZedMobile.',
            'alt' => 'Vertragszusammenfassung von ZedMobile: Kunde Omar Reyes, Laufzeit 24 Monate, 15,00 Ƶ im Monat, 49,00 Ƶ für das Handy bei Vertragsbeginn, 50,00 Ƶ für ein vorzeitiges Ende und Omars Unterschrift.',
        ],
        [
            'text' => 'Leo will das Handy nicht mehr und bringt es in den Laden von ZedMobile zurück. Endet damit der Vertrag?',
            'options' => ['Nein: Der Vertrag läuft weiter, und die monatlichen Kosten müssen bezahlt werden', 'Ja: Ohne Handy gibt es nichts mehr zu bezahlen', 'Ja, wenn das Handy noch funktioniert', 'Nein, aber ab jetzt zahlt der Laden die monatlichen Kosten'],
            'why' => 'Wenn man das Handy zurückgibt, endet der Vertrag nicht. Omar hat für 24 Monate unterschrieben: Er zahlt bis zum Ende jeden Monat 15,00 Ƶ, oder 50,00 Ƶ, um den Vertrag vorzeitig zu beenden, wie es im Vertrag steht.',
            'alt' => 'An der Theke von ZedMobile gibt Leo dem Verkäufer sein Handy und sagt: „Ich gebe das Handy zurück!“',
        ],
        [
            'text' => 'Mia möchte jeden Monat 5,00 Ƶ an ZedPaws spenden, einen Tierschutzverein. Welcher Weg ist sicher?',
            'options' => ['Ein Dauerauftrag von ihrer Bank auf das Konto, das auf der offiziellen Website von ZedPaws steht', 'Ihre Kartennummer der Person von ZedPaws geben, die bei ihr anruft', 'Über den Link in einer SMS bezahlen, die mit ZedPaws unterschrieben ist', 'Eine Überweisung auf das Konto aus einem Beitrag, den viele in sozialen Netzwerken teilen'],
            'why' => 'Sicher spendest du über die offizielle Website der Organisation, die du selbst suchst, oder per Überweisung oder Dauerauftrag auf das Konto, das dort steht. Ein Anruf, eine SMS oder ein Beitrag kann den Namen der Organisation benutzen, ohne von ihr zu sein. So spendest du in Zedville an deine Organisation: mit einem Dauerauftrag bei Universal Bank.',
            'alt' => 'Die offizielle Website von ZedPaws, www.zedpaws.zv: Spenden per Überweisung auf das Konto ZV41 2000 7310.',
        ],
        [
            'text' => 'Sieh dir Omars Vertrag noch einmal an. Was kostet ihn der ganze Vertrag: 24 Monate und das Handy?',
            'options' => ['409,00 Ƶ insgesamt', '360,00 Ƶ insgesamt', '64,00 Ƶ insgesamt', '1.176,00 Ƶ insgesamt'],
            'why' => '24 Monate × 15,00 Ƶ = 360,00 Ƶ. Dazu 49,00 Ƶ für das Handy am Anfang: 360,00 Ƶ + 49,00 Ƶ = 409,00 Ƶ. Schau auf den Gesamtpreis, nicht nur auf den Preis pro Monat.',
            'alt' => 'Vertragszusammenfassung von ZedMobile: Kunde Omar Reyes, Laufzeit 24 Monate, 15,00 Ƶ im Monat, 49,00 Ƶ für das Handy bei Vertragsbeginn, 50,00 Ƶ für ein vorzeitiges Ende und Omars Unterschrift.',
        ],
        [
            'text' => 'Elif bekommt diesen Anruf. Was sollte sie tun?',
            'options' => ['Nein sagen und auflegen. Wenn sie spenden will, macht sie das selbst auf der offiziellen Website von ZedPaws', 'Ihre Kartennummer nennen, aber nicht die 3 Ziffern auf der Rückseite', 'Ihre Kartendaten nennen, weil ZedPaws ein echter Verein ist', 'Nach dem Namen des Anrufers fragen und dann ihre Kartendaten nennen'],
            'why' => 'Jeder kann behaupten, er rufe von einer Hilfsorganisation an. Mit deiner Kartennummer und den 3 Ziffern auf der Rückseite könnte er immer wieder Geld von deiner Karte abbuchen. Leg auf und spende nur über die offizielle Website der Organisation, die du selbst suchst. Wenn du deine Daten schon genannt hast, ruf deine Bank an und lass die Karte sperren.',
            'alt' => 'Ein Anruf von einer unbekannten Nummer. Der Anrufer sagt: „Hallo! Ich rufe von ZedPaws an, dem Tierschutzverein. Kannst du heute 20,00 Ƶ spenden?“ Und dann: „Sag mir einfach deine Kartennummer und die 3 Ziffern auf der Rückseite.“',
        ],
        [
            'text' => 'Omars Vertrag bei ZedMobile läuft noch 6 Monate. TalkZed bietet ihm einen günstigeren Tarif an. Was ist für diese 6 Monate günstiger, und um wie viel?',
            'options' => ['Den Vertrag behalten: 14,00 Ƶ weniger', 'Zu TalkZed wechseln: 36,00 Ƶ weniger', 'Zu TalkZed wechseln: jeden Monat 6,00 Ƶ weniger', 'Beides kostet gleich viel'],
            'why' => 'Behalten: 6 × 15,00 Ƶ = 90,00 Ƶ. Wechseln: 50,00 Ƶ für das vorzeitige Ende + 6 × 9,00 Ƶ = 104,00 Ƶ. Behalten kostet 104,00 Ƶ − 90,00 Ƶ = 14,00 Ƶ weniger. Ohne die 50,00 Ƶ würde der Wechsel 36,00 Ƶ günstiger aussehen. Am besten: 6 Monate warten und dann ohne Kosten wechseln.',
            'alt' => 'Omars Vertrag bei ZedMobile: 15,00 Ƶ im Monat, noch 6 Monate, 50,00 Ƶ für ein vorzeitiges Ende. Das neue Angebot von TalkZed: 9,00 Ƶ im Monat, ohne Mindestlaufzeit.',
        ],
    ],
];
