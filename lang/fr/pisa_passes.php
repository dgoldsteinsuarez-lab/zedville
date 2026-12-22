<?php

// FinHero Task 32, «Which is cheaper? 2» (App\Services\Finhero\Pisa\ComparePasses): tickets, memberships and
// big packs, by how much they are really used. Each question's right option comes first: the page mixes them
// for each student. 'alt' describes its picture.
return [
    'title' => 'Lequel est le moins cher ? 2',
    'intro' => 'Tickets, abonnements, cotisations et grands formats : le moins cher dépend de l\'usage que tu vas vraiment en faire.',
    'help' => [
        'Tickets, abonnements et cotisations : calcule ce que chaque formule te coûte pendant la durée où tu vas vraiment l\'utiliser, puis compare les totaux.',
        'Quand un abonnement est-il rentable ? Divise son prix par le prix d\'un ticket : 45,00 Ƶ ÷ 2,50 Ƶ = 18 trajets. Au-delà de 18 trajets par mois, l\'abonnement est moins cher.',
        'Le moins cher au kilo n\'est pas toujours le meilleur achat : n\'achète que ce que tu vas utiliser.',
    ],
    // the step by step before the questions (finhero/quiz/passes)
    'steps_title' => 'Étape par étape',
    'steps' => [
        'Demande-toi combien de fois, ou combien de temps, tu vas vraiment l\'utiliser.',
        'Calcule ce que chaque formule coûte pour cet usage.',
        'Compare les totaux : le plus petit est le moins cher.',
    ],
    'formula' => ['price' => 'une entrée', 'amount' => 'nombre de fois', 'one' => 'en tout'],
    'example' => ['price' => '8,00 Ƶ', 'amount' => '3 films', 'one' => '24,00 Ƶ'],
    'questions' => [
        [
            'text' => 'Omar prend le bus 7 fois ce mois-ci. Quel titre de transport est le moins cher pour lui ?',
            'options' => ['Des tickets à l\'unité', 'Le carnet de 10 tickets', 'L\'abonnement mensuel', 'Tout coûte le même prix'],
            'why' => '7 × 2,50 Ƶ = 17,50 Ƶ, moins que le carnet de 10 tickets (21,00 Ƶ) et l\'abonnement mensuel (45,00 Ƶ).',
            'alt' => 'Bus de Zedville : le ticket à l\'unité coûte 2,50 Ƶ, le carnet de 10 tickets 21,00 Ƶ et l\'abonnement mensuel 45,00 Ƶ.',
        ],
        [
            'text' => 'Fraises : une barquette de 250 g coûte 1,50 Ƶ et une caisse de 1 kg, 4,00 Ƶ. Leo n\'a besoin que de 250 g pour un gâteau, et les fraises s\'abîment en deux jours. Que vaut-il mieux acheter ?',
            'options' => ['La barquette de 250 g', 'La caisse de 1 kg, parce que le kilo est moins cher', 'Quatre barquettes de 250 g', 'La caisse de 1 kg, et jeter ce qu\'il n\'utilise pas'],
            'why' => 'La caisse est moins chère au kilo (4,00 Ƶ contre 6,00 Ƶ), mais Leo paierait 4,00 Ƶ et jetterait 750 g. Avec la barquette à 1,50 Ƶ, il a juste ce qu\'il lui faut.',
            'alt' => 'Une barquette de fraises de 250 g à 1,50 Ƶ et une caisse de 1 kg à 4,00 Ƶ.',
        ],
        [
            'text' => 'La salle de sport ZedFit coûte 30,00 Ƶ par mois, ou 300,00 Ƶ par an payés en une fois. Tom y ira pendant 8 mois, puis il déménagera dans une autre ville. Qu\'est-ce qui lui revient le moins cher, et combien économise-t-il ?',
            'options' => ['Payer chaque mois : il économise 60,00 Ƶ', 'L\'abonnement annuel : il économise 60,00 Ƶ', 'Payer chaque mois : il économise 300,00 Ƶ', 'C\'est le même prix'],
            'why' => '8 mois × 30,00 Ƶ = 240,00 Ƶ. L\'abonnement annuel coûte 300,00 Ƶ, même s\'il n\'y va que 8 mois : 300,00 Ƶ − 240,00 Ƶ = 60,00 Ƶ. L\'abonnement annuel n\'est rentable qu\'au-delà de 10 mois.',
            'alt' => 'La salle de sport ZedFit : 30,00 Ƶ par mois ou 300,00 Ƶ par an.',
        ],
    ],
];
