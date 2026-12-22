<?php

// FinHero Task 32, «Which is cheaper? 2» (App\Services\Finhero\Pisa\ComparePasses): tickets, memberships and
// big packs, by how much they are really used. Each question's right option comes first: the page mixes them
// for each student. 'alt' describes its picture.
return [
    'title' => 'Which is cheaper? 2',
    'intro' => 'Tickets, passes, memberships and big packs: the cheapest one depends on how much you will really use it.',
    'help' => [
        'Tickets, passes and memberships: work out what each one costs for the time you will really use it, and compare the totals.',
        'When does a pass pay off? Divide its price by the price of one ticket: Ƶ 45.00 ÷ Ƶ 2.50 = 18 rides. With more than 18 rides a month, the pass is cheaper.',
        'Cheaper per kilo is not always the best buy: buy only what you will use.',
    ],
    // the step by step before the questions (finhero/quiz/passes)
    'steps_title' => 'Step by step',
    'steps' => [
        'Think how many times, or for how long, you will really use it.',
        'Work out what each option costs for that time.',
        'Compare the totals: the smaller one is the cheaper.',
    ],
    'formula' => ['price' => 'one ticket', 'amount' => 'times you go', 'one' => 'in all'],
    'example' => ['price' => 'Ƶ 8.00', 'amount' => '3 films', 'one' => 'Ƶ 24.00'],
    'questions' => [
        [
            'text' => 'Omar takes the bus 7 times this month. Which ticket is the cheapest for him?',
            'options' => ['Single tickets', 'The 10-ride card', 'The monthly pass', 'They all cost the same'],
            'why' => '7 × Ƶ 2.50 = Ƶ 17.50, less than the 10-ride card (Ƶ 21.00) and the monthly pass (Ƶ 45.00).',
            'alt' => 'Zedville buses: a single ticket costs Ƶ 2.50, a 10-ride card Ƶ 21.00 and a monthly pass Ƶ 45.00.',
        ],
        [
            'text' => 'Strawberries: a 250 g punnet costs Ƶ 1.50 and a 1 kg box Ƶ 4.00. Leo only needs 250 g for a cake, and strawberries go bad in two days. What is the best buy?',
            'options' => ['The 250 g punnet', 'The 1 kg box, because a kilo is cheaper', 'Four 250 g punnets', 'The 1 kg box, and throw away what he doesn\'t use'],
            'why' => 'The box is cheaper per kilo (Ƶ 4.00 against Ƶ 6.00), but Leo would pay Ƶ 4.00 and throw away 750 g. The Ƶ 1.50 punnet is all he needs.',
            'alt' => 'A 250 g punnet of strawberries for Ƶ 1.50 and a 1 kg box for Ƶ 4.00.',
        ],
        [
            'text' => 'The ZedFit gym costs Ƶ 30.00 a month, or Ƶ 300.00 a year paid at once. Tom will go for 8 months and then move to another town. Which is cheaper for him, and how much does he save?',
            'options' => ['Paying every month: he saves Ƶ 60.00', 'The yearly price: he saves Ƶ 60.00', 'Paying every month: he saves Ƶ 300.00', 'They cost the same'],
            'why' => '8 months × Ƶ 30.00 = Ƶ 240.00. The yearly price is Ƶ 300.00 even if he only goes for 8 months: Ƶ 300.00 − Ƶ 240.00 = Ƶ 60.00. The yearly price only pays off for more than 10 months.',
            'alt' => 'The ZedFit gym: Ƶ 30.00 a month or Ƶ 300.00 a year.',
        ],
    ],
];
