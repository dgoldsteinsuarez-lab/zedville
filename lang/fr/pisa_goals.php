<?php

// FinHero Task 25, «Reach your savings goal» (App\Services\Finhero\Pisa\SavingsGoal). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Atteins ton objectif d\'épargne',
    'intro' => 'Pour atteindre un objectif d\'épargne, tu dois savoir combien tu as déjà mis de côté, combien il te manque et combien tu peux mettre de côté chaque semaine ou chaque mois. Tu peux alors calculer le temps qu\'il te faudra.',
    'help' => [
        'Total épargné : additionne ce que tu as épargné chaque mois. Moyenne : divise le total par le nombre de mois.',
        'Ce qu\'il te manque : le prix de ton objectif − ce que tu as déjà épargné.',
        'Le temps qu\'il te faut : ce qu\'il te manque ÷ ce que tu épargnes chaque mois (ou chaque semaine). Si le résultat ne tombe pas juste, arrondis au-dessus : un mois de plus.',
        'Exemple : un objectif de 300,00 Ƶ, 120,00 Ƶ déjà épargnés et 40,00 Ƶ par mois : (300,00 Ƶ − 120,00 Ƶ) ÷ 40,00 Ƶ = 4,5, donc 5 mois.',
        'Avec un petit boulot : ce que tu gagnes en une semaine = heures × salaire horaire + pourboires. Si tu en épargnes une partie : 25 % de 80,00 Ƶ = 20,00 Ƶ par semaine.',
        'Épargne d\'abord : mets ton épargne de côté le jour où tu es payé, avant de dépenser. Un objectif avec un prix et une date est plus facile à atteindre.',
    ],
    'questions' => [
        [
            'text' => 'Lucas épargne pour un vélo. Le graphique montre combien il a épargné chaque mois. En quel mois a-t-il épargné le plus ?',
            'options' => ['En mai', 'En juin', 'En mars', 'En janvier'],
            'why' => 'Mai a la barre la plus haute : 65,00 Ƶ, plus que tous les autres mois.',
            'alt' => 'Diagramme en barres de ce que Lucas a épargné chaque mois : janvier 35,00 Ƶ, février 25,00 Ƶ, mars 40,00 Ƶ, avril 30,00 Ƶ, mai 65,00 Ƶ et juin 45,00 Ƶ.',
        ],
        [
            'text' => 'Combien Lucas a-t-il épargné en tout pendant ces six mois ?',
            'options' => ['240,00 Ƶ en tout', '65,00 Ƶ en tout', '200,00 Ƶ en tout', '40,00 Ƶ en tout'],
            'why' => 'Additionne les six barres : 35 + 25 + 40 + 30 + 65 + 45 = 240, donc 240,00 Ƶ.',
            'alt' => 'Diagramme en barres de ce que Lucas a épargné chaque mois : janvier 35,00 Ƶ, février 25,00 Ƶ, mars 40,00 Ƶ, avril 30,00 Ƶ, mai 65,00 Ƶ et juin 45,00 Ƶ.',
        ],
        [
            'text' => 'Combien Lucas a-t-il épargné en moyenne chaque mois ?',
            'options' => ['40,00 Ƶ par mois', '48,00 Ƶ par mois', '45,00 Ƶ par mois', '240,00 Ƶ par mois'],
            'why' => 'Moyenne = total ÷ nombre de mois : 240,00 Ƶ ÷ 6 = 40,00 Ƶ par mois. Si tu divises par 5 (48,00 Ƶ), tu oublies un mois.',
            'alt' => 'Diagramme en barres de ce que Lucas a épargné chaque mois : janvier 35,00 Ƶ, février 25,00 Ƶ, mars 40,00 Ƶ, avril 30,00 Ƶ, mai 65,00 Ƶ et juin 45,00 Ƶ.',
        ],
        [
            'text' => 'Le vélo que veut Lucas coûte 420,00 Ƶ. À partir de maintenant, il épargne 45,00 Ƶ chaque mois. Combien de mois lui faut-il encore pour l\'acheter ?',
            'options' => ['4 mois', '10 mois', '5 mois', '3 mois'],
            'why' => 'Il lui manque 420,00 Ƶ − 240,00 Ƶ = 180,00 Ƶ. 180,00 Ƶ ÷ 45,00 Ƶ = 4 mois. Si tu oublies ce qu\'il a déjà épargné, tu trouves 10 mois.',
            'alt' => 'L\'objectif de Lucas : un vélo à 420,00 Ƶ.',
        ],
        [
            'text' => 'Kai travaille dans un café deux soirs par semaine. Regarde les infos sur son job. Combien gagne-t-il en une semaine, pourboires compris ?',
            'options' => ['90,00 Ƶ par semaine', '72,00 Ƶ par semaine', '54,00 Ƶ par semaine', '108,00 Ƶ par semaine'],
            'why' => '2 soirs × 4 heures = 8 heures. 8 × 9,00 Ƶ = 72,00 Ƶ. Plus 18,00 Ƶ de pourboires : 72,00 Ƶ + 18,00 Ƶ = 90,00 Ƶ.',
            'alt' => 'Le job de Kai au Café Luna : 2 soirs par semaine, 4 heures par soir, 9,00 Ƶ de l\'heure et 18,00 Ƶ de pourboires par semaine.',
        ],
        [
            'text' => 'Kai épargne 40 % de tout ce qu\'il gagne chaque semaine, pourboires compris. Combien de semaines lui faut-il pour épargner 720,00 Ƶ pour un voyage ?',
            'options' => ['20 semaines', '25 semaines', '8 semaines', '10 semaines'],
            'why' => 'Il gagne 90,00 Ƶ par semaine et en épargne 40 % : 90,00 Ƶ × 40 ÷ 100 = 36,00 Ƶ. 720,00 Ƶ ÷ 36,00 Ƶ = 20 semaines. Sans les pourboires, il n\'épargnerait que 28,80 Ƶ par semaine et il lui faudrait 25 semaines.',
            'alt' => 'Le job de Kai au Café Luna : 2 soirs par semaine, 4 heures par soir, 9,00 Ƶ de l\'heure et 18,00 Ƶ de pourboires par semaine.',
        ],
    ],
];
