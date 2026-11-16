<?php

// FinHero Task 22, «Gross and net pay» (App\Services\Finhero\Pisa\GrossAndNet). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Gross and net pay',
    'intro' => 'Gross pay is what you earn before anything is taken off. Net pay is what reaches your account after the deductions, such as income tax.',
    'help' => [
        'Gross pay is what you earn before the deductions. If you are paid by the hour: hours × pay per hour, so 20 hours × Ƶ 9.00 = Ƶ 180.00.',
        'Deductions are taken off your gross pay before you get it: income tax and social security contributions.',
        'Net pay = gross pay − deductions: Ƶ 1,000.00 − Ƶ 150.00 = Ƶ 850.00. The net pay is the money that reaches your account.',
        'To see a deduction as a %, divide it by the gross pay: Ƶ 150.00 ÷ Ƶ 1,000.00 = 0.15, that is 15%.',
        'If your gross pay changes and the deductions stay the same %, work them out again on the new gross pay.',
        'In real life, check every pay slip (the hours, the gross pay, the deductions) and keep it: to rent a flat or get a loan, you are often asked for your last pay slips.',
    ],
    'questions' => [
        [
            'text' => 'Ana\'s gross pay is Ƶ 2,400.00, and her deductions are Ƶ 600.00. What is her net pay?',
            'options' => ['Net pay: Ƶ 1,800.00', 'Net pay: Ƶ 3,000.00', 'Net pay: Ƶ 2,400.00', 'Net pay: Ƶ 600.00'],
            'why' => 'Net pay = gross pay − deductions: Ƶ 2,400.00 − Ƶ 600.00 = Ƶ 1,800.00.',
            'alt' => 'Ana\'s pay: her gross pay is Ƶ 2,400.00; Ƶ 600.00 of it are deductions, and the rest is her net pay.',
        ],
        [
            'text' => 'Sara works at the Zedville Café. Which line of her pay slip is a deduction?',
            'options' => ['Social security contributions', 'Gross pay', 'Net pay', 'Hours worked'],
            'why' => 'Social security contributions are taken off her gross pay, like income tax. Gross pay is what she earns before the deductions, and net pay is what is left.',
            'alt' => 'Sara\'s pay slip for March at the Zedville Café: 160 hours at Ƶ 10.00, gross pay Ƶ 1,600.00, income tax −Ƶ 192.00, social security contributions −Ƶ 128.00, total deductions −Ƶ 320.00, net pay Ƶ 1,280.00.',
        ],
        [
            'text' => 'Omar works at a café 5 hours on 3 evenings a week, for Ƶ 8.00 an hour. He also gets about Ƶ 60.00 a week in tips. How much does he get in a week?',
            'options' => ['Ƶ 180.00 a week', 'Ƶ 120.00 a week', 'Ƶ 100.00 a week', 'Ƶ 124.00 a week'],
            'why' => '5 hours × 3 evenings = 15 hours. 15 × Ƶ 8.00 = Ƶ 120.00 of pay, plus Ƶ 60.00 in tips: Ƶ 180.00.',
            'alt' => 'Omar\'s week: 5 hours on Friday, Saturday and Sunday evenings at Ƶ 8.00 an hour, and about Ƶ 60.00 in tips.',
        ],
        [
            'text' => 'What percentage of Sara\'s gross pay goes to income tax?',
            'options' => ['12%', '15%', '20%', '8%'],
            'why' => 'Ƶ 192.00 ÷ Ƶ 1,600.00 = 0.12, that is 12%. 15% comes from dividing by the net pay, and 20% is all her deductions.',
            'alt' => 'Sara\'s pay slip for March at the Zedville Café: 160 hours at Ƶ 10.00, gross pay Ƶ 1,600.00, income tax −Ƶ 192.00, social security contributions −Ƶ 128.00, total deductions −Ƶ 320.00, net pay Ƶ 1,280.00.',
        ],
        [
            'text' => 'From the Intermediate on, Zedville\'s youth tax withholds 2% of your salary on payday. Your salary is Ƶ 3,952.40. How much is withheld, and how much is left?',
            'options' => ['Ƶ 79.05 withheld: Ƶ 3,873.35 left', 'Ƶ 7.90 withheld: Ƶ 3,944.50 left', 'Ƶ 790.48 withheld: Ƶ 3,161.92 left', 'Ƶ 79.05 withheld: Ƶ 4,031.45 left'],
            'why' => '2% of Ƶ 3,952.40 is Ƶ 3,952.40 × 0.02 = Ƶ 79.05 (rounded). Ƶ 3,952.40 − Ƶ 79.05 = Ƶ 3,873.35.',
            'alt' => 'Your Universal Bank current account on payday: Monthly Salary Credit +Ƶ 3,952.40, then the youth tax withheld (2%).',
        ],
        [
            'text' => 'Next month, Sara\'s gross pay goes up to Ƶ 1,800.00, and her deductions stay the same share of her gross pay. What will her net pay be?',
            'options' => ['Net pay: Ƶ 1,440.00', 'Net pay: Ƶ 1,480.00', 'Net pay: Ƶ 1,584.00', 'Net pay: Ƶ 1,800.00'],
            'why' => 'Her deductions are Ƶ 320.00 ÷ Ƶ 1,600.00 = 20% of her gross pay. 20% of Ƶ 1,800.00 is Ƶ 360.00, so her net pay is Ƶ 1,800.00 − Ƶ 360.00 = Ƶ 1,440.00. Ƶ 1,480.00 keeps the old deductions.',
            'alt' => 'Sara\'s pay slip for March at the Zedville Café: 160 hours at Ƶ 10.00, gross pay Ƶ 1,600.00, income tax −Ƶ 192.00, social security contributions −Ƶ 128.00, total deductions −Ƶ 320.00, net pay Ƶ 1,280.00.',
        ],
    ],
];
