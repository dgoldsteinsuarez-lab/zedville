<?php

// App\Support\Cases: 'a' are a screen's options, in order, and 'why' what each one is answered.

return [
    'start_go' => 'Start',
    'go' => 'Next',
    'back' => 'Back',
    'again' => 'Do it again',
    'real' => 'What the study found',
    'real_say' => 'Philadelphia, 2018: near the cleaned plots, neighbours reported about 39% less vandalism. In poorer areas, the police recorded fewer burglaries.',
    'start' => [
        'title' => 'Does it prove it?',
        'say' => 'New York cleaned its trains and, in the 1990s, crime fell. Did one cause the other? Decide like an economist.',
    ],
    'city' => [
        'title' => 'Another city',
        'say' => 'In the 1990s, crime also fell a lot in Los Angeles, where the police did not follow the «broken windows» idea.',
        'q' => 'What does that tell you?',
        'a' => [
            'far' => 'New York\'s trains also changed Los Angeles',
            'useless' => 'Cleaning has no effect at all',
            'other' => 'Something else may have lowered crime in both',
        ],
        'why' => [
            'far' => 'The two cities are 4,000 km apart. Look for something they had in common.',
            'useless' => 'It doesn\'t show that either: cleaning may have helped a little. What can you say for sure?',
            'other' => 'Yes. Two things can happen at the same time without one causing the other.',
        ],
        'term' => 'Correlation is not causation',
        'term_is' => 'That two things move together doesn\'t prove that one causes the other.',
    ],
    'cause' => [
        'title' => 'Another cause',
        'say' => 'You are looking for something that could also explain the fall.',
        'q' => 'Which of these could?',
        'a' => [
            'stations' => 'The number of stations, which stayed the same',
            'jobs' => 'Jobs: there were more and more of them',
            'weather' => 'The weather, which was different every year',
        ],
        'why' => [
            'stations' => 'What doesn\'t change can\'t explain a change.',
            'jobs' => 'Yes. It changed in the same years and may reduce crime: it is an omitted variable.',
            'weather' => 'It goes up and down, but crime fell year after year.',
        ],
        'term' => 'Omitted variable',
        'term_is' => 'A cause that isn\'t in your analysis and that affects the result.',
    ],
    'test' => [
        'title' => 'How would you test it?',
        'say' => 'Philadelphia had thousands of empty plots full of rubbish.',
        'q' => 'How do you find out whether cleaning them helps?',
        'a' => [
            'before' => 'Clean them all and compare before and after',
            'worst' => 'Clean the worst ones and compare them with the rest',
            'lot' => 'Choose by chance which ones to clean, and compare',
        ],
        'why' => [
            'before' => 'And if crime was already falling everywhere? You couldn\'t tell the two apart.',
            'worst' => 'The worst ones were different from the start. The comparison wouldn\'t be fair.',
            'lot' => 'Yes. Chance makes the two groups alike: the difference comes from the cleaning.',
        ],
        'term' => 'Randomised controlled trial',
        'term_is' => 'Chance decides who gets the change; the control group doesn\'t get it.',
    ],
    'result' => [
        'title' => 'The result',
        'rows' => [
            'plots' => 'Empty plots in the study',
            'less' => 'Vandalism that neighbours reported',
        ],
        'n' => [
            'plots' => '541',
            'less' => '−39%',
        ],
        'q' => 'What can you say now?',
        'a' => [
            'all' => 'Cleaning works in every city in the world',
            'none' => 'Nothing: one study is worth nothing',
            'there' => 'In places like those, cleaning helped',
        ],
        'why' => [
            'all' => 'Other cities have other laws, jobs and streets. Be careful when you generalise.',
            'none' => 'It isn\'t the last word, but it is good evidence. What does it show?',
            'there' => 'Yes. That is what the evidence supports, no more and no less.',
        ],
    ],
    'cost' => [
        'title' => 'Who pays for a broken lamp?',
        'say' => 'Replacing it costs the city :lamp. But the street is dark: people avoid it, and the shops sell less.',
        'q' => 'What do economists call that second cost?',
        'a' => [
            'fixed' => 'A fixed cost',
            'external' => 'An external cost',
            'sunk' => 'A sunk cost',
        ],
        'why' => [
            'fixed' => 'A fixed cost doesn\'t change with how much a firm produces. This one falls on other people.',
            'external' => 'Yes. Whoever breaks the lamp doesn\'t pay it: other people do.',
            'sunk' => 'A sunk cost has been paid and can\'t be recovered. This one falls on other people.',
        ],
        'term' => 'Negative externality',
        'term_is' => 'A cost of an action that falls on others and that whoever causes it doesn\'t pay.',
    ],
    'card' => [
        'title' => 'What you take with you',
        'lines' => ['Two things at the same time: look for a third one.', 'Chance and a control group help you find the cause.', 'The real cost includes what others pay.'],
    ],
    'alt' => [
        'metro' => 'A worker cleans the graffiti off an underground train.',
        'plot0' => 'An empty plot between two houses, full of rubbish.',
        'plot1' => 'The same plot with grass, trees and a low fence. A woman and a child enjoy it.',
        'broken' => 'A wall with graffiti, a broken street lamp and a broken bench.',
        'fixed' => 'The same street, clean and repaired.',
    ],
];
