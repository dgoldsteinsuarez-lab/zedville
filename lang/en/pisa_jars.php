<?php

// FinHero Task 31, «The 50/30/20 rule, made easy», the Junior's (App\Services\Finhero\Pisa\EasyBudgetRule).
// Each question's right option comes first: the page mixes them for each student.
return [
    'title' => 'The 50/30/20 rule, made easy',
    'intro' => 'A simple way to share out your money: half for what you need, a bit less than a third for what you would like, and a part to save. With Ƶ 100: Ƶ 50, Ƶ 30 and Ƶ 20.',
    'help' => [
        'Needs: what you can\'t stop paying for, like your home, food and bills.',
        'Wants: what you like but could do without, like the cinema or a new video game.',
        'Savings: what you keep for later or for a surprise.',
        'With Ƶ 100: Ƶ 50 for needs, Ƶ 30 for wants and Ƶ 20 for savings. 50 + 30 + 20 = 100.',
        'With Ƶ 200, everything doubles: Ƶ 100, Ƶ 60 and Ƶ 40.',
    ],
    'questions' => [
        [
            'text' => 'Which of these is a need?',
            'options' => ['The food for the week', 'A cinema ticket', 'A new video game', 'Designer trainers'],
            'why' => 'You can\'t stop buying food; the rest are wants.',
        ],
        [
            'text' => 'Which of these is a want?',
            'options' => ['A shirt of your favourite team', 'The electricity bill', 'The rent', 'The bus ticket to school'],
            'why' => 'The shirt is nice to have, but you could do without it. The others have to be paid.',
        ],
        [
            'text' => 'With Ƶ 100, how much goes to needs with the 50/30/20 rule?',
            'options' => ['Ƶ 50', 'Ƶ 30', 'Ƶ 20', 'Ƶ 100'],
            'why' => '50% of Ƶ 100 is Ƶ 50.',
        ],
        [
            'text' => 'With Ƶ 100, how much do you save with the 50/30/20 rule?',
            'options' => ['Ƶ 20', 'Ƶ 30', 'Ƶ 50', 'Ƶ 10'],
            'why' => '20% of Ƶ 100 is Ƶ 20.',
        ],
        [
            'text' => 'Lucía has Ƶ 200. With the 50/30/20 rule, how much can she spend on wants?',
            'options' => ['Ƶ 60', 'Ƶ 30', 'Ƶ 100', 'Ƶ 40'],
            'why' => 'Ƶ 200 is twice Ƶ 100, so the wants part doubles too: 2 × Ƶ 30 = Ƶ 60.',
        ],
        [
            'text' => 'Pablo had Ƶ 100 and spent Ƶ 70 on wants. What is the problem?',
            'options' => ['Only Ƶ 30 is left for needs and savings', 'None: he can spend it as he likes', 'He saved too much', 'He has Ƶ 70 left for needs'],
            'why' => 'With the rule, wants are Ƶ 30. Spending Ƶ 70 leaves only Ƶ 30 for needs (Ƶ 50) and savings (Ƶ 20), which need Ƶ 70 together.',
        ],
    ],
];
