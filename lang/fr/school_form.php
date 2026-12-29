<?php

// See lang/en/school_form.php.
return [
    'title' => "Zedville dans votre établissement",
    'lead' => "Dites-nous comment vos classes utiliseront Zedville, et nous le préparerons pour vous.",
    'lead_change' => "Vous pourrez modifier vos réponses plus tard avec ce même lien.",
    'steps' => ['school' => "Votre établissement", 'classes' => "Vos classes", 'send' => "Envoyer"],
    'next' => "Suivant",
    'back' => "Retour",
    'send' => "Envoyer les réponses",
    'choose' => "Choisissez",
    'optional' => "facultatif",

    'school' => [
        'name' => "Nom de l'établissement",
        'city' => "Ville",
        'country' => "Pays",
        'timezone' => "Fuseau horaire",
        'start_month' => "Premier mois de l'année scolaire",
        'end_month' => "Dernier mois de l'année scolaire",
        'holidays' => "Vacances pendant l'année scolaire",
        'holidays_help' => "Ces jours-là, Zedville ne donne aucune activité. Inutile d'indiquer les grandes vacances, entre deux années scolaires.",
        'holiday_name' => "Nom",
        'holiday_first' => "Premier jour sans cours",
        'holiday_last' => "Dernier jour sans cours",
        'holiday_add' => "Ajouter des vacances",
        'holiday_remove' => "Retirer ces vacances",
        // written by the school as it calls them; these are only suggested
        'holiday_names' => ["Vacances de la Toussaint", "Vacances de Noël", "Vacances d'hiver", "Vacances de printemps", "Vacances de Pâques", "Pont de l'Ascension", "Aïd el-Fitr", "Aïd el-Adha", "Nouvel An lunaire", "Diwali"],
        'domain' => "E-mail des élèves : après le @",
        'domain_example' => "Par exemple, moncollege.org",
        'no_domain' => "Nos élèves n'ont pas d'e-mail de l'établissement",
        'contact_name' => "Personne à contacter",
        'contact_email' => "E-mail de contact",
    ],

    'class' => "Classe :n",
    'classes' => [
        'name' => "Nom de la classe",
        'name_example' => "Par exemple, 3e B",
        'level' => "Niveau dans Zedville",
        'students' => "Nombre d'élèves",
        'first' => "Commence en",
        'minutes' => "Temps pour Zedville chaque mois",
        'minutes_more' => "Combien de minutes par mois ?",
        'years' => "Combien d'années au niveau Rookie ?",
        'language' => "Langue de Zedville",
        'language_level' => "Niveau des textes",
        'switch' => "Les élèves peuvent-ils changer de langue ?",
        'tutor_name' => "Enseignant ou enseignante responsable",
        'tutor_email' => "Son e-mail",
        'add' => "Ajouter une classe",
        'add_help' => "Les réponses de la dernière sont copiées : changez seulement ce qui est différent.",
        'remove' => "Retirer",
    ],
    'options' => [
        'level' => ":name (:from à :to ans)",
        'advise' => "Nous ne savons pas : conseillez-nous",
        'minutes' => [
            30 => "30 minutes : une séance",
            45 => "45 minutes : deux séances",
            60 => "60 minutes : trois séances",
            'more' => "Plus de 60 minutes",
        ],
        'minutes_n' => ":n minutes",
        'years' => [
            'one' => "Une année scolaire",
            'two' => "Deux années : la première",
            'second' => "Deux années : la seconde",
        ],
        'years_help' => "Sur une année, la classe se prépare aussi à PISA. Sur deux, elle le fait la seconde.",
        'language_level' => [
            'standard' => "Langue maternelle",
            'beginner' => "Élémentaire (A2/B1)",
            'hybrid' => "Mélangé avec l'anglais",
        ],
        'language_level_help' => [
            'standard' => "Les textes normaux.",
            'beginner' => "Mots simples et phrases courtes.",
            'hybrid' => "Pour ceux qui connaissent peu la langue.",
        ],
        'switch' => [
            'yes' => "Oui",
            'no' => "Non, seulement cette langue",
        ],
    ],

    // before choosing the time, and what the page says about the answers (App\Models\SchoolForm::shortOfTime)
    'tips' => [
        'time' => ['title' => 'Le temps', 'text' => 'Le minimum est de 30 minutes par mois. Le premier mois, il en faut environ 15 de plus : les élèves ouvrent leur compte.'],
        'day' => ['title' => 'Le jour', 'text' => 'Après le 7 du mois : le salaire arrive le 6 et les factures sont payées le 7.'],
        'pisa' => ['title' => 'Une seule année de Rookie ?', 'text' => 'Choisissez au moins 45 minutes par mois. Zedville prépare à PISA, mais ne peut pas promettre un résultat.'],
    ],
    'advice' => [
        'short' => 'Avec une seule année de Rookie, nous recommandons au moins 45 minutes par mois : avec 30, on n’a pas le temps de voir tout ce que PISA demande.',
        'change' => 'Passer à 45 minutes',
        'good' => 'Très bien : dans ce temps, la classe peut se préparer à PISA, avec les maths nécessaires.',
        'two' => 'Très bien : sur deux années, 30 minutes par mois suffisent. La seconde prépare à PISA.',
    ],

    // see lang/en/school_form.php
    'mood' => "Zedville peut-il demander aux élèves comment ils se sentent ?",
    'moods' => [
        'class' => "Oui : chaque élève voit ses réponses, et la classe seulement des pourcentages",
        'tutor' => "Oui, et leurs enseignants voient chaque réponse",
        'off' => "Non",
    ],
    'moods_help' => [
        'class' => "Répondre est toujours facultatif.",
        'tutor' => "Répondre est toujours facultatif. L'établissement a besoin du consentement écrit des familles : nous vous donnons la feuille prête à imprimer. C'est ce que nous recommandons.",
        'off' => "La question n'apparaît pas.",
    ],

    // les placements, dès l'Intermédiaire (App\Services\Investments)
    'investments' => "Permettre aux élèves de s'exercer à investir, dès le niveau Intermédiaire",
    'investments_help' => "Avec des entreprises inventées et l'argent de Zedville. Vous pouvez l'arrêter quand vous voulez.",
    'yes' => "Oui",
    'no' => "Non",

    'notes' => "Y a-t-il autre chose que nous devrions savoir ?",
    'notes_help' => "Par exemple : deux élèves qui ont besoin d'une autre langue.",
    'privacy' => "N'écrivez le nom d'aucun élève. Ces réponses servent uniquement à préparer Zedville dans votre établissement.",

    'thanks' => "Merci ! Nous avons bien reçu vos réponses.",
    'thanks_text' => "Nous allons préparer Zedville et nous vous écrirons. D'ici là, vous pouvez modifier vos réponses ici.",
    'change' => "Modifier les réponses",
    'ready' => "Zedville est prêt dans votre établissement",
    'closed' => "Ce formulaire est fermé",
    'write_us' => "Pour changer quelque chose, écrivez-nous :",
    'your_answers' => "Vos réponses",

    'contract' => [
        'note' => "Après l'envoi, vous verrez le contrat sur les données des élèves. La personne qui peut signer pour l'établissement le signe, normalement la direction.",
        'title' => "Encore une étape : signer le contrat",
        'text' => "Le droit européen demande un contrat sur les données des élèves avant de commencer. La personne qui peut signer pour l'établissement, normalement la direction, le fait ici.",
        'sign' => "Lire et signer",
        'send' => "Une autre personne signe ? Envoyez-lui ce message :",
        'copy' => "Copier le message",
        'copied' => "Copié",
        'signed' => "Le contrat est signé",
        'signed_text' => "Vous y trouverez aussi la lettre pour les familles, prête à imprimer.",
        'open' => "Contrat et lettre",
    ],

    'errors' => [
        'intro' => "Revoyez ces réponses :",
        'missing' => ":attribute : il manque la réponse.",
        'email' => ":attribute : cette adresse n'est pas correcte.",
        'domain' => "Écrivez seulement le domaine de votre établissement, ce qui suit le @. Par exemple, moncollege.org.",
        'everyones' => "Tout le monde peut avoir une adresse :domain : elle ne montre pas qu'un élève est de votre établissement. Si vos élèves n'ont pas d'e-mail scolaire, cochez la case.",
        'distinct' => "Deux classes ont le même nom.",
        'check' => ":attribute : vérifiez cette réponse.",
    ],

    'message' => "Bonjour,\n\nPour préparer Zedville dans votre établissement, merci de remplir ce formulaire :\n:link\n\nVous pourrez modifier vos réponses plus tard avec le même lien.\n\nCordialement,",
];
