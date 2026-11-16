<?php

// FinHero Task 19, «Which is cheaper?» (App\Services\Finhero\Pisa\ComparePrices). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Lequel est le moins cher ?',
    'intro' => 'En magasin, un même produit existe en plusieurs formats et en lots. Pour savoir lequel est le moins cher, compare le prix d\'une même quantité : un kilo, un litre ou une unité.',
    'help' => [
        'Compare la même quantité : le prix d\'un kilo, d\'un litre ou d\'une unité.',
        'Divise le prix par la quantité : 2,25 Ƶ ÷ 1,5 litre = 1,50 Ƶ le litre.',
        'Grammes et kilos : 1 000 g = 1 kg, donc 500 g font un demi-kilo. Multiplie son prix par 2 pour avoir le prix du kilo.',
        'Tickets, abonnements et cotisations : calcule ce que chaque formule te coûte pendant la durée où tu vas vraiment l\'utiliser, puis compare les totaux.',
        'Le moins cher au kilo n\'est pas toujours le meilleur achat : n\'achète que ce que tu vas utiliser.',
        'En magasin, le prix au kilo ou au litre est indiqué sur l\'étiquette du rayon, sous le prix.',
    ],
    // the step by step before the questions (finhero/quiz/prices), for question 3 of the final exam
    'steps_title' => 'Étape par étape',
    'steps' => [
        'Regarde le prix et la quantité de chaque option.',
        'Mets les quantités dans la même unité : 500 g = 0,5 kg.',
        'Divise le prix par la quantité : c\'est le prix d\'une unité.',
        'Compare : le plus petit nombre est le moins cher.',
    ],
    'formula' => ['price' => 'prix', 'amount' => 'quantité', 'one' => 'le crayon'],
    'example' => ['price' => '2,00 Ƶ', 'amount' => '8 crayons', 'one' => '0,25 Ƶ'],
    'questions' => [
        [
            'text' => 'Mia a besoin de 2 kg de pommes. Qu\'est-ce qui coûte le moins cher ?',
            'options' => ['Un sac de 2 kg : 3,60 Ƶ', 'Deux sacs de 1 kg : 4,00 Ƶ', 'C\'est le même prix', 'Deux sacs de 1 kg : 2,00 Ƶ'],
            'why' => 'Deux sacs de 1 kg coûtent 2 × 2,00 Ƶ = 4,00 Ƶ, plus que les 3,60 Ƶ du sac de 2 kg.',
            'alt' => 'Un sac de pommes de 1 kg à 2,00 Ƶ et un sac de 2 kg à 3,60 Ƶ.',
        ],
        [
            'text' => 'Yaourts : un pack de 4 coûte 2,00 Ƶ et un pack de 6, 2,70 Ƶ. Lequel revient le moins cher par yaourt ?',
            'options' => ['Le pack de 6 : 0,45 Ƶ le yaourt', 'Le pack de 4 : 0,50 Ƶ le yaourt', 'Le pack de 4, parce qu\'il coûte moins cher', 'Les deux coûtent pareil par yaourt'],
            'why' => '2,00 Ƶ ÷ 4 = 0,50 Ƶ le yaourt, et 2,70 Ƶ ÷ 6 = 0,45 Ƶ le yaourt. Le pack de 6 coûte plus au total, mais chaque yaourt revient moins cher.',
            'alt' => 'Un pack de 4 yaourts à 2,00 Ƶ et un pack de 6 yaourts à 2,70 Ƶ.',
        ],
        [
            'text' => 'Quel jus est le moins cher au litre ?',
            'options' => ['La brique de 1 litre : 1,40 Ƶ le litre', 'La bouteille de 1,5 litre : 1,50 Ƶ le litre', 'La bouteille de 1,5 litre, parce qu\'elle est plus grande', 'C\'est le même prix au litre'],
            'why' => '2,25 Ƶ ÷ 1,5 litre = 1,50 Ƶ le litre, plus que les 1,40 Ƶ de la brique. Le plus grand format n\'est pas toujours le moins cher.',
            'alt' => 'Une bouteille de jus de 1,5 litre à 2,25 Ƶ et une brique de 1 litre à 1,40 Ƶ.',
        ],
        [
            'text' => 'Omar prend le bus 7 fois ce mois-ci. Quel titre de transport est le moins cher pour lui ?',
            'options' => ['Des tickets à l\'unité : 17,50 Ƶ en tout', 'Le carnet de 10 tickets : 21,00 Ƶ', 'L\'abonnement mensuel : 45,00 Ƶ', 'Tout coûte le même prix'],
            'why' => '7 × 2,50 Ƶ = 17,50 Ƶ, moins que le carnet de 10 tickets (21,00 Ƶ) et l\'abonnement mensuel (45,00 Ƶ).',
            'alt' => 'Bus de Zedville : le ticket à l\'unité coûte 2,50 Ƶ, le carnet de 10 tickets 21,00 Ƶ et l\'abonnement mensuel 45,00 Ƶ.',
        ],
        [
            'text' => 'Combien coûte le kilo de riz dans chaque paquet ?',
            'options' => ['Paquet de 500 g : 2,40 Ƶ le kilo ; paquet de 2 kg : 2,20 Ƶ le kilo', 'Paquet de 500 g : 0,60 Ƶ le kilo ; paquet de 2 kg : 2,20 Ƶ le kilo', 'Paquet de 500 g : 1,20 Ƶ le kilo ; paquet de 2 kg : 4,40 Ƶ le kilo', 'Paquet de 500 g : 2,40 Ƶ le kilo ; paquet de 2 kg : 8,80 Ƶ le kilo'],
            'why' => '500 g font un demi-kilo, donc le kilo coûte 1,20 Ƶ × 2 = 2,40 Ƶ. Dans le grand paquet, 4,40 Ƶ ÷ 2 kg = 2,20 Ƶ le kilo.',
            'alt' => 'Un paquet de riz de 500 g à 1,20 Ƶ et un paquet de 2 kg à 4,40 Ƶ.',
        ],
        [
            'text' => 'Fraises : une barquette de 250 g coûte 1,50 Ƶ et une caisse de 1 kg, 4,00 Ƶ. Leo n\'a besoin que de 250 g pour un gâteau, et les fraises s\'abîment en deux jours. Que vaut-il mieux acheter ?',
            'options' => ['La barquette de 250 g : 1,50 Ƶ', 'La caisse de 1 kg, parce que le kilo est moins cher', 'Quatre barquettes de 250 g', 'La caisse de 1 kg, et jeter ce qu\'il n\'utilise pas'],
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
