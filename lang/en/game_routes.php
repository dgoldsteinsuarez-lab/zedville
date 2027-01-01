<?php

// "Trade routes": a shop orders a product and its parts have to be bought around the world (App\Support\TradeRoutes).
// _hy: what a hybrid class reads, in its two languages, instead of the longer text.
return [
    'pick' => 'What do you want to make?',
    'pick_sub' => 'Buy its parts around the world and get them there on time.',
    'names' => ['lipstick' => 'A lipstick', 'spread' => 'A cocoa spread', 'jeans' => 'A pair of jeans', 'phone' => 'A phone'],

    // the order
    'order' => 'A shop calls you',
    'want' => ['lipstick' => 'I need :thousand lipsticks', 'spread' => 'I need :thousand jars of cocoa spread', 'jeans' => 'I need :hundred pairs of jeans', 'phone' => 'I need a new phone'],
    'pays' => 'It pays',
    'limit' => 'Deadline',
    'factory' => ['lipstick' => 'Factory in Italy', 'spread' => 'Factory in Canada', 'jeans' => 'Cloth and sewing in Bangladesh', 'phone' => 'Put together in India'],
    'you' => 'You buy the parts. What is left over is yours.',
    'you_hy' => 'Buy the parts: what is left over is yours.',
    'begin' => 'Start',

    // each part
    'part' => 'Part :n of :all',
    'parts' => ['wax' => 'Carnauba wax', 'red' => 'Carmine red', 'tube' => 'Plastic tube', 'cocoa' => 'Cocoa', 'sugar' => 'Sugar', 'nuts' => 'Hazelnuts', 'cotton' => 'Cotton', 'dye' => 'Blue dye', 'zip' => 'Zip', 'chip' => 'Chip', 'screen' => 'Screen', 'magnets' => 'Magnets'],
    'about' => [
        'wax' => 'It stops the lipstick from melting.', 'red' => 'It comes from an insect that lives on cactuses.', 'tube' => 'It is the most expensive part.',
        'cocoa' => 'It only grows near the equator, with heat and lots of rain.', 'cocoa_hy' => 'It only grows near the equator.', 'sugar' => 'It is almost half of the jar!', 'nuts' => 'They give it its taste.',
        'cotton' => 'Bangladesh buys almost all of its cotton from other countries.', 'cotton_hy' => 'Bangladesh buys almost all of its cotton abroad.', 'dye' => 'It is indigo, the blue of jeans.', 'zip' => 'Look at the letters on yours.',
        'chip' => 'It is the brain of the phone.', 'screen' => 'South Korea and China make almost all of them.', 'magnets' => 'They make the phone sound and vibrate.',
    ],
    'where' => 'Where do you buy? Tap and compare.',
    'where_hy' => 'Tap a country and compare.',
    'where_one' => 'There is only one place. Tap it to see the trip.',
    'where_one_hy' => 'Tap the country to see the trip.',
    'why' => [
        'wax' => ['BR' => 'Its palm tree only grows here.'],
        'red' => ['PE' => 'It produces the most in the world.', 'MX' => 'The Aztecs already used it here.', 'ES' => 'The nearest and the most expensive.'],
        'tube' => ['CN' => 'The cheapest and the furthest.', 'TR' => 'Not expensive and not far.', 'DE' => 'Next door, but with high wages.'],
        'cocoa' => ['CI' => 'The country that grows the most.', 'GH' => 'Its neighbour, almost at the same price.', 'EC' => 'A cocoa with a rich aroma.'],
        'sugar' => ['BR' => 'The country that sells the most sugar.', 'MX' => 'Nearer and faster.'],
        'nuts' => ['TR' => 'Two of every three in the world are from here.', 'US' => 'Almost all of them grow in Oregon.', 'IT' => 'The ones from Piedmont are famous.'],
        'cotton' => ['BR' => 'The country that sells the most cotton.', 'BJ' => 'It is what this country sells most.', 'IN' => 'It is next door.'],
        'dye' => ['CN' => 'Indigo made in a factory.', 'IN' => 'Indigo from a plant, as in the past.'],
        'zip' => ['CN' => 'The cheapest one.', 'JP' => 'YKK makes them: is it on yours?'],
        'chip' => ['KR' => 'Cheaper, but one day more.', 'TW' => 'It makes 7 of every 10 of the most advanced.'],
        'screen' => ['CN' => 'Cheaper, but one day more.', 'KR' => 'More expensive, but it comes sooner.'],
        'magnets' => ['CN' => 'It makes 94 of every 100 in the world.', 'JP' => 'One of the few countries that make them too.'],
    ],
    'buy' => 'Buy',

    // always in sight: the money and the calendar
    'days' => ':n days',
    'one_day' => '1 day',
    'day' => 'Day :n',
    'shop' => 'The shop pays',
    'left' => 'For you',
    'arrives' => 'It arrives',

    // all of it bought
    'ready' => 'All bought!',
    'slowest' => 'The parts travel at the same time: you have to wait for the slowest.',
    'change' => 'Tap a part to change it.',
    'on_time' => 'It arrives on day :n, on time.',
    'late' => 'It arrives :n days late: they pay you :less less.',
    'late_one' => 'It arrives one day late: they pay you :less less.',
    'cancel' => 'It arrives :n days late: the shop does not want it any more.',
    'send' => 'Place the order',

    // what goes wrong
    'news' => 'Breaking news!',
    'event' => ['lipstick' => 'A ship blocks the Suez Canal!', 'spread' => 'Frost in Turkey!', 'jeans' => 'India stops selling its cotton!', 'phone' => 'China asks for a permit to sell magnets!'],
    'event_say' => [
        'lipstick' => 'Your tubes have to go around Africa: 12 more days.', 'spread' => 'A third of the hazelnuts are lost, and they go up all over the world.',
        'jeans' => 'It keeps it for its own factories. Nobody knows for how long.', 'jeans_hy' => 'Nobody knows for how long.',
        'phone' => 'The permit takes about 45 days, and your phone needs a magnet that costs :one.', 'phone_hy' => 'The permit takes about 45 days.',
    ],
    'safe' => [
        'lipstick' => 'Your tubes do not go through there. Buying nearby cost you more, and today it protects you.', 'lipstick_hy' => 'Your tubes do not go through there.',
        'jeans' => 'Your cotton does not come from India: it is still on its way.', 'phone' => 'Your magnets come from Japan. You paid :two more, and today your phone goes ahead.', 'phone_hy' => 'Your magnets come from Japan.',
    ],
    'do' => 'What do you do?',
    'choices' => [
        'lipstick' => ['wait' => 'Wait for the ship', 'plane' => 'Send the tubes by plane'], 'spread' => ['pay' => 'Pay the new price', 'fewer' => 'Put fewer hazelnuts in it'],
        'jeans' => ['wait' => 'Wait for India', 'recycled' => 'Use recycled cotton'], 'phone' => ['wait' => 'Wait for the permit', 'design' => 'Design a phone without magnets'],
    ],
    'buy_in' => ['BR' => 'Buy in Brazil', 'JP' => 'Buy in Japan', 'TR' => 'Buy in Turkey', 'US' => 'Buy in the United States'],
    'unknown' => 'Which day?',
    'then' => [
        'lipstick' => ['wait' => 'It is the cheapest option, but the shop won’t wait.', 'switch' => 'It costs more and it comes sooner.', 'plane' => 'It flies over the problem: fast, but expensive.'],
        'spread' => ['pay' => 'You earn less, but it tastes the same.', 'switch' => 'They went up there too, but less.', 'fewer' => 'Today you earn more. If your customers notice, tomorrow they will not come back.', 'fewer_hy' => 'Today you earn more, but your customers may notice.'],
        'jeans' => ['wait' => 'You were lucky: it only lasted a week.', 'switch' => 'More days at sea, but it arrives.', 'recycled' => 'It is made right there, from old clothes.'],
        'phone' => ['wait' => 'The whole phone waits for a part that costs :one.', 'switch' => 'Only :two more, and the phone goes ahead.', 'design' => 'A good idea for next year, not for today.'],
    ],
    'real' => [
        'lipstick' => 'In March 2021 the ship Ever Given blocked the canal for six days. More than 400 ships had to wait.',
        'spread' => 'Frost hit Turkey in 2025. Hazelnuts went from 8 to 18 dollars a kilo. In 2026 the price came down again.',
        'jeans' => 'India did it on 5 March 2012. Bangladesh bought almost half of its cotton there. A week later India sold it again.',
        'phone' => 'In May 2025 a Ford car factory stopped for a week because it had no magnets.',
    ],
    'watch' => 'Watch the trip',

    // the trip and what is left
    'trip' => 'Your order is on its way',
    'making' => 'The factory is working',
    'earn' => 'You earn :zeds!',
    'lose' => 'You lose :zeds',
    'rows' => ['pays' => 'The shop pays', 'late' => 'For being late', 'work' => 'The factory', 'parts' => 'The parts', 'event' => 'The surprise'],
    'best' => 'It was possible to earn :zeds. Will you try again?',
    'best_hy' => 'It was possible to earn :zeds.',
    'most' => 'It was not possible to earn more.',

    // one country alone
    'alone' => ['lipstick' => 'What if Italy made all of it?', 'spread' => 'What if Canada made all of it?', 'jeans' => 'What if the United States made all of it?', 'phone' => 'What if the United States made all of it?'],
    'ask' => ['time' => 'How long would it take?', 'money' => 'How much would it cost?'],
    'guess' => ['days' => '40 days', 'months' => '4 months', 'years' => '2 years'],
    'world' => 'Buying around the world',
    'only' => ['lipstick' => 'Only Italy', 'spread' => 'Only Canada', 'jeans' => 'Only the United States', 'phone' => 'Only the United States'],
    'time' => ['lipstick' => '4 months', 'spread' => '6 years', 'jeans' => '5 months', 'phone' => 'more than 3 years'],
    'how' => [
        'lipstick' => 'It would have to breed the insects, test another wax and make the mould for the tubes.', 'lipstick_hy' => 'It would have to breed insects and make moulds.',
        'spread' => 'The cocoa would need a heated greenhouse. And a hazel tree takes six years to give nuts.', 'spread_hy' => 'The cocoa would need a heated greenhouse.',
        'jeans' => 'Cotton costs the same in Texas. The sewing is what is expensive: people earn much more there.', 'jeans_hy' => 'The sewing is what is expensive: people earn much more there.',
        'phone' => 'It would have to build new factories. The one for chips alone takes 38 months.', 'phone_hy' => 'It would have to build new factories.',
    ],
    'real_alone' => [
        'lipstick' => 'In 2009 a student made a toaster alone, from the iron to the plastic. It took nine months and £1,187. In a shop it cost £4.',
        'spread' => 'In 1776 the economist Adam Smith said it about wine: with greenhouses, Scotland could make it too, but it would cost 30 times more.',
        'jeans' => 'A factory in Oklahoma makes jeans there: each pair costs it more than 66 dollars. It sells the pair sewn in Bangladesh for 40.',
        'phone' => 'In 2025 an expert worked it out for an iPhone made only in the United States: 3,500 dollars instead of 1,000.',
    ],

    // what one takes away
    'idea' => [
        'chain' => 'Cheap and far, or expensive and near?', 'special' => 'Each country sells what it does best', 'absolute' => 'Each country sells what it does best',
        'labour' => 'Cotton costs almost the same everywhere', 'comparative' => 'Cotton costs almost the same everywhere', 'neck' => 'A part that costs :one can stop a phone that costs :whole',
    ],
    'idea_say' => [
        'chain' => 'Many companies buy in two places, in case one fails.',
        'special' => 'Canada buys cocoa where it grows. Making it all at home would cost about five times as much.', 'special_hy' => 'Making it all at home would cost about five times as much.',
        'absolute' => 'Canada buys cocoa where it grows. Making it all at home would cost about five times as much.', 'absolute_hy' => 'Making it all at home would cost about five times as much.',
        'labour' => 'What changes is what people earn for sewing. That gives jobs in Bangladesh and cheap clothes all over the world, but many wages are very low.', 'labour_hy' => 'What changes is what people earn for sewing.',
        'comparative' => 'What changes is what people earn for sewing. That gives jobs in Bangladesh and cheap clothes all over the world, but many wages are very low.', 'comparative_hy' => 'What changes is what people earn for sewing.',
        'neck' => 'That is why companies look for more than one seller of what must not run out.', 'neck_hy' => 'That is why it is better to have more than one seller.',
    ],
    'term' => ['chain' => 'Supply chain', 'special' => 'Specialisation', 'absolute' => 'Absolute advantage', 'labour' => 'Labour cost', 'comparative' => 'Comparative advantage', 'neck' => 'Bottleneck'],
    'term_say' => [
        'chain' => 'The whole journey of a product, from its parts to the shop.', 'special' => 'Doing what you do best and buying the rest.',
        'absolute' => 'Making something with fewer resources than the others.', 'labour' => 'What it costs to pay the people who make a product.',
        'comparative' => 'Doing what makes you give up the least. In the United States, an hour of sewing means not making things that are worth more.', 'comparative_hy' => 'Doing what makes you give up the least.',
        'neck' => 'The narrowest point, which slows down all the rest.',
    ],
    'other' => 'Another product',
    'approx' => 'Prices are approximate.',

    'places' => ['BD' => 'Bangladesh', 'BJ' => 'Benin', 'BR' => 'Brazil', 'CA' => 'Canada', 'CI' => 'Ivory Coast', 'CN' => 'China', 'DE' => 'Germany', 'EC' => 'Ecuador', 'ES' => 'Spain', 'GH' => 'Ghana', 'IN' => 'India', 'IT' => 'Italy', 'JP' => 'Japan', 'KR' => 'South Korea', 'MX' => 'Mexico', 'PE' => 'Peru', 'TR' => 'Turkey', 'TW' => 'Taiwan', 'US' => 'United States'],
    'alt' => [
        'call' => 'A shopkeeper on the phone in her shop, with empty shelves.', 'full' => 'Somebody delivers the boxes and the shopkeeper celebrates: the shop is full.', 'late' => 'The shop is still empty. The customers ask, and the shopkeeper looks at them beside a clock.',
        'suez' => 'A huge ship, stuck across the Suez Canal. The others wait in a line.', 'frost' => 'A farmer with hazelnuts in their hands, among hazel trees covered in ice.', 'cotton' => 'A guard stops a buyer. Behind them there is a warehouse full of cotton.',
        'magnet' => 'An assembly line at a standstill: the phones are missing a round piece and the box is empty.', 'alone_lipstick' => 'A boy waits next to an hourglass, among cactuses full of red insects.',
        'alone_spread' => 'Cocoa trees in a heated greenhouse, in the middle of the snow.', 'alone_jeans' => 'One person sews jeans alone. The label says 66 dollars.', 'alone_phone' => 'A phone factory that is being built, with cranes and a digger.',
    ],
];
