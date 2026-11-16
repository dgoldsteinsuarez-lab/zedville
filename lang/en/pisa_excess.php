<?php

// FinHero Task 26, «Insurance and the excess» (App\Services\Finhero\Pisa\InsuranceExcess). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Insurance and the excess',
    'intro' => 'With insurance you pay a price, the premium, and the insurer pays when something goes wrong, except a part you always pay yourself: the excess. Work out who pays what in each case.',
    'help' => [
        'The premium is the price of the insurance. You pay it every year or every month, even if nothing happens.',
        'The excess (also called the deductible) is the part of each claim you pay yourself. The insurer pays the rest: a Ƶ 600 repair with a Ƶ 100 excess means Ƶ 100 for you and Ƶ 500 for the insurer.',
        'If the repair costs less than the excess, you pay all of it and the insurer pays nothing.',
        'Health insurance often has a co-payment too: first you pay the deductible, then a percentage of the rest. A Ƶ 1,000 bill with a Ƶ 200 deductible and a 20% co-payment: Ƶ 200 + Ƶ 160 = Ƶ 360 for you.',
        'Premiums follow risk: people who are more likely to claim pay more. A year with no claims often brings a discount on next year\'s premium (a no-claims discount).',
        'Real life: a higher excess makes the premium cheaper, but keep enough savings to pay the excess if something happens.',
    ],
    'questions' => [
        [
            'text' => 'Elif is 17 and rides a scooter. She buys the ZedSafe insurance in the picture. What is her premium?',
            'options' => ['Ƶ 360 a year: the price of the insurance', 'Ƶ 250: the part of each repair she pays herself', 'Ƶ 360: the money the insurer gives her each year', 'Ƶ 250 a year: the price of the insurance'],
            'why' => 'The premium is the price of the insurance: Ƶ 360 a year, even in a year with no accident. Ƶ 250 is the excess, the part of each repair she pays herself.',
            'alt' => 'ZedSafe scooter insurance: premium Ƶ 360 a year for riders aged 16 to 18, excess Ƶ 250 for each claim, covers accidents and theft, 10% off next year\'s premium with no claims.',
        ],
        [
            'text' => 'Elif crashes into a post. Nobody is hurt, but the repair costs Ƶ 1,000. How much does the insurer pay?',
            'options' => ['It pays Ƶ 750', 'It pays Ƶ 1,000', 'It pays Ƶ 250', 'It pays Ƶ 640'],
            'why' => 'Elif pays the first Ƶ 250, the excess. The insurer pays the rest: Ƶ 1,000 − Ƶ 250 = Ƶ 750. The premium (Ƶ 360) is not taken off: she has already paid it.',
            'alt' => 'Two repair bills: Elif\'s crash, Ƶ 1,000, and Kai\'s scratch, Ƶ 180. The ZedSafe excess is Ƶ 250 per claim.',
        ],
        [
            'text' => 'Kai is 16 and has the same insurance. A scratch on his scooter costs Ƶ 180 to fix. How much does the insurer pay?',
            'options' => ['Nothing: Kai pays the Ƶ 180 himself', 'Ƶ 180: all of it', 'Ƶ 250: the excess', 'Ƶ 70'],
            'why' => 'The repair costs less than the Ƶ 250 excess, so Kai pays all of it and the insurer pays nothing. Claiming only helps when the cost is more than the excess.',
            'alt' => 'Two repair bills: Elif\'s crash, Ƶ 1,000, and Kai\'s scratch, Ƶ 180. The ZedSafe excess is Ƶ 250 per claim.',
        ],
        [
            'text' => 'Look at ZedSafe\'s premiums by age. Why do riders aged 16 to 18 pay the most to insure the same scooter?',
            'options' => ['On average they have more accidents, so the insurer expects to pay more for them', 'They usually have more money to spend, so the insurer can ask them for more', 'Their scooters are newer, so they cost more to repair', 'A law says that young people must pay more for insurance'],
            'why' => 'Insurers set the premium by risk: a group that has more accidents costs the insurer more, so it pays a higher premium. As riders get older and have fewer accidents, the premium goes down: Ƶ 360, then Ƶ 240, then Ƶ 150.',
            'alt' => 'ZedSafe premiums per year for the same scooter: Ƶ 360 for riders aged 16 to 18, Ƶ 240 for 19 to 24 and Ƶ 150 for 25 and over.',
        ],
        [
            'text' => 'Kai paid for the scratch repair himself, so he made no claim this year. With the no-claims discount in his policy, how much will his premium be next year, when he is 17?',
            'options' => ['Ƶ 324 a year', 'Ƶ 36 a year', 'Ƶ 350 a year', 'Ƶ 396 a year'],
            'why' => '10% of Ƶ 360 is Ƶ 36. Next year he pays Ƶ 360 − Ƶ 36 = Ƶ 324. Not claiming for small repairs keeps the discount.',
            'alt' => 'ZedSafe scooter insurance: premium Ƶ 360 a year for riders aged 16 to 18, excess Ƶ 250 for each claim, covers accidents and theft, 10% off next year\'s premium with no claims.',
        ],
        [
            'text' => 'Zedville has no public health care: everyone needs health insurance. With the City Hall\'s Basic plan, you break your arm and the hospital bill is Ƶ 800. Who pays how much?',
            'options' => ['You pay Ƶ 590 and the insurer Ƶ 210', 'You pay Ƶ 500 and the insurer Ƶ 300', 'You pay Ƶ 240 and the insurer Ƶ 560', 'You pay Ƶ 90 and the insurer Ƶ 710'],
            'why' => 'First you pay the Ƶ 500 deductible. Of the other Ƶ 300 you pay 30%, the co-payment: Ƶ 90. You pay Ƶ 500 + Ƶ 90 = Ƶ 590, and the insurer Ƶ 800 − Ƶ 590 = Ƶ 210. The Ƶ 30 premium comes every month anyway.',
            'alt' => 'The City Hall\'s Basic health plan: premium Ƶ 30 a month, deductible Ƶ 500 for each health problem, then a co-payment of 30% of the rest. A bill for a broken arm: Ƶ 800.',
        ],
    ],
];
