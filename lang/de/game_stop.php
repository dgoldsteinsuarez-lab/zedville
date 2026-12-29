<?php

// App\Support\Cases: 'a' are a screen's options, in order, and 'why' what each one is answered.

return [
    'start_go' => 'Los geht\'s',
    'go' => 'Weiter',
    'back' => 'Zurück',
    'again' => 'Noch einmal',
    'real' => 'Im echten Leben',
    'real_say' => 'Saragossa, eine Stadt in Spanien, gibt im Jahr rund 2,3 Millionen Euro aus, um zu reinigen und zu ersetzen, was Leute zerstören.',
    'start' => [
        'title' => 'Die kaputte Haltestelle',
        'say' => 'Am Montagmorgen sieht die Bushaltestelle so aus. Niemand ist verletzt, aber jemand muss die Reparatur bezahlen.',
    ],
    'who' => [
        'title' => 'Wer bezahlt?',
        'q' => 'Wer bezahlt die neue Scheibe und die neue Bank?',
        'a' => [
            'driver' => 'Wer den Bus fährt',
            'taxes' => 'Alle Einwohner mit ihren Steuern',
            'free' => 'Niemand: Die Stadt bekommt sie umsonst',
        ],
        'why' => [
            'driver' => 'Wer den Bus fährt, hat sie nicht zerstört, und die Haltestelle gehört jemand anderem. Wem?',
            'taxes' => 'Ja. Weiß man nicht, wer es war, zahlt die Stadt mit dem Geld aller.',
            'free' => 'Scheibe und Arbeit kosten Geld. Woher nimmt es die Stadt?',
        ],
        'term' => 'Steuern',
        'term_is' => 'Geld, das die Menschen zahlen, damit die Stadt Dinge für alle hat: Straßen, Schulen, Haltestellen.',
    ],
    'bill' => [
        'title' => 'Die Rechnung',
        'rows' => [
            'glass' => 'Neue Scheibe',
            'bench' => 'Neue Bank',
            'work' => 'Die Arbeit',
        ],
        'n' => [
            'glass' => ':glass',
            'bench' => ':bench',
            'work' => ':work',
        ],
        'q' => 'Zedville hat :residents Einwohner. Wie viel kostet es jeden?',
        'a' => [
            'glass' => ':glass',
            'one' => ':each',
            'all' => ':all',
        ],
        'why' => [
            'glass' => 'Das ist der Preis der Scheibe. Teile die Gesamtsumme durch die Einwohner.',
            'one' => 'Ja: :all geteilt durch :residents Einwohner sind je :each. Das scheint sehr wenig.',
            'all' => 'Das zahlen alle zusammen. Teile es durch :residents.',
        ],
    ],
    'year' => [
        'title' => 'Sie ist nicht die einzige',
        'say' => 'Dieses Jahr gab es :times Reparaturen wie diese, und jede kostet :all.',
        'q' => 'Wie viel hat die Stadt im ganzen Jahr ausgegeben?',
        'a' => [
            'sum' => ':sum',
            'one' => ':all',
            'all' => ':year',
        ],
        'why' => [
            'sum' => 'Du hast :times addiert. Es sind :times Reparaturen zu je :all: Multipliziere.',
            'one' => 'Das ist nur eine Reparatur. Es gab :times.',
            'all' => 'Ja: :times × :all = :year.',
        ],
    ],
    'choose' => [
        'title' => 'Was kann man sonst mit :year kaufen?',
        'say' => 'Ohne die Reparaturen könnte die Stadt das Geld für etwas Neues nutzen.',
        'q' => 'Was würdest du für Zedville wählen?',
        'a' => [
            'books' => 'Hunderte Bücher für die Bibliothek',
            'swings' => 'Neue Schaukeln für den Park',
            'pool' => 'Schwimmkurse für die Kinder',
        ],
        'why' => [
            'books' => 'Gute Idee! Aber das Geld ging für Reparaturen weg.',
            'swings' => 'Gute Idee! Aber das Geld ging für Reparaturen weg.',
            'pool' => 'Gute Idee! Aber das Geld ging für Reparaturen weg.',
        ],
        'term' => 'Opportunitätskosten',
        'term_is' => 'Das Beste, worauf du verzichtest, wenn du dein Geld für etwas anderes nutzt.',
    ],
    'see' => [
        'title' => 'Und wenn du es siehst?',
        'say' => 'Am Abend siehst du, wie jemand Steine auf die Haltestelle wirft.',
        'q' => 'Was machst du?',
        'a' => [
            'film' => 'Ich filme es und teile es mit Freunden',
            'alone' => 'Ich gehe hin und halte die Person selbst auf',
            'tell' => 'Ich gehe weg und sage es einem Erwachsenen, dem ich vertraue',
        ],
        'why' => [
            'film' => 'Das Video repariert nichts, und es kann auch dir Ärger bringen.',
            'alone' => 'Die Person hat Steine: Du könntest verletzt werden. Was ist sicherer?',
            'tell' => 'Ja. Du bist in Sicherheit, und der Erwachsene kann die Stadt oder die Polizei anrufen.',
        ],
    ],
    'card' => [
        'title' => 'Das nimmst du mit',
        'lines' => ['Was allen gehört, bezahlen alle.', 'Viele kleine Reparaturen kosten zusammen viel Geld.', 'Das Geld für Reparaturen fehlt für etwas Neues.'],
    ],
    'alt' => [
        'stop' => 'Eine Bushaltestelle mit kaputter Scheibe und kaputter Bank. Ein Mädchen und ihr Opa schauen sie an.',
        'stopok' => 'Dieselbe Haltestelle, repariert. Das Mädchen winkt.',
    ],
];
