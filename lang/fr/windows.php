<?php

// «Broken windows»: what is read before voting on it (resources/views/education/city-hall/_windows-story.blade.php).
// Its question is in referendums.php, its letters in mail.php ('vandalism') and its numbers in App\Services\BrokenWindows.

return [
    'steps' => ['L\'expérience', 'L\'idée', 'Zedville', 'Ton vote'],
    'next' => 'Suivant',
    'back' => 'Retour',
    'vote' => 'Aller au bulletin de vote',
    'again' => 'Relire',
    'cars' => [
        'title' => '1969 : deux voitures abandonnées',
        'bronx' => 'Bronx, New York',
        'bronx_say' => 'Les gens ont vite commencé à prendre des pièces de cette voiture.',
        'palo' => 'Palo Alto, Californie',
        'palo_say' => 'Pendant plus d\'une semaine, personne n\'a touché à celle-ci.',
        'ask' => 'Alors, le chercheur a lui-même frappé la deuxième voiture avec un marteau. Qu\'ont fait les gens ?',
        'a' => [
            'join' => 'Ils l\'ont cassée aussi',
            'fix' => 'Ils l\'ont réparée',
            'none' => 'Ils n\'y ont pas touché',
        ],
        'say' => 'D\'autres s\'y sont vite mis. Quand une chose est déjà cassée, en casser davantage semble moins grave.',
    ],
    'idea' => [
        'title' => 'La « vitre cassée »',
        'say' => 'En 1982, deux chercheurs ont écrit : une vitre cassée que personne ne répare montre que tout le monde s\'en moque, et bientôt il y en a d\'autres.',
        'metro' => 'De 1984 à 1989, le métro de New York l\'a essayé : un train avec un nouveau graffiti ne partait pas avant d\'être propre.',
        'doubt' => 'La délinquance a-t-elle baissé grâce à cela ? Les experts ne sont pas d\'accord. Elle a aussi baissé dans des villes qui ne l\'ont pas fait.',
    ],
    'bill' => [
        'title' => 'Et à Zedville ?',
        'say' => 'Le maire veut réparer tout de suite tous les dégâts, comme New York avec ses trains.',
        'lamps' => ':n lampadaires',
        'benches' => ':n bancs',
        'shelter' => 'Un abribus',
        'walls' => 'Nettoyer les murs',
        'each' => ':n Ƶ chacun',
        'total' => 'Au total',
        'split' => ':total entre :residents habitants : :fee chacun, une seule fois.',
    ],
    'choice' => [
        'title' => 'Ce vote concerne ton argent',
        'yes' => 'Plus de voix pour le oui',
        'yes_say' => 'Tout le monde paie :fee, même ceux qui votent non. La ville répare tout.',
        'no' => 'Plus de voix pour le non, ou égalité',
        'no_say' => 'Tu ne paies rien maintenant. Les dégâts restent et pourraient arriver chez toi.',
    ],
    'alt' => [
        'bronx' => 'Une voiture sans roues, une portière par terre et du verre cassé, dans une rue de maisons en brique.',
        'palo' => 'La même voiture, entière, dans une rue calme avec des jardins.',
        'metro' => 'Une personne nettoie les graffitis d\'un métro.',
        'broken' => 'Un mur avec des graffitis, un lampadaire cassé et un banc cassé.',
    ],
];
