<?php

// See lang/en/school_form.php.
return [
    'title' => 'Zedville an Ihrer Schule',
    'lead' => 'Sagen Sie uns, wie Ihre Klassen Zedville nutzen werden, und wir richten es für Sie ein.',
    'lead_change' => 'Sie können Ihre Antworten später über denselben Link ändern.',
    'steps' => ['school' => 'Ihre Schule', 'classes' => 'Ihre Klassen', 'send' => 'Senden'],
    'next' => 'Weiter',
    'back' => 'Zurück',
    'send' => 'Antworten senden',
    'choose' => 'Bitte wählen',
    'optional' => 'freiwillig',

    'school' => [
        'name' => 'Name der Schule',
        'city' => 'Ort',
        'country' => 'Land',
        'timezone' => 'Zeitzone',
        'start_month' => 'Erster Monat des Schuljahres',
        'end_month' => 'Letzter Monat des Schuljahres',
        'holidays' => 'Ferien im Schuljahr',
        'holidays_help' => 'An diesen Tagen gibt es in Zedville keine Aufgaben. Die langen Ferien zwischen zwei Schuljahren sind nicht nötig.',
        'holiday_name' => 'Name',
        'holiday_first' => 'Erster freier Tag',
        'holiday_last' => 'Letzter freier Tag',
        'holiday_add' => 'Ferien hinzufügen',
        'holiday_remove' => 'Diese Ferien entfernen',
        // written by the school as it calls them; these are only suggested
        'holiday_names' => ['Herbstferien', 'Weihnachtsferien', 'Winterferien', 'Faschingsferien', 'Osterferien', 'Pfingstferien', 'Zuckerfest', 'Opferfest', 'Mondneujahr', 'Diwali'],
        'domain' => 'E-Mail der Lernenden: nach dem @',
        'domain_example' => 'Zum Beispiel meineschule.org',
        'no_domain' => 'Unsere Lernenden haben keine Schul-E-Mail-Adresse',
        'contact_name' => 'Ansprechperson',
        'contact_email' => 'E-Mail der Ansprechperson',
    ],

    'class' => 'Klasse :n',
    'classes' => [
        'name' => 'Name der Klasse',
        'name_example' => 'Zum Beispiel 9b',
        'level' => 'Stufe in Zedville',
        'students' => 'Anzahl der Lernenden',
        'first' => 'Beginnt im',
        'minutes' => 'Zeit für Zedville pro Monat',
        'minutes_more' => 'Wie viele Minuten pro Monat?',
        'years' => 'Wie viele Schuljahre als Rookie?',
        'language' => 'Sprache von Zedville',
        'language_level' => 'Niveau der Texte',
        'switch' => 'Dürfen Lernende die Sprache wechseln?',
        'tutor_name' => 'Zuständige Lehrkraft',
        'tutor_email' => 'E-Mail der Lehrkraft',
        'add' => 'Weitere Klasse hinzufügen',
        'add_help' => 'Die Antworten der letzten Klasse werden kopiert: Ändern Sie nur, was anders ist.',
        'remove' => 'Entfernen',
    ],
    'options' => [
        'level' => ':name (:from bis :to Jahre)',
        'advise' => 'Wir sind nicht sicher: Bitte beraten Sie uns',
        'minutes' => [
            30 => '30 Minuten: ein Termin',
            45 => '45 Minuten: zwei Termine',
            60 => '60 Minuten: drei Termine',
            'more' => 'Mehr als 60 Minuten',
        ],
        'minutes_n' => ':n Minuten',
        'years' => [
            'one' => 'Ein Schuljahr',
            'two' => 'Zwei: Dies ist das erste',
            'second' => 'Zwei: Dies ist das zweite',
        ],
        'years_help' => 'Bei einem Schuljahr bereitet sich die Klasse auch auf PISA vor. Bei zwei Schuljahren geschieht das im zweiten.',
        'language_level' => [
            'standard' => 'Muttersprachlich',
            'beginner' => 'Grundlegend (A2/B1)',
            'hybrid' => 'Gemischt mit Englisch',
        ],
        'language_level_help' => [
            'standard' => 'Die normalen Texte.',
            'beginner' => 'Einfache Wörter und kurze Sätze.',
            'hybrid' => 'Für alle, die die Sprache noch wenig können.',
        ],
        'switch' => [
            'yes' => 'Ja',
            'no' => 'Nein, nur diese Sprache',
        ],
    ],

    // before choosing the time, and what the page says about the answers (App\Models\SchoolForm::shortOfTime)
    'tips' => [
        'time' => ['title' => 'Die Zeit', 'text' => 'Mindestens 30 Minuten pro Monat. Im ersten Monat sind es etwa 15 mehr: Die Lernenden eröffnen ihr Konto.'],
        'day' => ['title' => 'Der Tag', 'text' => 'Nach dem 7. des Monats: Das Gehalt kommt am 6., und die Rechnungen werden am 7. bezahlt.'],
        'pisa' => ['title' => 'Nur ein Rookie-Jahr?', 'text' => 'Wählen Sie mindestens 45 Minuten pro Monat. Zedville bereitet auf PISA vor, kann aber kein Ergebnis versprechen.'],
    ],
    'advice' => [
        'short' => 'Bei nur einem Rookie-Jahr empfehlen wir mindestens 45 Minuten pro Monat: Mit 30 reicht die Zeit nicht für alles, was PISA abfragt.',
        'change' => 'Auf 45 Minuten ändern',
        'good' => 'Gut: In dieser Zeit kann sich die Klasse auf PISA vorbereiten, mit der nötigen Mathematik.',
        'two' => 'Gut: Bei zwei Schuljahren genügen 30 Minuten pro Monat. Das zweite bereitet auf PISA vor.',
    ],

    // see lang/en/school_form.php
    'mood' => 'Darf Zedville die Lernenden fragen, wie es ihnen geht?',
    'moods' => [
        'class' => 'Ja: Alle sehen nur ihre eigenen Antworten und die Klasse nur Prozentwerte',
        'tutor' => 'Ja, und ihre Lehrkräfte sehen jede Antwort',
        'off' => 'Nein',
    ],
    'moods_help' => [
        'class' => 'Die Antwort ist immer freiwillig.',
        'tutor' => 'Die Antwort ist immer freiwillig. Die Schule braucht dafür die schriftliche Einwilligung der Familien: Das Blatt bekommen Sie fertig zum Ausdrucken. Das empfehlen wir.',
        'off' => 'Die Frage erscheint nicht.',
    ],

    // die Geldanlagen, ab Intermediate (App\Services\Investments)
    'investments' => 'Die Lernenden sollen das Investieren üben, ab der Stufe Intermediate',
    'investments_help' => 'Mit erfundenen Unternehmen und dem Geld von Zedville. Sie können es jederzeit ausschalten.',
    'yes' => 'Ja',
    'no' => 'Nein',

    'notes' => 'Sollten wir noch etwas wissen?',
    'notes_help' => 'Zum Beispiel: zwei Lernende, die eine andere Sprache brauchen.',
    'privacy' => 'Bitte schreiben Sie keine Namen von Schülerinnen oder Schülern. Wir nutzen diese Antworten nur, um Zedville an Ihrer Schule einzurichten.',

    'thanks' => 'Vielen Dank! Wir haben Ihre Antworten.',
    'thanks_text' => 'Wir richten Zedville ein und schreiben Ihnen. Bis dahin können Sie Ihre Antworten hier ändern.',
    'change' => 'Antworten ändern',
    'ready' => 'Zedville ist an Ihrer Schule eingerichtet',
    'closed' => 'Dieses Formular ist geschlossen',
    'write_us' => 'Wenn Sie etwas ändern möchten, schreiben Sie uns:',
    'your_answers' => 'Ihre Antworten',

    'contract' => [
        'note' => 'Nach dem Senden sehen Sie den Vertrag über die Daten der Lernenden. Es unterschreibt, wer das für die Schule darf, normalerweise die Schulleitung.',
        'title' => 'Noch ein Schritt: den Vertrag unterschreiben',
        'text' => 'Das europäische Recht verlangt vor dem Start einen Vertrag über die Daten der Lernenden. Wer für die Schule unterschreiben darf, normalerweise die Schulleitung, tut es hier.',
        'sign' => 'Lesen und unterschreiben',
        'send' => 'Unterschreibt jemand anders? Schicken Sie dieser Person die Nachricht:',
        'copy' => 'Nachricht kopieren',
        'copied' => 'Kopiert',
        'signed' => 'Der Vertrag ist unterschrieben',
        'signed_text' => 'Dabei ist auch der Brief für die Familien, fertig zum Ausdrucken.',
        'open' => 'Vertrag und Brief',
    ],

    'errors' => [
        'intro' => 'Bitte sehen Sie sich diese Antworten noch einmal an:',
        'missing' => ':attribute: Die Antwort fehlt.',
        'email' => ':attribute: Diese Adresse stimmt nicht.',
        'domain' => 'Schreiben Sie nur die Domain Ihrer Schule, den Teil nach dem @. Zum Beispiel meineschule.org.',
        'everyones' => 'Eine Adresse bei :domain kann jeder haben. Sie zeigt nicht, dass jemand an Ihrer Schule lernt. Wenn Ihre Lernenden keine Schul-E-Mail-Adresse haben, setzen Sie das Häkchen.',
        'distinct' => 'Zwei Klassen haben denselben Namen.',
        'check' => ':attribute: Bitte prüfen Sie diese Antwort.',
    ],

    'message' => "Guten Tag,\n\num Zedville an Ihrer Schule einzurichten, füllen Sie bitte dieses Formular aus:\n:link\n\nSie können Ihre Antworten später über denselben Link ändern.\n\nMit freundlichen Grüßen",
];
