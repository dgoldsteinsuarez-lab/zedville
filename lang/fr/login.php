<?php

return [
    'title' => "Connexion · Zedville",
    'what_is' => "Qu'est-ce que Zedville ?",
    'language' => "Langue",
    'hello' => "Bonjour, citoyen(ne) !",
    'welcome' => "Bienvenue à Zedville !",
    'intro' => "Le soleil brille et ta ville s'active. Connecte-toi et fais ton prochain choix.",
    'skyline' => "Les toits de Zedville : le palais de justice, la mairie et la bibliothèque",

    'email' => "Adresse e-mail",
    'email_placeholder' => "toi@ecole.fr",
    'password' => "Mot de passe",
    'password_placeholder' => "Ton mot de passe",
    'show_password' => "Afficher le mot de passe",
    'hide_password' => "Masquer le mot de passe",
    'remember' => "Se souvenir de moi",
    'forgot' => "Mot de passe oublié ?",
    'submit' => "Se connecter",
    'new' => "Pas encore de compte ?",
    'create_account' => "Créer un compte",

    // the levels, right after the picture (auth/partials/login-levels, 2026-11-15)
    'levels' => [
        'link' => "Les niveaux",
        'kicker' => "Les niveaux",
        'title' => "Cinq niveaux : un par année, de la 5e à la terminale",
        'lead' => "On peut commencer en 5e avec le niveau Junior, mais nous conseillons de commencer en 3e avec le niveau Rookie et de monter d'un niveau chaque année. À chaque niveau, ce que l'élève fait de son salaire change, et chaque niveau se termine par un examen final sur ce que l'élève y a appris.",
        'step' => "Niveau :n",
        'turn' => "1 mois de classe = :months mois à Zedville",
        'items' => [
            'junior' => [
                'name' => "Junior",
                'grades' => "5e et 4e (12 à 14 ans)",
                'goal' => "Apprend à se servir de son argent",
                'points' => [
                    "Son premier salaire, avec son bulletin de paie, et son compte à la banque de la ville.",
                    "Une première idée de la règle 50/30/20 : besoins, envies et épargne.",
                    "Dépenser pour ses envies avec un budget, envoyer de l'argent à un camarade, repérer sur son relevé les opérations qui n'auraient pas dû y être et faire un don chaque mois à une association.",
                    "Des activités courtes et concrètes pour comprendre l'argent.",
                ],
            ],
            'rookie' => [
                'name' => "Rookie",
                'grades' => "3e (14 à 15 ans)",
                'goal' => "Répartit son salaire avec la règle 50/30/20",
                'points' => [
                    "Un budget : besoins, envies et épargne.",
                    "Son épargne de précaution, avec 20\u{00A0}% de chaque salaire.",
                    "Les factures, les courses au supermarché avec le ticket de caisse, et le relevé bancaire.",
                    "L'intérêt simple, et comparer les prix au kilo pour mieux acheter.",
                ],
            ],
            'intermediate' => [
                'name' => "Intermédiaire",
                'grades' => "Seconde (15 à 16 ans)",
                'goal' => "Couvre l'essentiel et épargne tout ce qu'il peut",
                'points' => [
                    "Adieu la règle 50/30/20 : chaque élève décide combien il épargne.",
                    "L'assurance arrive : une assurance santé avec franchise et ticket modérateur.",
                    "Les prix montent, mais pas le salaire : l'inflation dans ses propres courses.",
                    "Des imprévus, des fraudes, une deuxième banque, les intérêts composés et son premier impôt, prélevé à la source sur son bulletin de paie.",
                ],
            ],
            'advance' => [
                'name' => "Avancé",
                'grades' => "Première (16 à 17 ans)",
                'goal' => "Fait fructifier son épargne",
                'points' => [
                    "Il emprunte, utilise une carte de crédit et choisit son assurance santé.",
                    "Les dépôts à terme, le taux d'intérêt réel et ce que vaut son argent avec l'inflation.",
                    "L'offre et la demande, les taux de change et le rôle de la banque centrale.",
                ],
            ],
            'economist' => [
                'name' => "Advance Economist",
                'grades' => "Terminale (17 à 18 ans)",
                'goal' => "Comprend l'économie de la ville",
                'points' => [
                    "En une année scolaire, :years ans passent dans la ville.",
                    "L'inflation, la banque centrale, les taux de change, l'offre et la demande, en profondeur.",
                    "Pour les élèves qui étudient l'économie : il complète le cours, il ne le remplace pas.",
                ],
            ],
        ],
        // [icon, title, text]
        'ideas' => [
            ["🍲", "À feu doux, comme un pot-au-feu", "Gérer son argent ne s'apprend pas en un cours. Chaque mois, l'élève touche son salaire, paie ses factures et prend des décisions ; en voyant son compte changer de mois en mois, ce qu'il apprend mijote lentement et reste."],
            ["🚀", "L'obligatoire, et bien plus", "Chaque mois, il y a peu d'activités obligatoires, adaptées au temps que choisit l'établissement, dès une demi-heure par mois. Ceux qui veulent en apprendre plus en ont beaucoup d'autres : les bibliothèques de tous les niveaux, la Fabrique de monnaie et les exercices de l'Académie."],
            ["🎯", "PISA, un plus", "Le but est la culture financière, pas un examen. Malgré tout, à la fin du niveau Rookie, l'élève est prêt pour les questions PISA jusqu'au niveau 3 sur 5, au-dessus du niveau 2, que l'OCDE considère comme le niveau de base."],
            ["📈", "Et de l'économie aux niveaux supérieurs", "Les niveaux Avancé et Advance Economist abordent des thèmes du cours d'économie, comme l'inflation, la banque centrale ou l'offre et la demande. Ils le complètent ; ils ne le remplacent pas."],
        ],
    ],

    'about' => [
        'title' => "Une ville virtuelle où les élèves apprennent à gérer l'argent de la vraie vie.",
        'lead' => "Zedville est une <b>plateforme d'éducation financière pour les établissements scolaires</b>. Son idée centrale : au lieu de subventionner l'école et de la rendre gratuite, la mairie de Zedville donne à chaque élève l'argent que coûte son éducation, et c'est l'élève qui le gère. Chaque mois, il touche un <b>salaire en zeds</b>, ouvre son compte bancaire et paie avec ses frais de scolarité, son loyer et ses factures ; il fait aussi ses achats, épargne, investit et participe à la vie de la ville. <b>Aucun argent réel n'est utilisé</b> : les erreurs ne coûtent rien, et ce qu'on apprend reste pour la vie.",
        'students' => [
            'label' => "Pour les élèves",
            'title' => "Apprendre en le vivant",
            'items' => [
                "Prévois un budget mensuel avec ton propre salaire.",
                "Distingue tes besoins de tes envies et achète malin.",
                "Épargne pour les imprévus et pour tes projets.",
                "Comprends les relevés bancaires, les intérêts et l'investissement.",
                "Vote, fais des propositions et des dons pour ta communauté.",
            ],
        ],
        'teachers' => [
            'label' => "Pour les enseignants",
            'title' => "Accompagner chaque étape",
            'items' => [
                "Attribuer des activités et suivre la progression de chaque élève.",
                "Un programme par niveaux, de Junior à Advance Economist.",
                "Des exercices de culture financière dans le style de PISA.",
                "Le pilote automatique fait tourner la ville pendant les vacances scolaires.",
            ],
        ],
        'schools' => [
            'label' => "Pour les établissements",
            'title' => "Conçu pour la classe",
            'items' => [
                "Une solution clé en main pour intégrer l'éducation financière à l'emploi du temps.",
                "Disponible en anglais, espagnol, français et allemand.",
                "Sûr et confidentiel : identifiants citoyens, pseudos et aucun argent réel.",
                "Des examens de fin d'année comme preuve des apprentissages.",
            ],
        ],
        'steps' => [
            ["S'inscrire", "Inscris-toi avec ton établissement et reçois ton identifiant citoyen."],
            ["Devenir citoyen", "Ouvre ton compte bancaire et fais verser ton salaire dessus."],
            ["Vivre ton mois", "Paie tes factures, fais tes achats, épargne et prends des décisions."],
            ["Progresser pour de vrai", "Chaque choix t'apprend comment fonctionne la vie d'adulte."],
        ],
        'band' => "À 18 ans, tu sauras déjà gérer ton argent, payer tes factures et prendre de bonnes décisions financières.",
        'bring' => "Faire venir Zedville dans votre établissement",
        'login' => "Se connecter ↑",
        'footer' => "Des compétences financières pour ton avenir",
        'register' => "S'inscrire",
        'contact' => "Contact",
        'home' => "Accueil",
    ],

    // the contact page (resources/views/cms/contact.blade.php)
    'contact_page' => [
        'title' => 'Écrivez-nous',
        'text' => 'Vous souhaitez faire venir Zedville dans votre établissement ou vous avez une question ? Écrivez-nous, nous vous répondrons par e-mail.',
        'button' => 'Écrire un e-mail',
        'soon' => 'Notre adresse sera bientôt publiée ici.',
        'student' => 'Tu es élève ? Demande d\'abord à ton tuteur.',
    ],

    // back on the log-in page after sending an expired form (App\Exceptions\Handler::pageExpired)
    'page_expired' => 'La page avait expiré : la session se ferme après un moment sans activité. Reconnecte-toi.',
];
