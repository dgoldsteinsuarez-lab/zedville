<?php

// App\Support\Cases: 'a' are a screen's options, in order, and 'why' what each one is answered.

return [
    'start_go' => 'Los geht\'s',
    'go' => 'Weiter',
    'back' => 'Zurück',
    'again' => 'Noch einmal',
    'real' => 'Was die Studie herausfand',
    'real_say' => 'Philadelphia, 2018: In der Nähe der gereinigten Grundstücke berichteten Nachbarn von rund 39 % weniger Vandalismus. In ärmeren Gegenden zählte die Polizei weniger Einbrüche.',
    'start' => [
        'title' => 'Beweist es das?',
        'say' => 'New York reinigte seine Züge, und in den 1990er-Jahren sank die Kriminalität. War das eine die Ursache des anderen? Entscheide wie ein Ökonom.',
    ],
    'city' => [
        'title' => 'Eine andere Stadt',
        'say' => 'In den 1990er-Jahren sank die Kriminalität auch in Los Angeles stark, wo die Polizei der Idee der „zerbrochenen Fenster“ nicht folgte.',
        'q' => 'Was sagt dir das?',
        'a' => [
            'far' => 'New Yorks Züge veränderten auch Los Angeles',
            'useless' => 'Reinigen hat überhaupt keine Wirkung',
            'other' => 'Etwas anderes könnte sie in beiden gesenkt haben',
        ],
        'why' => [
            'far' => 'Die Städte liegen 4.000 km auseinander. Suche etwas, das beide gemeinsam hatten.',
            'useless' => 'Auch das beweist es nicht: Reinigen könnte etwas geholfen haben. Was kannst du sicher sagen?',
            'other' => 'Ja. Zwei Dinge können gleichzeitig geschehen, ohne dass eins das andere verursacht.',
        ],
        'term' => 'Korrelation ist keine Kausalität',
        'term_is' => 'Dass sich zwei Dinge gemeinsam ändern, beweist nicht, dass eins das andere verursacht.',
    ],
    'cause' => [
        'title' => 'Eine andere Ursache',
        'say' => 'Du suchst etwas, das den Rückgang auch erklären könnte.',
        'q' => 'Was davon könnte es?',
        'a' => [
            'stations' => 'Die Zahl der Stationen, die gleich blieb',
            'jobs' => 'Die Arbeitsplätze: Es gab immer mehr davon',
            'weather' => 'Das Wetter, das jedes Jahr anders war',
        ],
        'why' => [
            'stations' => 'Was sich nicht ändert, kann keine Änderung erklären.',
            'jobs' => 'Ja. Das änderte sich in denselben Jahren und kann Kriminalität senken: eine ausgelassene Variable.',
            'weather' => 'Es schwankt, aber die Kriminalität sank Jahr für Jahr.',
        ],
        'term' => 'Ausgelassene Variable',
        'term_is' => 'Eine Ursache, die in deiner Analyse fehlt und das Ergebnis beeinflusst.',
    ],
    'test' => [
        'title' => 'Wie würdest du es testen?',
        'say' => 'Philadelphia hatte Tausende leere Grundstücke voller Müll.',
        'q' => 'Wie findest du heraus, ob Reinigen hilft?',
        'a' => [
            'before' => 'Alle reinigen und vorher und nachher vergleichen',
            'worst' => 'Die schlimmsten reinigen und mit den anderen vergleichen',
            'lot' => 'Auslosen, welche gereinigt werden, und vergleichen',
        ],
        'why' => [
            'before' => 'Und wenn die Kriminalität schon überall sank? Du könntest beides nicht trennen.',
            'worst' => 'Die schlimmsten waren von Anfang an anders. Der Vergleich wäre nicht fair.',
            'lot' => 'Ja. Der Zufall macht beide Gruppen ähnlich: Der Unterschied kommt vom Reinigen.',
        ],
        'term' => 'Randomisierte kontrollierte Studie',
        'term_is' => 'Der Zufall entscheidet, wer die Änderung bekommt; die Kontrollgruppe bekommt sie nicht.',
    ],
    'result' => [
        'title' => 'Das Ergebnis',
        'rows' => [
            'plots' => 'Leere Grundstücke der Studie',
            'less' => 'Vandalismus laut Nachbarn',
        ],
        'n' => [
            'plots' => '541',
            'less' => '−39 %',
        ],
        'q' => 'Was kannst du jetzt sagen?',
        'a' => [
            'all' => 'Reinigen wirkt in jeder Stadt der Welt',
            'none' => 'Nichts: Eine einzige Studie zählt nicht',
            'there' => 'An Orten wie diesen hat Reinigen geholfen',
        ],
        'why' => [
            'all' => 'Andere Städte haben andere Gesetze, Arbeitsplätze und Straßen. Vorsicht beim Verallgemeinern.',
            'none' => 'Sie ist nicht das letzte Wort, aber ein guter Beleg. Was zeigt sie?',
            'there' => 'Ja. Genau das belegen die Daten, nicht mehr und nicht weniger.',
        ],
    ],
    'cost' => [
        'title' => 'Wer zahlt für eine kaputte Laterne?',
        'say' => 'Die Stadt kostet der Ersatz :lamp. Aber die Straße ist dunkel: Die Leute meiden sie, und die Läden verkaufen weniger.',
        'q' => 'Wie nennen Ökonomen diese zweiten Kosten?',
        'a' => [
            'fixed' => 'Fixkosten',
            'external' => 'Externe Kosten',
            'sunk' => 'Versunkene Kosten',
        ],
        'why' => [
            'fixed' => 'Fixkosten ändern sich nicht mit der Produktionsmenge. Diese hier treffen andere Menschen.',
            'external' => 'Ja. Nicht wer die Laterne zerstört, zahlt sie, sondern andere.',
            'sunk' => 'Versunkene Kosten sind bezahlt und nicht rückholbar. Diese hier treffen andere Menschen.',
        ],
        'term' => 'Negative Externalität',
        'term_is' => 'Kosten einer Handlung, die andere treffen und die der Verursacher nicht bezahlt.',
    ],
    'card' => [
        'title' => 'Das nimmst du mit',
        'lines' => ['Passieren zwei Dinge gleichzeitig, such nach einem dritten.', 'Zufall und Kontrollgruppe helfen, die Ursache zu finden.', 'Zu den wahren Kosten gehört, was andere zahlen.'],
    ],
    'alt' => [
        'metro' => 'Jemand reinigt einen U-Bahn-Zug von Graffiti.',
        'plot0' => 'Ein leeres Grundstück zwischen zwei Häusern, voller Müll.',
        'plot1' => 'Dasselbe Grundstück mit Rasen, Bäumen und einem niedrigen Zaun. Eine Frau und ein Kind genießen es.',
        'broken' => 'Eine Wand mit Graffiti, eine kaputte Laterne und eine kaputte Bank.',
        'fixed' => 'Dieselbe Straße, sauber und repariert.',
    ],
];
