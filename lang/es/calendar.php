<?php

// Calendario del estudiante, opción A (2026-11-04): mes, semana y día sin horas.
// Los nombres de los meses y los días los pone el navegador (Intl) en el idioma de la página.
return [
    'title' => 'Calendario',
    'today' => 'Hoy',
    'today_lc' => 'hoy',
    'view' => 'Vista',
    'month' => 'Mes',
    'week' => 'Semana',
    'day' => 'Día',
    'previous' => ['month' => 'Mes anterior', 'week' => 'Semana anterior', 'day' => 'Día anterior'],
    'next' => ['month' => 'Mes siguiente', 'week' => 'Semana siguiente', 'day' => 'Día siguiente'],
    'done' => 'Hechas',
    'done_one' => 'hecha',
    'required_one' => 'Obligatoria',
    'optional_one' => 'Opcional',
    'hint_month' => 'Cada actividad sale en su último día',
    'hint_week' => 'Sin horas: cada actividad dura días enteros',
    'to_do_count' => ':count por hacer',
    'new' => 'Nuevas',
    'last_day' => 'Último día',
    'until' => 'hasta el :date',
    'to_do' => 'Por hacer',
    'coming_up' => 'Próximamente',
    'starts_on' => 'Empieza el :date',
    'last_day_on' => 'último día: :date',
    'open' => 'Abrir',
    'more' => '+:count más',
    'nothing_day' => 'Nada por hacer este día.',
    'nothing_week' => 'Ninguna actividad esta semana.',
    'nothing_soon' => 'Nada más por ahora.',
    // the school's days without class (App\Services\SchoolCalendar); :name is the school's, or the first of these words
    'holidays' => 'Vacaciones',
    'no_class' => 'Sin clase',
    'holidays_until' => ':name: sin clase hasta el :date',
];
