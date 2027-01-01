<?php

// "What is your hour worth?": the student counts the hours of a week, puts a price on one of them and makes them give more (App\Support\Hours).
// _hy: what a hybrid class reads, in both languages, instead of the longer text.
return [
    'start' => 'Learning is your job',
    'start_sub' => 'Zedville pays you :salary a month for it. How many hours do you work?',
    'start_sub_hy' => 'Zedville pays you :salary a month for it.',
    'start_go' => 'Count my week',
    'go' => 'Continue',

    'week' => 'Where do your hours go?',
    'week_sub' => 'Think of a normal week and move each bar.',
    'kinds' => ['lessons' => 'Lessons', 'study' => 'Homework and study', 'extra' => 'Other classes'],
    'extra_eg' => 'languages, music, tutoring…',
    'total' => ':n hours a week',
    'grid' => 'Each row is a day; each square, an hour.',
    'legend' => ['sleep' => 'Sleep', 'free' => 'Free'],
    'few' => 'Only :n hours: have you counted your lessons?',

    'price' => 'How much is one hour of yours worth?',
    'price_sub' => 'Your salary pays a whole month. Which calculation gives the price of one hour?',
    'price_sub_hy' => 'Which calculation gives the price of one hour?',
    'sums' => ['month' => 'salary ÷ hours in a month', 'week' => 'salary ÷ hours in a week', 'turned' => 'hours in a month ÷ salary'],
    'sums_say' => [
        'month' => 'Exactly: a month’s salary divided by a month’s hours.',
        'week' => 'Almost. The salary is for a month, but those hours are for a week.',
        'week_hy' => 'The salary is for a month, but those hours are for a week.',
        'turned' => 'That is the time one zed costs you, not the price of an hour.',
    ],
    'a_month' => 'One month',
    'month_is' => 'A month is about :weeks weeks: :week × :weeks = :month hours.',
    'worth' => 'Your hourly wage',

    'things' => 'A price is time too',
    'things_sub' => 'Tap something: how many of your hours does it cost?',
    'takes' => ':price ÷ :hour = :time',
    'things_end' => 'Before you buy, ask yourself: is it worth those hours?',

    'forty' => ['more' => 'You do more hours than a full-time job', 'same' => 'Your hours are a full-time job', 'less' => 'You do fewer hours than a full-time job'],
    'bars' => ['you' => 'You', 'job' => 'An adult, full-time', 'teens' => 'Lessons and study at 15, on average'],
    'job_note' => ':job hours is the legal week in almost half of the countries.',
    'real' => 'In the real world',
    'finland' => 'In Finland, 15-year-olds study :least hours, less than anyone, and score higher in PISA than where they study the most: :most hours.',
    'finland_hy' => 'In Finland they study :least hours, less than anyone, and do well in PISA.',

    'same' => 'The same 14 minutes',
    'same_sub' => 'Mei reads a text twice. Ben reads it once and writes down what he remembers.',
    'same_sub_hy' => 'Mei reads a text twice; Ben reads it once and writes what he remembers.',
    'same_q' => 'Who remembers more a week later?',
    'who' => ['mei' => 'Mei', 'ben' => 'Ben', 'both' => 'Both the same'],
    'after' => ['now' => 'After 5 minutes', 'later' => 'A week later'],
    'same_says' => 'Reading again works better today. Writing what you remember works better in the long run.',
    'same_says_hy' => 'Writing what you remember works better in the long run.',

    'habits' => 'How much do you get out of your hours?',
    'habits_sub' => 'Tap what you almost always do.',
    'skills' => ['thinking' => 'Thinking', 'research' => 'Research', 'communication' => 'Communication', 'social' => 'Social skills', 'self' => 'Self-management'],
    'do' => [
        'thinking' => ['I test myself without looking', 'I look for the why, not only the what'],
        'research' => ['I compare two sources', 'I check who says it and when'],
        'communication' => ['I sum it up in my own words', 'I ask about what I don’t understand'],
        'social' => ['I explain it to somebody', 'I do my part in the group'],
        'self' => ['My phone stays in another room', 'I decide what to finish before I start'],
    ],
    'approaches' => 'These are the five approaches to learning.',

    'weak' => 'Your next step: :skill',
    'weak_sub' => 'Choose one change for this week.',
    'all_done' => 'You do it all. Teach it to somebody!',
    'all_done_hy' => 'You do it all: teach it to somebody.',

    'free' => 'The same in less time',
    'free_sub' => 'If you studied like Ben, what takes you :study would take :less.',
    'free_have' => 'You already study like Ben: Mei would need :more for your :study.',
    'free_left' => 'What would you do with :n more every week?',
    'free_left_hy' => 'What would you do with :n more every week?',
    'for' => ['sleep' => 'Sleep more', 'sport' => 'Do sport', 'new' => 'Learn something new', 'friends' => 'Be with friends'],

    'card' => 'Your week',
    'rows' => ['hours' => 'You work', 'price' => 'Hourly wage', 'change' => 'This week', 'free' => 'Your free time'],
    'ideas' => ['cost' => 'Opportunity cost', 'output' => 'Productivity', 'labour' => 'Labour productivity'],
    'ideas_say' => [
        'cost' => 'The hour you give to one thing can’t go to another.',
        'output' => 'What comes out of each hour. That is what makes a country rich, not longer days.',
        'output_hy' => 'What comes out of each hour is what makes a country rich.',
        'labour' => 'What a worker produces per hour. In the long run, a country’s living standards depend on it.',
        'labour_hy' => 'What a worker produces per hour.',
    ],
    'year' => 'One more year of education raises a salary by :more on average worldwide.',
    'year_hy' => 'One more year of education raises a salary by :more on average.',
    'yours' => 'Your hourly wage would go from :price to :then.',
    'again' => 'Count again',

    'alt' => [
        'start' => 'A girl studies at her desk, with books, a clock and piles of zeds that grow',
        'two' => 'Two desks and two clocks with the same time: Mei reads her book and Ben writes without looking at his',
        'free' => 'Two friends play football in the park, next to a clock',
    ],
];
