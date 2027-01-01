<?php

// FinHero Task 27, «Longer loan, more interest» (App\Services\Finhero\Pisa\LoanTerms). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Longer loan, more interest',
    'intro' => 'A loan over more months has a smaller instalment, but you pay interest for longer, so it costs more in all. Look at the whole cost before you choose, and before you switch to another loan.',
    'help' => [
        'Total repaid = instalment × number of months. Interest = total repaid − the amount you borrowed.',
        'Example at 8% APR, Ƶ 1,000: over 6 months, Ƶ 170.44 a month × 6 = Ƶ 1,022.64, so Ƶ 22.64 of interest; over 12 months, Ƶ 86.86 a month × 12 = Ƶ 1,042.32, so Ƶ 42.32 of interest.',
        'A smaller instalment is not a cheaper loan: compare the total cost and the APR, not the instalment.',
        'To switch to a cheaper loan, add up all its costs (the interest and any fee) and compare them with what you would pay if you stay.',
        'Before you switch, read your contract: paying a loan back early can have a fee (an early-repayment fee).',
        'Real life: choose the shortest term whose instalment you can pay every month without problems.',
    ],
    'questions' => [
        [
            'text' => 'Lucas borrows Ƶ 2,700 for a sound system. The bank offers it over 12 or 24 months, at the same 8% APR. Which monthly instalment is smaller, and why?',
            'options' => ['24 months: Ƶ 121.77, because the loan is spread over more months', '12 months: Ƶ 234.52, because the loan is shorter', '24 months: Ƶ 121.77, because the bank charges less interest on longer loans', 'Both are the same, because the APR is the same'],
            'why' => 'The same Ƶ 2,700 is paid back in 24 instalments instead of 12, so each one is smaller: Ƶ 121.77 against Ƶ 234.52. The APR is the same: the bank does not charge less interest.',
            'alt' => 'A loan offer for Ƶ 2,700 at 8% APR. Over 12 months: Ƶ 234.52 a month, Ƶ 2,814.24 repaid in total. Over 24 months: Ƶ 121.77 a month, Ƶ 2,922.48 repaid in total.',
        ],
        [
            'text' => 'How much interest does Lucas pay in all if he chooses 24 months?',
            'options' => ['Ƶ 222.48 of interest', 'Ƶ 2,922.48 of interest', 'Ƶ 432.00 of interest', 'Ƶ 216.00 of interest'],
            'why' => 'Ƶ 121.77 × 24 = Ƶ 2,922.48 repaid in all. Minus the Ƶ 2,700 he borrowed: Ƶ 222.48 of interest. It is less than 8% of Ƶ 2,700 for 2 years (Ƶ 432), because each month he owes a little less.',
            'alt' => 'A loan offer for Ƶ 2,700 at 8% APR. Over 12 months: Ƶ 234.52 a month, Ƶ 2,814.24 repaid in total. Over 24 months: Ƶ 121.77 a month, Ƶ 2,922.48 repaid in total.',
        ],
        [
            'text' => 'Lucas can pay at most Ƶ 250 a month. Which term is better for him?',
            'options' => ['12 months: it fits his Ƶ 250 and costs Ƶ 108.24 less interest', '24 months: it fits his Ƶ 250 and costs Ƶ 108.24 less interest', '12 months: it fits his Ƶ 250 and costs Ƶ 112.75 less interest', '24 months: a smaller instalment always costs less in the end'],
            'why' => '12 months: Ƶ 2,814.24 − Ƶ 2,700 = Ƶ 114.24 of interest. 24 months: Ƶ 222.48. Both instalments fit his Ƶ 250, but 12 months costs Ƶ 222.48 − Ƶ 114.24 = Ƶ 108.24 less. (Ƶ 112.75 is only the difference between the instalments.)',
            'alt' => 'A loan offer for Ƶ 2,700 at 8% APR. Over 12 months: Ƶ 234.52 a month, Ƶ 2,814.24 repaid in total. Over 24 months: Ƶ 121.77 a month, Ƶ 2,922.48 repaid in total.',
        ],
        [
            'text' => 'Ana still owes Ƶ 5,000 on a loan at 11% a year, with 2 years left. Another bank offers her 7% a year, with a one-off fee of Ƶ 250 to switch. Counting the interest simply, as in the picture (each year, the rate × Ƶ 5,000), how much does she save by switching?',
            'options' => ['She saves Ƶ 150', 'She saves Ƶ 400', 'She saves Ƶ 200', 'Nothing: switching costs her Ƶ 50 more'],
            'why' => 'Staying: 11% of Ƶ 5,000 = Ƶ 550 a year, Ƶ 1,100 in 2 years. Switching: 7% of Ƶ 5,000 = Ƶ 350 a year, Ƶ 700 in 2 years, plus the Ƶ 250 fee: Ƶ 950. She saves Ƶ 1,100 − Ƶ 950 = Ƶ 150, much less than the difference of 4 percentage points suggests.',
            'alt' => 'Ana still owes Ƶ 5,000 with 2 years left. Her bank: 11% interest a year, no fee. Other bank: 7% a year and a fee of Ƶ 250, only once. Simple count: each year, rate × Ƶ 5,000.',
        ],
        [
            'text' => 'Before switching, what else should Ana check?',
            'options' => ['If her bank charges a fee for paying the loan back early', 'Nothing else: a lower rate always saves money', 'Only that the new instalment is smaller', 'If the new bank gives her a free gift when she signs'],
            'why' => 'To switch, she must pay her old loan back early, and many contracts charge a fee for that. A hidden fee can eat the saving: compare the total cost of staying and of switching, with every fee.',
            'alt' => 'Ana still owes Ƶ 5,000 with 2 years left. Her bank: 11% interest a year, no fee. Other bank: 7% a year and a fee of Ƶ 250, only once. Simple count: each year, rate × Ƶ 5,000.',
        ],
        [
            'text' => 'Ana reads her contract: paying the loan back early costs 1% of what she still owes. With this fee too, how much does she save by switching?',
            'options' => ['She saves Ƶ 100.00', 'She saves Ƶ 150.00', 'She saves Ƶ 200.00', 'She saves Ƶ 148.50'],
            'why' => '1% of the Ƶ 5,000 she still owes is Ƶ 50. The saving was Ƶ 150: Ƶ 150 − Ƶ 50 = Ƶ 100. Switching still pays off, but less. (Ƶ 148.50 takes 1% of the wrong amount.)',
            'alt' => 'Part of Ana\'s loan contract: “9. Paying back early. Fee: 1% of the amount still owed.”',
        ],
    ],
];
