<?php

// FinHero Task 28, «Income tax in bands» (App\Services\Finhero\Pisa\TaxBands). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Income tax in bands',
    'intro' => 'In the Intermediate level, Zedville\'s youth tax is a simple flat tax: one rate, the same for everyone. Adults pay income tax in bands: the first part of the income is tax-free, and each rate is only for the part of the income inside its band.',
    'help' => [
        'Tax-free amount: the first Ƶ 12,000 of everyone\'s income is tax-free, even if they earn more.',
        'Split the income into the bands, and use each rate only for the part inside its band.',
        'Example, Ƶ 45,000: nothing on the first Ƶ 12,000; 20% of Ƶ 28,000 = Ƶ 5,600; 35% of the last Ƶ 5,000 = Ƶ 1,750. Tax: Ƶ 7,350.',
        'The average rate is all the tax ÷ all the income: Ƶ 7,350 ÷ Ƶ 45,000 ≈ 16%. It is always lower than the top rate you pay.',
        'A pay rise is taxed only at the rate of the band it falls in, so you always keep part of it: a pay rise never leaves you with less money.',
        'Real life: the tax withheld from your pay is a payment in advance. The tax return works out the real tax: it gives back what you paid too much, or asks for what is missing.',
    ],
    'questions' => [
        [
            'text' => 'Leo earns Ƶ 12,500 this year. On which part of his income does he pay income tax?',
            'options' => ['Only on Ƶ 500: the first Ƶ 12,000 is tax-free', 'On all Ƶ 12,500, because he earns more than Ƶ 12,000', 'On nothing: his income is small', 'On Ƶ 12,000'],
            'why' => 'Everyone\'s first Ƶ 12,000 is tax-free, even if they earn more. Leo pays tax only on Ƶ 12,500 − Ƶ 12,000 = Ƶ 500, at 20%: Ƶ 100.',
            'alt' => 'Zedville\'s income tax for adults, in three bands: up to Ƶ 12,000, 0% (tax-free); from Ƶ 12,000 to Ƶ 40,000, 20%; above Ƶ 40,000, 35%.',
        ],
        [
            'text' => 'Mia earns Ƶ 20,000 this year. How much income tax does she pay?',
            'options' => ['She pays Ƶ 1,600', 'She pays Ƶ 4,000', 'She pays Ƶ 8,000', 'She pays Ƶ 2,400'],
            'why' => 'The first Ƶ 12,000 is tax-free. The other Ƶ 20,000 − Ƶ 12,000 = Ƶ 8,000 is in the 20% band: 20% of Ƶ 8,000 = Ƶ 1,600.',
            'alt' => 'Zedville\'s income tax for adults, in three bands: up to Ƶ 12,000, 0% (tax-free); from Ƶ 12,000 to Ƶ 40,000, 20%; above Ƶ 40,000, 35%.',
        ],
        [
            'text' => 'Sara earned Ƶ 32,000 this year. During the year, Ƶ 5,000 was withheld from her pay for the Tax Office. What does her tax return say?',
            'options' => ['Her tax is Ƶ 4,000, so she gets Ƶ 1,000 back', 'Her tax is Ƶ 6,400, so she pays Ƶ 1,400 more', 'Her tax is Ƶ 5,000: what was withheld is her tax', 'Her tax is Ƶ 4,000, so she pays Ƶ 4,000 more'],
            'why' => 'Her tax: Ƶ 32,000 − Ƶ 12,000 = Ƶ 20,000 in the 20% band, so 20% of Ƶ 20,000 = Ƶ 4,000. She has already paid Ƶ 5,000 in advance, so the Tax Office gives her back Ƶ 5,000 − Ƶ 4,000 = Ƶ 1,000.',
            'alt' => 'Sara\'s tax return from the Tax Office: income Ƶ 32,000, withheld during the year Ƶ 5,000; the income tax and the refund or payment are still to work out.',
        ],
        [
            'text' => 'Omar earns Ƶ 60,000 this year. How much income tax does he pay?',
            'options' => ['He pays Ƶ 12,600', 'He pays Ƶ 21,000', 'He pays Ƶ 16,800', 'He pays Ƶ 5,600'],
            'why' => 'Nothing on the first Ƶ 12,000. From Ƶ 12,000 to Ƶ 40,000 there are Ƶ 28,000 at 20%: Ƶ 5,600. Above Ƶ 40,000 there are Ƶ 20,000 at 35%: Ƶ 7,000. In all: Ƶ 5,600 + Ƶ 7,000 = Ƶ 12,600.',
            'alt' => 'Zedville\'s income tax for adults, in three bands: up to Ƶ 12,000, 0% (tax-free); from Ƶ 12,000 to Ƶ 40,000, 20%; above Ƶ 40,000, 35%.',
        ],
        [
            'text' => 'What is Omar\'s average tax rate: all his tax ÷ all his income?',
            'options' => ['21%', '35%', '27.5%', '20%'],
            'why' => 'Ƶ 12,600 ÷ Ƶ 60,000 = 0.21, that is 21%. It is much lower than his top rate of 35%, because his first Ƶ 40,000 is taxed at 0% and 20%.',
            'alt' => 'Zedville\'s income tax for adults, in three bands: up to Ƶ 12,000, 0% (tax-free); from Ƶ 12,000 to Ƶ 40,000, 20%; above Ƶ 40,000, 35%.',
        ],
        [
            'text' => 'Omar gets a pay rise of Ƶ 2,000 a year. How much more income tax does he pay?',
            'options' => ['Ƶ 700 more', 'Ƶ 420 more', 'Ƶ 400 more', 'All his income is now taxed at 35%'],
            'why' => 'His extra Ƶ 2,000 is all above Ƶ 40,000, in the 35% band: 35% of Ƶ 2,000 = Ƶ 700. The rest of his income is taxed as before. He keeps Ƶ 1,300 of it: a pay rise never leaves you with less money.',
            'alt' => 'Zedville\'s income tax for adults, in three bands: up to Ƶ 12,000, 0% (tax-free); from Ƶ 12,000 to Ƶ 40,000, 20%; above Ƶ 40,000, 35%.',
        ],
    ],
];
