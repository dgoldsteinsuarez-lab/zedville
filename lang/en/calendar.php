<?php

// Student calendar, option A (2026-11-04): month, week and day without hours.
// Month and weekday names come from the browser (Intl) in the page language.
return [
    'title' => 'Calendar',
    'today' => 'Today',
    'today_lc' => 'today',
    'view' => 'View',
    'month' => 'Month',
    'week' => 'Week',
    'day' => 'Day',
    'previous' => ['month' => 'Previous month', 'week' => 'Previous week', 'day' => 'Previous day'],
    'next' => ['month' => 'Next month', 'week' => 'Next week', 'day' => 'Next day'],
    'done' => 'Done',
    'done_one' => 'done',
    'required_one' => 'Required',
    'optional_one' => 'Optional',
    'hint_month' => 'Each activity shows on its last day',
    'hint_week' => 'No hours: activities last whole days',
    'to_do_count' => ':count to do',
    'new' => 'New',
    'last_day' => 'Last day',
    'until' => 'until :date',
    'to_do' => 'To do',
    'coming_up' => 'Coming up',
    'starts_on' => 'Starts :date',
    'last_day_on' => 'last day :date',
    'open' => 'Open',
    'more' => '+:count more',
    'nothing_day' => 'Nothing to do on this day.',
    'nothing_week' => 'No activities this week.',
    'nothing_soon' => 'Nothing else for now.',
    // the school's days without class (App\Services\SchoolCalendar); :name is the school's, or the first of these words
    'holidays' => 'Holidays',
    'no_class' => 'No class',
    'holidays_until' => ':name: no class until :date',
];
