<?php

// App\Support\Cases: 'a' are a screen's options, in order, and 'why' what each one is answered.

return [
    'start_go' => 'Commencer',
    'go' => 'Continuer',
    'back' => 'Retour',
    'again' => 'Recommencer',
    'real' => 'Ce que l\'étude a trouvé',
    'real_say' => 'Philadelphie, 2018 : près des terrains nettoyés, les habitants ont dit voir environ 39 % de vandalisme en moins. Dans les quartiers plus pauvres, la police a enregistré moins de cambriolages.',
    'start' => [
        'title' => 'Est-ce une preuve ?',
        'say' => 'New York a nettoyé ses trains et, dans les années 1990, la délinquance a baissé. L\'un a-t-il causé l\'autre ? Décide comme un économiste.',
    ],
    'city' => [
        'title' => 'Une autre ville',
        'say' => 'Dans les années 1990, la délinquance a aussi beaucoup baissé à Los Angeles, où la police ne suivait pas l\'idée de la « vitre cassée ».',
        'q' => 'Qu\'est-ce que cela te dit ?',
        'a' => [
            'far' => 'Les trains de New York ont aussi changé Los Angeles',
            'useless' => 'Nettoyer n\'a aucun effet',
            'other' => 'Autre chose a pu faire baisser la délinquance dans les deux',
        ],
        'why' => [
            'far' => 'Les deux villes sont à 4 000 km l\'une de l\'autre. Cherche ce qu\'elles avaient en commun.',
            'useless' => 'Cela ne le prouve pas non plus : nettoyer a pu aider un peu. Que peux-tu affirmer ?',
            'other' => 'Oui. Deux choses peuvent arriver en même temps sans que l\'une cause l\'autre.',
        ],
        'term' => 'Corrélation n\'est pas causalité',
        'term_is' => 'Que deux choses changent ensemble ne prouve pas que l\'une cause l\'autre.',
    ],
    'cause' => [
        'title' => 'Une autre cause',
        'say' => 'Tu cherches quelque chose qui pourrait aussi expliquer la baisse.',
        'q' => 'Laquelle de ces choses le pourrait ?',
        'a' => [
            'stations' => 'Le nombre de stations, qui n\'a pas changé',
            'jobs' => 'L\'emploi : il y en avait de plus en plus',
            'weather' => 'La météo, différente chaque année',
        ],
        'why' => [
            'stations' => 'Ce qui ne change pas ne peut pas expliquer un changement.',
            'jobs' => 'Oui. Il a changé pendant les mêmes années et peut réduire la délinquance : c\'est une variable omise.',
            'weather' => 'Elle monte et descend, mais la délinquance a baissé année après année.',
        ],
        'term' => 'Variable omise',
        'term_is' => 'Une cause absente de ton analyse et qui influence le résultat.',
    ],
    'test' => [
        'title' => 'Comment le tester ?',
        'say' => 'Philadelphie avait des milliers de terrains vides pleins de déchets.',
        'q' => 'Comment savoir si les nettoyer aide ?',
        'a' => [
            'before' => 'Les nettoyer tous et comparer avant et après',
            'worst' => 'Nettoyer les pires et les comparer aux autres',
            'lot' => 'Tirer au sort ceux à nettoyer, et comparer',
        ],
        'why' => [
            'before' => 'Et si la délinquance baissait déjà partout ? Tu ne pourrais pas séparer les deux choses.',
            'worst' => 'Les pires étaient différents dès le départ. La comparaison ne serait pas juste.',
            'lot' => 'Oui. Le hasard rend les deux groupes semblables : la différence vient du nettoyage.',
        ],
        'term' => 'Essai contrôlé randomisé',
        'term_is' => 'Le hasard décide qui reçoit le changement ; le groupe témoin ne le reçoit pas.',
    ],
    'result' => [
        'title' => 'Le résultat',
        'rows' => [
            'plots' => 'Terrains vides de l\'étude',
            'less' => 'Vandalisme vu par les habitants',
        ],
        'n' => [
            'plots' => '541',
            'less' => '−39 %',
        ],
        'q' => 'Que peux-tu affirmer maintenant ?',
        'a' => [
            'all' => 'Nettoyer marche dans toutes les villes du monde',
            'none' => 'Rien : une seule étude ne vaut rien',
            'there' => 'Dans des lieux comme ceux-là, nettoyer a aidé',
        ],
        'why' => [
            'all' => 'D\'autres villes ont d\'autres lois, d\'autres emplois et d\'autres rues. Attention à ne pas généraliser.',
            'none' => 'Ce n\'est pas le dernier mot, mais c\'est une bonne preuve. Que montre-t-elle ?',
            'there' => 'Oui. C\'est ce que les données permettent de dire, ni plus ni moins.',
        ],
    ],
    'cost' => [
        'title' => 'Qui paie un lampadaire cassé ?',
        'say' => 'Le remplacer coûte :lamp à la ville. Mais la rue est sombre : les gens l\'évitent et les magasins vendent moins.',
        'q' => 'Comment les économistes appellent-ils ce deuxième coût ?',
        'a' => [
            'fixed' => 'Un coût fixe',
            'external' => 'Un coût externe',
            'sunk' => 'Un coût irrécupérable',
        ],
        'why' => [
            'fixed' => 'Un coût fixe ne change pas avec ce que produit une entreprise. Celui-ci retombe sur d\'autres personnes.',
            'external' => 'Oui. Ce n\'est pas la personne qui casse qui le paie, mais les autres.',
            'sunk' => 'Un coût irrécupérable est déjà payé et perdu. Celui-ci retombe sur d\'autres personnes.',
        ],
        'term' => 'Externalité négative',
        'term_is' => 'Un coût d\'une action qui retombe sur les autres et que son auteur ne paie pas.',
    ],
    'card' => [
        'title' => 'Ce que tu retiens',
        'lines' => ['Si deux choses arrivent en même temps, cherches-en une troisième.', 'Le hasard et un groupe témoin aident à trouver la cause.', 'Le coût réel comprend ce que paient les autres.'],
    ],
    'alt' => [
        'metro' => 'Une personne nettoie les graffitis d\'un métro.',
        'plot0' => 'Un terrain vide entre deux maisons, plein de déchets.',
        'plot1' => 'Le même terrain avec du gazon, des arbres et une petite clôture. Une femme et un enfant en profitent.',
        'broken' => 'Un mur avec des graffitis, un lampadaire cassé et un banc cassé.',
        'fixed' => 'La même rue, propre et réparée.',
    ],
];
