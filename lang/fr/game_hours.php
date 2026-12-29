<?php

// « Combien vaut ton heure ? » : l’élève compte les heures d’une semaine, donne un prix à l’une d’elles et les rend plus efficaces (App\Support\Hours).
// _hy : ce que lit une classe hybride, dans les deux langues, à la place du texte plus long.
return [
    'start' => 'Ton travail, c’est d’apprendre',
    'start_sub' => 'Zedville te paie :salary par mois pour ça. Combien d’heures travailles-tu ?',
    'start_sub_hy' => 'Zedville te paie :salary par mois pour ça.',
    'start_go' => 'Compter ma semaine',
    'go' => 'Continuer',

    'week' => 'Où passent tes heures ?',
    'week_sub' => 'Pense à une semaine normale et déplace chaque barre.',
    'kinds' => ['lessons' => 'Cours', 'study' => 'Devoirs et révisions', 'extra' => 'Autres cours', 'work' => 'Travailler ou aider à la maison'],
    'extra_eg' => 'langues, musique, soutien…',
    'total' => ':n heures par semaine',
    'grid' => 'Chaque ligne est un jour ; chaque carré, une heure.',
    'legend' => ['sleep' => 'Dormir', 'free' => 'Libre'],
    'few' => 'Seulement :n heures : as-tu compté les cours ?',

    'price' => 'Combien vaut une de tes heures ?',
    'price_sub' => 'Ton salaire paie un mois entier. Quel calcul donne le prix d’une heure ?',
    'price_sub_hy' => 'Quel calcul donne le prix d’une heure ?',
    'sums' => ['month' => 'salaire ÷ heures d’un mois', 'week' => 'salaire ÷ heures d’une semaine', 'turned' => 'heures d’un mois ÷ salaire'],
    'sums_say' => [
        'month' => 'Exact : le salaire d’un mois divisé par les heures d’un mois.',
        'week' => 'Presque. Le salaire est pour un mois, mais ces heures sont pour une semaine.',
        'week_hy' => 'Le salaire est pour un mois, mais ces heures sont pour une semaine.',
        'turned' => 'Ça, c’est le temps que te coûte un zed, pas le prix d’une heure.',
    ],
    'a_month' => 'Un mois',
    'month_is' => 'Un mois fait environ :weeks semaines : :week × :weeks = :month heures.',
    'worth' => 'Une de tes heures vaut',

    'things' => 'Un prix, c’est aussi du temps',
    'things_sub' => 'Touche quelque chose : combien de tes heures ça coûte ?',
    'takes' => ':price ÷ :hour = :time',
    'things_end' => 'Avant d’acheter, demande-toi : est-ce que ça vaut ces heures ?',

    'forty' => ['more' => 'Tu fais plus d’heures qu’un temps plein', 'same' => 'Tes heures font un temps plein', 'less' => 'Tu fais moins d’heures qu’un temps plein'],
    'bars' => ['you' => 'Toi', 'job' => 'Un adulte à temps plein', 'teens' => 'Cours et travail personnel à 15 ans, en moyenne'],
    'job_note' => ':job heures, c’est la semaine légale dans presque la moitié des pays.',
    'real' => 'Dans le monde réel',
    'finland' => 'En Finlande, à 15 ans, on étudie :least heures, moins que partout ailleurs, et on a plus de points à PISA que là où on étudie le plus : :most heures.',
    'finland_hy' => 'En Finlande, on étudie :least heures, moins que partout ailleurs, et on réussit bien à PISA.',

    'same' => 'Les mêmes 14 minutes',
    'same_sub' => 'Mei lit un texte deux fois. Ben le lit une fois et écrit ce dont il se souvient.',
    'same_sub_hy' => 'Mei lit un texte deux fois ; Ben, une fois, et il écrit ce qu’il a retenu.',
    'same_q' => 'Qui en sait le plus une semaine après ?',
    'who' => ['mei' => 'Mei', 'ben' => 'Ben', 'both' => 'Autant tous les deux'],
    'after' => ['now' => 'Après 5 minutes', 'later' => 'Une semaine après'],
    'same_says' => 'Relire gagne aujourd’hui. Se rappeler sans regarder gagne à la longue.',
    'same_says_hy' => 'Se rappeler sans regarder gagne à la longue.',

    'habits' => 'Tes heures sont-elles efficaces ?',
    'habits_sub' => 'Touche ce que tu fais presque toujours.',
    'skills' => ['thinking' => 'Pensée', 'research' => 'Recherche', 'communication' => 'Communication', 'social' => 'Compétences sociales', 'self' => 'Autogestion'],
    'do' => [
        'thinking' => ['Je me teste sans regarder', 'Je cherche le pourquoi, pas seulement le quoi'],
        'research' => ['Je compare deux sources', 'Je regarde qui le dit et quand'],
        'communication' => ['Je résume avec mes mots', 'Je demande ce que je ne comprends pas'],
        'social' => ['Je l’explique à quelqu’un', 'Je fais ma part dans le groupe'],
        'self' => ['Mon téléphone reste dans une autre pièce', 'Je décide quoi finir avant de commencer'],
    ],
    'approaches' => 'Ce sont les cinq approches de l’apprentissage.',

    'weak' => 'Ta prochaine étape : :skill',
    'weak_sub' => 'Choisis un changement pour cette semaine.',
    'all_done' => 'Tu fais déjà tout. Apprends-le à quelqu’un !',
    'all_done_hy' => 'Tu fais déjà tout : apprends-le à quelqu’un.',

    'free' => 'Autant en moins de temps',
    'free_sub' => 'Si tes révisions étaient aussi efficaces que celles de Ben, :study deviendraient :less.',
    'free_have' => 'Tu révises déjà comme Ben : ce que tu fais en :study prendrait :more à Mei.',
    'free_left' => ':n libres chaque semaine. Pour quoi faire ?',
    'free_left_hy' => ':n libres chaque semaine : pour quoi faire ?',
    'for' => ['sleep' => 'Dormir plus', 'sport' => 'Faire du sport', 'new' => 'Apprendre autre chose', 'friends' => 'Voir des amis'],

    'card' => 'Ta semaine',
    'rows' => ['hours' => 'Tu travailles', 'price' => 'Une heure', 'change' => 'Cette semaine', 'free' => 'Ton temps libre'],
    'ideas' => ['cost' => 'Coût d’opportunité', 'output' => 'Productivité', 'labour' => 'Productivité du travail'],
    'ideas_say' => [
        'cost' => 'L’heure que tu donnes à une chose, tu ne l’as plus pour une autre.',
        'output' => 'Ce que donne chaque heure. C’est elle qui enrichit un pays, pas les journées plus longues.',
        'output_hy' => 'Un pays s’enrichit avec ce que donne chaque heure.',
        'labour' => 'Ce que produit un travailleur par heure. À long terme, le niveau de vie d’un pays en dépend.',
        'labour_hy' => 'Ce que produit un travailleur par heure.',
    ],
    'year' => 'Une année d’études de plus augmente le salaire de :more en moyenne dans le monde.',
    'year_hy' => 'Une année d’études de plus augmente le salaire de :more en moyenne.',
    'yours' => 'Ton heure passerait de :price à :then.',
    'again' => 'Compter encore',

    'alt' => [
        'start' => 'Une fille étudie à son bureau, avec des livres, une horloge et des piles de zeds qui grandissent',
        'two' => 'Deux bureaux et deux horloges à la même heure : Mei lit son livre et Ben écrit sans regarder le sien',
        'free' => 'Deux amis jouent au foot dans le parc, à côté d’une horloge',
    ],
];
