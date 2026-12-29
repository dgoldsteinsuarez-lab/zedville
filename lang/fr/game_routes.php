<?php

// « Les routes du commerce » : un magasin commande un produit et il faut acheter ses éléments dans le monde entier (App\Support\TradeRoutes).
// _hy : ce que lit une classe hybride, dans ses deux langues, à la place du texte plus long.
return [
    'pick' => 'Que veux-tu fabriquer ?',
    'pick_sub' => 'Achète ses éléments dans le monde entier et fais-les arriver à temps.',
    'names' => ['lipstick' => 'Un rouge à lèvres', 'spread' => 'Une pâte à tartiner', 'jeans' => 'Un jean', 'phone' => 'Un téléphone'],

    // la commande
    'order' => 'Un magasin t’appelle',
    'want' => ['lipstick' => 'Il me faut :thousand rouges à lèvres', 'spread' => 'Il me faut :thousand pots de pâte à tartiner', 'jeans' => 'Il me faut :hundred jeans', 'phone' => 'Il me faut un nouveau téléphone'],
    'pays' => 'Il paie',
    'limit' => 'Délai',
    'factory' => ['lipstick' => 'Usine en Italie', 'spread' => 'Usine au Canada', 'jeans' => 'Tissu et couture au Bangladesh', 'phone' => 'Montage en Inde'],
    'you' => 'Tu achètes les éléments. Ce qui reste est pour toi.',
    'you_hy' => 'Achète les éléments : ce qui reste est pour toi.',
    'begin' => 'Commencer',

    // chaque élément
    'part' => 'Élément :n sur :all',
    'parts' => ['wax' => 'Cire de carnauba', 'red' => 'Rouge carmin', 'tube' => 'Tube en plastique', 'cocoa' => 'Cacao', 'sugar' => 'Sucre', 'nuts' => 'Noisettes', 'cotton' => 'Coton', 'dye' => 'Teinture bleue', 'zip' => 'Fermeture éclair', 'chip' => 'Puce', 'screen' => 'Écran', 'magnets' => 'Aimants'],
    'about' => [
        'wax' => 'Elle empêche le rouge à lèvres de fondre.', 'red' => 'Il vient d’un insecte qui vit sur les cactus.', 'tube' => 'C’est l’élément le plus cher.',
        'cocoa' => 'Il ne pousse que près de l’équateur, avec de la chaleur et beaucoup de pluie.', 'cocoa_hy' => 'Il ne pousse que près de l’équateur.', 'sugar' => 'C’est presque la moitié du pot !', 'nuts' => 'Elles lui donnent son goût.',
        'cotton' => 'Le Bangladesh achète presque tout le sien à d’autres pays.', 'cotton_hy' => 'Le Bangladesh achète presque tout le sien à l’étranger.', 'dye' => 'C’est de l’indigo, le bleu des jeans.', 'zip' => 'Regarde les lettres sur la tienne.',
        'chip' => 'C’est le cerveau du téléphone.', 'screen' => 'La Corée du Sud et la Chine les fabriquent presque tous.', 'magnets' => 'Ils font sonner et vibrer le téléphone.',
    ],
    'where' => 'Où achètes-tu ? Touche et compare.',
    'where_hy' => 'Touche un pays et compare.',
    'where_one' => 'Il n’y a qu’un endroit. Touche-le pour voir le trajet.',
    'where_one_hy' => 'Touche le pays pour voir le trajet.',
    'why' => [
        'wax' => ['BR' => 'Son palmier ne pousse qu’ici.'],
        'red' => ['PE' => 'Le premier producteur du monde.', 'MX' => 'Les Aztèques l’utilisaient déjà ici.', 'ES' => 'Le plus proche et le plus cher.'],
        'tube' => ['CN' => 'Le moins cher et le plus lointain.', 'TR' => 'Ni cher ni lointain.', 'DE' => 'Juste à côté, mais les salaires sont élevés.'],
        'cocoa' => ['CI' => 'Le pays qui en cultive le plus.', 'GH' => 'Son voisin, presque au même prix.', 'EC' => 'Un cacao très aromatique.'],
        'sugar' => ['BR' => 'Le pays qui vend le plus de sucre.', 'MX' => 'Plus près et plus rapide.'],
        'nuts' => ['TR' => 'Deux sur trois dans le monde viennent d’ici.', 'US' => 'Elles poussent presque toutes dans l’Oregon.', 'IT' => 'Celles du Piémont sont célèbres.'],
        'cotton' => ['BR' => 'Le pays qui vend le plus de coton.', 'BJ' => 'C’est ce que ce pays vend le plus.', 'IN' => 'C’est juste à côté.'],
        'dye' => ['CN' => 'De l’indigo fait en usine.', 'IN' => 'L’indigo d’une plante, comme autrefois.'],
        'zip' => ['CN' => 'La moins chère.', 'JP' => 'YKK les fabrique : est-ce écrit sur la tienne ?'],
        'chip' => ['KR' => 'Moins chère, mais un jour de plus.', 'TW' => 'Il en fabrique 7 sur 10 parmi les plus avancées.'],
        'screen' => ['CN' => 'Moins cher, mais un jour de plus.', 'KR' => 'Plus cher, mais il arrive plus tôt.'],
        'magnets' => ['CN' => 'Elle en fabrique 94 sur 100 dans le monde.', 'JP' => 'L’un des rares pays qui en fabriquent aussi.'],
    ],
    'buy' => 'Acheter',

    // toujours sous les yeux : l’argent et le calendrier
    'days' => ':n jours',
    'one_day' => '1 jour',
    'day' => 'Jour :n',
    'shop' => 'Le magasin paie',
    'left' => 'Pour toi',
    'arrives' => 'Arrivée',

    // tout est acheté
    'ready' => 'Tout est acheté !',
    'slowest' => 'Les éléments voyagent en même temps : il faut attendre le plus lent.',
    'change' => 'Touche un élément pour le changer.',
    'on_time' => 'Arrivée le jour :n, à temps.',
    'late' => ':n jours de retard : on te paie :less de moins.',
    'late_one' => 'Un jour de retard : on te paie :less de moins.',
    'cancel' => ':n jours de retard : le magasin n’en veut plus.',
    'send' => 'Passer la commande',

    // ce qui va mal
    'news' => 'Dernière minute !',
    'event' => ['lipstick' => 'Un navire bloque le canal de Suez !', 'spread' => 'Il gèle en Turquie !', 'jeans' => 'L’Inde arrête de vendre son coton !', 'phone' => 'La Chine demande un permis pour vendre des aimants !'],
    'event_say' => [
        'lipstick' => 'Tes tubes doivent faire le tour de l’Afrique : 12 jours de plus.', 'spread' => 'Un tiers des noisettes est perdu et leur prix monte dans le monde entier.',
        'jeans' => 'Elle le garde pour ses propres usines. Personne ne sait jusqu’à quand.', 'jeans_hy' => 'Personne ne sait jusqu’à quand.',
        'phone' => 'Le permis prend environ 45 jours, et ton téléphone a besoin d’un aimant à :one.', 'phone_hy' => 'Le permis prend environ 45 jours.',
    ],
    'safe' => [
        'lipstick' => 'Tes tubes ne passent pas par là. Acheter près t’a coûté plus cher, et aujourd’hui cela te protège.', 'lipstick_hy' => 'Tes tubes ne passent pas par là.',
        'jeans' => 'Ton coton ne vient pas d’Inde : il continue sa route.', 'phone' => 'Tes aimants viennent du Japon. Tu as payé :two de plus, et aujourd’hui ton téléphone avance.', 'phone_hy' => 'Tes aimants viennent du Japon.',
    ],
    'do' => 'Que fais-tu ?',
    'choices' => [
        'lipstick' => ['wait' => 'Attendre le navire', 'plane' => 'Envoyer les tubes par avion'], 'spread' => ['pay' => 'Payer le nouveau prix', 'fewer' => 'Mettre moins de noisettes'],
        'jeans' => ['wait' => 'Attendre l’Inde', 'recycled' => 'Utiliser du coton recyclé'], 'phone' => ['wait' => 'Attendre le permis', 'design' => 'Concevoir un téléphone sans aimants'],
    ],
    'buy_in' => ['BR' => 'Acheter au Brésil', 'JP' => 'Acheter au Japon', 'TR' => 'Acheter en Turquie', 'US' => 'Acheter aux États-Unis'],
    'unknown' => 'Quel jour ?',
    'then' => [
        'lipstick' => ['wait' => 'C’est le moins cher, mais le magasin n’attend pas.', 'switch' => 'C’est plus cher et cela arrive plus tôt.', 'plane' => 'L’avion passe au-dessus du problème : rapide, mais cher.'],
        'spread' => ['pay' => 'Tu gagnes moins, mais le goût est le même.', 'switch' => 'Là aussi, le prix a monté, mais moins.', 'fewer' => 'Aujourd’hui, tu gagnes plus. Si tes clients le remarquent, demain ils ne reviendront pas.', 'fewer_hy' => 'Aujourd’hui, tu gagnes plus, mais tes clients le remarqueront peut-être.'],
        'jeans' => ['wait' => 'Tu as eu de la chance : cela n’a duré qu’une semaine.', 'switch' => 'Plus de jours en mer, mais il arrive.', 'recycled' => 'Il est fait sur place, avec de vieux vêtements.'],
        'phone' => ['wait' => 'Tout le téléphone attend un élément à :one.', 'switch' => 'Seulement :two de plus, et le téléphone avance.', 'design' => 'Une bonne idée pour l’an prochain, pas pour aujourd’hui.'],
    ],
    'real' => [
        'lipstick' => 'En mars 2021, le navire Ever Given a bloqué le canal pendant six jours. Plus de 400 navires ont dû attendre.',
        'spread' => 'Il a gelé en Turquie en 2025. Les noisettes sont passées de 8 à 18 dollars le kilo. En 2026, le prix a de nouveau baissé.',
        'jeans' => 'L’Inde l’a fait le 5 mars 2012. Le Bangladesh lui achetait presque la moitié de son coton. Une semaine plus tard, elle en vendait de nouveau.',
        'phone' => 'En mai 2025, une usine de voitures Ford s’est arrêtée une semaine parce qu’elle n’avait plus d’aimants.',
    ],
    'watch' => 'Voir le trajet',

    // le trajet et ce qui reste
    'trip' => 'Ta commande est en route',
    'making' => 'L’usine travaille',
    'earn' => 'Tu gagnes :zeds !',
    'lose' => 'Tu perds :zeds',
    'rows' => ['pays' => 'Le magasin paie', 'late' => 'Pour le retard', 'work' => 'L’usine', 'parts' => 'Les éléments', 'event' => 'L’imprévu'],
    'best' => 'On pouvait gagner :zeds. Tu réessaies ?',
    'best_hy' => 'On pouvait gagner :zeds.',
    'most' => 'On ne pouvait pas gagner plus.',

    // un seul pays
    'alone' => ['lipstick' => 'Et si l’Italie faisait tout ?', 'spread' => 'Et si le Canada faisait tout ?', 'jeans' => 'Et si les États-Unis faisaient tout ?', 'phone' => 'Et si les États-Unis faisaient tout ?'],
    'ask' => ['time' => 'Combien de temps faudrait-il ?', 'money' => 'Combien cela coûterait-il ?'],
    'guess' => ['days' => '40 jours', 'months' => '4 mois', 'years' => '2 ans'],
    'world' => 'En achetant dans le monde entier',
    'only' => ['lipstick' => 'L’Italie seule', 'spread' => 'Le Canada seul', 'jeans' => 'Les États-Unis seuls', 'phone' => 'Les États-Unis seuls'],
    'time' => ['lipstick' => '4 mois', 'spread' => '6 ans', 'jeans' => '5 mois', 'phone' => 'plus de 3 ans'],
    'how' => [
        'lipstick' => 'Il faudrait élever les insectes, essayer une autre cire et fabriquer le moule des tubes.', 'lipstick_hy' => 'Il faudrait élever des insectes et fabriquer des moules.',
        'spread' => 'Le cacao aurait besoin d’une serre chauffée. Et un noisetier met six ans à donner des fruits.', 'spread_hy' => 'Le cacao aurait besoin d’une serre chauffée.',
        'jeans' => 'Le coton coûte la même chose au Texas. Ce qui est cher, c’est la couture : là-bas, on gagne beaucoup plus.', 'jeans_hy' => 'Ce qui est cher, c’est la couture : là-bas, on gagne beaucoup plus.',
        'phone' => 'Il faudrait construire de nouvelles usines. Rien que celle des puces prend 38 mois.', 'phone_hy' => 'Il faudrait construire de nouvelles usines.',
    ],
    'real_alone' => [
        'lipstick' => 'En 2009, un étudiant a fabriqué seul un grille-pain, du fer jusqu’au plastique. Il lui a fallu neuf mois et 1 187 livres. En magasin, il en coûtait 4.',
        'spread' => 'En 1776, l’économiste Adam Smith l’a dit à propos du vin : avec des serres, l’Écosse pourrait en faire aussi, mais il coûterait 30 fois plus cher.',
        'jeans' => 'Une usine de l’Oklahoma fabrique ses jeans sur place : chacun lui coûte plus de 66 dollars. Celui qu’elle fait coudre au Bangladesh, elle le vend 40.',
        'phone' => 'En 2025, un expert l’a calculé pour un iPhone fabriqué seulement aux États-Unis : 3 500 dollars au lieu de 1 000.',
    ],

    // ce qu’on retient
    'idea' => [
        'chain' => 'Bon marché et loin, ou cher et près ?', 'special' => 'Chaque pays vend ce qu’il fait le mieux', 'absolute' => 'Chaque pays vend ce qu’il fait le mieux',
        'labour' => 'Le coton coûte presque la même chose partout', 'comparative' => 'Le coton coûte presque la même chose partout', 'neck' => 'Un élément à :one peut bloquer un téléphone à :whole',
    ],
    'idea_say' => [
        'chain' => 'Beaucoup d’entreprises achètent à deux endroits, au cas où l’un ferait défaut.',
        'special' => 'Le Canada achète le cacao là où il pousse. Tout faire chez soi coûterait environ cinq fois plus cher.', 'special_hy' => 'Tout faire chez soi coûterait environ cinq fois plus cher.',
        'absolute' => 'Le Canada achète le cacao là où il pousse. Tout faire chez soi coûterait environ cinq fois plus cher.', 'absolute_hy' => 'Tout faire chez soi coûterait environ cinq fois plus cher.',
        'labour' => 'Ce qui change, c’est ce que gagnent les personnes qui cousent. Cela donne du travail au Bangladesh et des vêtements bon marché dans le monde entier, mais beaucoup de salaires sont très bas.', 'labour_hy' => 'Ce qui change, c’est ce que gagnent les personnes qui cousent.',
        'comparative' => 'Ce qui change, c’est ce que gagnent les personnes qui cousent. Cela donne du travail au Bangladesh et des vêtements bon marché dans le monde entier, mais beaucoup de salaires sont très bas.', 'comparative_hy' => 'Ce qui change, c’est ce que gagnent les personnes qui cousent.',
        'neck' => 'C’est pourquoi les entreprises cherchent plus d’un vendeur pour ce qui ne doit pas manquer.', 'neck_hy' => 'Il vaut donc mieux avoir plus d’un vendeur.',
    ],
    'term' => ['chain' => 'Chaîne d’approvisionnement', 'special' => 'Spécialisation', 'absolute' => 'Avantage absolu', 'labour' => 'Coût du travail', 'comparative' => 'Avantage comparatif', 'neck' => 'Goulot d’étranglement'],
    'term_say' => [
        'chain' => 'Tout le chemin d’un produit, de ses éléments jusqu’au magasin.', 'special' => 'Se consacrer à ce qu’on fait le mieux et acheter le reste.',
        'absolute' => 'Faire quelque chose avec moins de ressources que les autres.', 'labour' => 'Ce que coûtent les personnes qui font un produit.',
        'comparative' => 'Faire ce qui oblige à renoncer au moins de choses possible. Aux États-Unis, une heure de couture empêche de faire des choses qui valent plus.', 'comparative_hy' => 'Faire ce qui oblige à renoncer au moins de choses possible.',
        'neck' => 'Le point le plus étroit, qui freine tout le reste.',
    ],
    'other' => 'Un autre produit',
    'approx' => 'Les prix sont approximatifs.',

    'places' => ['BD' => 'Bangladesh', 'BJ' => 'Bénin', 'BR' => 'Brésil', 'CA' => 'Canada', 'CI' => 'Côte d’Ivoire', 'CN' => 'Chine', 'DE' => 'Allemagne', 'EC' => 'Équateur', 'ES' => 'Espagne', 'GH' => 'Ghana', 'IN' => 'Inde', 'IT' => 'Italie', 'JP' => 'Japon', 'KR' => 'Corée du Sud', 'MX' => 'Mexique', 'PE' => 'Pérou', 'TR' => 'Turquie', 'TW' => 'Taïwan', 'US' => 'États-Unis'],
    'alt' => [
        'call' => 'Une commerçante téléphone depuis son magasin aux étagères vides.', 'full' => 'Un livreur apporte les cartons et la commerçante fait la fête : le magasin est plein.', 'late' => 'Le magasin est toujours vide. Les clients demandent et la commerçante les regarde, à côté d’une horloge.',
        'suez' => 'Un énorme navire en travers du canal de Suez. Les autres attendent en file.', 'frost' => 'Une personne avec des noisettes dans les mains, entre des noisetiers couverts de glace.', 'cotton' => 'Un garde arrête une acheteuse. Derrière, un entrepôt plein de coton.',
        'magnet' => 'Une chaîne de montage à l’arrêt : il manque une pièce ronde aux téléphones et le carton est vide.', 'alone_lipstick' => 'Un garçon attend à côté d’un sablier, entre des cactus pleins d’insectes rouges.',
        'alone_spread' => 'Des cacaoyers dans une serre chauffée, au milieu de la neige.', 'alone_jeans' => 'Une personne coud seule un jean. L’étiquette indique 66 dollars.', 'alone_phone' => 'Une usine de téléphones en construction, avec des grues et une pelleteuse.',
    ],
];
