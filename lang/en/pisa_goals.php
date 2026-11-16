<?php

// FinHero Task 25, «Reach your savings goal» (App\Services\Finhero\Pisa\SavingsGoal). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Reach your savings goal',
    'intro' => 'To reach a savings goal, you need to know how much you have saved, how much is still missing and how much you can put aside each week or month. Then you can work out how long it will take.',
    'help' => [
        'Total saved: add up what you saved each month. Average: divide the total by the number of months.',
        'Still missing: the price of your goal − what you have already saved.',
        'Time you need: what is missing ÷ what you save each month (or week). If it doesn\'t divide exactly, round up: one more month.',
        'Example: a goal of Ƶ 300.00, Ƶ 120.00 saved and Ƶ 40.00 a month: (Ƶ 300.00 − Ƶ 120.00) ÷ Ƶ 40.00 = 4.5, so 5 months.',
        'From a job: your pay for a week = hours × pay per hour + tips. Saving a share of it: 25% of Ƶ 80.00 = Ƶ 20.00 a week.',
        'Save first: put your savings aside on payday, before you spend. A goal with a price and a date is easier to reach.',
    ],
    'questions' => [
        [
            'text' => 'Lucas is saving for a bike. The chart shows how much he saved each month. In which month did he save the most?',
            'options' => ['May', 'June', 'March', 'January'],
            'why' => 'May has the tallest bar: Ƶ 65.00, more than any other month.',
            'alt' => 'Bar chart of what Lucas saved each month: January Ƶ 35.00, February Ƶ 25.00, March Ƶ 40.00, April Ƶ 30.00, May Ƶ 65.00, June Ƶ 45.00.',
        ],
        [
            'text' => 'How much has Lucas saved in total in these six months?',
            'options' => ['Ƶ 240.00 in total', 'Ƶ 65.00 in total', 'Ƶ 200.00 in total', 'Ƶ 40.00 in total'],
            'why' => 'Add up the six bars: 35 + 25 + 40 + 30 + 65 + 45 = 240, so Ƶ 240.00.',
            'alt' => 'Bar chart of what Lucas saved each month: January Ƶ 35.00, February Ƶ 25.00, March Ƶ 40.00, April Ƶ 30.00, May Ƶ 65.00, June Ƶ 45.00.',
        ],
        [
            'text' => 'How much did Lucas save on average each month?',
            'options' => ['Ƶ 40.00 a month', 'Ƶ 48.00 a month', 'Ƶ 45.00 a month', 'Ƶ 240.00 a month'],
            'why' => 'Average = total ÷ number of months: Ƶ 240.00 ÷ 6 = Ƶ 40.00 a month. Dividing by 5 (Ƶ 48.00) leaves out a month.',
            'alt' => 'Bar chart of what Lucas saved each month: January Ƶ 35.00, February Ƶ 25.00, March Ƶ 40.00, April Ƶ 30.00, May Ƶ 65.00, June Ƶ 45.00.',
        ],
        [
            'text' => 'The bike Lucas wants costs Ƶ 420.00. From now on, he saves Ƶ 45.00 every month. How many more months does he need to buy it?',
            'options' => ['4 months', '10 months', '5 months', '3 months'],
            'why' => 'He still needs Ƶ 420.00 − Ƶ 240.00 = Ƶ 180.00. Ƶ 180.00 ÷ Ƶ 45.00 = 4 months. If you forget what he has already saved, you get 10 months.',
            'alt' => 'Lucas\'s goal: a bike for Ƶ 420.00.',
        ],
        [
            'text' => 'Kai works at a café two evenings a week. Look at the details of his job. How much does he earn in a week, tips included?',
            'options' => ['Ƶ 90.00 a week', 'Ƶ 72.00 a week', 'Ƶ 54.00 a week', 'Ƶ 108.00 a week'],
            'why' => '2 evenings × 4 hours = 8 hours. 8 × Ƶ 9.00 = Ƶ 72.00. Plus Ƶ 18.00 in tips: Ƶ 72.00 + Ƶ 18.00 = Ƶ 90.00.',
            'alt' => 'Kai\'s job at Café Luna: 2 evenings a week, 4 hours each evening, Ƶ 9.00 an hour and Ƶ 18.00 in tips a week.',
        ],
        [
            'text' => 'Kai saves 40% of everything he earns each week, tips included. How many weeks does he need to save Ƶ 720.00 for a trip?',
            'options' => ['20 weeks', '25 weeks', '8 weeks', '10 weeks'],
            'why' => 'He earns Ƶ 90.00 a week and saves 40% of it: Ƶ 90.00 × 40 ÷ 100 = Ƶ 36.00. Ƶ 720.00 ÷ Ƶ 36.00 = 20 weeks. Without the tips, he would save only Ƶ 28.80 a week and need 25 weeks.',
            'alt' => 'Kai\'s job at Café Luna: 2 evenings a week, 4 hours each evening, Ƶ 9.00 an hour and Ƶ 18.00 in tips a week.',
        ],
    ],
];
