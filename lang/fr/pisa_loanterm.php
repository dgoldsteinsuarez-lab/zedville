<?php

// FinHero Task 27, «Longer loan, more interest» (App\Services\Finhero\Pisa\LoanTerms). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Prêt plus long, plus d\'intérêts',
    'intro' => 'Un prêt sur plus de mois a une mensualité plus petite, mais tu paies des intérêts plus longtemps : au total, il coûte plus cher. Regarde le coût total avant de choisir, et avant de changer de prêt.',
    'help' => [
        'Total remboursé = mensualité × nombre de mois. Intérêts = total remboursé − somme empruntée.',
        'Exemple à 8 % de TAEG, pour 1 000 Ƶ : sur 6 mois, 170,44 Ƶ par mois × 6 = 1 022,64 Ƶ, soit 22,64 Ƶ d\'intérêts ; sur 12 mois, 86,86 Ƶ par mois × 12 = 1 042,32 Ƶ, soit 42,32 Ƶ d\'intérêts.',
        'Une mensualité plus petite ne veut pas dire un prêt moins cher : compare le coût total et le TAEG, pas la mensualité.',
        'Pour passer à un prêt moins cher, additionne tous ses coûts (les intérêts et les frais) et compare-les avec ce que tu paierais en gardant ton prêt.',
        'Avant de changer, lis ton contrat : rembourser un prêt en avance peut coûter des frais (les indemnités de remboursement anticipé).',
        'Dans la vraie vie : choisis la durée la plus courte dont tu peux payer la mensualité chaque mois sans difficulté.',
    ],
    'questions' => [
        [
            'text' => 'Lucas emprunte 2 700 Ƶ pour une chaîne hi-fi. La banque lui propose 12 ou 24 mois, au même TAEG de 8 %. Quelle mensualité est la plus petite, et pourquoi ?',
            'options' => ['24 mois : 121,77 Ƶ, parce que le prêt est réparti sur plus de mois', '12 mois : 234,52 Ƶ, parce que le prêt est plus court', '24 mois : 121,77 Ƶ, parce que la banque prend moins d\'intérêts sur les prêts longs', 'Elles sont égales, parce que le TAEG est le même'],
            'why' => 'Les mêmes 2 700 Ƶ sont remboursés en 24 mensualités au lieu de 12, donc chacune est plus petite : 121,77 Ƶ contre 234,52 Ƶ. Le TAEG est le même : la banque ne prend pas moins d\'intérêts.',
            'alt' => 'Offre de prêt de 2 700 Ƶ à 8 % de TAEG. Sur 12 mois : 234,52 Ƶ par mois, 2 814,24 Ƶ remboursés au total. Sur 24 mois : 121,77 Ƶ par mois, 2 922,48 Ƶ remboursés au total.',
        ],
        [
            'text' => 'Combien d\'intérêts Lucas paie-t-il au total s\'il choisit 24 mois ?',
            'options' => ['222,48 Ƶ d\'intérêts', '2 922,48 Ƶ d\'intérêts', '432,00 Ƶ d\'intérêts', '216,00 Ƶ d\'intérêts'],
            'why' => '121,77 Ƶ × 24 = 2 922,48 Ƶ remboursés au total. Moins les 2 700 Ƶ empruntés : 222,48 Ƶ d\'intérêts. C\'est moins que 8 % de 2 700 Ƶ pendant 2 ans (432 Ƶ), parce que chaque mois il doit un peu moins.',
            'alt' => 'Offre de prêt de 2 700 Ƶ à 8 % de TAEG. Sur 12 mois : 234,52 Ƶ par mois, 2 814,24 Ƶ remboursés au total. Sur 24 mois : 121,77 Ƶ par mois, 2 922,48 Ƶ remboursés au total.',
        ],
        [
            'text' => 'Lucas peut payer au maximum 250 Ƶ par mois. Quelle durée est la meilleure pour lui ?',
            'options' => ['12 mois : la mensualité rentre dans ses 250 Ƶ et il paie 108,24 Ƶ d\'intérêts en moins', '24 mois : la mensualité rentre dans ses 250 Ƶ et il paie 108,24 Ƶ d\'intérêts en moins', '12 mois : la mensualité rentre dans ses 250 Ƶ et il paie 112,75 Ƶ d\'intérêts en moins', '24 mois : une mensualité plus petite revient toujours moins cher au final'],
            'why' => 'Sur 12 mois : 2 814,24 Ƶ − 2 700 Ƶ = 114,24 Ƶ d\'intérêts. Sur 24 mois : 222,48 Ƶ. Les deux mensualités rentrent dans ses 250 Ƶ, mais sur 12 mois il paie 222,48 Ƶ − 114,24 Ƶ = 108,24 Ƶ de moins. (112,75 Ƶ, c\'est seulement la différence entre les mensualités.)',
            'alt' => 'Offre de prêt de 2 700 Ƶ à 8 % de TAEG. Sur 12 mois : 234,52 Ƶ par mois, 2 814,24 Ƶ remboursés au total. Sur 24 mois : 121,77 Ƶ par mois, 2 922,48 Ƶ remboursés au total.',
        ],
        [
            'text' => 'Ana doit encore 5 000 Ƶ sur un prêt à 11 % par an, à rembourser en 2 ans. Une autre banque lui propose 7 % par an, avec 250 Ƶ de frais de dossier, payés une seule fois. En comptant les intérêts simplement, comme sur l\'image (chaque année, le taux × 5 000 Ƶ), combien économise-t-elle en changeant ?',
            'options' => ['Elle économise 150 Ƶ', 'Elle économise 400 Ƶ', 'Elle économise 200 Ƶ', 'Rien : changer lui coûte 50 Ƶ de plus'],
            'why' => 'Si elle garde son prêt : 11 % de 5 000 Ƶ = 550 Ƶ par an, 1 100 Ƶ en 2 ans. Si elle change : 7 % de 5 000 Ƶ = 350 Ƶ par an, 700 Ƶ en 2 ans, plus les 250 Ƶ de frais : 950 Ƶ. Elle économise 1 100 Ƶ − 950 Ƶ = 150 Ƶ, bien moins que ce que l\'écart de 4 points de pourcentage laisse croire.',
            'alt' => 'Ana doit encore 5 000 Ƶ, à rembourser en 2 ans. Sa banque : 11 % d\'intérêts par an, sans frais. Autre banque : 7 % par an et 250 Ƶ de frais, une seule fois. Calcul simple : chaque année, taux × 5 000 Ƶ.',
        ],
        [
            'text' => 'Avant de changer, que doit encore vérifier Ana ?',
            'options' => ['Si sa banque fait payer des frais quand on rembourse le prêt en avance', 'Rien d\'autre : un taux plus bas fait toujours économiser', 'Seulement que la nouvelle mensualité soit plus petite', 'Si la nouvelle banque lui offre un cadeau à la signature'],
            'why' => 'Pour changer, elle doit rembourser son ancien prêt en avance, et beaucoup de contrats prévoient des indemnités pour cela. Des frais cachés peuvent manger l\'économie : il faut comparer le coût total, en gardant son prêt et en changeant, avec tous les frais.',
            'alt' => 'Ana doit encore 5 000 Ƶ, à rembourser en 2 ans. Sa banque : 11 % d\'intérêts par an, sans frais. Autre banque : 7 % par an et 250 Ƶ de frais, une seule fois. Calcul simple : chaque année, taux × 5 000 Ƶ.',
        ],
        [
            'text' => 'Ana lit son contrat : rembourser le prêt en avance coûte 1 % de ce qu\'elle doit encore. Avec ces frais en plus, combien économise-t-elle en changeant ?',
            'options' => ['Elle économise 100,00 Ƶ', 'Elle économise 150,00 Ƶ', 'Elle économise 200,00 Ƶ', 'Elle économise 148,50 Ƶ'],
            'why' => '1 % des 5 000 Ƶ qu\'elle doit encore, c\'est 50 Ƶ. L\'économie était de 150 Ƶ : 150 Ƶ − 50 Ƶ = 100 Ƶ. Changer reste intéressant, mais moins. (148,50 Ƶ vient d\'un 1 % calculé sur la mauvaise somme.)',
            'alt' => 'Extrait du contrat de prêt d\'Ana : « 9. Remboursement anticipé. Indemnité : 1 % du capital restant dû ».',
        ],
    ],
];
