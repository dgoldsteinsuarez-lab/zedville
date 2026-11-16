<?php

// FinHero Task 22, «Gross and net pay» (App\Services\Finhero\Pisa\GrossAndNet). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Salaire brut et salaire net',
    'intro' => 'Le salaire brut, c\'est ce que tu gagnes avant toute retenue. Le salaire net, c\'est ce qui arrive sur ton compte après les retenues, comme l\'impôt sur le revenu.',
    'help' => [
        'Le salaire brut, c\'est ce que tu gagnes avant les retenues. Si tu es payé à l\'heure : heures × salaire horaire, donc 20 heures × 9,00 Ƶ = 180,00 Ƶ.',
        'Les retenues sont déduites de ton salaire brut avant que tu le touches : l\'impôt sur le revenu et les cotisations sociales.',
        'Salaire net = salaire brut − retenues : 1 000,00 Ƶ − 150,00 Ƶ = 850,00 Ƶ. Le net, c\'est l\'argent qui arrive sur ton compte.',
        'Pour voir une retenue en %, divise-la par le salaire brut : 150,00 Ƶ ÷ 1 000,00 Ƶ = 0,15, soit 15 %.',
        'Si ton salaire brut change et que les retenues restent au même %, recalcule-les sur le nouveau brut.',
        'Dans la vraie vie, vérifie chaque fiche de paie (les heures, le brut, les retenues) et garde-la : pour louer un logement ou obtenir un prêt, on te demande souvent tes dernières fiches de paie. En France, l\'impôt sur le revenu est prélevé à la source.',
    ],
    'questions' => [
        [
            'text' => 'Le salaire brut d\'Ana est de 2 400,00 Ƶ et ses retenues s\'élèvent à 600,00 Ƶ. Quel est son salaire net ?',
            'options' => ['Salaire net : 1 800,00 Ƶ', 'Salaire net : 3 000,00 Ƶ', 'Salaire net : 2 400,00 Ƶ', 'Salaire net : 600,00 Ƶ'],
            'why' => 'Salaire net = salaire brut − retenues : 2 400,00 Ƶ − 600,00 Ƶ = 1 800,00 Ƶ.',
            'alt' => 'La paie d\'Ana : son salaire brut est de 2 400,00 Ƶ ; 600,00 Ƶ sont des retenues et le reste est son salaire net.',
        ],
        [
            'text' => 'Sara travaille au Zedville Café. Quelle ligne de sa fiche de paie est une retenue ?',
            'options' => ['Les cotisations sociales', 'Le salaire brut', 'Le salaire net', 'Les heures travaillées'],
            'why' => 'Les cotisations sociales sont déduites de son salaire brut, comme l\'impôt sur le revenu. Le brut, c\'est ce qu\'elle gagne avant les retenues, et le net, ce qui lui reste.',
            'alt' => 'La fiche de paie de mars de Sara au Zedville Café : 160 heures à 10,00 Ƶ, salaire brut 1 600,00 Ƶ, impôt sur le revenu −192,00 Ƶ, cotisations sociales −128,00 Ƶ, total des retenues −320,00 Ƶ, salaire net 1 280,00 Ƶ.',
        ],
        [
            'text' => 'Omar travaille dans un café 5 heures par soir, 3 soirs par semaine, à 8,00 Ƶ de l\'heure. Il reçoit aussi environ 60,00 Ƶ de pourboires par semaine. Combien d\'argent reçoit-il en une semaine ?',
            'options' => ['180,00 Ƶ par semaine', '120,00 Ƶ par semaine', '100,00 Ƶ par semaine', '124,00 Ƶ par semaine'],
            'why' => '5 heures × 3 soirs = 15 heures. 15 × 8,00 Ƶ = 120,00 Ƶ de salaire, plus 60,00 Ƶ de pourboires : 180,00 Ƶ.',
            'alt' => 'La semaine d\'Omar : 5 heures le vendredi, le samedi et le dimanche soir, à 8,00 Ƶ de l\'heure, et environ 60,00 Ƶ de pourboires.',
        ],
        [
            'text' => 'Quel pourcentage du salaire brut de Sara part en impôt sur le revenu ?',
            'options' => ['12 %', '15 %', '20 %', '8 %'],
            'why' => '192,00 Ƶ ÷ 1 600,00 Ƶ = 0,12, soit 12 %. On obtient 15 % en divisant par le salaire net, et 20 %, ce sont toutes ses retenues.',
            'alt' => 'La fiche de paie de mars de Sara au Zedville Café : 160 heures à 10,00 Ƶ, salaire brut 1 600,00 Ƶ, impôt sur le revenu −192,00 Ƶ, cotisations sociales −128,00 Ƶ, total des retenues −320,00 Ƶ, salaire net 1 280,00 Ƶ.',
        ],
        [
            'text' => 'À partir du niveau Intermédiaire, l\'impôt jeune de Zedville prélève 2 % de ton salaire chaque jour de paie. Ton salaire est de 3 952,40 Ƶ. Combien est prélevé, et combien te reste-t-il ?',
            'options' => ['On prélève 79,05 Ƶ : il te reste 3 873,35 Ƶ', 'On prélève 7,90 Ƶ : il te reste 3 944,50 Ƶ', 'On prélève 790,48 Ƶ : il te reste 3 161,92 Ƶ', 'On prélève 79,05 Ƶ : il te reste 4 031,45 Ƶ'],
            'why' => '2 % de 3 952,40 Ƶ, c\'est 3 952,40 Ƶ × 0,02 = 79,05 Ƶ (arrondi). 3 952,40 Ƶ − 79,05 Ƶ = 3 873,35 Ƶ.',
            'alt' => 'Ton compte courant Universal Bank le jour de paie : virement du salaire +3 952,40 Ƶ, puis l\'impôt jeune (prélèvement à la source de 2 %).',
        ],
        [
            'text' => 'Le mois prochain, le salaire brut de Sara passe à 1 800,00 Ƶ, et ses retenues restent à la même part de son brut. Quel sera son salaire net ?',
            'options' => ['Salaire net : 1 440,00 Ƶ', 'Salaire net : 1 480,00 Ƶ', 'Salaire net : 1 584,00 Ƶ', 'Salaire net : 1 800,00 Ƶ'],
            'why' => 'Ses retenues représentent 320,00 Ƶ ÷ 1 600,00 Ƶ = 20 % de son brut. 20 % de 1 800,00 Ƶ, c\'est 360,00 Ƶ, donc son net sera de 1 800,00 Ƶ − 360,00 Ƶ = 1 440,00 Ƶ. Avec 1 480,00 Ƶ, on garde les anciennes retenues.',
            'alt' => 'La fiche de paie de mars de Sara au Zedville Café : 160 heures à 10,00 Ƶ, salaire brut 1 600,00 Ƶ, impôt sur le revenu −192,00 Ƶ, cotisations sociales −128,00 Ƶ, total des retenues −320,00 Ƶ, salaire net 1 280,00 Ƶ.',
        ],
    ],
];
