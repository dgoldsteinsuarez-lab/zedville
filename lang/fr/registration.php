<?php

// The messages that a school sends so that its students make their accounts, and the sheet for the classroom board
// (App\Services\StudentRegistration). To the students as a friend; 'school...' to the school, formally.
return [
    'subject' => 'Zedville : crée ton compte (classe :class)',
    'hello' => "Bonjour,\n\nCette année, nous allons utiliser Zedville, une ville virtuelle où tu apprends à gérer l'argent.\nCrée ton compte pour la classe :class. Cela prend deux minutes :",
    'link' => '1. Ouvre ce lien : :link',
    'code' => '1. Ouvre :page et écris le code de la classe : :code',
    'given_open' => '1. Ton école a déjà commencé ton compte, avec l\'adresse :email. Ouvre ce lien : :link',
    'who' => '2. Écris ton prénom sans ton nom de famille, un surnom et ton adresse e-mail de l\'école, qui se termine par @:domain.',
    'who_made_up' => '2. Écris ton prénom sans ton nom de famille, un surnom et une adresse faite de ton prénom et d\'un nombre, par exemple alex27@:domain. Elle sert seulement à te connecter : aucun e-mail n\'y arrive.',
    'given_password' => '2. Écris cette même adresse et coche « :tick ». Le mot de passe est : :password',
    'choose' => '3. Choisis un mot de passe dont tu te souviendras. Ensuite, connecte-toi avec ton adresse et ce mot de passe.',
    'given_choose' => '3. Choisis un surnom et un nouveau mot de passe que personne d\'autre ne connaît. Ensuite, connecte-toi avec lui.',
    'help' => "Si la page te demande le code de la classe, le voici : :code.\nQuelque chose ne marche pas ? Demande de l'aide en classe.",
    'school_subject' => 'Zedville est prêt : comment vos élèves s\'inscrivent',
    'school' => "Chère équipe de :school,\n\nVos classes sont prêtes dans Zedville. Pour inscrire les élèves, il vous suffit d'envoyer à chaque classe le message de la fin, avec son propre lien.\n\n:classes\n\n- Chaque élève crée son propre compte en deux minutes environ. Vous n'avez ni listes ni mots de passe à préparer.\n- :address\n- Un élève qui oublie son mot de passe en obtient un nouveau depuis la page de connexion.\n\nSi vous préférez, ouvrez le lien sur le tableau de la classe pour que tous s'inscrivent ensemble.\n\nCordialement,\nZedville\n\n——— Message pour les élèves ———\n\n:message",
    'school_line' => 'Classe :class : :link (code :code)',
    'school_address' => 'Ils ont besoin de leur adresse e-mail de l\'école, qui se termine par @:domain.',
    'school_made_up' => 'Ils n\'ont pas besoin d\'une adresse à eux : chaque élève invente une adresse qui se termine par @:domain, seulement pour se connecter.',
    'link_here' => '[le lien de ta classe]',
    'class_here' => '[ta classe]',
    'code_here' => '[le code de ta classe]',
    'sheet' => 'Crée ton compte dans Zedville',
    'sheet_open' => 'Ouvre cette page',
    'sheet_code' => 'Écris le code de la classe :class',
    'sheet_who' => 'Écris ton prénom sans ton nom de famille, un surnom et ton adresse e-mail de l\'école',
    'sheet_who_made_up' => 'Écris ton prénom sans ton nom de famille, un surnom et une adresse faite de ton prénom et d\'un nombre',
    'sheet_ends' => 'Elle se termine par',
    'sheet_choose' => 'Choisis un mot de passe dont tu te souviendras et connecte-toi',
    'sheet_print' => 'Imprimer',
];
