<?php

// FinHero Task 22, «Gross and net pay» (App\Services\Finhero\Pisa\GrossAndNet). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Salaire brut et salaire net',
    'intro' => 'Le salaire brut, c\'est ce que tu gagnes avant toute retenue. Le salaire net, c\'est ce qui arrive sur ton compte après les retenues, comme l\'impôt sur le revenu.',
    'help' => [
        'Le salaire brut, c\'est ce que tu gagnes avant les retenues. Si tu es payé à l\'heure : heures × salaire horaire, donc 20 heures × 9 Ƶ = 180 Ƶ.',
        'Les retenues sont déduites de ton salaire brut avant que tu le touches : l\'impôt sur le revenu et les cotisations sociales.',
        'Salaire net = salaire brut − retenues : 1 000 Ƶ − 150 Ƶ = 850 Ƶ. Le net, c\'est l\'argent qui arrive sur ton compte.',
        'Pour voir une retenue en %, divise-la par le salaire brut : 150 Ƶ ÷ 1 000 Ƶ = 0,15, soit 15 %.',
        'Si ton salaire brut change et que les retenues restent au même %, recalcule-les sur le nouveau brut.',
        'Dans la vraie vie, vérifie chaque fiche de paie (les heures, le brut, les retenues) et garde-la : pour louer un logement ou obtenir un prêt, on te demande souvent tes dernières fiches de paie. En France, l\'impôt sur le revenu est prélevé à la source.',
    ],
    'questions' => [
        [
            'text' => 'Le salaire brut d\'Ana est de 2 400 Ƶ et ses retenues s\'élèvent à 600 Ƶ. Quel est son salaire net ?',
            'options' => ['Salaire net : 1 800 Ƶ', 'Salaire net : 3 000 Ƶ', 'Salaire net : 2 400 Ƶ', 'Salaire net : 600 Ƶ'],
            'why' => 'Salaire net = salaire brut − retenues : 2 400 Ƶ − 600 Ƶ = 1 800 Ƶ.',
            'alt' => 'La paie d\'Ana : son salaire brut est de 2 400 Ƶ ; 600 Ƶ sont des retenues et le reste est son salaire net.',
        ],
        [
            'text' => 'Sara travaille au Zedville Café. Quelle ligne de sa fiche de paie est une retenue ?',
            'options' => ['Les cotisations sociales', 'Le salaire brut', 'Le salaire net', 'Les heures travaillées'],
            'why' => 'Les cotisations sociales sont déduites de son salaire brut, comme l\'impôt sur le revenu. Le brut, c\'est ce qu\'elle gagne avant les retenues, et le net, ce qui lui reste.',
            'alt' => 'La fiche de paie de mars de Sara au Zedville Café : 160 heures à 10 Ƶ, salaire brut 1 600 Ƶ, impôt sur le revenu −192 Ƶ, cotisations sociales −128 Ƶ, total des retenues −320 Ƶ, salaire net 1 280 Ƶ.',
        ],
        [
            'text' => 'Omar travaille dans un café 5 heures par soir, 3 soirs par semaine, à 8 Ƶ de l\'heure. Il reçoit aussi environ 60 Ƶ de pourboires par semaine. Combien d\'argent reçoit-il en une semaine ?',
            'options' => ['180 Ƶ par semaine', '120 Ƶ par semaine', '100 Ƶ par semaine', '124 Ƶ par semaine'],
            'why' => '5 heures × 3 soirs = 15 heures. 15 × 8 Ƶ = 120 Ƶ de salaire, plus 60 Ƶ de pourboires : 180 Ƶ.',
            'alt' => 'La semaine d\'Omar : 5 heures par soir, le vendredi, le samedi et le dimanche, à 8 Ƶ de l\'heure, et environ 60 Ƶ de pourboires.',
        ],
        [
            'text' => 'Quel pourcentage du salaire brut de Sara part en impôt sur le revenu ?',
            'options' => ['12 %', '15 %', '20 %', '8 %'],
            'why' => '192 Ƶ ÷ 1 600 Ƶ = 0,12, soit 12 %. On obtient 15 % en divisant par le salaire net, et 20 %, ce sont toutes ses retenues.',
            'alt' => 'La fiche de paie de mars de Sara au Zedville Café : 160 heures à 10 Ƶ, salaire brut 1 600 Ƶ, impôt sur le revenu −192 Ƶ, cotisations sociales −128 Ƶ, total des retenues −320 Ƶ, salaire net 1 280 Ƶ.',
        ],
        [
            'text' => 'À partir du niveau Intermédiaire, l\'impôt jeune de Zedville prélève 2 % de ton salaire chaque jour de paie. Avec un salaire de 3 950 Ƶ, combien est prélevé, et combien te reste-t-il ?',
            'options' => ['On prélève 79 Ƶ : il te reste 3 871 Ƶ', 'On prélève 7,90 Ƶ : il te reste 3 942,10 Ƶ', 'On prélève 790 Ƶ : il te reste 3 160 Ƶ', 'On prélève 79 Ƶ : il te reste 4 029 Ƶ'],
            'why' => '2 % de 3 950 Ƶ, c\'est 3 950 Ƶ × 0,02 = 79 Ƶ. 3 950 Ƶ − 79 Ƶ = 3 871 Ƶ.',
            'alt' => 'Un compte courant Universal Bank le jour de paie : virement du salaire +3 950 Ƶ, puis l\'impôt jeune (prélèvement à la source de 2 %).',
        ],
        [
            'text' => 'Le mois prochain, le salaire brut de Sara passe à 1 800 Ƶ, et ses retenues représentent toujours la même part de son brut. Quel sera son salaire net ?',
            'options' => ['Salaire net : 1 440 Ƶ', 'Salaire net : 1 480 Ƶ', 'Salaire net : 1 584 Ƶ', 'Salaire net : 1 800 Ƶ'],
            'why' => 'Ses retenues représentent 320 Ƶ ÷ 1 600 Ƶ = 20 % de son brut. 20 % de 1 800 Ƶ, c\'est 360 Ƶ, donc son net sera de 1 800 Ƶ − 360 Ƶ = 1 440 Ƶ. Si tu gardes les anciennes retenues, tu trouves 1 480 Ƶ.',
            'alt' => 'La fiche de paie de mars de Sara au Zedville Café : 160 heures à 10 Ƶ, salaire brut 1 600 Ƶ, impôt sur le revenu −192 Ƶ, cotisations sociales −128 Ƶ, total des retenues −320 Ƶ, salaire net 1 280 Ƶ.',
        ],
    ],
];
