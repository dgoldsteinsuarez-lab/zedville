<?php

// The messages that a school sends so that its students make their accounts, and the sheet for the classroom board
// (App\Services\StudentRegistration). To the students as a friend; 'school...' to the school, formally.
return [
    'subject' => 'Zedville: Erstelle dein Konto (Klasse :class)',
    'hello' => "Hallo,\n\ndieses Jahr nutzen wir Zedville, eine virtuelle Stadt, in der du lernst, mit Geld umzugehen.\nErstelle dein Konto für die Klasse :class. Das dauert zwei Minuten:",
    'link' => '1. Öffne diesen Link: :link',
    'code' => '1. Öffne :page und gib den Klassencode ein: :code',
    'given_open' => '1. Deine Schule hat dein Konto schon angelegt, mit der E-Mail-Adresse :email. Öffne diesen Link: :link',
    'who' => '2. Gib deinen Vornamen ohne Nachnamen, einen Spitznamen und deine Schul-E-Mail ein, die auf @:domain endet.',
    'who_made_up' => '2. Gib deinen Vornamen ohne Nachnamen, einen Spitznamen und eine Adresse aus deinem Vornamen und einer Zahl ein, zum Beispiel alex27@:domain. Sie ist nur zum Anmelden da: Dort kommen keine E-Mails an.',
    'given_password' => '2. Gib dieselbe E-Mail-Adresse ein und setze das Häkchen bei „:tick“. Das Passwort ist: :password',
    'choose' => '3. Wähle ein Passwort, das du dir merken kannst. Melde dich danach mit deiner E-Mail und diesem Passwort an.',
    'given_choose' => '3. Wähle einen Spitznamen und ein neues Passwort, das nur du kennst. Melde dich danach damit an.',
    'help' => "Falls die Seite nach dem Klassencode fragt: Er lautet :code.\nEtwas klappt nicht? Frag deine Lehrkraft.",
    'school_subject' => 'Zedville ist bereit: So registrieren sich Ihre Schülerinnen und Schüler',
    'school' => "Liebes Team von :school,\n\nIhre Klassen sind in Zedville bereit. Um die Schülerinnen und Schüler zu registrieren, müssen Sie nur eines tun: Senden Sie jeder Klasse die Nachricht am Ende, mit ihrem eigenen Link.\n\n:classes\n\n- Alle erstellen ihr eigenes Konto in etwa zwei Minuten. Sie müssen weder Listen noch Passwörter vorbereiten.\n- :address\n- Wer das Passwort vergisst, bekommt auf der Anmeldeseite ein neues.\n\nWenn Sie möchten, öffnen Sie den Link an der Tafel im Klassenzimmer, und alle registrieren sich gemeinsam.\n\nMit freundlichen Grüßen\nZedville\n\n——— Nachricht für die Schülerinnen und Schüler ———\n\n:message",
    'school_line' => 'Klasse :class: :link (Code :code)',
    'school_address' => 'Sie brauchen ihre Schul-E-Mail, die auf @:domain endet.',
    'school_made_up' => 'Sie brauchen keine eigene E-Mail: Alle denken sich eine Adresse aus, die auf @:domain endet, nur zum Anmelden.',
    'link_here' => '[der Link deiner Klasse]',
    'class_here' => '[deine Klasse]',
    'code_here' => '[der Code deiner Klasse]',
    'sheet' => 'Erstelle dein Konto in Zedville',
    'sheet_open' => 'Öffne diese Seite',
    'sheet_code' => 'Gib den Code der Klasse :class ein',
    'sheet_who' => 'Gib deinen Vornamen ohne Nachnamen, einen Spitznamen und deine Schul-E-Mail ein',
    'sheet_who_made_up' => 'Gib deinen Vornamen ohne Nachnamen, einen Spitznamen und eine Adresse aus deinem Vornamen und einer Zahl ein',
    'sheet_ends' => 'Sie endet auf',
    'sheet_choose' => 'Wähle ein Passwort, das du dir merken kannst, und melde dich an',
    'sheet_print' => 'Drucken',
];
