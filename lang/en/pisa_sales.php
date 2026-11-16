<?php

// FinHero Task 21, «Sales and discounts» (App\Services\Finhero\Pisa\Discounts). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Sales and discounts',
    'intro' => 'In the sales, prices go down by a percentage or by a fixed amount. Work out what you will really pay before you choose.',
    'help' => [
        'Start with 10%: 10% of Ƶ 30.00 is Ƶ 3.00. Then 20% is Ƶ 6.00, and 5% is Ƶ 1.50.',
        'Sale price = price − discount: with 20% off, Ƶ 30.00 − Ƶ 6.00 = Ƶ 24.00.',
        'To compare "20% off" with "Ƶ 5 off", work out the final price in each case: compare the prices, not the numbers on the signs.',
        '"Second one half price": add up both prices and divide by 2. Two at Ƶ 10.00 cost Ƶ 10.00 + Ƶ 5.00 = Ƶ 15.00, that is Ƶ 7.50 each: 25% off, not 50%.',
        'Two percentages in a row don\'t add up: the second one is worked out on the new price.',
        'A discount only saves you money if you needed the thing anyway. In the EU, the old price shown in a sale must be the shop\'s lowest price of the last 30 days.',
    ],
    'questions' => [
        [
            'text' => 'In the sale, the backpack has 50% off. What is its sale price?',
            'options' => ['It costs Ƶ 20.00', 'It costs Ƶ 30.00', 'It costs Ƶ 35.00', 'It costs Ƶ 10.00'],
            'why' => '50% is half: half of Ƶ 40.00 is Ƶ 20.00.',
            'alt' => 'Two sale tags: a backpack for Ƶ 40.00 with 50% off, and a jacket for Ƶ 60.00 with 15% off.',
        ],
        [
            'text' => 'The jacket costs Ƶ 60.00 and has 15% off. What is the sale price?',
            'options' => ['It costs Ƶ 51.00', 'It costs Ƶ 45.00', 'It costs Ƶ 54.00', 'It costs Ƶ 9.00'],
            'why' => '10% of Ƶ 60.00 is Ƶ 6.00 and 5% is Ƶ 3.00, so 15% is Ƶ 9.00. Sale price: Ƶ 60.00 − Ƶ 9.00 = Ƶ 51.00.',
            'alt' => 'Two sale tags: a backpack for Ƶ 40.00 with 50% off, and a jacket for Ƶ 60.00 with 15% off.',
        ],
        [
            'text' => 'The same headphones are on sale in two shops. Shop A: Ƶ 80.00 with 20% off. Shop B: Ƶ 75.00 with Ƶ 15.00 off. Where are they cheaper?',
            'options' => ['In Shop B, by Ƶ 4.00', 'In Shop A, by Ƶ 4.00', 'They cost the same', 'In Shop A, because 20 is more than 15'],
            'why' => 'Shop A: 20% of Ƶ 80.00 is Ƶ 16.00, so they cost Ƶ 80.00 − Ƶ 16.00 = Ƶ 64.00. Shop B: Ƶ 75.00 − Ƶ 15.00 = Ƶ 60.00. Shop B is Ƶ 4.00 cheaper.',
            'alt' => 'The same headphones in two shops: in Shop A, Ƶ 80.00 with 20% off; in Shop B, Ƶ 75.00 with Ƶ 15.00 off.',
        ],
        [
            'text' => 'T-shirts cost Ƶ 12.00 each, and the second one is half price. Nora buys two. How much does she pay, and how much does each one really cost?',
            'options' => ['Ƶ 18.00 in all: Ƶ 9.00 each', 'Ƶ 12.00 in all: Ƶ 6.00 each', 'Ƶ 24.00 in all: Ƶ 12.00 each', 'Ƶ 18.00 in all: Ƶ 6.00 each'],
            'why' => 'The first one costs Ƶ 12.00 and the second Ƶ 6.00: Ƶ 18.00 in all. Ƶ 18.00 ÷ 2 = Ƶ 9.00 each, which is 25% off each T-shirt, not 50%.',
            'alt' => 'T-shirts at Ƶ 12.00 each, with a sign: second one half price.',
        ],
        [
            'text' => 'A video game costs Ƶ 50.00. In January its price goes up by 10%. In July it goes down by 10%. How much does it cost in July?',
            'options' => ['It costs Ƶ 49.50', 'It costs Ƶ 50.00', 'It costs Ƶ 45.00', 'It costs Ƶ 55.00'],
            'why' => 'Up 10%: Ƶ 50.00 + Ƶ 5.00 = Ƶ 55.00. Then 10% of Ƶ 55.00 is Ƶ 5.50: Ƶ 55.00 − Ƶ 5.50 = Ƶ 49.50. The second 10% is worked out on a bigger price, so it is more than Ƶ 5.00.',
            'alt' => 'A video game: Ƶ 50.00 now, 10% more in January and 10% less in July.',
        ],
        [
            'text' => 'Trainers cost Ƶ 70.00. The tag says 20% off, and at the till there is an extra 10% off the sale price. How much does Kai pay, and how much off is that in all?',
            'options' => ['Ƶ 50.40: 28% off', 'Ƶ 49.00: 30% off', 'Ƶ 56.00: 20% off', 'Ƶ 63.00: 10% off'],
            'why' => '20% off: Ƶ 70.00 − Ƶ 14.00 = Ƶ 56.00. Then 10% of Ƶ 56.00 is Ƶ 5.60: Ƶ 56.00 − Ƶ 5.60 = Ƶ 50.40. Kai saves Ƶ 19.60, which is 28% of Ƶ 70.00, not 30%.',
            'alt' => 'Trainers for Ƶ 70.00 with a 20% off tag, and a sign at the till: extra 10% off.',
        ],
    ],
];
