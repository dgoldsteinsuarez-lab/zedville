<?php

// FinHero Task 29, «Shop safely online» (App\Services\Finhero\Pisa\ShopSafelyOnline). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Shop safely online',
    'intro' => 'Buying online is quick, but there are fake shops and hidden costs. Learn to spot a secure page, to pay safely and to read the small print.',
    'help' => [
        'Before you type your card details, look at the address bar: the address must start with https and show a padlock. Then the data travel encrypted.',
        'A padlock doesn\'t prove that a shop is honest: fake shops can have one too. Check the other signs: a price far too low, no address or phone number, a countdown that rushes you.',
        'Buy only on your own phone or computer, at home. A public computer, like one in an internet café, can record everything you type.',
        'Pay with a known payment service or a virtual card: the shop never sees your card number. No shop and no bank ever asks for your PIN.',
        'Read the small print. ‘Only Ƶ 1.50’ can mean Ƶ 1.50 every day: in a 30-day month, 30 × Ƶ 1.50 = Ƶ 45.00.',
        'If you typed your card details on a fake page, call your bank at once to block the card: Universal Bank, 900 555 010.',
    ],
    'questions' => [
        [
            'text' => 'Kai is buying football boots online. Which sign shows that this payment page is secure?',
            'options' => ['The address starts with https and has a padlock', 'The Pay button is big and green', 'The page also asks for the card\'s PIN', 'The price is written in big letters'],
            'why' => 'https and the padlock mean that the data travel encrypted between Kai and the shop. The colour of a button proves nothing, and no shop ever asks for your PIN.',
            'alt' => 'A payment page. In the address bar, a padlock and https://www.zedshop.zv/pay. Football boots, Ƶ 45.00. Pay with: card, ZedPay (payment service) or bank transfer. A card number box and a button: Pay Ƶ 45.00.',
        ],
        [
            'text' => 'Kai is at an internet café. He wants to pay for the boots there, with his card. What is the safest thing to do?',
            'options' => ['Wait and pay at home, on his own phone or computer', 'Pay there: the shop\'s page has a padlock', 'Pay there, and save his card on that computer for next time', 'Pay there, and close the browser when he finishes'],
            'why' => 'A public computer can have a hidden program that records everything you type, even on a page with a padlock: the padlock protects the connection, not the computer. Kai should pay on his own device.',
            'alt' => 'An internet café with a row of public computers. One screen shows a shop\'s payment page with a padlock.',
        ],
        [
            'text' => 'Back home, Kai pays for the boots. Which way of paying is the safest for him?',
            'options' => ['ZedPay, a known payment service: the shop never sees his card number', 'Typing his card number and also his PIN', 'Sending the shop a photo of his card by message', 'A bank transfer in advance, to a shop he doesn\'t know'],
            'why' => 'With a known payment service (or a virtual card from his bank), the shop never gets his real card number. No shop needs his PIN, a photo of a card is easy to steal, and a transfer to an unknown shop is hard to get back.',
            'alt' => 'A payment page. In the address bar, a padlock and https://www.zedshop.zv/pay. Football boots, Ƶ 45.00. Pay with: card, ZedPay (payment service) or bank transfer. A card number box and a button: Pay Ƶ 45.00.',
        ],
        [
            'text' => 'Lina sees this advert on a games website and texts JOKE. She never texts STOP. How much does she pay for the first 10 days?',
            'options' => ['Ƶ 20.00 in all', 'Ƶ 2.00 in all', 'Ƶ 18.00 in all', 'Ƶ 12.00 in all'],
            'why' => 'The small print says Ƶ 2.00 a day, not Ƶ 2.00 once: 10 days × Ƶ 2.00 = Ƶ 20.00. Ƶ 2.00 is only what she pays on the first day.',
            'alt' => 'An advert: ‘A joke on your phone every day! Only Ƶ 2.00*. Text JOKE to 55 210.’ The small print: ‘*Ƶ 2.00 a day until you text STOP to 55 210.’',
        ],
        [
            'text' => 'What is the most important lesson from this advert?',
            'options' => ['Read the small print before you accept: the real cost can be hidden there', 'The price in big letters is always the total you pay', 'Signing up by text message is always free', 'A cheap offer can\'t cost much, even if you forget about it'],
            'why' => 'The big letters said ‘only Ƶ 2.00’, but the small print said Ƶ 2.00 every day. In a 30-day month, that is 30 × Ƶ 2.00 = Ƶ 60.00, until Lina texts STOP.',
            'alt' => 'An advert: ‘A joke on your phone every day! Only Ƶ 2.00*. Text JOKE to 55 210.’ The small print: ‘*Ƶ 2.00 a day until you text STOP to 55 210.’',
        ],
        [
            'text' => 'Nora finds this shop. Its page has a padlock. Which signs show that it is probably a fake shop?',
            'options' => ['The price is far too low, there is no address or phone, and a countdown rushes her', 'None: the padlock proves that the shop is honest', 'Only the countdown: big discounts are normal in the sales', 'The padlock and the https: honest shops don\'t use them'],
            'why' => 'Trainers for Ƶ 18.00 instead of Ƶ 120.00 (85% off), no address or phone to complain to, and a clock that rushes her to pay: together, they are the signs of a fake shop. A padlock only means that the connection is encrypted: fake shops can have one too.',
            'alt' => 'A shop page. In the address bar, a padlock and https://zedsneakers-outlet.zv. Trainers for Ƶ 18.00 instead of Ƶ 120.00: 85% off. Offer ends in 04:59. Contact: no address and no phone number.',
        ],
    ],
];
