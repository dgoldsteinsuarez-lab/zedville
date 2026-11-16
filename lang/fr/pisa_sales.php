<?php

// FinHero Task 21, «Sales and discounts» (App\Services\Finhero\Pisa\Discounts). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Soldes et réductions',
    'intro' => 'Pendant les soldes, les prix baissent d\'un pourcentage ou d\'un montant fixe. Calcule ce que tu vas vraiment payer avant de choisir.',
    'help' => [
        'Commence par 10 % : 10 % de 30,00 Ƶ, c\'est 3,00 Ƶ. Donc 20 %, c\'est 6,00 Ƶ, et 5 %, 1,50 Ƶ.',
        'Prix soldé = prix − réduction : à -20 %, 30,00 Ƶ − 6,00 Ƶ = 24,00 Ƶ.',
        'Pour comparer « -20 % » et « 5 Ƶ de réduction », calcule le prix final dans chaque cas : compare les prix, pas les chiffres des affiches.',
        '« Le 2e à moitié prix » : additionne les deux prix et divise par 2. Deux articles à 10,00 Ƶ coûtent 10,00 Ƶ + 5,00 Ƶ = 15,00 Ƶ, soit 7,50 Ƶ chacun : -25 %, pas -50 %.',
        'Deux pourcentages à la suite ne s\'additionnent pas : le second se calcule sur le nouveau prix.',
        'Une réduction ne te fait économiser que si tu avais vraiment besoin de l\'article. Dans l\'UE, le prix de référence d\'une réduction (le prix barré) doit être le prix le plus bas pratiqué par le magasin au cours des 30 jours précédents.',
    ],
    'questions' => [
        [
            'text' => 'Pendant les soldes, le sac à dos est à -50 %. Quel est son prix soldé ?',
            'options' => ['Il coûte 20,00 Ƶ', 'Il coûte 30,00 Ƶ', 'Il coûte 35,00 Ƶ', 'Il coûte 10,00 Ƶ'],
            'why' => '50 %, c\'est la moitié : la moitié de 40,00 Ƶ, c\'est 20,00 Ƶ.',
            'alt' => 'Deux étiquettes de soldes : un sac à dos à 40,00 Ƶ, à -50 %, et une veste à 60,00 Ƶ, à -15 %.',
        ],
        [
            'text' => 'La veste coûte 60,00 Ƶ et elle est soldée à -15 %. Quel est le prix soldé ?',
            'options' => ['Elle coûte 51,00 Ƶ', 'Elle coûte 45,00 Ƶ', 'Elle coûte 54,00 Ƶ', 'Elle coûte 9,00 Ƶ'],
            'why' => '10 % de 60,00 Ƶ, c\'est 6,00 Ƶ, et 5 %, 3,00 Ƶ : donc 15 %, c\'est 9,00 Ƶ. Prix soldé : 60,00 Ƶ − 9,00 Ƶ = 51,00 Ƶ.',
            'alt' => 'Deux étiquettes de soldes : un sac à dos à 40,00 Ƶ, à -50 %, et une veste à 60,00 Ƶ, à -15 %.',
        ],
        [
            'text' => 'Le même casque audio est soldé dans deux magasins. Magasin A : 80,00 Ƶ à -20 %. Magasin B : 75,00 Ƶ avec 15,00 Ƶ de réduction. Où est-il le moins cher ?',
            'options' => ['Dans le magasin B, de 4,00 Ƶ', 'Dans le magasin A, de 4,00 Ƶ', 'Il coûte le même prix', 'Dans le magasin A, parce que 20 est plus grand que 15'],
            'why' => 'Magasin A : 20 % de 80,00 Ƶ, c\'est 16,00 Ƶ, donc il coûte 80,00 Ƶ − 16,00 Ƶ = 64,00 Ƶ. Magasin B : 75,00 Ƶ − 15,00 Ƶ = 60,00 Ƶ. Le magasin B est moins cher de 4,00 Ƶ.',
            'alt' => 'Le même casque audio dans deux magasins : dans le magasin A, 80,00 Ƶ à -20 % ; dans le magasin B, 75,00 Ƶ avec 15,00 Ƶ de réduction.',
        ],
        [
            'text' => 'Les T-shirts coûtent 12,00 Ƶ pièce, et le deuxième est à moitié prix. Nora en achète deux. Combien paie-t-elle, et combien coûte vraiment chacun ?',
            'options' => ['18,00 Ƶ en tout : 9,00 Ƶ chacun', '12,00 Ƶ en tout : 6,00 Ƶ chacun', '24,00 Ƶ en tout : 12,00 Ƶ chacun', '18,00 Ƶ en tout : 6,00 Ƶ chacun'],
            'why' => 'Le premier coûte 12,00 Ƶ et le deuxième 6,00 Ƶ : 18,00 Ƶ en tout. 18,00 Ƶ ÷ 2 = 9,00 Ƶ chacun, soit -25 % sur chaque T-shirt, pas -50 %.',
            'alt' => 'Des T-shirts à 12,00 Ƶ pièce, avec une affiche : le 2e à moitié prix.',
        ],
        [
            'text' => 'Un jeu vidéo coûte 50,00 Ƶ. En janvier, son prix augmente de 10 %. En juillet, il baisse de 10 %. Combien coûte-t-il en juillet ?',
            'options' => ['Il coûte 49,50 Ƶ', 'Il coûte 50,00 Ƶ', 'Il coûte 45,00 Ƶ', 'Il coûte 55,00 Ƶ'],
            'why' => 'Hausse de 10 % : 50,00 Ƶ + 5,00 Ƶ = 55,00 Ƶ. Puis 10 % de 55,00 Ƶ, c\'est 5,50 Ƶ : 55,00 Ƶ − 5,50 Ƶ = 49,50 Ƶ. Le second 10 % se calcule sur un prix plus élevé, donc il fait plus de 5,00 Ƶ.',
            'alt' => 'Un jeu vidéo : 50,00 Ƶ aujourd\'hui, 10 % de plus en janvier et 10 % de moins en juillet.',
        ],
        [
            'text' => 'Des baskets coûtent 70,00 Ƶ. L\'étiquette indique -20 %, et en caisse il y a 10 % de remise en plus sur le prix soldé. Combien Kai paie-t-il, et quelle est la réduction en tout ?',
            'options' => ['50,40 Ƶ : -28 % en tout', '49,00 Ƶ : -30 % en tout', '56,00 Ƶ : -20 % en tout', '63,00 Ƶ : -10 % en tout'],
            'why' => 'À -20 % : 70,00 Ƶ − 14,00 Ƶ = 56,00 Ƶ. Puis 10 % de 56,00 Ƶ, c\'est 5,60 Ƶ : 56,00 Ƶ − 5,60 Ƶ = 50,40 Ƶ. Kai économise 19,60 Ƶ, soit 28 % de 70,00 Ƶ, pas 30 %.',
            'alt' => 'Des baskets à 70,00 Ƶ avec une étiquette -20 %, et une affiche en caisse : 10 % de remise en plus.',
        ],
    ],
];
