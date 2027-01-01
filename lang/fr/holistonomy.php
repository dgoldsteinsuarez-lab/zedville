<?php

// Holistonomy (HolistonomyController, App\Support\Dominoes): 26 chains of the economy as dominoes. Each chain has
// its name and when it happened, five dominoes and two other endings (what falls | why, in one short sentence), and
// one that doesn't fall.
return [
    'name' => 'Holistonomie',
    'sub' => 'L\'effet domino de l\'économie',
    'lead' => 'Dans l\'économie, tout est lié : un changement en provoque un autre.',
    'word' => 'Holistique + économie : regarder l\'ensemble, pas une seule pièce.',
    'parts' => [
        'world' => 'Le monde',
        'firms' => 'Entreprises et inventions',
        'choose' => 'Bien choisir',
        'future' => 'Penser à long terme',
        'city' => 'Vivre ensemble',
    ],
    'pick' => 'Choisis un sujet : tu verras un changement et ce qu\'il provoque.',
    'found' => 'Chaînes découvertes : :n sur :all',
    'groups' => [
        'food' => 'Alimentation et agriculture',
        'energy' => 'Énergie et transport',
        'tech' => 'Technologie et mode',
        'money' => 'Argent et gouvernement',
        'mining' => 'Mines',
    ],
    'next' => 'Qu\'est-ce que cela provoque ?',
    'yes' => 'Oui !',
    'later' => 'Cela arrive aussi, mais plus tard. Qu\'est-ce qui vient avant ?',
    'side' => 'Bien vu ! Cela arrive aussi.',
    'no' => 'Non, cela n\'arrive pas. Relis le dernier domino.',
    'done' => 'Tu as complété la chaîne !',
    'path' => 'Tout a commencé par « :a » et fini par « :b ».',
    'more' => 'Cela arrive aussi',
    'again' => 'Rejouer',
    'other' => 'Choisir autre chose',
    'case' => 'Le détective',
    'case_text' => 'Voici les deux dernières conséquences. Par quoi tout a-t-il commencé ?',
    'case_yes' => 'Affaire résolue ! Tout a commencé ici.',
    'case_no' => 'Non, ce n\'était pas ça. Essaie encore.',
    'case_see' => 'Voir la chaîne',
    'case_new' => 'Une autre affaire',
    'real' => 'La plupart de ces chaînes sont vraiment arrivées.',
    'chains' => [
        'gas' => [
            'name' => 'Gaz', 'when' => 'Europe, 2021-2022',
            'falls' => [
                ['Le gaz manque', 'Il en arrive moins de l\'étranger.'],
                ['L\'engrais coûte plus cher', 'On le fabrique avec du gaz.'],
                ['Les agriculteurs mettent moins d\'engrais', 'Il est trop cher pour eux.'],
                ['Il pousse moins de maïs et de blé', 'Les plantes ont besoin de cette nourriture.'],
                ['Le pain et la viande coûtent plus cher', 'Le blé donne le pain et le maïs nourrit les animaux.'],
            ],
            'also' => [
                ['Les sodas manquent de bulles', 'Leur CO₂ vient des usines d\'engrais.'],
                ['On sème plus de soja', 'Il n\'a presque pas besoin de cet engrais.'],
            ],
            'stays' => 'Le pain devient moins cher',
        ],
        'coffee' => [
            'name' => 'Café', 'when' => 'Brésil, juillet 2021',
            'falls' => [
                ['Le gel brûle les caféiers', 'Le café ne supporte pas la glace.'],
                ['L\'année suivante, il y a moins de café', 'Un caféier abîmé met des années à se remettre.'],
                ['Le café en grains coûte plus cher', 'On veut autant de café et il y en a moins.'],
                ['Ta tasse de café coûte plus cher', 'Le bar doit acheter ces grains.'],
                ['Certains passent au thé', 'Quand un prix monte, on cherche autre chose.'],
            ],
            'also' => [
                ['D\'autres pays du café gagnent plus', 'Ils vendent au nouveau prix, plus élevé.'],
                ['Même prix, moins de café dans le paquet', 'Cette astuce s\'appelle la réduflation.'],
            ],
            'stays' => 'Les bars offrent le café',
        ],
        'cocoa' => [
            'name' => 'Cacao', 'when' => 'Afrique de l\'Ouest, 2023-2024',
            'falls' => [
                ['La pluie et une maladie touchent les cacaoyers', 'La plus grande partie du cacao du monde pousse là-bas.'],
                ['La récolte est bien plus petite', 'Les arbres malades donnent moins de fruits.'],
                ['Le cacao atteint un prix record', 'Tous les chocolatiers veulent le peu qu\'il y a.'],
                ['Le chocolat coûte plus cher', 'Le cacao est son ingrédient principal.'],
                ['Les tablettes rapetissent', 'Les marques ne veulent pas trop augmenter le prix.'],
            ],
            'also' => [
                ['Plus de biscuit, moins de cacao', 'Le biscuit et les garnitures coûtent moins cher.'],
                ['On plante plus de cacaoyers', 'Dans quelques années, il y aura plus de cacao.'],
            ],
            'stays' => 'Le chocolat devient moins cher',
        ],
        'eggs' => [
            'name' => 'Œufs', 'when' => 'États-Unis, 2022-2023',
            'falls' => [
                ['La grippe aviaire arrive dans les élevages', 'Les oiseaux sauvages passent le virus aux poules.'],
                ['Il y a des millions de poules en moins', 'Les élevages doivent arrêter le virus.'],
                ['Il y a beaucoup moins d\'œufs', 'Une jeune poule met des mois à pondre.'],
                ['Les œufs coûtent beaucoup plus cher', 'Presque tout le monde continue d\'en acheter.'],
                ['Les gâteaux coûtent plus cher', 'Les pâtisseries mettent des œufs presque partout.'],
            ],
            'also' => [
                ['Des œufs arrivent d\'autres pays', 'Ceux du pays ne suffisent pas.'],
                ['On achète plus de légumes secs et de poulet', 'On cherche d\'autres protéines.'],
            ],
            'stays' => 'L\'omelette devient moins chère',
        ],
        'bees' => [
            'name' => 'Abeilles', 'when' => 'Partout dans le monde',
            'falls' => [
                ['Beaucoup d\'abeilles meurent', 'Pesticides, parasites et maladies leur font du mal.'],
                ['Moins de fleurs reçoivent du pollen', 'Les abeilles le portent de fleur en fleur.'],
                ['Amandiers et pommiers donnent moins', 'Une fleur sans pollen ne donne pas de fruit.'],
                ['Amandes et pommes coûtent plus cher', 'Il y en a moins pour tout le monde.'],
                ['La boisson à l\'amande coûte plus cher', 'On la fait avec des amandes.'],
            ],
            'also' => [
                ['Les agriculteurs louent des ruches', 'En Californie, des camions amènent les abeilles aux amandiers.'],
                ['Il y a moins de miel', 'Moins d\'abeilles font moins de miel.'],
            ],
            'stays' => 'Les fruits deviennent moins chers',
        ],
        'oil' => [
            'name' => 'Pétrole', 'when' => 'C\'est arrivé plusieurs fois',
            'falls' => [
                ['Le pétrole coûte plus cher', 'Les pays qui le produisent en sortent moins.'],
                ['L\'essence coûte plus cher', 'On la fait avec du pétrole.'],
                ['Transporter coûte plus cher', 'Camions, bateaux et avions brûlent du carburant.'],
                ['Presque tout coûte un peu plus cher', 'Ce que tu achètes a voyagé jusqu\'au magasin. C\'est l\'inflation.'],
                ['La banque centrale relève les taux d\'intérêt', 'Elle veut freiner l\'inflation.'],
            ],
            'also' => [
                ['Plus de gens prennent le bus', 'C\'est moins cher que la voiture.'],
                ['Les vols coûtent plus cher', 'Les avions volent avec du carburant tiré du pétrole.'],
            ],
            'stays' => 'Les colis voyagent gratuitement',
        ],
        'suez' => [
            'name' => 'Porte-conteneurs', 'when' => 'Canal de Suez, mars 2021',
            'falls' => [
                ['Un navire géant bloque le canal', 'Il reste coincé six jours.'],
                ['Des centaines de navires attendent', 'L\'autre route fait le tour de toute l\'Afrique.'],
                ['Tout arrive avec des semaines de retard', 'Le voyage est plus long et les conteneurs manquent.'],
                ['Meubles et vêtements manquent en magasin', 'Beaucoup viennent sur ces navires.'],
                ['Certains prix augmentent', 'Il y a moins à vendre et le transport a coûté plus.'],
            ],
            'also' => [
                ['Des usines s\'arrêtent', 'Elles attendent des pièces.'],
                ['Les compagnies maritimes gagnent plus', 'Elles font payer plus cher chaque conteneur.'],
            ],
            'stays' => 'Les magasins ont trop de jouets',
        ],
        'rhine' => [
            'name' => 'Fleuve', 'when' => 'Allemagne, 2018 et 2022',
            'falls' => [
                ['Le Rhin a très peu d\'eau', 'L\'été est très sec.'],
                ['Les bateaux ne chargent qu\'une partie', 'Trop pleins, ils touchent le fond.'],
                ['Transporter du carburant par le fleuve coûte plus', 'Il faut plus de voyages pour la même charge.'],
                ['L\'essence coûte plus cher dans le sud de l\'Allemagne', 'Il y arrive moins de carburant.'],
                ['Certaines usines produisent moins', 'Leurs matériaux n\'arrivent pas à temps.'],
            ],
            'also' => [
                ['La marchandise prend le train et le camion', 'Ils coûtent plus cher que le bateau.'],
                ['Des centrales produisent moins d\'électricité', 'Elles se refroidissent avec l\'eau du fleuve.'],
            ],
            'stays' => 'Les bateaux vont plus vite',
        ],
        'lithium' => [
            'name' => 'Lithium', 'when' => 'Imagine',
            'falls' => [
                ['On découvre une énorme mine de lithium', 'Les batteries ont besoin de ce métal.'],
                ['Des années plus tard, le lithium coûte moins cher', 'La mine est ouverte et il y en a beaucoup plus.'],
                ['Les batteries coûtent moins cher', 'Le lithium est une part importante de leur coût.'],
                ['Les voitures électriques coûtent moins cher', 'La batterie est l\'une de leurs pièces les plus chères.'],
                ['On achète moins d\'essence', 'Plus de gens roulent à l\'électrique.'],
            ],
            'also' => [
                ['La ville près de la mine grandit', 'Emplois et routes arrivent. Il faut protéger l\'eau.'],
                ['Du courant solaire même la nuit', 'Les batteries le gardent jusque-là.'],
            ],
            'stays' => 'Les batteries coûtent plus cher',
        ],
        'heat' => [
            'name' => 'Canicule', 'when' => 'Un été très chaud',
            'falls' => [
                ['Une canicule arrive', 'Des jours très chauds, pendant des semaines.'],
                ['Tout le monde allume la climatisation', 'Il fait trop chaud chez soi et dans les magasins.'],
                ['On utilise bien plus d\'électricité', 'Des millions d\'appareils marchent en même temps.'],
                ['L\'électricité coûte plus cher aux heures de pointe', 'Il faut démarrer des centrales plus chères.'],
                ['Certaines usines ralentissent', 'À ce prix, ça ne vaut pas la peine.'],
            ],
            'also' => [
                ['Les centrales nucléaires produisent moins', 'Les fleuves chauds les refroidissent mal (France, 2022).'],
                ['Ventilateurs et glaces en rupture de stock', 'Tout le monde veut se rafraîchir.'],
            ],
            'stays' => 'L\'électricité devient gratuite',
        ],
        'chips' => [
            'name' => 'Puces', 'when' => 'Partout dans le monde, 2021',
            'falls' => [
                ['La meilleure usine de puces s\'arrête', 'Un séisme ou une panne de courant suffit.'],
                ['Les puces manquent', 'Presque personne d\'autre ne sait les faire.'],
                ['On fabrique moins de voitures neuves', 'Une voiture contient des centaines de puces.'],
                ['Les voitures d\'occasion coûtent plus cher', 'Faute d\'en trouver une neuve, on en cherche une d\'occasion.'],
                ['Les familles attendent pour changer de voiture', 'Elles sont chères et mettent des mois à arriver.'],
            ],
            'also' => [
                ['Les consoles se revendent plus cher', 'Il y en a moins que d\'acheteurs.'],
                ['L\'IA coûte plus cher', 'Ses centres de données ont besoin de ces puces.'],
            ],
            'stays' => 'Il y a trop de voitures neuves',
        ],
        'shares' => [
            'name' => 'Actions', 'when' => 'Imagine',
            'falls' => [
                ['Le fondateur d\'une entreprise de puces s\'en va', 'C\'est lui qui unissait toutes les équipes.'],
                ['Les investisseurs commencent à douter', 'Qui va diriger l\'entreprise maintenant ?'],
                ['Les actions de l\'entreprise baissent', 'Leur prix montre ce que l\'entreprise devrait gagner.'],
                ['Les fonds d\'investissement valent moins', 'Ils possèdent une part de l\'entreprise.'],
                ['Certaines épargnes retraite diminuent', 'Cet argent est placé dans ces fonds.'],
            ],
            'also' => [
                ['Les fournisseurs demandent des contrats écrits', 'Avec le fondateur, la parole suffisait.'],
                ['Les clients de l\'entreprise conçoivent leurs propres puces', 'Ils ne veulent pas dépendre d\'elle.'],
            ],
            'stays' => 'Les actions de l\'entreprise atteignent un record',
        ],
        'ai' => [
            'name' => 'Intelligence artificielle', 'when' => 'Aujourd\'hui',
            'falls' => [
                ['Une IA fait en minutes le travail de plusieurs jours', 'Elle a appris de millions de textes.'],
                ['Il faut moins de monde pour ces tâches', 'La machine en fait une partie.'],
                ['Les entreprises cherchent des gens qui savent vérifier l\'IA', 'Elle fait des erreurs.'],
                ['Plus de gens suivent des formations', 'Ils se préparent aux nouveaux emplois.'],
                ['De nouveaux métiers apparaissent', 'Chaque technologie en apporte.'],
            ],
            'also' => [
                ['Traduire coûte moins cher', 'Cela prend beaucoup moins de temps.'],
                ['Les centres de données consomment plus', 'Ils tournent jour et nuit.'],
            ],
            'stays' => 'Plus personne n\'a besoin d\'étudier',
        ],
        'trainers' => [
            'name' => 'Baskets', 'when' => 'Sur ton téléphone',
            'falls' => [
                ['Une célébrité porte ces baskets', 'Des millions de personnes la suivent.'],
                ['Les baskets deviennent virales', 'Les réseaux répandent une mode en quelques jours.'],
                ['Les baskets sont épuisées', 'La marque en a fait autant que d\'habitude.'],
                ['Elles se revendent au double du prix', 'Il y a plus d\'acheteurs que de paires.'],
                ['La marque en fabrique beaucoup plus', 'Mais les usines mettent des mois.'],
            ],
            'also' => [
                ['Des contrefaçons et des arnaques apparaissent', 'Certains profitent de la précipitation.'],
                ['Les baskets finissent en solde', 'La mode est passée et il reste des paires.'],
            ],
            'stays' => 'La marque offre les baskets',
        ],
        'cotton' => [
            'name' => 'Coton', 'when' => 'Quand il ne pleut pas',
            'falls' => [
                ['La sécheresse abîme le coton', 'Le coton a besoin de beaucoup d\'eau.'],
                ['Le coton coûte plus cher', 'Il y en a moins.'],
                ['T-shirts et jeans coûtent plus cher', 'Ils sont en coton.'],
                ['Les marques utilisent plus de polyester', 'Il est moins cher et ne pousse pas dans les champs.'],
                ['Il faut plus de pétrole', 'Le polyester vient du pétrole.'],
            ],
            'also' => [
                ['On vend plus de vêtements d\'occasion', 'Ils coûtent moins cher.'],
                ['D\'autres pays plantent du coton', 'En un an, son prix baisse.'],
            ],
            'stays' => 'Les jeans deviennent moins chers',
        ],
        'rates' => [
            'name' => 'Taux d\'intérêt', 'when' => 'Quand les prix montent trop vite',
            'falls' => [
                ['La banque centrale relève les taux d\'intérêt', 'Elle veut freiner l\'inflation.'],
                ['Prêts et crédits immobiliers coûtent plus', 'Les banques prêtent à un taux plus élevé.'],
                ['On vend moins de logements et de voitures', 'Les mensualités sont trop élevées pour beaucoup.'],
                ['On construit moins de logements', 'Les entreprises vendent moins et embauchent moins.'],
                ['L\'inflation ralentit', 'On dépense moins, donc les prix montent moins vite.'],
            ],
            'also' => [
                ['Les épargnants gagnent plus d\'intérêts', 'La banque paie plus pour leur argent.'],
                ['La monnaie devient plus forte', 'Elle attire l\'argent de l\'étranger.'],
            ],
            'stays' => 'Les prêts deviennent moins chers',
        ],
        'zed' => [
            'name' => 'Le zed', 'when' => 'Zedland',
            'falls' => [
                ['Le zed vaut moins face aux autres monnaies', 'Par exemple, parce que les taux d\'intérêt baissent.'],
                ['Téléphones et carburant importés coûtent plus', 'On les paie en monnaie étrangère.'],
                ['Les magasins augmentent le prix de ces produits', 'Eux aussi les paient plus cher.'],
                ['Zedland est moins chère pour les touristes', 'Avec leur argent, ils achètent plus de zeds.'],
                ['Les hôtels se remplissent et embauchent', 'Plus de touristes viennent.'],
            ],
            'also' => [
                ['Zedland vend plus à l\'étranger', 'Là-bas, ses produits sont moins chers.'],
                ['Voyager à l\'étranger coûte plus cher', 'Là-bas, tes zeds achètent moins.'],
            ],
            'stays' => 'Les téléphones importés coûtent moins cher',
        ],
        'sugar' => [
            'name' => 'Sodas', 'when' => 'Royaume-Uni, 2018',
            'falls' => [
                ['Une taxe sur les boissons très sucrées', 'Le gouvernement veut qu\'on prenne moins de sucre.'],
                ['Ces boissons coûtent plus cher', 'Le fabricant ajoute la taxe au prix.'],
                ['Les gens achètent moins de sodas', 'Quand le prix augmente, on achète moins.'],
                ['Les fabricants enlèvent du sucre', 'Avec moins de sucre, ils ne paient pas la taxe.'],
                ['Les gens prennent moins de sucre', 'Les mêmes boissons en contiennent moins.'],
            ],
            'also' => [
                ['La taxe paie du sport à l\'école', 'L\'argent est pour tout le monde.'],
                ['L\'eau et les boissons sans sucre se vendent mieux', 'Elles ne paient pas la taxe.'],
            ],
            'stays' => 'Les sodas sucrés deviennent moins chers',
        ],
        'wage' => [
            'name' => 'Salaire minimum', 'when' => 'Dans beaucoup de pays',
            'falls' => [
                ['Le salaire minimum augmente', 'Le plus petit salaire doit suffire pour vivre.'],
                ['Chaque employé coûte plus cher à l\'entreprise', 'Elle paie plus ceux qui touchaient le minimum.'],
                ['Certains restaurants augmentent leurs prix', 'Leurs clients paient une partie du coût.'],
                ['D\'autres restaurants installent des écrans pour commander', 'Il faut moins de monde pour le même travail.'],
                ['Les magasins vendent plus', 'Ceux qui touchent le minimum ont plus à dépenser.'],
            ],
            'also' => [
                ['Certaines petites entreprises embauchent moins', 'Elles ne peuvent pas payer plus.'],
                ['On change moins souvent de travail', 'On est plus content de son salaire.'],
            ],
            'stays' => 'Les entreprises paient moins leurs employés',
        ],
        'wheat' => [
            'name' => 'Blé', 'when' => 'Ukraine, 2022',
            'falls' => [
                ['La guerre bloque les ports', 'Le blé partait en bateau.'],
                ['Beaucoup moins de blé arrive dans le monde', 'Il ne peut pas sortir du pays.'],
                ['Le blé coûte plus cher partout', 'Beaucoup de pays l\'achetaient là-bas.'],
                ['Le pain et les pâtes coûtent plus cher', 'Ils sont faits avec du blé.'],
                ['Des familles n\'ont plus assez pour manger', 'Dans les pays pauvres, la nourriture prend presque tout leur argent.'],
            ],
            'also' => [
                ['D\'autres pays du blé gagnent plus', 'Ils vendent au nouveau prix, plus élevé.'],
                ['Des gouvernements aident à payer le pain', 'Ils dépensent plus de leur budget.'],
            ],
            'stays' => 'Les pâtes deviennent moins chères',
        ],
        'washers' => [
            'name' => 'Lave-linge', 'when' => 'États-Unis, 2018',
            'falls' => [
                ['Une taxe sur les lave-linge étrangers', 'Un droit de douane est une taxe sur ce qui vient d\'autres pays.'],
                ['Les lave-linge étrangers coûtent plus cher', 'Le magasin paie la taxe et l\'ajoute au prix.'],
                ['Ceux qui sont fabriqués dans le pays coûtent aussi plus cher', 'Avec moins de concurrence, leurs usines peuvent vendre plus cher.'],
                ['Même les sèche-linge coûtent plus cher', 'On les vend avec les lave-linge.'],
                ['Chaque nouvel emploi coûte une fortune', 'Environ 1 800 emplois, et près de 815 000 dollars par an pour chacun, payés par les acheteurs.'],
            ],
            'also' => [
                ['Les usines embauchent', 'Elles vendent plus de machines fabriquées dans le pays.'],
                ['L\'État reçoit plus d\'argent', 'La taxe se paie à la frontière.'],
            ],
            'stays' => 'Les lave-linge coûtent moins cher',
        ],
        'copper' => [
            'name' => 'Mine de cuivre', 'when' => 'Panama, novembre 2023',
            'falls' => [
                ['Une grande mine de cuivre ferme', 'La Cour suprême juge son contrat contraire à la Constitution.'],
                ['Des milliers de personnes perdent leur emploi', 'La mine et ses fournisseurs en faisaient travailler environ 40 000.'],
                ['Le Panama vend beaucoup moins aux autres pays', 'La mine représentait 5 % de toute son économie.'],
                ['La note de crédit du pays baisse', 'Moins d\'impôts rentrent et les prêteurs doutent davantage.'],
                ['Emprunter coûte plus cher au pays', 'Les prêteurs demandent plus d\'intérêts.'],
            ],
            'also' => [
                ['Les fonderies se disputent le cuivre', 'Certaines, en Chine, produisent moins (2024).'],
                ['Les magasins du coin vendent moins', 'Les mineurs étaient leurs clients.'],
            ],
            'stays' => 'Plus d\'impôts rentrent',
        ],
        'strike' => [
            'name' => 'Grève des mineurs', 'when' => 'Chili, 2017',
            'falls' => [
                ['Grève dans la plus grande mine de cuivre du monde', 'Ouvriers et entreprise ne sont pas d\'accord sur le salaire.'],
                ['La mine s\'arrête', 'Personne ne sort le cuivre.'],
                ['Le cuivre coûte plus cher', 'Les acheteurs ont peur d\'en manquer.'],
                ['L\'économie du Chili ne progresse presque plus', 'Le cuivre est ce qu\'il vend le plus à l\'étranger.'],
                ['L\'entreprise et les travailleurs perdent de l\'argent', 'Au bout de 43 jours, ils reprennent avec l\'ancien contrat.'],
            ],
            'also' => [
                ['Le prix rebaisse vite', 'Il y avait beaucoup de cuivre dans les entrepôts.'],
                ['D\'autres mines de cuivre gagnent plus', 'Elles vendent au nouveau prix, plus élevé.'],
            ],
            'stays' => 'La mine travaille plus vite',
        ],
        'iron' => [
            'name' => 'Fer', 'when' => 'Brésil, janvier 2019',
            'falls' => [
                ['Le barrage d\'une mine de fer se rompt', 'Plus de 270 personnes meurent. C\'était un type de barrage bon marché et moins sûr.'],
                ['Le gouvernement interdit ces barrages', 'L\'entreprise doit arrêter plusieurs mines.'],
                ['Beaucoup moins de fer sort du Brésil', 'L\'entreprise était le premier producteur du monde.'],
                ['Le fer coûte beaucoup plus cher', 'De 70 à plus de 120 dollars la tonne.'],
                ['Les mines d\'Australie gagnent plus', 'Elles vendent le même fer plus cher.'],
            ],
            'also' => [
                ['Les aciéries gagnent moins', 'Leur matière principale coûte plus cher.'],
                ['L\'entreprise paie les dégâts', 'Environ 7 milliards de dollars (2021).'],
            ],
            'stays' => 'Le fer devient moins cher',
        ],
        'ecar' => [
            'name' => 'Voitures électriques', 'when' => 'Partout dans le monde, 2021-2023',
            'falls' => [
                ['On vend bien plus de voitures électriques', 'Beaucoup de gouvernements aident à les acheter.'],
                ['Les usines de batteries veulent plus de lithium', 'Ouvrir une nouvelle mine prend des années.'],
                ['Le lithium coûte dix fois plus cher', 'Tous veulent le peu qu\'il y a.'],
                ['De nouvelles mines ouvrent', 'À ce prix, le lithium rapporte beaucoup.'],
                ['Le prix du lithium chute de presque 90 %', 'Tout le nouveau lithium arrive en même temps.'],
            ],
            'also' => [
                ['Les batteries coûtent plus cher', 'Pour la première fois depuis 2010 (2022).'],
                ['Des mines ferment', 'À ce prix, elles perdent de l\'argent (2024).'],
            ],
            'stays' => 'Personne ne veut de lithium',
        ],
        'magnets' => [
            'name' => 'Aimants', 'when' => 'Suède, janvier 2023',
            'falls' => [
                ['On découvre des terres rares en Suède', 'Elles servent aux aimants des voitures électriques et des éoliennes.'],
                ['La mine prendra 10 à 15 ans', 'D\'abord viennent les études et les permis.'],
                ['L\'Europe achète encore à la Chine', 'La Chine fabrique plus de 90 % de ces aimants.'],
                ['La Chine vend beaucoup moins d\'aimants', 'Depuis avril 2025, il faut un permis.'],
                ['Des usines de voitures s\'arrêtent', 'Chaque voiture contient beaucoup de petits aimants.'],
            ],
            'also' => [
                ['Une loi européenne accélère certaines mines', 'Leurs permis prennent environ deux ans (2024).'],
                ['De nouvelles usines en Europe et aux États-Unis', 'Elles coûtent plus, mais dépendent moins de la Chine.'],
            ],
            'stays' => 'L\'Europe vend ses aimants à la Chine',
        ],
    ],
];
