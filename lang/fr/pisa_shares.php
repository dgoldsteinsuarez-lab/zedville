<?php

// FinHero Task 30, «What is a share?» (App\Services\Finhero\Pisa\WhatIsAShare). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Qu\'est-ce qu\'une action ?',
    'intro' => 'Une action est une petite partie d\'une entreprise, et son cours monte et baisse. Apprends à lire le graphique du cours d\'une action, à calculer un gain ou une perte, et pourquoi il vaut mieux répartir les risques.',
    'help' => [
        'Une action est une petite partie d\'une entreprise. Si tu as des actions, tu es actionnaire : l\'un de ses propriétaires.',
        'Le prix d\'une action (son cours) change chaque jour : il monte quand beaucoup de gens veulent l\'acheter et il baisse quand beaucoup veulent la vendre. Une courbe montre comment il a évolué.',
        'Gain ou perte = (prix de vente − prix d\'achat) × nombre d\'actions. Par exemple : 10 actions achetées 15,00 Ƶ et vendues 18,00 Ƶ : (18,00 Ƶ − 15,00 Ƶ) × 10 = 30,00 Ƶ de gain.',
        'Variation en % = variation ÷ prix de départ × 100. De 40,00 Ƶ à 44,00 Ƶ : 4,00 Ƶ ÷ 40,00 Ƶ = 0,10 = 10 %. Divise toujours par le prix de départ.',
        'Un cours qui a monté peut baisser : une hausse passée ne garantit pas une hausse future. Sur un livret d\'épargne, l\'argent que tu déposes ne baisse pas ; avec des actions, tu peux en perdre une partie.',
        'Ne mets pas tous tes œufs dans le même panier : répartis ton argent entre plusieurs entreprises de secteurs différents, et n\'investis que de l\'argent dont tu n\'auras pas besoin bientôt.',
    ],
    'questions' => [
        [
            'text' => 'Omar achète une action ZedTech. Qu\'a-t-il acheté ?',
            'options' => ['Une petite partie de l\'entreprise ZedTech', 'Un prêt à ZedTech, qu\'elle devra lui rembourser avec des intérêts', 'Un bon de réduction pour acheter des produits ZedTech moins cher', 'Un livret d\'épargne chez ZedTech, à taux fixe'],
            'why' => 'Une action est une petite partie d\'une entreprise. Avec son action, Omar est l\'un des propriétaires de ZedTech, un actionnaire : si l\'entreprise marche bien, son action peut valoir plus ; si elle marche mal, moins.',
            'alt' => 'L\'appli d\'investissement d\'Omar, Mes actions : ZedTech, 1 action, cours 20,00 Ƶ.',
        ],
        [
            'text' => 'Le graphique montre le cours d\'une action ZedTech à la fin de chaque mois. À la fin de quel mois le cours était-il le plus haut ?',
            'options' => ['Avril', 'Juin', 'Février', 'Mars'],
            'why' => 'Avril est le point le plus haut de la courbe : 32,00 Ƶ par action.',
            'alt' => 'Courbe du cours d\'une action ZedTech à la fin de chaque mois : janvier 20,00 Ƶ, février 24,00 Ƶ, mars 18,00 Ƶ, avril 32,00 Ƶ, mai 26,00 Ƶ, juin 25,00 Ƶ.',
        ],
        [
            'text' => 'Ana a acheté 10 actions ZedTech fin janvier et les a toutes vendues fin avril. Combien a-t-elle gagné ? (Sans compter les frais.)',
            'options' => ['Elle a gagné 120,00 Ƶ', 'Elle a gagné 12,00 Ƶ', 'Elle a gagné 320,00 Ƶ', 'Elle a gagné 520,00 Ƶ'],
            'why' => 'Elle a vendu à 32,00 Ƶ et acheté à 20,00 Ƶ : 12,00 Ƶ de plus par action. 10 actions × 12,00 Ƶ = 120,00 Ƶ.',
            'alt' => 'Courbe du cours d\'une action ZedTech à la fin de chaque mois : janvier 20,00 Ƶ, février 24,00 Ƶ, mars 18,00 Ƶ, avril 32,00 Ƶ, mai 26,00 Ƶ, juin 25,00 Ƶ.',
        ],
        [
            'text' => 'Leo a acheté 10 actions ZedTech fin avril et les a toutes vendues fin juin. A-t-il gagné ou perdu de l\'argent, et combien ?',
            'options' => ['Il a perdu 70,00 Ƶ', 'Il a gagné 70,00 Ƶ', 'Il a perdu 7,00 Ƶ', 'Il a gagné 250,00 Ƶ'],
            'why' => 'Il a acheté à 32,00 Ƶ et vendu à 25,00 Ƶ : 7,00 Ƶ de moins par action. 10 actions × 7,00 Ƶ = 70,00 Ƶ de perte. Le cours d\'une action peut aussi baisser.',
            'alt' => 'Courbe du cours d\'une action ZedTech à la fin de chaque mois : janvier 20,00 Ƶ, février 24,00 Ƶ, mars 18,00 Ƶ, avril 32,00 Ƶ, mai 26,00 Ƶ, juin 25,00 Ƶ.',
        ],
        [
            'text' => 'De combien de pour cent le cours d\'une action a-t-il changé entre fin janvier et fin juin ?',
            'options' => ['Il a augmenté de 25 %', 'Il a augmenté de 5 %', 'Il a augmenté de 20 %', 'Il a augmenté de 125 %'],
            'why' => 'De 20,00 Ƶ à 25,00 Ƶ, il a augmenté de 5,00 Ƶ. 5,00 Ƶ ÷ 20,00 Ƶ = 0,25 = 25 %. Divise toujours par le prix de départ.',
            'alt' => 'Courbe du cours d\'une action ZedTech à la fin de chaque mois : janvier 20,00 Ƶ, février 24,00 Ƶ, mars 18,00 Ƶ, avril 32,00 Ƶ, mai 26,00 Ƶ, juin 25,00 Ƶ.',
        ],
        [
            'text' => 'Quelle affirmation sur les actions ZedTech est VRAIE ?',
            'options' => ['Le cours a baissé certains mois : une action peut valoir moins que ce que tu l\'as payée', 'Le cours va continuer à monter, puisqu\'il a monté de janvier à juin', 'Les actions rapportent toujours plus qu\'un livret d\'épargne', 'Le cours n\'est jamais descendu sous celui de janvier'],
            'why' => 'La courbe baisse en mars, en mai et en juin : en mars, le cours était de 18,00 Ƶ, sous les 20,00 Ƶ de janvier. Une hausse passée ne garantit pas une hausse future, et les actions peuvent rapporter plus qu\'un livret d\'épargne, mais elles peuvent aussi faire perdre de l\'argent.',
            'alt' => 'Courbe du cours d\'une action ZedTech à la fin de chaque mois : janvier 20,00 Ƶ, février 24,00 Ƶ, mars 18,00 Ƶ, avril 32,00 Ƶ, mai 26,00 Ƶ, juin 25,00 Ƶ.',
        ],
        [
            'text' => 'Sara a 300,00 Ƶ pour acheter des actions. Quel choix répartit le mieux les risques ?',
            'options' => ['100,00 Ƶ dans chacune : ZedTech, ZedFood et ZedPower', 'Les 300,00 Ƶ dans ZedTech, parce que son cours a monté', '150,00 Ƶ dans ZedTech et 150,00 Ƶ dans ZedPhone', 'Les 300,00 Ƶ dans l\'entreprise dont l\'action est la moins chère'],
            'why' => 'Trois entreprises de trois secteurs différents : si l\'une va mal, les autres peuvent compenser. ZedTech et ZedPhone sont toutes les deux dans la technologie, donc elles montent et baissent souvent en même temps. Ne mets pas tous tes œufs dans le même panier.',
            'alt' => 'Entreprises de Zedville et prix d\'une action : ZedTech (technologie) 25,00 Ƶ, ZedPhone (technologie) 30,00 Ƶ, ZedFood (alimentation) 10,00 Ƶ, ZedPower (énergie) 50,00 Ƶ.',
        ],
    ],
];
