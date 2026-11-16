<?php

// FinHero Task 30, «What is a share?» (App\Services\Finhero\Pisa\WhatIsAShare). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'What is a share?',
    'intro' => 'A share is a small part of a company, and its price goes up and down. Learn to read a share-price chart, to work out a gain or a loss, and why it is wise to spread the risk.',
    'help' => [
        'A share is a small part of a company. If you own shares, you are a shareholder: one of its owners.',
        'The price of a share changes every day: it goes up when many people want to buy it and down when many want to sell it. A line chart shows how it moved.',
        'Gain or loss = (selling price − buying price) × number of shares. Example: 10 shares bought at Ƶ 15.00 and sold at Ƶ 18.00: (Ƶ 18.00 − Ƶ 15.00) × 10 = Ƶ 30.00 gained.',
        'Change in % = change ÷ starting price × 100. From Ƶ 40.00 to Ƶ 44.00: Ƶ 4.00 ÷ Ƶ 40.00 = 0.10 = 10%. Always divide by the starting price.',
        'A price that went up can go down: past rises don\'t promise future ones. In a savings account, the money you put in doesn\'t go down; with shares, you can lose part of it.',
        'Don\'t put all your eggs in one basket: spread your money over several companies from different sectors, and only invest money you won\'t need soon.',
    ],
    'questions' => [
        [
            'text' => 'Omar buys one ZedTech share. What has he bought?',
            'options' => ['A small part of the company ZedTech', 'A loan to ZedTech, which it must pay back with interest', 'A voucher to buy ZedTech products for less', 'A savings account at ZedTech with a fixed interest rate'],
            'why' => 'A share is a small part of a company. With his share, Omar is one of ZedTech\'s owners, a shareholder: if the company does well, his share can be worth more; if it does badly, less.',
            'alt' => 'Omar\'s investment app, My shares: ZedTech, 1 share, price Ƶ 20.00.',
        ],
        [
            'text' => 'The chart shows the price of one ZedTech share at the end of each month. At the end of which month was the price highest?',
            'options' => ['April', 'June', 'February', 'March'],
            'why' => 'April is the highest point of the line: Ƶ 32.00 a share.',
            'alt' => 'Line chart of the price of one ZedTech share at the end of each month: January Ƶ 20.00, February Ƶ 24.00, March Ƶ 18.00, April Ƶ 32.00, May Ƶ 26.00, June Ƶ 25.00.',
        ],
        [
            'text' => 'Ana bought 10 ZedTech shares at the end of January and sold them all at the end of April. How much did she gain? (Don\'t count fees.)',
            'options' => ['A gain of Ƶ 120.00', 'A gain of Ƶ 12.00', 'A gain of Ƶ 320.00', 'A gain of Ƶ 520.00'],
            'why' => 'She sold at Ƶ 32.00 and bought at Ƶ 20.00: Ƶ 12.00 more a share. 10 shares × Ƶ 12.00 = Ƶ 120.00.',
            'alt' => 'Line chart of the price of one ZedTech share at the end of each month: January Ƶ 20.00, February Ƶ 24.00, March Ƶ 18.00, April Ƶ 32.00, May Ƶ 26.00, June Ƶ 25.00.',
        ],
        [
            'text' => 'Leo bought 10 ZedTech shares at the end of April and sold them all at the end of June. Did he make a gain or a loss, and how much?',
            'options' => ['A loss of Ƶ 70.00', 'A gain of Ƶ 70.00', 'A loss of Ƶ 7.00', 'A gain of Ƶ 250.00'],
            'why' => 'He bought at Ƶ 32.00 and sold at Ƶ 25.00: Ƶ 7.00 less a share. 10 shares × Ƶ 7.00 = Ƶ 70.00 lost. A share\'s price can fall.',
            'alt' => 'Line chart of the price of one ZedTech share at the end of each month: January Ƶ 20.00, February Ƶ 24.00, March Ƶ 18.00, April Ƶ 32.00, May Ƶ 26.00, June Ƶ 25.00.',
        ],
        [
            'text' => 'By what percentage did the price of one share change from the end of January to the end of June?',
            'options' => ['It rose by 25%', 'It rose by 5%', 'It rose by 20%', 'It rose by 125%'],
            'why' => 'From Ƶ 20.00 to Ƶ 25.00, it rose by Ƶ 5.00. Ƶ 5.00 ÷ Ƶ 20.00 = 0.25 = 25%. Always divide by the starting price.',
            'alt' => 'Line chart of the price of one ZedTech share at the end of each month: January Ƶ 20.00, February Ƶ 24.00, March Ƶ 18.00, April Ƶ 32.00, May Ƶ 26.00, June Ƶ 25.00.',
        ],
        [
            'text' => 'Which statement about ZedTech shares is TRUE?',
            'options' => ['The price fell in some months: a share can be worth less than you paid for it', 'The price will keep rising, because it rose from January to June', 'Shares always earn more than a savings account', 'The price never went below its January price'],
            'why' => 'The line goes down in March, May and June: in March it was Ƶ 18.00, below January\'s Ƶ 20.00. Past rises don\'t promise future ones, and shares can earn more than a savings account, but you can also lose money with them.',
            'alt' => 'Line chart of the price of one ZedTech share at the end of each month: January Ƶ 20.00, February Ƶ 24.00, March Ƶ 18.00, April Ƶ 32.00, May Ƶ 26.00, June Ƶ 25.00.',
        ],
        [
            'text' => 'Sara has Ƶ 300.00 to buy shares. Which choice spreads the risk best?',
            'options' => ['Ƶ 100.00 in each of ZedTech, ZedFood and ZedPower', 'All Ƶ 300.00 in ZedTech, because its price went up', 'Ƶ 150.00 in ZedTech and Ƶ 150.00 in ZedPhone', 'All Ƶ 300.00 in the company with the cheapest share'],
            'why' => 'Three companies from three different sectors: if one does badly, the others can make up for it. ZedTech and ZedPhone are both technology companies, so they often rise and fall together. Don\'t put all your eggs in one basket.',
            'alt' => 'Zedville companies and the price of one share: ZedTech (technology) Ƶ 25.00, ZedPhone (technology) Ƶ 30.00, ZedFood (food) Ƶ 10.00, ZedPower (energy) Ƶ 50.00.',
        ],
    ],
];
