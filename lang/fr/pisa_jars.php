<?php

// FinHero Task 31, «The 50/30/20 rule, made easy», the Junior's (App\Services\Finhero\Pisa\EasyBudgetRule).
// Each question's right option comes first: the page mixes them for each student.
return [
    'title' => 'La règle 50/30/20, en simple',
    'intro' => 'Une façon simple de répartir ton argent : la moitié pour ce dont tu as besoin, un peu moins d\'un tiers pour ce qui te ferait plaisir et une part pour épargner. Avec 100 Ƶ : 50 Ƶ, 30 Ƶ et 20 Ƶ.',
    'help' => [
        'Besoins : ce que tu ne peux pas arrêter de payer, comme le logement, la nourriture et les factures.',
        'Envies : ce qui te plaît mais dont tu pourrais te passer, comme le cinéma ou un nouveau jeu vidéo.',
        'Épargne : ce que tu mets de côté pour plus tard ou pour un imprévu.',
        'Avec 100 Ƶ : 50 Ƶ pour les besoins, 30 Ƶ pour les envies et 20 Ƶ pour l\'épargne. 50 + 30 + 20 = 100.',
        'Avec 200 Ƶ, tout double : 100 Ƶ, 60 Ƶ et 40 Ƶ.',
    ],
    'questions' => [
        [
            'text' => 'Laquelle de ces dépenses est un besoin ?',
            'options' => ['Les courses de la semaine', 'Une place de cinéma', 'Un nouveau jeu vidéo', 'Des baskets de marque'],
            'why' => 'On ne peut pas arrêter d\'acheter à manger ; le reste, ce sont des envies.',
        ],
        [
            'text' => 'Laquelle de ces dépenses est une envie ?',
            'options' => ['Le maillot de ton équipe préférée', 'La facture d\'électricité', 'Le loyer', 'Le ticket de bus pour aller à l\'école'],
            'why' => 'Le maillot fait plaisir, mais tu pourrais t\'en passer. Le reste doit être payé.',
        ],
        [
            'text' => 'Avec 100 Ƶ, combien vont aux besoins avec la règle 50/30/20 ?',
            'options' => ['50 Ƶ', '30 Ƶ', '20 Ƶ', '100 Ƶ'],
            'why' => '50 % de 100 Ƶ, c\'est 50 Ƶ.',
        ],
        [
            'text' => 'Avec 100 Ƶ, combien épargnes-tu avec la règle 50/30/20 ?',
            'options' => ['20 Ƶ', '30 Ƶ', '50 Ƶ', '10 Ƶ'],
            'why' => '20 % de 100 Ƶ, c\'est 20 Ƶ.',
        ],
        [
            'text' => 'Lucía a 200 Ƶ. Avec la règle 50/30/20, combien peut-elle dépenser pour ses envies ?',
            'options' => ['60 Ƶ', '30 Ƶ', '100 Ƶ', '40 Ƶ'],
            'why' => '200 Ƶ, c\'est le double de 100 Ƶ, donc la part des envies double aussi : 2 × 30 Ƶ = 60 Ƶ.',
        ],
        [
            'text' => 'Pablo avait 100 Ƶ et a dépensé 70 Ƶ pour ses envies. Quel est le problème ?',
            'options' => ['Il ne lui reste que 30 Ƶ pour les besoins et l\'épargne', 'Aucun : il peut le dépenser comme il veut', 'Il a trop épargné', 'Il lui reste 70 Ƶ pour les besoins'],
            'why' => 'Avec la règle, les envies, c\'est 30 Ƶ. En dépensant 70 Ƶ, il ne lui reste que 30 Ƶ pour les besoins (50 Ƶ) et l\'épargne (20 Ƶ), qui demandent 70 Ƶ ensemble.',
        ],
    ],
];
