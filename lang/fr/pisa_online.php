<?php

// FinHero Task 29, «Shop safely online» (App\Services\Finhero\Pisa\ShopSafelyOnline). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Acheter en ligne en toute sécurité',
    'intro' => 'Acheter en ligne, c\'est rapide, mais il existe de faux sites et des coûts cachés. Apprends à reconnaître une page sécurisée, à payer en toute sécurité et à lire les petits caractères.',
    'help' => [
        'Avant de taper les données de ta carte, regarde la barre d\'adresse : l\'adresse doit commencer par https et afficher un cadenas. Les données circulent alors chiffrées.',
        'Un cadenas ne prouve pas qu\'un site est honnête : les faux sites peuvent en avoir un aussi. Vérifie les autres signes : un prix trop beau pour être vrai, pas d\'adresse ni de téléphone, un compte à rebours qui te presse.',
        'N\'achète que sur ton propre téléphone ou ton propre ordinateur, chez toi. Un ordinateur public, comme celui d\'un cybercafé, peut enregistrer tout ce que tu tapes.',
        'Paie avec un service de paiement connu ou une carte virtuelle : le site ne voit jamais le numéro de ta carte. Aucun site ni aucune banque ne te demande jamais ton code secret.',
        'Lis les petits caractères. « Seulement 1,50 Ƶ » peut vouloir dire 1,50 Ƶ chaque jour : sur un mois de 30 jours, 30 × 1,50 Ƶ = 45,00 Ƶ.',
        'Si tu as tapé les données de ta carte sur une fausse page, appelle tout de suite ta banque pour faire opposition sur ta carte : Universal Bank, 900 555 010.',
    ],
    'questions' => [
        [
            'text' => 'Kai achète des chaussures de foot en ligne. Quel signe montre que cette page de paiement est sécurisée ?',
            'options' => ['L\'adresse commence par https et affiche un cadenas', 'Elle affiche le logo du site et des photos des chaussures', 'La page demande aussi le code secret de la carte', '« Paiement 100 % sécurisé » est écrit à côté du bouton'],
            'why' => 'Le https et le cadenas montrent que les données circulent chiffrées entre Kai et le site. N\'importe qui peut copier un logo ou écrire « 100 % sécurisé », et aucun site ne demande jamais le code secret.',
            'alt' => 'Une page de paiement. Dans la barre d\'adresse, un cadenas et https://www.zedshop.zv/paiement. Chaussures de foot, 45,00 Ƶ. Payer par : carte, ZedPay (service de paiement) ou virement. Une case pour le numéro de carte et un bouton : Payer 45,00 Ƶ.',
        ],
        [
            'text' => 'Kai est dans un cybercafé et veut y payer les chaussures avec sa carte. Quelle est la solution la plus sûre ?',
            'options' => ['Attendre et payer chez lui, sur son propre téléphone ou ordinateur', 'Payer là-bas : la page du site a un cadenas', 'Payer là-bas et enregistrer sa carte sur cet ordinateur pour la prochaine fois', 'Payer là-bas et fermer le navigateur à la fin'],
            'why' => 'Un ordinateur public peut contenir un programme caché qui enregistre tout ce que tu tapes, même sur une page avec un cadenas : le cadenas protège la connexion, pas l\'ordinateur. Kai doit payer sur son propre appareil.',
            'alt' => 'Un cybercafé avec une rangée d\'ordinateurs publics. Sur un écran, on voit la page de paiement d\'un site, avec un cadenas.',
        ],
        [
            'text' => 'De retour chez lui, Kai paie les chaussures. Quel moyen de paiement est le plus sûr pour lui ?',
            'options' => ['Avec ZedPay, un service de paiement connu', 'Avec le numéro de sa carte et son code secret', 'Avec une photo de sa carte, envoyée au site', 'Avec un virement au site, à l\'avance'],
            'why' => 'Avec un service de paiement connu (ou une carte virtuelle de sa banque), le site ne reçoit jamais le vrai numéro de sa carte. Aucun site n\'a besoin de son code secret, une photo de carte se vole facilement et un virement à un site inconnu est difficile à récupérer.',
            'alt' => 'Une page de paiement. Dans la barre d\'adresse, un cadenas et https://www.zedshop.zv/paiement. Chaussures de foot, 45,00 Ƶ. Payer par : carte, ZedPay (service de paiement) ou virement. Une case pour le numéro de carte et un bouton : Payer 45,00 Ƶ.',
        ],
        [
            'text' => 'Lina voit cette publicité sur un site de jeux et envoie BLAGUE. Elle n\'envoie jamais STOP. Combien paie-t-elle pour les 10 premiers jours ?',
            'options' => ['20,00 Ƶ en tout', '2,00 Ƶ en tout', '18,00 Ƶ en tout', '12,00 Ƶ en tout'],
            'why' => 'Les petits caractères disent 2,00 Ƶ par jour, pas 2,00 Ƶ une seule fois : 10 jours × 2,00 Ƶ = 20,00 Ƶ. 2,00 Ƶ, c\'est seulement ce qu\'elle paie le premier jour.',
            'alt' => 'Une publicité : « Une blague sur ton téléphone chaque jour ! Seulement 2,00 Ƶ*. Envoie BLAGUE au 55 210. » En petits caractères : « *2,00 Ƶ par jour jusqu\'à ce que tu envoies STOP au 55 210. »',
        ],
        [
            'text' => 'Quelle est la leçon la plus importante de cette publicité ?',
            'options' => ['Lire les petits caractères avant d\'accepter : le vrai prix peut s\'y cacher', 'Le prix écrit en gros est toujours le total à payer', 'S\'inscrire par SMS est toujours gratuit', 'Une offre bon marché ne peut pas coûter cher, même si on l\'oublie'],
            'why' => 'En gros caractères, on lisait « seulement 2,00 Ƶ », mais les petits caractères disaient 2,00 Ƶ chaque jour. Sur un mois de 30 jours, cela fait 30 × 2,00 Ƶ = 60,00 Ƶ, jusqu\'à ce que Lina envoie STOP.',
            'alt' => 'Une publicité : « Une blague sur ton téléphone chaque jour ! Seulement 2,00 Ƶ*. Envoie BLAGUE au 55 210. » En petits caractères : « *2,00 Ƶ par jour jusqu\'à ce que tu envoies STOP au 55 210. »',
        ],
        [
            'text' => 'Nora trouve ce site. Sa page a un cadenas. Quels signes montrent que c\'est probablement un faux site de vente ?',
            'options' => ['Un prix bien trop bas, pas d\'adresse ni de téléphone, et un compte à rebours qui la presse', 'Aucun : le cadenas prouve que le site est honnête', 'Seulement le compte à rebours : pendant les soldes, les grosses réductions sont normales', 'Le cadenas et le https : les vrais sites ne les utilisent pas'],
            'why' => 'Des baskets à 18,00 Ƶ au lieu de 120,00 Ƶ (85 % de réduction), aucune adresse ni aucun téléphone pour réclamer, et un compte à rebours qui la pousse à payer : ensemble, ce sont les signes d\'un faux site. Le cadenas montre seulement que la connexion est chiffrée : les faux sites peuvent en avoir un aussi.',
            'alt' => 'La page d\'un site de vente. Dans la barre d\'adresse, un cadenas et https://zedsneakers-outlet.zv. Baskets à 18,00 Ƶ au lieu de 120,00 Ƶ : 85 % de réduction. Fin de l\'offre dans 04:59. Contact : ni adresse ni téléphone.',
        ],
    ],
];
