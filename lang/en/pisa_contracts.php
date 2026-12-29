<?php

// FinHero Task 23, «Contracts and safe giving» (App\Services\Finhero\Pisa\ContractsAndGiving). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Contracts and safe giving',
    'intro' => 'Whoever signs a contract must keep it until it ends, even if they stop using what they pay for. And when you give money to a charity, you choose a safe way to do it.',
    'help' => [
        'Whoever signs a contract must keep it. A promise from someone else doesn\'t change who has to pay.',
        'What a contract costs in all: the monthly fee × the number of months + what you pay at the start. For example: Ƶ 12.00 × 18 months = Ƶ 216.00, plus Ƶ 30.00 at the start = Ƶ 246.00.',
        'Giving back what you got, like a phone, doesn\'t end a contract. The contract says how to end it early and what that costs.',
        'Before you switch to a cheaper offer, add it all up: the fee to end the old contract + the new monthly fees. Compare that with what is still left to pay on the old one.',
        'Give to a charity only through its official website, which you look up yourself, or with a transfer or a standing order to the account shown there.',
        'Never give your card number, the 3 digits on the back or your PIN to someone who calls you. If you already did, call your bank at once to block the card.',
    ],
    'questions' => [
        [
            'text' => 'Nora signs this contract with a gym. Who has to pay the monthly fee?',
            'options' => ['Nora, because she signed it', 'The gym, because it wrote the contract', 'Nobody, in the months Nora doesn\'t go', 'Anyone who goes to the gym with Nora'],
            'why' => 'Whoever signs a contract agrees to keep it. Nora signed, so she pays Ƶ 20.00 every month for 12 months, even in the months she doesn\'t go.',
            'alt' => 'A gym contract for Nora Lind: Ƶ 20.00 a month for 12 months, signed by Nora.',
        ],
        [
            'text' => 'Leo is too young to sign a phone contract, so his father, Omar, signed this one for him. Leo promised to pay the bills himself, but he hasn\'t paid for two months. Who must pay ZedMobile?',
            'options' => ['Omar, because he signed the contract', 'Leo, because he uses the phone', 'The shop that sold the phone', 'Nobody, because Leo is too young'],
            'why' => 'Omar signed, so he is ZedMobile\'s customer, and he must pay. Leo\'s promise is between Leo and his father, not with ZedMobile.',
            'alt' => 'ZedMobile contract summary: customer Omar Reyes, 24 months, Ƶ 15.00 a month, Ƶ 49.00 for the phone at the start, Ƶ 50.00 to end it early, and Omar\'s signature.',
        ],
        [
            'text' => 'Leo doesn\'t want the phone any more, so he takes it back to the ZedMobile shop. Does that end the contract?',
            'options' => ['No: the contract goes on, and the monthly fees must be paid', 'Yes: without the phone, there is nothing to pay', 'Yes, if the phone still works', 'No, but from now on the shop pays the fees'],
            'why' => 'Giving the phone back doesn\'t end the contract. Omar signed for 24 months: he pays Ƶ 15.00 every month until the end, or Ƶ 50.00 to end it early, as the contract says.',
            'alt' => 'At the ZedMobile counter, Leo hands his phone to the shop assistant and says: “I\'m giving the phone back!”',
        ],
        [
            'text' => 'Mia wants to give Ƶ 5.00 every month to ZedPaws, an animal charity. Which way is safe?',
            'options' => ['A standing order from her bank to the account on ZedPaws\' official website', 'Giving her card number to the person from ZedPaws who phones her', 'Paying through the link in a text message signed by ZedPaws', 'A transfer to the account in a post that many people share on social media'],
            'why' => 'Safe giving goes through the charity\'s official website, which you look up yourself, or a transfer or a standing order to the account it shows. A call, a text message or a post can use the charity\'s name without being from it. That is how you give to your charity in Zedville: with a standing order from Universal Bank.',
            'alt' => 'ZedPaws\' official website, www.zedpaws.zv: to donate, a transfer to its account ZV41 2000 7310.',
        ],
        [
            'text' => 'Look at Omar\'s contract again. What does the whole contract cost him: the 24 monthly fees and the phone?',
            'options' => ['Ƶ 409.00 in total', 'Ƶ 360.00 in total', 'Ƶ 64.00 in total', 'Ƶ 1,176.00 in total'],
            'why' => '24 months × Ƶ 15.00 = Ƶ 360.00. Plus Ƶ 49.00 for the phone at the start: Ƶ 360.00 + Ƶ 49.00 = Ƶ 409.00. Look at the total, not just the monthly fee.',
            'alt' => 'ZedMobile contract summary: customer Omar Reyes, 24 months, Ƶ 15.00 a month, Ƶ 49.00 for the phone at the start, Ƶ 50.00 to end it early, and Omar\'s signature.',
        ],
        [
            'text' => 'Elif gets this call. What should she do?',
            'options' => ['Say no and hang up. If she wants to give, she does it herself on ZedPaws\' official website', 'Give her card number, but not the 3 digits on the back', 'Give her card details, because ZedPaws is a real charity', 'Ask the caller\'s name, and then give her card details'],
            'why' => 'Anyone can say they are calling from a charity. With your card number and the 3 digits on the back, they could take money from your card again and again. Hang up, and give only through the charity\'s official website, which you look up yourself. If you already gave your details, call your bank to block the card.',
            'alt' => 'A call from an unknown number. The caller says: “Hello! I\'m calling from ZedPaws, the animal charity. Can you give Ƶ 20.00 today?” And then: “Just tell me your card number and the 3 digits on the back.”',
        ],
        [
            'text' => 'Omar has 6 months left on his ZedMobile contract. TalkZed offers him a cheaper plan. Over these 6 months, which is cheaper, and by how much?',
            'options' => ['Keeping the contract: Ƶ 14.00 less', 'Switching to TalkZed: Ƶ 36.00 less', 'Switching to TalkZed: Ƶ 6.00 less every month', 'They cost the same'],
            'why' => 'Keeping it: 6 × Ƶ 15.00 = Ƶ 90.00. Switching: Ƶ 50.00 to end it early + 6 × Ƶ 9.00 = Ƶ 104.00. Keeping it costs Ƶ 104.00 − Ƶ 90.00 = Ƶ 14.00 less. Without the Ƶ 50.00, switching would look Ƶ 36.00 cheaper. Better: wait 6 months, then switch for free.',
            'alt' => 'Omar\'s ZedMobile contract: Ƶ 15.00 a month, 6 months left, Ƶ 50.00 to end it early. TalkZed\'s new offer: Ƶ 9.00 a month, no minimum period.',
        ],
    ],
];
