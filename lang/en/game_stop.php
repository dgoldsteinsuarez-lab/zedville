<?php

// App\Support\Cases: 'a' are a screen's options, in order, and 'why' what each one is answered.

return [
    'start_go' => 'Start',
    'go' => 'Next',
    'back' => 'Back',
    'again' => 'Do it again',
    'real' => 'In real life',
    'real_say' => 'Zaragoza, a city in Spain, spends about €2.3 million a year on cleaning and replacing what people break.',
    'start' => [
        'title' => 'The broken bus stop',
        'say' => 'On Monday morning, the bus stop is like this. Nobody is hurt, but somebody has to pay for the repairs.',
    ],
    'who' => [
        'title' => 'Who pays?',
        'q' => 'Who pays for the new glass and the new bench?',
        'a' => [
            'driver' => 'The bus driver',
            'taxes' => 'All the residents, with their taxes',
            'free' => 'Nobody: the city has it for free',
        ],
        'why' => [
            'driver' => 'The bus driver didn\'t break it, and the bus stop isn\'t theirs. Whose is it?',
            'taxes' => 'Yes. If nobody knows who broke it, the city pays, with everyone\'s money.',
            'free' => 'The glass and the workers cost money. Where does the city get it?',
        ],
        'term' => 'Taxes',
        'term_is' => 'Money that people pay so that the city has things for everyone: streets, schools, bus stops.',
    ],
    'bill' => [
        'title' => 'The bill',
        'rows' => [
            'glass' => 'New glass',
            'bench' => 'New bench',
            'work' => 'The workers',
        ],
        'n' => [
            'glass' => ':glass',
            'bench' => ':bench',
            'work' => ':work',
        ],
        'q' => 'Zedville has :residents residents. How much does it cost each one?',
        'a' => [
            'glass' => ':glass',
            'one' => ':each',
            'all' => ':all',
        ],
        'why' => [
            'glass' => 'That is the price of the glass. Divide the total by the number of residents.',
            'one' => 'Yes: :all divided by :residents residents is :each each. It seems very little.',
            'all' => 'That is what all of them pay together. Divide it by :residents.',
        ],
    ],
    'year' => [
        'title' => 'It isn\'t the only one',
        'say' => 'This year, there have been :times repairs like this one, and each one costs :all.',
        'q' => 'How much has the city spent in the whole year?',
        'a' => [
            'sum' => ':sum',
            'one' => ':all',
            'all' => ':year',
        ],
        'why' => [
            'sum' => 'You have added :times. There are :times repairs of :all: multiply.',
            'one' => 'That is only one repair. There have been :times.',
            'all' => 'Yes: :times × :all = :year.',
        ],
    ],
    'choose' => [
        'title' => 'What else can :year buy?',
        'say' => 'Without the repairs, the city could use that money for something new.',
        'q' => 'What would you choose for Zedville?',
        'a' => [
            'books' => 'Hundreds of books for the library',
            'swings' => 'New swings for the park',
            'pool' => 'Swimming lessons for the children',
        ],
        'why' => [
            'books' => 'Good idea! But the money has gone on repairs.',
            'swings' => 'Good idea! But the money has gone on repairs.',
            'pool' => 'Good idea! But the money has gone on repairs.',
        ],
        'term' => 'Opportunity cost',
        'term_is' => 'The best thing you give up when you use your money for something else.',
    ],
    'see' => [
        'title' => 'What if you see it happening?',
        'say' => 'In the evening, you see somebody throwing stones at the bus stop.',
        'q' => 'What do you do?',
        'a' => [
            'film' => 'I film it and share it with my friends',
            'alone' => 'I go and stop them on my own',
            'tell' => 'I move away and tell an adult I trust',
        ],
        'why' => [
            'film' => 'The video doesn\'t repair anything, and it can cause problems for you too.',
            'alone' => 'They have stones: you could get hurt. What is safer?',
            'tell' => 'Yes. You are safe, and the adult can call the city or the police.',
        ],
    ],
    'card' => [
        'title' => 'What you take with you',
        'lines' => ['What belongs to everyone is paid for by everyone.', 'Small repairs add up to a lot of money.', 'Money for repairs can\'t be used for something new.'],
    ],
    'alt' => [
        'stop' => 'A bus stop with broken glass and a broken bench. A girl and her grandfather look at it.',
        'stopok' => 'The same bus stop, repaired. The girl waves.',
    ],
];
