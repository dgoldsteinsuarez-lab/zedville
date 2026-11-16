<?php

// FinHero Task 19, «Which is cheaper?» (App\Services\Finhero\Pisa\ComparePrices). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Which is cheaper?',
    'intro' => 'In the shop, the same thing comes in different sizes and packs. To know which is cheaper, compare the price of the same amount: one kilo, one litre or one item.',
    'help' => [
        'Compare the same amount: the price of one kilo, one litre or one item.',
        'Divide the price by the amount: Ƶ 2.25 ÷ 1.5 litres = Ƶ 1.50 per litre.',
        'Grams and kilos: 1,000 g = 1 kg, so 500 g is half a kilo. Double its price to get the price of a kilo.',
        'Tickets, passes and memberships: work out what each one costs for the time you will really use it, and compare the totals.',
        'Cheaper per kilo is not always the best buy: buy only what you will use.',
        'In the shop, the price per kilo or per litre is on the shelf label, under the price.',
    ],
    // the step by step before the questions (finhero/quiz/prices), for question 3 of the final exam
    'steps_title' => 'Step by step',
    'steps' => [
        'Find the price and the amount of each option.',
        'Put the amounts in the same unit: 500 g = 0.5 kg.',
        'Divide the price by the amount: that is the price of one.',
        'Compare: the smaller number is the cheaper one.',
    ],
    'formula' => ['price' => 'price', 'amount' => 'amount', 'one' => 'each pencil'],
    'example' => ['price' => 'Ƶ 2.00', 'amount' => '8 pencils', 'one' => 'Ƶ 0.25'],
    'questions' => [
        [
            'text' => 'Mia needs 2 kg of apples. Which costs less?',
            'options' => ['One 2 kg bag: Ƶ 3.60', 'Two 1 kg bags: Ƶ 4.00', 'They cost the same', 'Two 1 kg bags: Ƶ 2.00'],
            'why' => 'Two 1 kg bags cost 2 × Ƶ 2.00 = Ƶ 4.00, more than the Ƶ 3.60 of the 2 kg bag.',
            'alt' => 'A 1 kg bag of apples for Ƶ 2.00 and a 2 kg bag for Ƶ 3.60.',
        ],
        [
            'text' => 'Yogurts: a pack of 4 costs Ƶ 2.00 and a pack of 6 costs Ƶ 2.70. Which is cheaper per yogurt?',
            'options' => ['The pack of 6: Ƶ 0.45 a yogurt', 'The pack of 4: Ƶ 0.50 a yogurt', 'The pack of 4, because it costs less', 'Both cost the same per yogurt'],
            'why' => 'Ƶ 2.00 ÷ 4 = Ƶ 0.50 a yogurt, and Ƶ 2.70 ÷ 6 = Ƶ 0.45 a yogurt. The pack of 6 costs more in total, but each yogurt is cheaper.',
            'alt' => 'A pack of 4 yogurts for Ƶ 2.00 and a pack of 6 yogurts for Ƶ 2.70.',
        ],
        [
            'text' => 'Which juice is cheaper per litre?',
            'options' => ['The 1 litre carton: Ƶ 1.40 per litre', 'The 1.5 litre bottle: Ƶ 1.50 per litre', 'The 1.5 litre bottle, because it is bigger', 'They cost the same per litre'],
            'why' => 'Ƶ 2.25 ÷ 1.5 litres = Ƶ 1.50 per litre, more than the Ƶ 1.40 of the carton. The bigger one is not always cheaper.',
            'alt' => 'A 1.5 litre bottle of juice for Ƶ 2.25 and a 1 litre carton for Ƶ 1.40.',
        ],
        [
            'text' => 'Omar takes the bus 7 times this month. Which ticket is the cheapest for him?',
            'options' => ['Single tickets: Ƶ 17.50 in all', 'The 10-ride card: Ƶ 21.00', 'The monthly pass: Ƶ 45.00', 'They all cost the same'],
            'why' => '7 × Ƶ 2.50 = Ƶ 17.50, less than the 10-ride card (Ƶ 21.00) and the monthly pass (Ƶ 45.00).',
            'alt' => 'Zedville buses: a single ticket costs Ƶ 2.50, a 10-ride card Ƶ 21.00 and a monthly pass Ƶ 45.00.',
        ],
        [
            'text' => 'How much does a kilo of rice cost in each bag?',
            'options' => ['500 g bag: Ƶ 2.40 a kilo; 2 kg bag: Ƶ 2.20 a kilo', '500 g bag: Ƶ 0.60 a kilo; 2 kg bag: Ƶ 2.20 a kilo', '500 g bag: Ƶ 1.20 a kilo; 2 kg bag: Ƶ 4.40 a kilo', '500 g bag: Ƶ 2.40 a kilo; 2 kg bag: Ƶ 8.80 a kilo'],
            'why' => '500 g is half a kilo, so a kilo costs Ƶ 1.20 × 2 = Ƶ 2.40. In the big bag, Ƶ 4.40 ÷ 2 kg = Ƶ 2.20 a kilo.',
            'alt' => 'A 500 g bag of rice for Ƶ 1.20 and a 2 kg bag for Ƶ 4.40.',
        ],
        [
            'text' => 'Strawberries: a 250 g punnet costs Ƶ 1.50 and a 1 kg box Ƶ 4.00. Leo only needs 250 g for a cake, and strawberries go bad in two days. What is the best buy?',
            'options' => ['The 250 g punnet: Ƶ 1.50', 'The 1 kg box, because a kilo is cheaper', 'Four 250 g punnets', 'The 1 kg box, and throw away what he doesn\'t use'],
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
