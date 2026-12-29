<?php

// FinHero Task 23, «Contracts and safe giving» (App\Services\Finhero\Pisa\ContractsAndGiving). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Contrats et dons en toute sécurité',
    'intro' => 'Celui qui signe un contrat doit le respecter jusqu\'à la fin, même s\'il n\'utilise plus ce qu\'il paie. Et quand tu donnes de l\'argent à une association, tu choisis une façon sûre de le faire.',
    'help' => [
        'Celui qui signe un contrat doit le respecter. La promesse de quelqu\'un d\'autre ne change pas qui doit payer.',
        'Ce que coûte un contrat en tout : le prix par mois × le nombre de mois + ce que tu paies au départ. Par exemple : 12,00 Ƶ × 18 mois = 216,00 Ƶ, plus 30,00 Ƶ au départ = 246,00 Ƶ.',
        'Rendre ce que tu as reçu, comme un téléphone, ne met pas fin au contrat. Le contrat dit comment le résilier avant la fin et combien ça coûte.',
        'Avant de passer à une offre moins chère, additionne tout : les frais pour résilier l\'ancien contrat + les nouvelles mensualités. Compare avec ce qu\'il te reste à payer sur l\'ancien.',
        'Ne donne à une association que par son site officiel, que tu cherches toi-même, ou par un virement ou un virement permanent vers le compte indiqué sur ce site.',
        'Ne donne jamais ton numéro de carte, les 3 chiffres au dos ni ton code secret à quelqu\'un qui t\'appelle. Si tu l\'as déjà fait, appelle tout de suite ta banque pour faire opposition à ta carte.',
    ],
    'questions' => [
        [
            'text' => 'Nora signe ce contrat avec une salle de sport. Qui doit payer chaque mois ?',
            'options' => ['Nora, parce qu\'elle l\'a signé', 'La salle de sport, parce qu\'elle a rédigé le contrat', 'Personne, les mois où Nora n\'y va pas', 'Tous ceux qui vont à la salle avec Nora'],
            'why' => 'Celui qui signe un contrat s\'engage à le respecter. Nora l\'a signé, donc elle paie 20,00 Ƶ chaque mois pendant 12 mois, même les mois où elle n\'y va pas.',
            'alt' => 'Un contrat de salle de sport au nom de Nora Lind : 20,00 Ƶ par mois pendant 12 mois, signé par Nora.',
        ],
        [
            'text' => 'Leo est trop jeune pour signer un contrat de téléphone, alors son père, Omar, a signé celui-ci pour lui. Leo a promis de payer lui-même les factures, mais il ne les a pas payées depuis deux mois. Qui doit payer ZedMobile ?',
            'options' => ['Omar, parce qu\'il a signé le contrat', 'Leo, parce que c\'est lui qui utilise le téléphone', 'Le magasin qui a vendu le téléphone', 'Personne, parce que Leo est trop jeune'],
            'why' => 'C\'est Omar qui a signé : c\'est donc lui le client de ZedMobile, et c\'est lui qui doit payer. La promesse de Leo, c\'est entre Leo et son père, pas avec ZedMobile.',
            'alt' => 'Récapitulatif contractuel de ZedMobile : client Omar Reyes, engagement de 24 mois, 15,00 Ƶ par mois, 49,00 Ƶ pour le téléphone au départ, 50,00 Ƶ pour une résiliation anticipée, et la signature d\'Omar.',
        ],
        [
            'text' => 'Leo ne veut plus du téléphone, alors il le rapporte au magasin ZedMobile. Est-ce que ça met fin au contrat ?',
            'options' => ['Non : le contrat continue, et il faut payer les mensualités', 'Oui : sans téléphone, il n\'y a plus rien à payer', 'Oui, si le téléphone marche encore', 'Non, mais désormais c\'est le magasin qui paie les mensualités'],
            'why' => 'Rendre le téléphone ne met pas fin au contrat. Omar s\'est engagé pour 24 mois : il paie 15,00 Ƶ chaque mois jusqu\'à la fin, ou 50,00 Ƶ pour une résiliation anticipée, comme le prévoit le contrat.',
            'alt' => 'Au comptoir de ZedMobile, Leo tend son téléphone au vendeur et dit : « Je rends le téléphone ! »',
        ],
        [
            'text' => 'Mia veut donner 5,00 Ƶ chaque mois à ZedPaws, une association de protection animale. Quelle façon de donner est sûre ?',
            'options' => ['Un virement permanent depuis sa banque vers le compte indiqué sur le site officiel de ZedPaws', 'Donner son numéro de carte à la personne de ZedPaws qui l\'appelle', 'Payer avec le lien d\'un SMS signé ZedPaws', 'Un virement vers le compte indiqué dans une publication très partagée sur les réseaux sociaux'],
            'why' => 'Pour donner en toute sécurité, passe par le site officiel de l\'association, que tu cherches toi-même, ou fais un virement ou un virement permanent vers le compte qui y est indiqué. Un appel, un SMS ou une publication peuvent utiliser le nom de l\'association sans venir d\'elle. C\'est comme ça que tu donnes à ton association à Zedville : avec un virement permanent depuis Universal Bank.',
            'alt' => 'Le site officiel de ZedPaws, www.zedpaws.zv : pour faire un don, un virement sur son compte ZV41 2000 7310.',
        ],
        [
            'text' => 'Regarde encore le contrat d\'Omar. Combien lui coûte le contrat en tout : les 24 mensualités et le téléphone ?',
            'options' => ['409,00 Ƶ en tout', '360,00 Ƶ en tout', '64,00 Ƶ en tout', '1 176,00 Ƶ en tout'],
            'why' => '24 mois × 15,00 Ƶ = 360,00 Ƶ. Plus 49,00 Ƶ pour le téléphone au départ : 360,00 Ƶ + 49,00 Ƶ = 409,00 Ƶ. Regarde le total, pas seulement le prix par mois.',
            'alt' => 'Récapitulatif contractuel de ZedMobile : client Omar Reyes, engagement de 24 mois, 15,00 Ƶ par mois, 49,00 Ƶ pour le téléphone au départ, 50,00 Ƶ pour une résiliation anticipée, et la signature d\'Omar.',
        ],
        [
            'text' => 'Elif reçoit cet appel. Que doit-elle faire ?',
            'options' => ['Dire non et raccrocher. Si elle veut donner, elle le fait elle-même sur le site officiel de ZedPaws', 'Donner son numéro de carte, mais pas les 3 chiffres au dos', 'Donner les informations de sa carte, parce que ZedPaws est une vraie association', 'Demander le nom de la personne, puis lui donner les informations de sa carte'],
            'why' => 'N\'importe qui peut dire qu\'il appelle de la part d\'une association. Avec ton numéro de carte et les 3 chiffres au dos, il pourrait prendre de l\'argent sur ta carte encore et encore. Raccroche, et ne donne que par le site officiel de l\'association, que tu cherches toi-même. Si tu as déjà donné ces informations, appelle ta banque pour faire opposition à ta carte.',
            'alt' => 'Un appel d\'un numéro inconnu. La personne dit : « Bonjour ! Je t\'appelle de la part de ZedPaws, l\'association de protection animale. Tu peux donner 20,00 Ƶ aujourd\'hui ? » Puis : « Donne-moi juste ton numéro de carte et les 3 chiffres au dos. »',
        ],
        [
            'text' => 'Il reste 6 mois d\'engagement à Omar chez ZedMobile. TalkZed lui propose un forfait moins cher. Sur ces 6 mois, qu\'est-ce qui revient le moins cher, et de combien ?',
            'options' => ['Garder le contrat : 14,00 Ƶ de moins', 'Passer chez TalkZed : 36,00 Ƶ de moins', 'Passer chez TalkZed : 6,00 Ƶ de moins chaque mois', 'C\'est le même prix'],
            'why' => 'Garder : 6 × 15,00 Ƶ = 90,00 Ƶ. Changer : 50,00 Ƶ de résiliation anticipée + 6 × 9,00 Ƶ = 104,00 Ƶ. Garder coûte 104,00 Ƶ − 90,00 Ƶ = 14,00 Ƶ de moins. Sans les 50,00 Ƶ, changer semblerait 36,00 Ƶ moins cher. Le mieux : attendre 6 mois, puis changer sans frais.',
            'alt' => 'Le contrat d\'Omar chez ZedMobile : 15,00 Ƶ par mois, encore 6 mois, 50,00 Ƶ pour une résiliation anticipée. La nouvelle offre de TalkZed : 9,00 Ƶ par mois, sans engagement.',
        ],
    ],
];
