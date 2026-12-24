<?php

return [
    'title' => 'Anmelden · Zedville',
    'what_is' => 'Was ist Zedville?',
    'language' => 'Sprache',
    'hello' => 'Hallo, Bürger!',
    'welcome' => 'Willkommen in Zedville!',
    'intro' => 'Die Sonne scheint und in deiner Stadt ist viel los. Melde dich an und triff deine nächste Entscheidung.',
    'skyline' => 'Die Skyline von Zedville: das Gericht, das Rathaus und die Bibliothek',

    'email' => 'E-Mail',
    'email_placeholder' => 'du@schule.de',
    'password' => 'Passwort',
    'password_placeholder' => 'Dein Passwort',
    'show_password' => 'Passwort anzeigen',
    'hide_password' => 'Passwort verbergen',
    'remember' => 'Angemeldet bleiben',
    'forgot' => 'Passwort vergessen?',
    'submit' => 'Anmelden',
    'new' => 'Neu in Zedville?',
    'create_account' => 'Konto erstellen',

    // the levels, right after the picture (auth/partials/login-levels, 2026-11-15)
    'levels' => [
        'link' => 'Die Stufen',
        'kicker' => 'Die Stufen',
        'title' => 'Fünf Stufen: eine pro Schuljahr, von Klasse 7 bis 12',
        'lead' => 'Man kann in Klasse 7 mit Junior beginnen; wir empfehlen aber den Start in Klasse 9 mit Rookie und jedes Schuljahr eine Stufe höher. Mit jeder Stufe ändert sich, was die Schülerinnen und Schüler mit ihrem Gehalt machen, und jede Stufe endet mit einer Abschlussprüfung über das, was sie gelernt haben.',
        'step' => 'Stufe :n',
        'turn' => '1 Schulmonat = :months Monate in Zedville',
        'items' => [
            'junior' => [
                'name' => 'Junior',
                'grades' => 'Klassen 7 und 8',
                'goal' => 'Lernt den Umgang mit Geld',
                'points' => [
                    'Das erste Gehalt mit Gehaltsabrechnung und ein Konto bei der Bank der Stadt.',
                    'Ein erster Blick auf die 50/30/20-Regel: Bedürfnisse, Wünsche und Sparen.',
                    'Mit einem Budget für Wünsche ausgeben, Geld an jemanden aus der Klasse überweisen, den Kontoauszug auf falsche Buchungen prüfen und jeden Monat an eine Hilfsorganisation spenden.',
                    'Kurze, anschauliche Aktivitäten rund ums Geld.',
                ],
            ],
            'rookie' => [
                'name' => 'Rookie',
                'grades' => 'Klasse 9',
                'goal' => 'Teilt das Gehalt nach der 50/30/20-Regel auf',
                'points' => [
                    'Ein Budget: Bedürfnisse, Wünsche und Sparen.',
                    'Ein Notgroschen mit 20 % von jedem Gehalt.',
                    'Rechnungen, der Einkauf im Supermarkt mit Kassenbon und der Kontoauszug.',
                    'Einfache Zinsen und den Preis pro Kilo vergleichen, um besser einzukaufen.',
                ],
            ],
            'intermediate' => [
                'name' => 'Intermediate',
                'grades' => 'Klasse 10',
                'goal' => 'Deckt das Nötige und spart, so viel es geht',
                'points' => [
                    'Schluss mit der 50/30/20-Regel: Alle entscheiden selbst, wie viel sie sparen.',
                    'Die Versicherung kommt dazu: eine Krankenversicherung mit Selbstbehalt und Zuzahlung.',
                    'Die Preise steigen, das Gehalt nicht: Inflation beim eigenen Einkauf.',
                    'Unerwartete Ausgaben, Betrug, eine zweite Bank, Zinseszins und die erste Steuer, die auf der Gehaltsabrechnung abgezogen wird.',
                ],
            ],
            'advance' => [
                'name' => 'Advance',
                'grades' => 'Klasse 11',
                'goal' => 'Lässt das Ersparte wachsen',
                'points' => [
                    'Kredite aufnehmen, eine Kreditkarte nutzen und die Krankenversicherung wählen.',
                    'Festgeld, Realzins und was das eigene Geld bei Inflation wert ist.',
                    'Angebot und Nachfrage, Wechselkurse und die Rolle der Zentralbank.',
                ],
            ],
            'economist' => [
                'name' => 'Advance Economist',
                'grades' => 'Klasse 12',
                'goal' => 'Versteht die Wirtschaft der Stadt',
                'points' => [
                    'In einem Schuljahr vergehen :years Jahre in der Stadt.',
                    'Inflation, Zentralbank, Wechselkurse sowie Angebot und Nachfrage, vertieft.',
                    'Für alle mit dem Fach Wirtschaft: ergänzt das Fach, ersetzt es aber nicht.',
                ],
            ],
        ],
        // [icon, title, text]
        'ideas' => [
            ['🍲', 'Bei kleiner Flamme, wie ein Eintopf', 'Mit Geld umgehen lernt man nicht in einer Stunde. Jeden Monat bekommen die Schülerinnen und Schüler ihr Gehalt, zahlen ihre Rechnungen und entscheiden; wenn sie sehen, wie sich ihr Konto Monat für Monat verändert, gart das Gelernte langsam und bleibt.'],
            ['🚀', 'Das Pflichtprogramm und viel mehr', 'Jeden Monat gibt es nur wenige Pflichtaktivitäten, passend zur Zeit, die die Schule wählt, ab einer halben Stunde im Monat. Wer mehr lernen will, findet viel mehr: die Bibliotheken aller Stufen, die Gelddruckerei und die Übungen der Akademie.'],
            ['🎯', 'PISA, ein Extra', 'Das Ziel ist Finanzkompetenz, keine Prüfung. Trotzdem sind die Schülerinnen und Schüler am Ende von Rookie bereit für PISA-Aufgaben bis Kompetenzstufe 3 von 5, also über Stufe 2, die die OECD als Basisniveau ansieht.'],
            ['📈', 'Und in den oberen Stufen: Wirtschaft', 'Advance und Advance Economist behandeln Themen aus dem Fach Wirtschaft, etwa Inflation, die Zentralbank oder Angebot und Nachfrage. Sie ergänzen das Fach, ersetzen es aber nicht.'],
        ],
    ],

    'about' => [
        'title' => 'Eine virtuelle Stadt, in der Schülerinnen und Schüler lernen, mit Geld im echten Leben umzugehen.',
        'lead' => 'Zedville ist eine <b>Plattform für Finanzbildung an Schulen</b>. Die Grundidee: Statt die Schule zu subventionieren und kostenlos anzubieten, gibt das Rathaus von Zedville allen Schülerinnen und Schülern das Geld, das ihre Bildung kostet, und sie verwalten es selbst. Jeden Monat bekommen sie ein <b>Gehalt in Zeds</b>, eröffnen ein Bankkonto und zahlen davon Schulgeld, Miete und Rechnungen; außerdem kaufen sie ein, sparen, investieren und gestalten das Stadtleben mit. <b>Echtes Geld wird nie verwendet</b>: Fehler kosten nichts, und das Gelernte bleibt ein Leben lang.',
        'students' => [
            'label' => 'Für Schülerinnen und Schüler',
            'title' => 'Lernen durch Erleben',
            'items' => [
                'Plane ein Monatsbudget mit deinem eigenen Gehalt.',
                'Unterscheide Bedürfnisse von Wünschen und kauf mit Verstand ein.',
                'Spare für Notfälle und für deine Ziele.',
                'Verstehe Kontoauszüge, Zinsen und Geldanlage.',
                'Stimme ab, mach Vorschläge und spende für deine Gemeinschaft.',
            ],
        ],
        'teachers' => [
            'label' => 'Für Lehrkräfte',
            'title' => 'Jeden Schritt begleiten',
            'items' => [
                'Aktivitäten zuweisen und den Fortschritt aller Schülerinnen und Schüler verfolgen.',
                'Ein Lehrplan nach Stufen, von Junior bis Advance Economist.',
                'Übungen zur Finanzkompetenz im Stil von PISA.',
                'Der Autopilot hält die Stadt in den Schulferien am Laufen.',
            ],
        ],
        'schools' => [
            'label' => 'Für Schulen',
            'title' => 'Gemacht für den Unterricht',
            'items' => [
                'Ein fertiges Konzept, um Finanzbildung in den Stundenplan zu bringen.',
                'Verfügbar auf Englisch, Spanisch, Französisch und Deutsch.',
                'Sicher und privat: Bürger-IDs, Spitznamen und kein echtes Geld.',
                'Prüfungen zum Schuljahresende als Lernnachweis.',
            ],
        ],
        'steps' => [
            ['Registrieren', 'Registriere dich über deine Schule und erhalte deine Bürger-ID.'],
            ['Bürger werden', 'Eröffne dein Bankkonto und lass dein Gehalt darauf überweisen.'],
            ['Deinen Monat leben', 'Bezahl deine Rechnungen, kauf ein, spare und triff Entscheidungen.'],
            ['Echte Fähigkeiten aufbauen', 'Jede Entscheidung zeigt dir, wie das Erwachsenenleben funktioniert.'],
        ],
        'band' => 'Wenn du 18 wirst, weißt du schon, wie man mit Geld umgeht, Rechnungen bezahlt und kluge finanzielle Entscheidungen trifft.',
        'bring' => 'Zedville an Ihre Schule holen',
        'login' => 'Anmelden ↑',
        'footer' => 'Finanzwissen für deine Zukunft',
        'register' => 'Registrieren',
        'contact' => 'Kontakt',
        'home' => 'Startseite',
    ],

    // the contact page (resources/views/cms/contact.blade.php)
    'contact_page' => [
        'title' => 'Schreiben Sie uns',
        'text' => 'Möchten Sie Zedville an Ihre Schule holen oder haben Sie eine Frage? Schreiben Sie uns, wir antworten per E-Mail.',
        'button' => 'E-Mail schreiben',
        'soon' => 'Unsere Adresse veröffentlichen wir hier in Kürze.',
        'student' => 'Bist du Schüler? Frag zuerst deinen Tutor.',
    ],

    // back on the log-in page after sending an expired form (App\Exceptions\Handler::pageExpired)
    'page_expired' => 'Die Seite war abgelaufen: Die Sitzung endet nach einer Weile ohne Aktivität. Melde dich bitte noch einmal an.',
];
