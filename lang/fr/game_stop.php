<?php

// App\Support\Cases: 'a' are a screen's options, in order, and 'why' what each one is answered.

return [
    'start_go' => 'Commencer',
    'go' => 'Continuer',
    'back' => 'Retour',
    'again' => 'Recommencer',
    'real' => 'Dans la vie réelle',
    'real_say' => 'Saragosse, une ville d\'Espagne, dépense environ 2,3 millions d\'euros par an pour nettoyer et remplacer ce que les gens cassent.',
    'start' => [
        'title' => 'L\'abribus cassé',
        'say' => 'Lundi matin, l\'arrêt de bus est dans cet état. Personne n\'est blessé, mais quelqu\'un doit payer la réparation.',
    ],
    'who' => [
        'title' => 'Qui paie ?',
        'q' => 'Qui paie la vitre et le banc neufs ?',
        'a' => [
            'driver' => 'La personne qui conduit le bus',
            'taxes' => 'Tous les habitants, avec leurs impôts',
            'free' => 'Personne : pour la ville, c\'est gratuit',
        ],
        'why' => [
            'driver' => 'Cette personne ne l\'a pas cassé, et l\'arrêt n\'est pas à elle. À qui est-il ?',
            'taxes' => 'Oui. Si l\'on ne sait pas qui l\'a cassé, la ville paie, avec l\'argent de tous.',
            'free' => 'La vitre et le travail coûtent de l\'argent. Où la ville le trouve-t-elle ?',
        ],
        'term' => 'Les impôts',
        'term_is' => 'De l\'argent que les gens paient pour que la ville ait des choses pour tous : rues, écoles, arrêts de bus.',
    ],
    'bill' => [
        'title' => 'La facture',
        'rows' => [
            'glass' => 'Vitre neuve',
            'bench' => 'Banc neuf',
            'work' => 'Le travail',
        ],
        'n' => [
            'glass' => ':glass',
            'bench' => ':bench',
            'work' => ':work',
        ],
        'q' => 'Zedville a :residents habitants. Combien cela coûte-t-il à chacun ?',
        'a' => [
            'glass' => ':glass',
            'one' => ':each',
            'all' => ':all',
        ],
        'why' => [
            'glass' => 'C\'est le prix de la vitre. Divise le total par le nombre d\'habitants.',
            'one' => 'Oui : :all divisés par :residents habitants font :each chacun. Cela semble très peu.',
            'all' => 'C\'est ce qu\'ils paient tous ensemble. Divise-le par :residents.',
        ],
    ],
    'year' => [
        'title' => 'Ce n\'est pas le seul',
        'say' => 'Cette année, il y a eu :times réparations comme celle-ci, et chacune coûte :all.',
        'q' => 'Combien la ville a-t-elle dépensé dans toute l\'année ?',
        'a' => [
            'sum' => ':sum',
            'one' => ':all',
            'all' => ':year',
        ],
        'why' => [
            'sum' => 'Tu as ajouté :times. Il y a :times réparations de :all : multiplie.',
            'one' => 'C\'est une seule réparation. Il y en a eu :times.',
            'all' => 'Oui : :times × :all = :year.',
        ],
    ],
    'choose' => [
        'title' => 'Que peut-on acheter d\'autre avec :year ?',
        'say' => 'Sans les réparations, la ville pourrait utiliser cet argent pour quelque chose de nouveau.',
        'q' => 'Que choisirais-tu pour Zedville ?',
        'a' => [
            'books' => 'Des centaines de livres pour la bibliothèque',
            'swings' => 'De nouvelles balançoires pour le parc',
            'pool' => 'Des cours de natation pour les enfants',
        ],
        'why' => [
            'books' => 'Bonne idée ! Mais l\'argent est parti dans les réparations.',
            'swings' => 'Bonne idée ! Mais l\'argent est parti dans les réparations.',
            'pool' => 'Bonne idée ! Mais l\'argent est parti dans les réparations.',
        ],
        'term' => 'Le coût d\'opportunité',
        'term_is' => 'La meilleure chose à laquelle tu renonces quand tu utilises ton argent pour autre chose.',
    ],
    'see' => [
        'title' => 'Et si tu le vois ?',
        'say' => 'Le soir, tu vois quelqu\'un jeter des pierres sur l\'abribus.',
        'q' => 'Que fais-tu ?',
        'a' => [
            'film' => 'Je filme et je partage la vidéo',
            'alone' => 'J\'y vais et je l\'en empêche moi-même',
            'tell' => 'Je m\'éloigne et je le dis à un adulte de confiance',
        ],
        'why' => [
            'film' => 'La vidéo ne répare rien, et elle peut aussi t\'attirer des ennuis.',
            'alone' => 'Cette personne a des pierres : c\'est dangereux. Qu\'est-ce qui est plus sûr ?',
            'tell' => 'Oui. Tu es en sécurité, et l\'adulte peut appeler la ville ou la police.',
        ],
    ],
    'card' => [
        'title' => 'Ce que tu retiens',
        'lines' => ['Ce qui est à tous est payé par tous.', 'Beaucoup de petites réparations font beaucoup d\'argent.', 'L\'argent des réparations ne peut plus servir à du nouveau.'],
    ],
    'alt' => [
        'stop' => 'Un abribus avec la vitre et le banc cassés. Une petite fille et son grand-père le regardent.',
        'stopok' => 'Le même abribus, réparé. La petite fille fait signe.',
    ],
];
