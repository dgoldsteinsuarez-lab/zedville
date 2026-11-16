<?php

// FinHero Task 20, «Receipts and invoices» (App\Services\Finhero\Pisa\ReceiptsAndInvoices). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Receipts and invoices',
    'intro' => 'A receipt shows what you have just paid. An invoice asks you to pay for something you bought or a service you got: learn to read both and to check them for mistakes.',
    'help' => [
        'A receipt lists what you bought, the TOTAL and how much you gave. Your change is what you gave minus the total: Ƶ 10.00 − Ƶ 6.50 = Ƶ 3.50.',
        'Keep your receipts: they prove what you bought and paid, and you need them to return or change something.',
        'An invoice asks you to pay. Look for who sends it, what you bought, the delivery, the total, what you have already paid and the date to pay by.',
        'Some invoices add the VAT at the end, as a % of the total before VAT: 10% of Ƶ 30.00 is Ƶ 3.00, so you pay Ƶ 33.00.',
        'Check every line before you pay. If one line is wrong, the total before VAT, the VAT and the total all change: work them out again.',
        'In real life, count your change before you leave the till, and ask for a receipt if you don\'t get one.',
    ],
    'questions' => [
        [
            'text' => 'Mia buys some things for school at the Zedville Paper Shop. How much does her shopping cost?',
            'options' => ['Ƶ 10.80 in all', 'Ƶ 20.00 in all', 'Ƶ 9.90 in all', 'Ƶ 5.40 in all'],
            'why' => 'The TOTAL line says Ƶ 10.80: Ƶ 3.20 + Ƶ 5.40 + Ƶ 1.30 + Ƶ 0.90. The Ƶ 20.00 is the money Mia gave.',
            'alt' => 'A receipt from the Zedville Paper Shop: notebook Ƶ 3.20, pencil case Ƶ 5.40, glue stick Ƶ 1.30, ruler Ƶ 0.90. Total Ƶ 10.80, paid in cash Ƶ 20.00.',
        ],
        [
            'text' => 'Mia paid with a Ƶ 20 note. How much change should she get?',
            'options' => ['Ƶ 9.20 in change', 'Ƶ 10.80 in change', 'Ƶ 10.20 in change', 'Ƶ 30.80 in change'],
            'why' => 'Change = what she gave − the total: Ƶ 20.00 − Ƶ 10.80 = Ƶ 9.20.',
            'alt' => 'A receipt from the Zedville Paper Shop: notebook Ƶ 3.20, pencil case Ƶ 5.40, glue stick Ƶ 1.30, ruler Ƶ 0.90. Total Ƶ 10.80, paid in cash Ƶ 20.00.',
        ],
        [
            'text' => 'Two days later, the zip of Mia\'s pencil case breaks. What is the best thing to do?',
            'options' => ['Take the pencil case and the receipt back to the shop', 'Buy a new one: once you have paid, the shop can\'t help', 'Go back without the receipt: the shop has to believe her', 'Throw the receipt away: it was only for the till'],
            'why' => 'The receipt proves what Mia bought, where, when and for how much. A pencil case that breaks after two days is faulty: with the receipt, the shop can repair it, change it or give her money back.',
            'alt' => 'The pencil case with a broken zip, next to its receipt: Zedville Paper Shop, 14 May, pencil case Ƶ 5.40. Today is 16 May.',
        ],
        [
            'text' => 'Leo ordered sports clothes from ZedSport, an online shop. A few days later he got this invoice. Why did ZedSport send it?',
            'options' => ['Because Leo has to pay ZedSport for what he ordered', 'Because ZedSport has to pay Leo', 'Because Leo has already paid everything', 'Because it is an advert for new clothes'],
            'why' => 'An invoice asks the buyer to pay. "Already paid: Ƶ 0.00" shows that Leo still has to pay ZedSport all of it.',
            'alt' => 'An invoice from ZedSport to Leo Santos, 2 June: 2 hoodies at Ƶ 20.00 (Ƶ 40.00), 1 cap Ƶ 9.00, delivery Ƶ 5.00. Total before VAT Ƶ 54.00, VAT 10%: Ƶ 5.40, total Ƶ 59.40, already paid Ƶ 0.00. To pay: Ƶ 59.40 by 30 June.',
        ],
        [
            'text' => 'How much does ZedSport charge for delivery, and by when must Leo pay?',
            'options' => ['Ƶ 5.00, by 30 June', 'Ƶ 5.00, by 2 June', 'Ƶ 5.40, by 30 June', 'Ƶ 59.40, by 30 June'],
            'why' => 'The delivery line says Ƶ 5.00, and the last line says "Pay by 30 June". 2 June is the date of the invoice, and Ƶ 5.40 is the VAT.',
            'alt' => 'An invoice from ZedSport to Leo Santos, 2 June: 2 hoodies at Ƶ 20.00 (Ƶ 40.00), 1 cap Ƶ 9.00, delivery Ƶ 5.00. Total before VAT Ƶ 54.00, VAT 10%: Ƶ 5.40, total Ƶ 59.40, already paid Ƶ 0.00. To pay: Ƶ 59.40 by 30 June.',
        ],
        [
            'text' => 'Leo only got one hoodie, but the invoice charges two. When ZedSport corrects it, which lines change?',
            'options' => ['The hoodies, the total before VAT, the VAT and the total', 'Only the hoodies and the total', 'Only the hoodies', 'The hoodies, the delivery and the total'],
            'why' => 'The hoodies go down to Ƶ 20.00, so the total before VAT goes down too. The VAT is 10% of that total, so it changes, and the total to pay changes with it. The delivery stays the same.',
            'alt' => 'The ZedSport invoice with the hoodie line circled: it charges 2 hoodies, but the parcel had 1 hoodie and 1 cap.',
        ],
        [
            'text' => 'What should the right total be?',
            'options' => ['Ƶ 37.40 to pay', 'Ƶ 39.40 to pay', 'Ƶ 34.00 to pay', 'Ƶ 31.90 to pay'],
            'why' => 'With one hoodie: Ƶ 20.00 + Ƶ 9.00 + Ƶ 5.00 = Ƶ 34.00 before VAT. The VAT is 10%: Ƶ 3.40. Total: Ƶ 34.00 + Ƶ 3.40 = Ƶ 37.40. Ƶ 59.40 − Ƶ 20.00 = Ƶ 39.40 forgets that the VAT goes down too.',
            'alt' => 'The ZedSport invoice with the hoodie line circled: it charges 2 hoodies, but the parcel had 1 hoodie and 1 cap.',
        ],
    ],
];
