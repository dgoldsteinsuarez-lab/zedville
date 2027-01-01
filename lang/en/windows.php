<?php

// «Broken windows»: what is read before voting on it (resources/views/education/city-hall/_windows-story.blade.php).
// Its question is in referendums.php, its letters in mail.php ('vandalism') and its numbers in App\Services\BrokenWindows.

return [
    'steps' => ['The experiment', 'The idea', 'Zedville', 'Your vote'],
    'next' => 'Next',
    'back' => 'Back',
    'vote' => 'Go to the ballot paper',
    'again' => 'Read it again',
    'cars' => [
        'title' => '1969: two abandoned cars',
        'bronx' => 'Bronx, New York',
        'bronx_say' => 'People soon began to take pieces of this car.',
        'palo' => 'Palo Alto, California',
        'palo_say' => 'For more than a week, nobody touched this one.',
        'ask' => 'Then the researcher himself hit the second car with a hammer. What did people do?',
        'a' => [
            'join' => 'They broke it too',
            'fix' => 'They repaired it',
            'none' => 'They left it alone',
        ],
        'say' => 'People soon joined in. When something is already broken, breaking more seems less serious.',
    ],
    'idea' => [
        'title' => '“Broken windows”',
        'say' => 'In 1982, two researchers wrote: a broken window that nobody repairs shows that nobody cares, and soon there are more.',
        'metro' => 'From 1984 to 1989, the New York subway tried it: a train with new graffiti did not run until it was clean.',
        'doubt' => 'Did it lower crime? Experts still disagree. Crime also fell in cities that did not do it.',
    ],
    'bill' => [
        'title' => 'And in Zedville?',
        'say' => 'The Mayor wants to repair all the damage right away, as New York did with its trains.',
        'lamps' => ':n street lamps',
        'benches' => ':n benches',
        'shelter' => 'A bus shelter',
        'walls' => 'Cleaning the walls',
        'each' => 'Ƶ :n each',
        'total' => 'In total',
        'split' => ':total between :residents residents: :fee each, once.',
    ],
    'choice' => [
        'title' => 'This vote is about your own money',
        'yes' => 'More votes for yes',
        'yes_say' => 'Everyone pays :fee, even those who vote no. The city repairs everything.',
        'no' => 'More votes for no, or a tie',
        'no_say' => 'You pay nothing now. The damage stays, and it could reach your home.',
    ],
    'alt' => [
        'bronx' => 'A car with no wheels, a door on the ground and broken glass, in a street of brick houses.',
        'palo' => 'The same car, whole, in a quiet street with gardens.',
        'metro' => 'A worker cleans the graffiti off an underground train.',
        'broken' => 'A wall with graffiti, a broken street lamp and a broken bench.',
    ],
];
