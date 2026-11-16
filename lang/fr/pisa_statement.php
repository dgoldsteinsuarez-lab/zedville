<?php

// FinHero Task 24, «Read your bank statement» (App\Services\Finhero\Pisa\ReadTheStatement). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Lis ton relevé de compte',
    'intro' => 'Ton relevé de compte liste tout l\'argent qui est entré sur ton compte, tout celui qui en est sorti, et ce qu\'il te reste. Lis-le chaque mois : il te montre où va ton argent et ce que tu paies en frais.',
    'help' => [
        'Le solde, c\'est l\'argent qu\'il y a sur le compte. Ancien solde + crédits − débits = nouveau solde.',
        'Crédits : le salaire, les intérêts et l\'argent qu\'on t\'envoie. Débits : les paiements, les virements et les frais.',
        'Les frais apparaissent souvent sur une ligne à part, juste après l\'opération qui les entraîne. Trouve toutes les lignes de frais et additionne-les : 3 frais de 2,00 Ƶ = 6,00 Ƶ.',
        'Pour connaître le solde après de nouvelles opérations, pars du dernier solde : 500,00 Ƶ + 200,00 Ƶ de crédit − 50,00 Ƶ de débit − 1,00 Ƶ de frais = 649,00 Ƶ.',
        'Si tu paies des frais pour chaque virement, faire moins de virements, mais plus gros, coûte moins cher : des frais une fois par mois au lieu de quatre.',
        'Vérifie ton relevé chaque mois : tu vois ce que te coûte chaque service et tu repères un paiement que tu n\'as pas fait. Les tarifs de ta banque sont dans sa plaquette tarifaire.',
    ],
    'questions' => [
        [
            'text' => 'Voici le relevé de compte de Sara pour le mois de mars. Combien d\'argent a-t-elle sur son compte à la fin du mois ?',
            'options' => ['Elle a 2 447,20 Ƶ', 'Elle a 1 150,40 Ƶ', 'Elle a 2 562,80 Ƶ', 'Elle a 2,80 Ƶ'],
            'why' => 'Le nouveau solde, en bas, c\'est l\'argent qu\'il y a sur le compte à la fin du mois : 2 447,20 Ƶ. 1 150,40 Ƶ, c\'était l\'ancien solde, au début, et 2 562,80 Ƶ, c\'est tout l\'argent qui est entré.',
            'alt' => 'Relevé de compte d\'Universal Bank de mars, compte courant de Sara. Ancien solde : 1 150,40 Ƶ. Les 4, 11, 18 et 25 mars : un salaire de 640,00 Ƶ au crédit, puis un virement de 90,00 Ƶ à Tom et 1,50 Ƶ de frais de virement au débit. Le 15 mars, un loyer de 900,00 Ƶ au débit ; le 31 mars, 2,80 Ƶ d\'intérêts au crédit. Total des crédits : 2 562,80 Ƶ ; total des débits : 1 266,00 Ƶ. Nouveau solde : 2 447,20 Ƶ.',
        ],
        [
            'text' => 'Chaque semaine, Sara envoie 90,00 Ƶ à son frère Tom, et sa banque lui facture des frais pour chaque virement. Combien a-t-elle payé de frais de virement en mars ?',
            'options' => ['6,00 Ƶ de frais', '1,50 Ƶ de frais', '4,50 Ƶ de frais', '360,00 Ƶ de frais'],
            'why' => 'Il y a 4 lignes « Frais de virement » de 1,50 Ƶ : 4 × 1,50 Ƶ = 6,00 Ƶ. 360,00 Ƶ, c\'est l\'argent qu\'elle a envoyé à Tom (4 × 90,00 Ƶ), pas les frais.',
            'alt' => 'Relevé de compte d\'Universal Bank de mars, compte courant de Sara. Ancien solde : 1 150,40 Ƶ. Les 4, 11, 18 et 25 mars : un salaire de 640,00 Ƶ au crédit, puis un virement de 90,00 Ƶ à Tom et 1,50 Ƶ de frais de virement au débit. Le 15 mars, un loyer de 900,00 Ƶ au débit ; le 31 mars, 2,80 Ƶ d\'intérêts au crédit. Total des crédits : 2 562,80 Ƶ ; total des débits : 1 266,00 Ƶ. Nouveau solde : 2 447,20 Ƶ.',
        ],
        [
            'text' => 'Que veut dire la ligne « Intérêts » du 31 mars ?',
            'options' => ['La banque a versé 2,80 Ƶ à Sara pour l\'argent qu\'elle garde sur son compte', 'La banque a facturé 2,80 Ƶ de frais à Sara', 'Sara a payé 2,80 Ƶ d\'intérêts sur un prêt', 'Tom a renvoyé 2,80 Ƶ à Sara'],
            'why' => 'Les 2,80 Ƶ sont dans la colonne « Crédits » : ils sont entrés sur le compte de Sara. Les intérêts, c\'est ce que la banque te verse pour garder ton argent chez elle. Avec un prêt, c\'est l\'inverse : c\'est toi qui paies les intérêts.',
            'alt' => 'Les dernières lignes du relevé de Sara : le 25 mars, un virement de 90,00 Ƶ à Tom et 1,50 Ƶ de frais de virement, dans la colonne « Débits » ; le 31 mars, 2,80 Ƶ d\'intérêts, dans la colonne « Crédits ».',
        ],
        [
            'text' => 'Sara reçoit son salaire chaque semaine. Combien a-t-elle touché de salaire en mars ?',
            'options' => ['2 560,00 Ƶ de salaire', '640,00 Ƶ de salaire', '2 562,80 Ƶ de salaire', '2 447,20 Ƶ de salaire'],
            'why' => 'Il y a 4 lignes « Salaire » de 640,00 Ƶ : 4 × 640,00 Ƶ = 2 560,00 Ƶ. Le total de la colonne « Crédits », 2 562,80 Ƶ, compte aussi les 2,80 Ƶ d\'intérêts.',
            'alt' => 'Relevé de compte d\'Universal Bank de mars, compte courant de Sara. Ancien solde : 1 150,40 Ƶ. Les 4, 11, 18 et 25 mars : un salaire de 640,00 Ƶ au crédit, puis un virement de 90,00 Ƶ à Tom et 1,50 Ƶ de frais de virement au débit. Le 15 mars, un loyer de 900,00 Ƶ au débit ; le 31 mars, 2,80 Ƶ d\'intérêts au crédit. Total des crédits : 2 562,80 Ƶ ; total des débits : 1 266,00 Ƶ. Nouveau solde : 2 447,20 Ƶ.',
        ],
        [
            'text' => 'Le 1er avril, Sara reçoit son salaire de 640,00 Ƶ et envoie ses 90,00 Ƶ habituels à Tom. Elle ne fait aucun autre paiement. Combien d\'argent a-t-elle sur son compte à la fin du 1er avril ? N\'oublie pas ce que coûte chaque virement.',
            'options' => ['Elle a 2 995,70 Ƶ', 'Elle a 2 997,20 Ƶ', 'Elle a 2 355,70 Ƶ', 'Elle a 3 177,20 Ƶ'],
            'why' => 'Pars du nouveau solde de mars : 2 447,20 Ƶ + 640,00 Ƶ − 90,00 Ƶ − 1,50 Ƶ (les frais du virement) = 2 995,70 Ƶ, son nouveau solde. Sans les frais, tu trouverais 2 997,20 Ƶ.',
            'alt' => 'Relevé de compte d\'Universal Bank de mars, compte courant de Sara. Ancien solde : 1 150,40 Ƶ. Les 4, 11, 18 et 25 mars : un salaire de 640,00 Ƶ au crédit, puis un virement de 90,00 Ƶ à Tom et 1,50 Ƶ de frais de virement au débit. Le 15 mars, un loyer de 900,00 Ƶ au débit ; le 31 mars, 2,80 Ƶ d\'intérêts au crédit. Total des crédits : 2 562,80 Ƶ ; total des débits : 1 266,00 Ƶ. Nouveau solde : 2 447,20 Ƶ.',
        ],
        [
            'text' => 'Sara envoie 90,00 Ƶ à Tom quatre fois par mois, comme en mars. Elle veut payer beaucoup moins de frais tout en lui envoyant toujours 360,00 Ƶ par mois. Que doit-elle faire, et combien économiserait-elle en un an ?',
            'options' => ['Envoyer 360,00 Ƶ une fois par mois : elle économise 54,00 Ƶ par an', 'Envoyer 360,00 Ƶ une fois par mois : elle économise 72,00 Ƶ par an', 'Envoyer 45,00 Ƶ deux fois par semaine : elle économise 54,00 Ƶ par an', 'Envoyer 360,00 Ƶ une fois par mois : elle économise 4,50 Ƶ par an'],
            'why' => 'D\'après les tarifs de son compte, chaque virement coûte 1,50 Ƶ, quel que soit le montant. Aujourd\'hui, elle paie des frais 4 fois par mois : 6,00 Ƶ. En envoyant l\'argent une fois par mois, elle ne paie des frais qu\'une fois : 1,50 Ƶ. Elle économise 4,50 Ƶ par mois × 12 = 54,00 Ƶ par an. Deux fois par semaine, ce serait plus de frais, pas moins.',
            'alt' => 'Universal Bank, tarifs du compte de Sara : chaque virement émis coûte 1,50 Ƶ, quel que soit le montant ; l\'argent reçu et le relevé mensuel sont gratuits.',
        ],
    ],
];
