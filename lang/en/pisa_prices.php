<?php

// FinHero Task 19, «Which is cheaper?» (App\Services\Finhero\Pisa\ComparePrices): the price of one kilo, litre or item. The
// answers don't say the end price, that's the student's work (Daniel, 2026-12-22). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Which is cheaper?',
    'intro' => 'In the shop, the same thing comes in different sizes and packs. To know which is cheaper, compare the price of the same amount: one kilo, one litre or one item.',
    'help' => [
        'Compare the same amount: the price of one kilo, one litre or one item.',
        'Divide the price by the amount: Ƶ 2.25 ÷ 1.5 litres = Ƶ 1.50 per litre.',
        'Grams and kilos: 1,000 g = 1 kg, so 500 g is half a kilo. Double its price to get the price of a kilo.',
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
            'options' => ['One 2 kg bag', 'Two 1 kg bags', 'They cost the same', 'One 1 kg bag'],
            'why' => 'Two 1 kg bags cost 2 × Ƶ 2.00 = Ƶ 4.00, more than the Ƶ 3.60 of the 2 kg bag.',
            'alt' => 'A 1 kg bag of apples for Ƶ 2.00 and a 2 kg bag for Ƶ 3.60.',
        ],
        [
            'text' => 'Yogurts: a pack of 4 costs Ƶ 2.00 and a pack of 6 costs Ƶ 2.70. Which is cheaper per yogurt?',
            'options' => ['The pack of 6', 'The pack of 4', 'Two packs of 4', 'Both cost the same per yogurt'],
            'why' => 'Ƶ 2.00 ÷ 4 = Ƶ 0.50 a yogurt, and Ƶ 2.70 ÷ 6 = Ƶ 0.45 a yogurt. The pack of 6 costs more in total, but each yogurt is cheaper.',
            'alt' => 'A pack of 4 yogurts for Ƶ 2.00 and a pack of 6 yogurts for Ƶ 2.70.',
        ],
        [
            'text' => 'Which juice is cheaper per litre?',
            'options' => ['The 1 litre carton', 'The 1.5 litre bottle', 'They cost the same per litre', 'The bottle, but only if you buy two'],
            'why' => 'Ƶ 2.25 ÷ 1.5 litres = Ƶ 1.50 per litre, more than the Ƶ 1.40 of the carton. The bigger one is not always cheaper.',
            'alt' => 'A 1.5 litre bottle of juice for Ƶ 2.25 and a 1 litre carton for Ƶ 1.40.',
        ],
        [
            'text' => 'Which bag of rice is cheaper per kilo, and by how much?',
            'options' => ['The 2 kg bag: Ƶ 0.20 less per kilo', 'The 2 kg bag: Ƶ 3.20 less per kilo', 'The 500 g bag: Ƶ 0.20 less per kilo', 'The 500 g bag: Ƶ 3.20 less per kilo'],
            'why' => '500 g is half a kilo, so a kilo costs Ƶ 1.20 × 2 = Ƶ 2.40. In the big bag, Ƶ 4.40 ÷ 2 kg = Ƶ 2.20 a kilo: Ƶ 0.20 less.',
            'alt' => 'A 500 g bag of rice for Ƶ 1.20 and a 2 kg bag for Ƶ 4.40.',
        ],
    ],
];
