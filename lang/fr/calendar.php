<?php

// Calendrier de l'élève, option A (2026-11-04) : mois, semaine et jour sans horaires.
// Les noms des mois et des jours viennent du navigateur (Intl), dans la langue de la page.
return [
    'title' => 'Calendrier',
    'today' => "Aujourd'hui",
    'today_lc' => "aujourd'hui",
    'view' => 'Affichage',
    'month' => 'Mois',
    'week' => 'Semaine',
    'day' => 'Jour',
    'previous' => ['month' => 'Mois précédent', 'week' => 'Semaine précédente', 'day' => 'Jour précédent'],
    'next' => ['month' => 'Mois suivant', 'week' => 'Semaine suivante', 'day' => 'Jour suivant'],
    'done' => 'Faites',
    'done_one' => 'faite',
    'required_one' => 'Obligatoire',
    'optional_one' => 'Facultative',
    'hint_month' => 'Chaque activité apparaît à son dernier jour',
    'hint_week' => "Pas d'horaires : chaque activité dure des journées entières",
    'to_do_count' => ':count à faire',
    'new' => 'Nouvelles',
    'last_day' => 'Dernier jour',
    'until' => "jusqu'au :date",
    'to_do' => 'À faire',
    'coming_up' => 'À venir',
    'starts_on' => 'Commence le :date',
    'last_day_on' => 'dernier jour : :date',
    'open' => 'Ouvrir',
    'more' => '+:count autres',
    'nothing_day' => 'Rien à faire ce jour-là.',
    'nothing_week' => 'Aucune activité cette semaine.',
    'nothing_soon' => "Rien d'autre pour l'instant.",
    // the school's days without class (App\Services\SchoolCalendar); :name is the school's, or the first of these words
    'holidays' => 'Vacances',
    'no_class' => 'Pas de cours',
    'holidays_until' => ':name : pas de cours jusqu\'au :date',
];
