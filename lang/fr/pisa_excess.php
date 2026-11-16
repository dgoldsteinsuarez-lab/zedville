<?php

// FinHero Task 26, «Insurance and the excess» (App\Services\Finhero\Pisa\InsuranceExcess). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'L\'assurance et la franchise',
    'intro' => 'Avec une assurance, tu paies un prix, la cotisation, et l\'assureur paie quand il arrive quelque chose, sauf une partie que tu paies toujours toi-même : la franchise. Calcule qui paie quoi dans chaque cas.',
    'help' => [
        'La cotisation est le prix de l\'assurance. Tu la paies chaque année ou chaque mois, même s\'il ne se passe rien.',
        'La franchise est la partie de chaque sinistre qui reste à ta charge. L\'assureur paie le reste : pour une réparation de 600 Ƶ avec 100 Ƶ de franchise, tu paies 100 Ƶ et l\'assureur 500 Ƶ.',
        'Si la réparation coûte moins que la franchise, tu la paies entièrement et l\'assureur ne paie rien.',
        'En assurance santé, il y a souvent aussi un ticket modérateur : d\'abord tu paies la franchise, puis un pourcentage du reste. Une facture de 1 000 Ƶ avec 200 Ƶ de franchise et 20 % de ticket modérateur : 200 Ƶ + 160 Ƶ = 360 Ƶ pour toi.',
        'La cotisation dépend du risque : ceux qui risquent le plus de déclarer un sinistre paient plus. Une année sans sinistre donne souvent une réduction sur la cotisation de l\'année suivante (un bonus).',
        'Dans la vraie vie : une franchise plus élevée fait baisser la cotisation, mais garde assez d\'économies pour payer la franchise s\'il t\'arrive quelque chose.',
    ],
    'questions' => [
        [
            'text' => 'Elif a 17 ans et roule en scooter. Elle souscrit l\'assurance ZedSafe de l\'image. Quelle est sa cotisation ?',
            'options' => ['360 Ƶ par an : le prix de l\'assurance', '250 Ƶ : la partie de chaque réparation qu\'elle paie elle-même', '360 Ƶ : l\'argent que l\'assureur lui donne chaque année', '250 Ƶ par an : le prix de l\'assurance'],
            'why' => 'La cotisation est le prix de l\'assurance : 360 Ƶ par an, même si elle n\'a aucun accident. Les 250 Ƶ sont la franchise, la partie de chaque réparation qu\'elle paie elle-même.',
            'alt' => 'Assurance scooter ZedSafe : cotisation de 360 Ƶ par an pour les conducteurs de 16 à 18 ans, franchise de 250 Ƶ par sinistre, garanties accidents et vol, et 10 % de moins l\'année suivante sans sinistre.',
        ],
        [
            'text' => 'Elif heurte un poteau. Personne n\'est blessé, mais la réparation coûte 1 000 Ƶ. Combien l\'assureur paie-t-il ?',
            'options' => ['Il paie 750 Ƶ', 'Il paie 1 000 Ƶ', 'Il paie 250 Ƶ', 'Il paie 640 Ƶ'],
            'why' => 'Elif paie les premiers 250 Ƶ, la franchise. L\'assureur paie le reste : 1 000 Ƶ − 250 Ƶ = 750 Ƶ. La cotisation (360 Ƶ) ne se déduit pas : elle l\'a déjà payée.',
            'alt' => 'Deux factures de réparation : l\'accident d\'Elif, 1 000 Ƶ, et la rayure de Kai, 180 Ƶ. La franchise ZedSafe est de 250 Ƶ par sinistre.',
        ],
        [
            'text' => 'Kai a 16 ans et la même assurance. Réparer une rayure sur son scooter coûte 180 Ƶ. Combien l\'assureur paie-t-il ?',
            'options' => ['Rien : Kai paie les 180 Ƶ de sa poche', '180 Ƶ : tout', '250 Ƶ : la franchise', '70 Ƶ'],
            'why' => 'La réparation coûte moins que la franchise de 250 Ƶ : Kai la paie entièrement et l\'assureur ne paie rien. Déclarer un sinistre n\'est utile que si le coût dépasse la franchise.',
            'alt' => 'Deux factures de réparation : l\'accident d\'Elif, 1 000 Ƶ, et la rayure de Kai, 180 Ƶ. La franchise ZedSafe est de 250 Ƶ par sinistre.',
        ],
        [
            'text' => 'Regarde les cotisations ZedSafe selon l\'âge. Pourquoi les conducteurs de 16 à 18 ans paient-ils le plus pour assurer le même scooter ?',
            'options' => ['En moyenne, ils ont plus d\'accidents, donc l\'assureur s\'attend à payer plus pour eux', 'Ils ont souvent plus d\'argent à dépenser, donc l\'assureur peut leur demander plus', 'Leurs scooters sont plus neufs, donc ils coûtent plus cher à réparer', 'Une loi oblige les jeunes à payer leur assurance plus cher'],
            'why' => 'Les assureurs fixent la cotisation selon le risque : un groupe qui a plus d\'accidents coûte plus cher à l\'assureur, donc il paie une cotisation plus élevée. Avec l\'âge, et moins d\'accidents, la cotisation baisse : 360 Ƶ, puis 240 Ƶ, puis 150 Ƶ.',
            'alt' => 'Cotisations annuelles ZedSafe pour le même scooter : 360 Ƶ pour les conducteurs de 16 à 18 ans, 240 Ƶ de 19 à 24 ans et 150 Ƶ à partir de 25 ans.',
        ],
        [
            'text' => 'Kai a payé lui-même la réparation de la rayure : il n\'a déclaré aucun sinistre cette année. Avec le bonus prévu par son contrat, combien paiera-t-il l\'année prochaine, quand il aura 17 ans ?',
            'options' => ['324 Ƶ par an', '36 Ƶ par an', '350 Ƶ par an', '396 Ƶ par an'],
            'why' => '10 % de 360 Ƶ, c\'est 36 Ƶ. L\'année prochaine, il paie 360 Ƶ − 36 Ƶ = 324 Ƶ. Ne pas déclarer les petites réparations lui permet de garder son bonus.',
            'alt' => 'Assurance scooter ZedSafe : cotisation de 360 Ƶ par an pour les conducteurs de 16 à 18 ans, franchise de 250 Ƶ par sinistre, garanties accidents et vol, et 10 % de moins l\'année suivante sans sinistre.',
        ],
        [
            'text' => 'À Zedville, il n\'y a pas d\'assurance maladie publique : tout le monde a besoin d\'une assurance santé. Avec la Formule de base de la mairie, tu te casses le bras et la facture de l\'hôpital est de 800 Ƶ. Qui paie combien ?',
            'options' => ['Tu paies 590 Ƶ et l\'assureur 210 Ƶ', 'Tu paies 500 Ƶ et l\'assureur 300 Ƶ', 'Tu paies 240 Ƶ et l\'assureur 560 Ƶ', 'Tu paies 90 Ƶ et l\'assureur 710 Ƶ'],
            'why' => 'D\'abord, tu paies la franchise de 500 Ƶ. Sur les 300 Ƶ restants, tu paies 30 %, le ticket modérateur : 90 Ƶ. Tu paies 500 Ƶ + 90 Ƶ = 590 Ƶ, et l\'assureur 800 Ƶ − 590 Ƶ = 210 Ƶ. La cotisation de 30 Ƶ arrive chaque mois de toute façon.',
            'alt' => 'La Formule de base de la mairie : cotisation de 30 Ƶ par mois, franchise de 500 Ƶ par problème de santé, puis un ticket modérateur de 30 % du reste. Une facture pour un bras cassé : 800 Ƶ.',
        ],
    ],
];
