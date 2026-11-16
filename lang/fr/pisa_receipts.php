<?php

// FinHero Task 20, «Receipts and invoices» (App\Services\Finhero\Pisa\ReceiptsAndInvoices). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Tickets de caisse et factures',
    'intro' => 'Un ticket de caisse montre ce que tu viens de payer. Une facture te demande de payer un achat ou un service : apprends à lire les deux et à vérifier qu\'il n\'y a pas d\'erreur.',
    'help' => [
        'Un ticket de caisse indique ce que tu as acheté, le TOTAL et ce que tu as donné. La monnaie qu\'on te rend, c\'est ce que tu as donné moins le total : 10,00 Ƶ − 6,50 Ƶ = 3,50 Ƶ.',
        'Garde tes tickets : ils prouvent ce que tu as acheté et payé, et il te les faut pour rendre ou échanger un article.',
        'Une facture te demande de payer. Cherche qui l\'envoie, ce que tu as acheté, les frais de livraison, le total, ce que tu as déjà payé et la date limite de paiement.',
        'Certaines factures ajoutent la TVA à la fin, en % du total hors taxes (HT) : 10 % de 30,00 Ƶ, c\'est 3,00 Ƶ, donc tu paies 33,00 Ƶ toutes taxes comprises (TTC).',
        'Vérifie chaque ligne avant de payer. Si une ligne est fausse, le total HT, la TVA et le total TTC changent : recalcule-les.',
        'Dans la vraie vie, compte ta monnaie avant de quitter la caisse, et demande ton ticket : en France, il n\'est plus imprimé automatiquement.',
    ],
    'questions' => [
        [
            'text' => 'Mia achète des fournitures scolaires à la Papeterie Zedville. Combien coûtent ses achats ?',
            'options' => ['10,80 Ƶ en tout', '20,00 Ƶ en tout', '9,90 Ƶ en tout', '5,40 Ƶ en tout'],
            'why' => 'La ligne TOTAL indique 10,80 Ƶ : 3,20 Ƶ + 5,40 Ƶ + 1,30 Ƶ + 0,90 Ƶ. Les 20,00 Ƶ, c\'est l\'argent que Mia a donné.',
            'alt' => 'Un ticket de caisse de la Papeterie Zedville : cahier 3,20 Ƶ, trousse 5,40 Ƶ, bâton de colle 1,30 Ƶ, règle 0,90 Ƶ. Total 10,80 Ƶ, payé en espèces 20,00 Ƶ.',
        ],
        [
            'text' => 'Mia a payé avec un billet de 20 Ƶ. Combien doit-on lui rendre ?',
            'options' => ['9,20 Ƶ de monnaie', '10,80 Ƶ de monnaie', '10,20 Ƶ de monnaie', '30,80 Ƶ de monnaie'],
            'why' => 'Monnaie rendue = ce qu\'elle a donné − le total : 20,00 Ƶ − 10,80 Ƶ = 9,20 Ƶ.',
            'alt' => 'Un ticket de caisse de la Papeterie Zedville : cahier 3,20 Ƶ, trousse 5,40 Ƶ, bâton de colle 1,30 Ƶ, règle 0,90 Ƶ. Total 10,80 Ƶ, payé en espèces 20,00 Ƶ.',
        ],
        [
            'text' => 'Deux jours plus tard, la fermeture éclair de la trousse de Mia se casse. Que vaut-il mieux faire ?',
            'options' => ['Retourner au magasin avec la trousse et le ticket', 'En racheter une : une fois que c\'est payé, le magasin ne peut rien faire', 'Y retourner sans le ticket : le magasin doit la croire', 'Jeter le ticket : il ne servait qu\'à la caisse'],
            'why' => 'Le ticket prouve ce que Mia a acheté, où, quand et à quel prix. Une trousse qui se casse au bout de deux jours est défectueuse : avec le ticket, le magasin peut la réparer, l\'échanger ou la rembourser.',
            'alt' => 'La trousse avec sa fermeture éclair cassée, à côté de son ticket : Papeterie Zedville, 14 mai, trousse 5,40 Ƶ. Aujourd\'hui, c\'est le 16 mai.',
        ],
        [
            'text' => 'Leo a commandé des vêtements de sport chez ZedSport, une boutique en ligne. Quelques jours plus tard, il a reçu cette facture. Pourquoi ZedSport la lui a-t-elle envoyée ?',
            'options' => ['Parce que Leo doit payer à ZedSport ce qu\'il a commandé', 'Parce que ZedSport doit payer Leo', 'Parce que Leo a déjà tout payé', 'Parce que c\'est une publicité pour de nouveaux vêtements'],
            'why' => 'Une facture demande à l\'acheteur de payer. « Déjà payé : 0,00 Ƶ » montre que Leo doit encore tout payer à ZedSport.',
            'alt' => 'Une facture de ZedSport à Leo Santos, du 2 juin : 2 sweats à capuche à 20,00 Ƶ (40,00 Ƶ), 1 casquette 9,00 Ƶ, livraison 5,00 Ƶ. Total HT 54,00 Ƶ, TVA 10 % : 5,40 Ƶ, total TTC 59,40 Ƶ, déjà payé 0,00 Ƶ. À payer : 59,40 Ƶ, au plus tard le 30 juin.',
        ],
        [
            'text' => 'Combien coûte la livraison, et quelle est la date limite pour payer ?',
            'options' => ['5,00 Ƶ, le 30 juin', '5,00 Ƶ, le 2 juin', '5,40 Ƶ, le 30 juin', '59,40 Ƶ, le 30 juin'],
            'why' => 'La ligne « Livraison » indique 5,00 Ƶ, et la dernière ligne : « À régler au plus tard le 30 juin ». Le 2 juin est la date de la facture, et 5,40 Ƶ, c\'est la TVA.',
            'alt' => 'Une facture de ZedSport à Leo Santos, du 2 juin : 2 sweats à capuche à 20,00 Ƶ (40,00 Ƶ), 1 casquette 9,00 Ƶ, livraison 5,00 Ƶ. Total HT 54,00 Ƶ, TVA 10 % : 5,40 Ƶ, total TTC 59,40 Ƶ, déjà payé 0,00 Ƶ. À payer : 59,40 Ƶ, au plus tard le 30 juin.',
        ],
        [
            'text' => 'Leo n\'a reçu qu\'un sweat à capuche, mais la facture lui en compte deux. Quand ZedSport la corrigera, quelles lignes vont changer ?',
            'options' => ['Les sweats, le total HT, la TVA et le total TTC', 'Seulement les sweats et le total TTC', 'Seulement les sweats', 'Les sweats, la livraison et le total TTC'],
            'why' => 'Les sweats passent à 20,00 Ƶ, donc le total HT baisse aussi. La TVA est égale à 10 % de ce total : elle change, et le total à payer change avec elle. La livraison ne change pas.',
            'alt' => 'La facture de ZedSport avec la ligne des sweats entourée : elle compte 2 sweats, mais le colis contenait 1 sweat et 1 casquette.',
        ],
        [
            'text' => 'Quel devrait être le bon total ?',
            'options' => ['37,40 Ƶ à payer', '39,40 Ƶ à payer', '34,00 Ƶ à payer', '31,90 Ƶ à payer'],
            'why' => 'Avec un seul sweat : 20,00 Ƶ + 9,00 Ƶ + 5,00 Ƶ = 34,00 Ƶ HT. La TVA est de 10 % : 3,40 Ƶ. Total : 34,00 Ƶ + 3,40 Ƶ = 37,40 Ƶ. Enlever seulement 20,00 Ƶ à 59,40 Ƶ donne 39,40 Ƶ : on oublie que la TVA baisse aussi.',
            'alt' => 'La facture de ZedSport avec la ligne des sweats entourée : elle compte 2 sweats, mais le colis contenait 1 sweat et 1 casquette.',
        ],
    ],
];
