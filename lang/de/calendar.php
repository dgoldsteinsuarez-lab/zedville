<?php

// Kalender der Schüler, Option A (2026-11-04): Monat, Woche und Tag ohne Uhrzeiten.
// Die Namen der Monate und Wochentage kommen vom Browser (Intl) in der Sprache der Seite.
return [
    'title' => 'Kalender',
    'today' => 'Heute',
    'today_lc' => 'heute',
    'view' => 'Ansicht',
    'month' => 'Monat',
    'week' => 'Woche',
    'day' => 'Tag',
    'previous' => ['month' => 'Vorheriger Monat', 'week' => 'Vorherige Woche', 'day' => 'Vorheriger Tag'],
    'next' => ['month' => 'Nächster Monat', 'week' => 'Nächste Woche', 'day' => 'Nächster Tag'],
    'done' => 'Erledigt',
    'done_one' => 'erledigt',
    'required_one' => 'Pflicht',
    'optional_one' => 'Freiwillig',
    'hint_month' => 'Jede Aktivität steht an ihrem letzten Tag',
    'hint_week' => 'Ohne Uhrzeiten: Jede Aktivität dauert ganze Tage',
    'to_do_count' => ':count offen',
    'new' => 'Neu',
    'last_day' => 'Letzter Tag',
    'until' => 'bis :date',
    'to_do' => 'Zu erledigen',
    'coming_up' => 'Demnächst',
    'starts_on' => 'Beginnt am :date',
    'last_day_on' => 'letzter Tag: :date',
    'open' => 'Öffnen',
    'more' => '+:count weitere',
    'nothing_day' => 'An diesem Tag ist nichts zu erledigen.',
    'nothing_week' => 'Diese Woche keine Aktivitäten.',
    'nothing_soon' => 'Vorerst nichts weiter.',
    // the school's days without class (App\Services\SchoolCalendar); :name is the school's, or the first of these words
    'holidays' => 'Ferien',
    'no_class' => 'Kein Unterricht',
    'holidays_until' => ':name: kein Unterricht bis :date',
];
