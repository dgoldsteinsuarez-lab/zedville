<?php

// FinHero Task 28, «Income tax in bands» (App\Services\Finhero\Pisa\TaxBands). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'L\'impôt sur le revenu par tranches',
    'intro' => 'Au niveau Intermédiaire, l\'impôt jeune de Zedville est un impôt simple, à taux unique, le même pour tout le monde. Les adultes paient l\'impôt sur le revenu par tranches : la première partie des revenus n\'est pas imposée, et chaque taux ne s\'applique qu\'à la partie des revenus comprise dans sa tranche.',
    'help' => [
        'La tranche à 0 % : les premiers 12 000 Ƶ des revenus de chacun ne sont pas imposés, même si on gagne plus.',
        'Découpe les revenus en tranches et applique chaque taux seulement à la partie comprise dans sa tranche.',
        'Exemple, 45 000 Ƶ : rien sur les premiers 12 000 Ƶ ; 20 % de 28 000 Ƶ = 5 600 Ƶ ; 35 % des derniers 5 000 Ƶ = 1 750 Ƶ. Impôt : 7 350 Ƶ.',
        'Le taux moyen, c\'est tout l\'impôt ÷ tous les revenus : 7 350 Ƶ ÷ 45 000 Ƶ ≈ 16 %. Il est toujours plus bas que le taux de la tranche la plus haute atteinte (le taux marginal).',
        'Une augmentation n\'est imposée qu\'au taux de la tranche où elle tombe, donc tu en gardes toujours une partie : gagner plus ne te fait jamais perdre d\'argent.',
        'Dans la vraie vie : l\'impôt prélevé sur ta paie est une avance. La déclaration calcule l\'impôt réel : on te rembourse ce que tu as payé en trop, ou tu paies ce qui manque. En France aussi, l\'impôt sur le revenu se calcule par tranches.',
    ],
    'questions' => [
        [
            'text' => 'Leo gagne 12 500 Ƶ cette année. Sur quelle partie de ses revenus paie-t-il l\'impôt sur le revenu ?',
            'options' => ['Seulement sur 500 Ƶ : les premiers 12 000 Ƶ ne sont pas imposés', 'Sur les 12 500 Ƶ, parce qu\'il gagne plus de 12 000 Ƶ', 'Sur rien : ses revenus sont petits', 'Sur 12 000 Ƶ'],
            'why' => 'Les premiers 12 000 Ƶ de chacun ne sont pas imposés, même si on gagne plus. Leo ne paie que sur 12 500 Ƶ − 12 000 Ƶ = 500 Ƶ, à 20 % : 100 Ƶ.',
            'alt' => 'L\'impôt sur le revenu des adultes à Zedville, en trois tranches : jusqu\'à 12 000 Ƶ, 0 % (pas d\'impôt) ; de 12 000 Ƶ à 40 000 Ƶ, 20 % ; au-delà de 40 000 Ƶ, 35 %.',
        ],
        [
            'text' => 'Mia gagne 20 000 Ƶ cette année. Combien paie-t-elle d\'impôt sur le revenu ?',
            'options' => ['Elle paie 1 600 Ƶ', 'Elle paie 4 000 Ƶ', 'Elle paie 8 000 Ƶ', 'Elle paie 2 400 Ƶ'],
            'why' => 'Les premiers 12 000 Ƶ ne sont pas imposés. Les 20 000 Ƶ − 12 000 Ƶ = 8 000 Ƶ restants sont dans la tranche à 20 % : 20 % de 8 000 Ƶ = 1 600 Ƶ.',
            'alt' => 'L\'impôt sur le revenu des adultes à Zedville, en trois tranches : jusqu\'à 12 000 Ƶ, 0 % (pas d\'impôt) ; de 12 000 Ƶ à 40 000 Ƶ, 20 % ; au-delà de 40 000 Ƶ, 35 %.',
        ],
        [
            'text' => 'Sara a gagné 32 000 Ƶ cette année. Pendant l\'année, 5 000 Ƶ ont été prélevés sur sa paie pour le centre des impôts. Que dit sa déclaration ?',
            'options' => ['Son impôt est de 4 000 Ƶ, donc on lui rembourse 1 000 Ƶ', 'Son impôt est de 6 400 Ƶ, donc elle paie 1 400 Ƶ de plus', 'Son impôt est de 5 000 Ƶ : ce qui a été prélevé est son impôt', 'Son impôt est de 4 000 Ƶ, donc elle paie 4 000 Ƶ de plus'],
            'why' => 'Son impôt : 32 000 Ƶ − 12 000 Ƶ = 20 000 Ƶ dans la tranche à 20 %, soit 20 % de 20 000 Ƶ = 4 000 Ƶ. Elle a déjà payé 5 000 Ƶ d\'avance, donc le centre des impôts lui rembourse 5 000 Ƶ − 4 000 Ƶ = 1 000 Ƶ.',
            'alt' => 'La déclaration de Sara au centre des impôts : revenus, 32 000 Ƶ ; prélevé pendant l\'année, 5 000 Ƶ ; l\'impôt et le remboursement ou le reste à payer, à calculer.',
        ],
        [
            'text' => 'Omar gagne 60 000 Ƶ cette année. Combien paie-t-il d\'impôt sur le revenu ?',
            'options' => ['Il paie 12 600 Ƶ', 'Il paie 21 000 Ƶ', 'Il paie 16 800 Ƶ', 'Il paie 5 600 Ƶ'],
            'why' => 'Rien sur les premiers 12 000 Ƶ. De 12 000 Ƶ à 40 000 Ƶ, il y a 28 000 Ƶ à 20 % : 5 600 Ƶ. Au-delà de 40 000 Ƶ, il y a 20 000 Ƶ à 35 % : 7 000 Ƶ. En tout : 5 600 Ƶ + 7 000 Ƶ = 12 600 Ƶ.',
            'alt' => 'L\'impôt sur le revenu des adultes à Zedville, en trois tranches : jusqu\'à 12 000 Ƶ, 0 % (pas d\'impôt) ; de 12 000 Ƶ à 40 000 Ƶ, 20 % ; au-delà de 40 000 Ƶ, 35 %.',
        ],
        [
            'text' => 'Quel est le taux moyen d\'imposition d\'Omar : tout son impôt ÷ tous ses revenus ?',
            'options' => ['21 %', '35 %', '27,5 %', '20 %'],
            'why' => '12 600 Ƶ ÷ 60 000 Ƶ = 0,21, soit 21 %. C\'est bien plus bas que son taux marginal de 35 %, parce que ses premiers 40 000 Ƶ sont imposés à 0 % et à 20 %.',
            'alt' => 'L\'impôt sur le revenu des adultes à Zedville, en trois tranches : jusqu\'à 12 000 Ƶ, 0 % (pas d\'impôt) ; de 12 000 Ƶ à 40 000 Ƶ, 20 % ; au-delà de 40 000 Ƶ, 35 %.',
        ],
        [
            'text' => 'Omar a une augmentation de 2 000 Ƶ par an. Combien d\'impôt paie-t-il en plus ?',
            'options' => ['700 Ƶ de plus', '420 Ƶ de plus', '400 Ƶ de plus', 'Tous ses revenus sont maintenant imposés à 35 %'],
            'why' => 'Ses 2 000 Ƶ en plus sont tous au-delà de 40 000 Ƶ, dans la tranche à 35 % : 35 % de 2 000 Ƶ = 700 Ƶ. Le reste de ses revenus est imposé comme avant. Il garde 1 300 Ƶ de son augmentation : gagner plus ne fait jamais perdre d\'argent.',
            'alt' => 'L\'impôt sur le revenu des adultes à Zedville, en trois tranches : jusqu\'à 12 000 Ƶ, 0 % (pas d\'impôt) ; de 12 000 Ƶ à 40 000 Ƶ, 20 % ; au-delà de 40 000 Ƶ, 35 %.',
        ],
    ],
];
