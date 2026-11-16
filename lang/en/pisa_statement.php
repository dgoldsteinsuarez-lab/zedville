<?php

// FinHero Task 24, «Read your bank statement» (App\Services\Finhero\Pisa\ReadTheStatement). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Read your bank statement',
    'intro' => 'Your bank statement lists all the money that came into your account, all the money that went out, and how much is left. Read it every month: it shows where your money goes and what you pay in fees.',
    'help' => [
        'The balance is the money in the account. Opening balance + money in − money out = closing balance.',
        'Money in: wages, interest and money sent to you. Money out: payments, transfers and fees.',
        'A fee often comes on a line of its own, right after what it is for. Find every fee line and add them up: 3 fees of Ƶ 2.00 = Ƶ 6.00.',
        'For the balance after new movements, start from the last balance: Ƶ 500.00 + Ƶ 200.00 in − Ƶ 50.00 out − Ƶ 1.00 fee = Ƶ 649.00.',
        'If you pay a fee for each transfer, fewer but bigger transfers cost less: one fee a month instead of four.',
        'Check your statement every month: you see what each service costs you, and you spot any payment you didn\'t make. Your bank\'s price list tells you its fees.',
    ],
    'questions' => [
        [
            'text' => 'This is Sara\'s bank statement for March. How much money does she have in her account at the end of the month?',
            'options' => ['She has Ƶ 2,447.20', 'She has Ƶ 1,150.40', 'She has Ƶ 2,562.80', 'She has Ƶ 2.80'],
            'why' => 'The closing balance, at the bottom, is the money in the account at the end of the month: Ƶ 2,447.20. Ƶ 1,150.40 was the opening balance, at the start, and Ƶ 2,562.80 is all the money that came in.',
            'alt' => 'Universal Bank statement for March, Sara\'s current account. Opening balance: Ƶ 1,150.40. On 4, 11, 18 and 25 March: wages of Ƶ 640.00 in, then a transfer of Ƶ 90.00 to Tom and a transfer fee of Ƶ 1.50 out. On 15 March, rent of Ƶ 900.00 out; on 31 March, interest of Ƶ 2.80 in. Total money in: Ƶ 2,562.80; total money out: Ƶ 1,266.00. Closing balance: Ƶ 2,447.20.',
        ],
        [
            'text' => 'Every week Sara sends Ƶ 90.00 to her brother Tom, and her bank charges a fee for each transfer. How much did she pay in transfer fees in March?',
            'options' => ['Ƶ 6.00 in fees', 'Ƶ 1.50 in fees', 'Ƶ 4.50 in fees', 'Ƶ 360.00 in fees'],
            'why' => 'There are 4 “Transfer fee” lines of Ƶ 1.50: 4 × Ƶ 1.50 = Ƶ 6.00. Ƶ 360.00 is the money she sent to Tom (4 × Ƶ 90.00), not the fees.',
            'alt' => 'Universal Bank statement for March, Sara\'s current account. Opening balance: Ƶ 1,150.40. On 4, 11, 18 and 25 March: wages of Ƶ 640.00 in, then a transfer of Ƶ 90.00 to Tom and a transfer fee of Ƶ 1.50 out. On 15 March, rent of Ƶ 900.00 out; on 31 March, interest of Ƶ 2.80 in. Total money in: Ƶ 2,562.80; total money out: Ƶ 1,266.00. Closing balance: Ƶ 2,447.20.',
        ],
        [
            'text' => 'What does the “Interest” line on 31 March mean?',
            'options' => ['The bank paid Sara Ƶ 2.80 for the money she keeps in her account', 'The bank charged Sara a fee of Ƶ 2.80', 'Sara paid Ƶ 2.80 of interest on a loan', 'Tom sent Ƶ 2.80 back to Sara'],
            'why' => 'The Ƶ 2.80 is in the “Money in” column, so it came into Sara\'s account. Interest is what the bank pays you for keeping your money with it. With a loan it is the other way round: you pay the interest.',
            'alt' => 'The last lines of Sara\'s statement: on 25 March, a transfer of Ƶ 90.00 to Tom and a transfer fee of Ƶ 1.50, in the “Money out” column; on 31 March, interest of Ƶ 2.80, in the “Money in” column.',
        ],
        [
            'text' => 'Sara is paid her wages every week. How much did she get in wages in March?',
            'options' => ['Ƶ 2,560.00 in wages', 'Ƶ 640.00 in wages', 'Ƶ 2,562.80 in wages', 'Ƶ 2,447.20 in wages'],
            'why' => 'There are 4 “Wages” lines of Ƶ 640.00: 4 × Ƶ 640.00 = Ƶ 2,560.00. The total of the “Money in” column, Ƶ 2,562.80, also has the Ƶ 2.80 of interest in it.',
            'alt' => 'Universal Bank statement for March, Sara\'s current account. Opening balance: Ƶ 1,150.40. On 4, 11, 18 and 25 March: wages of Ƶ 640.00 in, then a transfer of Ƶ 90.00 to Tom and a transfer fee of Ƶ 1.50 out. On 15 March, rent of Ƶ 900.00 out; on 31 March, interest of Ƶ 2.80 in. Total money in: Ƶ 2,562.80; total money out: Ƶ 1,266.00. Closing balance: Ƶ 2,447.20.',
        ],
        [
            'text' => 'On 1 April, Sara gets her wages of Ƶ 640.00 and sends her usual Ƶ 90.00 to Tom. She makes no other payments. How much money does she have in her account at the end of 1 April? Remember what each transfer costs.',
            'options' => ['She has Ƶ 2,995.70', 'She has Ƶ 2,997.20', 'She has Ƶ 2,355.70', 'She has Ƶ 3,177.20'],
            'why' => 'Start from the closing balance of March: Ƶ 2,447.20 + Ƶ 640.00 − Ƶ 90.00 − Ƶ 1.50 (the transfer fee) = Ƶ 2,995.70, her new balance. Without the fee you would get Ƶ 2,997.20.',
            'alt' => 'Universal Bank statement for March, Sara\'s current account. Opening balance: Ƶ 1,150.40. On 4, 11, 18 and 25 March: wages of Ƶ 640.00 in, then a transfer of Ƶ 90.00 to Tom and a transfer fee of Ƶ 1.50 out. On 15 March, rent of Ƶ 900.00 out; on 31 March, interest of Ƶ 2.80 in. Total money in: Ƶ 2,562.80; total money out: Ƶ 1,266.00. Closing balance: Ƶ 2,447.20.',
        ],
        [
            'text' => 'Sara sends Tom Ƶ 90.00 four times a month, as in March. She wants to pay much less in fees and still send him Ƶ 360.00 a month. What should she do, and how much would she save in a year?',
            'options' => ['Send Ƶ 360.00 once a month: she saves Ƶ 54.00 a year', 'Send Ƶ 360.00 once a month: she saves Ƶ 72.00 a year', 'Send Ƶ 45.00 twice a week: she saves Ƶ 54.00 a year', 'Send Ƶ 360.00 once a month: she saves Ƶ 4.50 a year'],
            'why' => 'The price list says each transfer costs Ƶ 1.50, whatever the amount. Now she pays 4 fees a month: Ƶ 6.00. Sending once a month, she pays 1 fee: Ƶ 1.50. She saves Ƶ 4.50 a month × 12 = Ƶ 54.00 a year. Twice a week would mean more fees, not fewer.',
            'alt' => 'Universal Bank, prices for Sara\'s account: each transfer sent costs Ƶ 1.50, whatever the amount; money coming in and the monthly statement are free.',
        ],
    ],
];
