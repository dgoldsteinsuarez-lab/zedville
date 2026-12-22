<?php

// FinHero Task 19, «Which is cheaper?» (App\Services\Finhero\Pisa\ComparePrices): the price of one kilo, litre or item. The
// answers don't say the end price, that's the student's work (Daniel, 2026-12-22). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Lequel est le moins cher ?',
    'intro' => 'En magasin, un même produit existe en plusieurs formats et en lots. Pour savoir lequel est le moins cher, compare le prix d\'une même quantité : un kilo, un litre ou une unité.',
    'help' => [
        'Compare la même quantité : le prix d\'un kilo, d\'un litre ou d\'une unité.',
        'Divise le prix par la quantité : 2,25 Ƶ ÷ 1,5 litre = 1,50 Ƶ le litre.',
        'Grammes et kilos : 1 000 g = 1 kg, donc 500 g font un demi-kilo. Multiplie son prix par 2 pour avoir le prix du kilo.',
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
            'options' => ['Un sac de 2 kg', 'Deux sacs de 1 kg', 'C\'est le même prix', 'Un sac de 1 kg'],
            'why' => 'Deux sacs de 1 kg coûtent 2 × 2,00 Ƶ = 4,00 Ƶ, plus que les 3,60 Ƶ du sac de 2 kg.',
            'alt' => 'Un sac de pommes de 1 kg à 2,00 Ƶ et un sac de 2 kg à 3,60 Ƶ.',
        ],
        [
            'text' => 'Yaourts : un pack de 4 coûte 2,00 Ƶ et un pack de 6, 2,70 Ƶ. Lequel revient le moins cher par yaourt ?',
            'options' => ['Le pack de 6', 'Le pack de 4', 'Deux packs de 4', 'Les deux coûtent pareil par yaourt'],
            'why' => '2,00 Ƶ ÷ 4 = 0,50 Ƶ le yaourt, et 2,70 Ƶ ÷ 6 = 0,45 Ƶ le yaourt. Le pack de 6 coûte plus au total, mais chaque yaourt revient moins cher.',
            'alt' => 'Un pack de 4 yaourts à 2,00 Ƶ et un pack de 6 yaourts à 2,70 Ƶ.',
        ],
        [
            'text' => 'Quel jus est le moins cher au litre ?',
            'options' => ['La brique de 1 litre', 'La bouteille de 1,5 litre', 'C\'est le même prix au litre', 'La bouteille, mais seulement si tu en achètes deux'],
            'why' => '2,25 Ƶ ÷ 1,5 litre = 1,50 Ƶ le litre, plus que les 1,40 Ƶ de la brique. Le plus grand format n\'est pas toujours le moins cher.',
            'alt' => 'Une bouteille de jus de 1,5 litre à 2,25 Ƶ et une brique de 1 litre à 1,40 Ƶ.',
        ],
        [
            'text' => 'Quel paquet de riz est le moins cher au kilo, et de combien ?',
            'options' => ['Le paquet de 2 kg : 0,20 Ƶ de moins par kilo', 'Le paquet de 2 kg : 3,20 Ƶ de moins par kilo', 'Le paquet de 500 g : 0,20 Ƶ de moins par kilo', 'Le paquet de 500 g : 3,20 Ƶ de moins par kilo'],
            'why' => '500 g font un demi-kilo, donc le kilo coûte 1,20 Ƶ × 2 = 2,40 Ƶ. Dans le grand paquet, 4,40 Ƶ ÷ 2 kg = 2,20 Ƶ le kilo : 0,20 Ƶ de moins.',
            'alt' => 'Un paquet de riz de 500 g à 1,20 Ƶ et un paquet de 2 kg à 4,40 Ƶ.',
        ],
    ],
];
