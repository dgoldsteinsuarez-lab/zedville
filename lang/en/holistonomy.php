<?php

// Holistonomy (HolistonomyController, App\Support\Dominoes): 26 chains of the economy as dominoes. Each chain has
// its name and when it happened, five dominoes and two other endings (what falls | why, in one short sentence), and
// one that doesn't fall.
return [
    'name' => 'Holistonomy',
    'sub' => 'The domino effect of the economy',
    'lead' => 'In the economy everything is connected: one change causes another.',
    'word' => 'Holistic + economy: looking at the whole, not at one piece.',
    'parts' => [
        'world' => 'The world',
        'firms' => 'Companies and inventions',
        'choose' => 'Choose well',
        'future' => 'Think long term',
        'city' => 'Living together',
    ],
    'pick' => 'Choose a topic: you will see one change and what it causes.',
    'found' => ':n of :all chains discovered',
    'groups' => [
        'food' => 'Food and farming',
        'energy' => 'Energy and transport',
        'tech' => 'Technology and fashion',
        'money' => 'Money and government',
        'mining' => 'Mining',
    ],
    'next' => 'What does this cause?',
    'yes' => 'Yes!',
    'later' => 'That happens too, but later. What comes first?',
    'side' => 'Well spotted! This happens too.',
    'no' => 'No, that doesn\'t happen. Read the last domino again.',
    'done' => 'You have completed the chain!',
    'path' => 'It began with “:a” and ended with “:b”.',
    'more' => 'This happens too',
    'again' => 'Play it again',
    'other' => 'Choose something else',
    'case' => 'The detective',
    'case_text' => 'These are the last two effects. What started it all?',
    'case_yes' => 'Case solved! It started here.',
    'case_no' => 'No, it wasn\'t that. Try another.',
    'case_see' => 'See the chain',
    'case_new' => 'Another case',
    'real' => 'Most of these chains really happened.',
    'chains' => [
        'gas' => [
            'name' => 'Gas', 'when' => 'Europe, 2021–22',
            'falls' => [
                ['Gas runs short', 'Less gas arrives from abroad.'],
                ['Fertiliser costs more', 'It is made with gas.'],
                ['Farmers use less fertiliser', 'It is too expensive for them.'],
                ['Less maize and wheat grows', 'Plants need that food.'],
                ['Bread and meat cost more', 'Wheat makes bread, and maize feeds animals.'],
            ],
            'also' => [
                ['Fizzy drinks run out of bubbles', 'Their CO₂ comes from the fertiliser factories.'],
                ['Farmers grow more soya', 'It hardly needs that fertiliser.'],
            ],
            'stays' => 'Bread gets cheaper',
        ],
        'coffee' => [
            'name' => 'Coffee', 'when' => 'Brazil, July 2021',
            'falls' => [
                ['Frost burns the coffee plants', 'Coffee can\'t stand ice.'],
                ['There is less coffee the next year', 'A damaged plant needs years to recover.'],
                ['Coffee beans cost more', 'People want the same coffee, and there is less.'],
                ['Your cup of coffee costs more', 'A café has to buy those beans.'],
                ['Some people switch to tea', 'When something costs more, we look for something else.'],
            ],
            'also' => [
                ['Other coffee countries earn more', 'They sell at the higher price.'],
                ['Same price, less coffee in the pack', 'This trick is called shrinkflation.'],
            ],
            'stays' => 'Cafés give coffee away',
        ],
        'cocoa' => [
            'name' => 'Cocoa', 'when' => 'West Africa, 2023–24',
            'falls' => [
                ['Rain and disease hit the cocoa trees', 'Most of the world\'s cocoa grows there.'],
                ['The harvest is much smaller', 'Sick trees give less fruit.'],
                ['Cocoa reaches a record price', 'All the chocolate makers want the little there is.'],
                ['Chocolate costs more', 'Cocoa is its main ingredient.'],
                ['Chocolate bars get smaller', 'Brands don\'t want to raise the price too much.'],
            ],
            'also' => [
                ['More biscuit, less cocoa', 'Biscuit and fillings are cheaper.'],
                ['Farmers plant more cocoa trees', 'In a few years there will be more cocoa.'],
            ],
            'stays' => 'Chocolate gets cheaper',
        ],
        'eggs' => [
            'name' => 'Eggs', 'when' => 'United States, 2022–23',
            'falls' => [
                ['Bird flu reaches the farms', 'Wild birds pass the virus on to the hens.'],
                ['There are millions fewer hens', 'Farms have to stop the virus.'],
                ['There are far fewer eggs', 'A young hen needs months to start laying.'],
                ['Eggs cost much more', 'Almost everyone still buys them.'],
                ['Cakes cost more', 'Bakeries use eggs in almost everything.'],
            ],
            'also' => [
                ['Eggs come from other countries', 'There aren\'t enough at home.'],
                ['People buy more beans and chicken', 'They look for another protein.'],
            ],
            'stays' => 'Omelettes get cheaper',
        ],
        'bees' => [
            'name' => 'Bees', 'when' => 'All over the world',
            'falls' => [
                ['Many bees die', 'Pesticides, mites and diseases harm them.'],
                ['Fewer flowers get pollen', 'Bees carry it from flower to flower.'],
                ['Almond and apple trees give less', 'A flower without pollen gives no fruit.'],
                ['Almonds and apples cost more', 'There are fewer for everyone.'],
                ['Almond drink costs more', 'It is made with almonds.'],
            ],
            'also' => [
                ['Farmers rent beehives', 'In California, lorries take bees to the almond trees.'],
                ['There is less honey', 'Fewer bees make less honey.'],
            ],
            'stays' => 'Fruit gets cheaper',
        ],
        'oil' => [
            'name' => 'Oil', 'when' => 'It has happened many times',
            'falls' => [
                ['Oil costs more', 'The countries that produce it pump less.'],
                ['Petrol costs more', 'It is made from oil.'],
                ['Moving things costs more', 'Lorries, ships and planes burn fuel.'],
                ['Almost everything costs a bit more', 'What you buy has travelled to the shop. This is inflation.'],
                ['The central bank raises interest rates', 'It wants to slow inflation down.'],
            ],
            'also' => [
                ['More people take the bus', 'It costs less than driving.'],
                ['Flights cost more', 'Planes fly on fuel made from oil.'],
            ],
            'stays' => 'Parcels travel for free',
        ],
        'suez' => [
            'name' => 'Container ship', 'when' => 'Suez Canal, March 2021',
            'falls' => [
                ['A giant ship blocks the canal', 'It stays stuck for six days.'],
                ['Hundreds of ships wait', 'The other way goes around the whole of Africa.'],
                ['Goods arrive weeks late', 'The trip is longer and containers run short.'],
                ['Shops run out of furniture and clothes', 'Many of them come on those ships.'],
                ['Some prices go up', 'There is less to sell, and transport cost more.'],
            ],
            'also' => [
                ['Some factories stop', 'They are waiting for parts.'],
                ['Shipping companies earn more', 'They charge more for each container.'],
            ],
            'stays' => 'Shops have too many toys',
        ],
        'rhine' => [
            'name' => 'River', 'when' => 'Germany, 2018 and 2022',
            'falls' => [
                ['The river Rhine has very little water', 'The summer is very dry.'],
                ['Ships carry only part of their load', 'A full ship would touch the bottom.'],
                ['Moving fuel by river costs more', 'The same load needs more trips.'],
                ['Petrol costs more in southern Germany', 'Less fuel arrives there.'],
                ['Some factories make less', 'Their materials don\'t arrive on time.'],
            ],
            'also' => [
                ['Goods go by train and lorry', 'They cost more than ships.'],
                ['Power stations make less electricity', 'They cool down with river water.'],
            ],
            'stays' => 'Ships go faster',
        ],
        'lithium' => [
            'name' => 'Lithium', 'when' => 'Imagine it',
            'falls' => [
                ['A huge lithium mine is found', 'Batteries need this metal.'],
                ['Years later, lithium costs less', 'The mine is open and there is much more.'],
                ['Batteries cost less', 'Lithium is a big part of their cost.'],
                ['Electric cars cost less', 'The battery is one of their most expensive parts.'],
                ['People buy less petrol', 'More of them drive electric cars.'],
            ],
            'also' => [
                ['The town near the mine grows', 'Jobs and roads arrive. Its water needs care.'],
                ['Solar power works at night too', 'Batteries keep it until then.'],
            ],
            'stays' => 'Batteries cost more',
        ],
        'heat' => [
            'name' => 'Heatwave', 'when' => 'Any very hot summer',
            'falls' => [
                ['A heatwave arrives', 'Very hot days, for weeks.'],
                ['Everyone turns on the air conditioning', 'Homes and shops are too hot.'],
                ['We use much more electricity', 'Millions of machines run at the same time.'],
                ['Electricity costs more at busy hours', 'More expensive power stations have to start.'],
                ['Some factories slow down', 'At that price it isn\'t worth it.'],
            ],
            'also' => [
                ['Nuclear power stations make less', 'Warm rivers don\'t cool them well (France, 2022).'],
                ['Fans and ice cream sell out', 'Everyone wants to cool down.'],
            ],
            'stays' => 'Electricity is free',
        ],
        'chips' => [
            'name' => 'Chips', 'when' => 'All over the world, 2021',
            'falls' => [
                ['The best chip factory stops', 'An earthquake or a power cut is enough.'],
                ['Chips run short', 'Almost nobody else can make them.'],
                ['Fewer new cars are made', 'One car needs hundreds of chips.'],
                ['Used cars cost more', 'If you can\'t find a new one, you look for a used one.'],
                ['Families wait to change cars', 'Cars are expensive and take months to arrive.'],
            ],
            'also' => [
                ['Consoles are resold for more', 'There are fewer than people want.'],
                ['AI costs more', 'Its data centres need those chips.'],
            ],
            'stays' => 'New cars pile up in the shops',
        ],
        'shares' => [
            'name' => 'Shares', 'when' => 'Imagine it',
            'falls' => [
                ['The founder of a chip company leaves', 'This person held all the teams together.'],
                ['Investors start to doubt', 'Who will lead the company now?'],
                ['The company\'s shares fall', 'A share\'s price shows what people expect the company to earn.'],
                ['Investment funds are worth less', 'They own a part of the company.'],
                ['Some pension savings shrink', 'That money is invested in those funds.'],
            ],
            'also' => [
                ['Suppliers ask for written contracts', 'With the founder, a handshake was enough.'],
                ['The company\'s customers design their own chips', 'They don\'t want to depend on it.'],
            ],
            'stays' => 'The company\'s shares reach a record',
        ],
        'ai' => [
            'name' => 'Artificial intelligence', 'when' => 'Now',
            'falls' => [
                ['An AI does days of work in minutes', 'It has learned from millions of texts.'],
                ['Companies need fewer people for those tasks', 'The machine does a part of them.'],
                ['Companies look for people who can check the AI', 'It makes mistakes.'],
                ['More people take courses', 'They train for the new jobs.'],
                ['New jobs appear', 'Every new technology brings some.'],
            ],
            'also' => [
                ['Translations cost less', 'They take much less time.'],
                ['Data centres use more electricity', 'They run day and night.'],
            ],
            'stays' => 'Nobody needs to study',
        ],
        'trainers' => [
            'name' => 'Trainers', 'when' => 'On your phone',
            'falls' => [
                ['Someone famous wears these trainers', 'Millions of people follow them.'],
                ['The trainers go viral', 'Social media spreads a fashion in days.'],
                ['The trainers sell out', 'The brand made as many as always.'],
                ['They are resold for double the price', 'More people want them than there are pairs.'],
                ['The brand makes many more', 'But it takes the factories months.'],
            ],
            'also' => [
                ['Fakes and scams appear', 'Some people take advantage of the hurry.'],
                ['The trainers end up in the sales', 'The fashion is over and there are pairs left.'],
            ],
            'stays' => 'The brand gives the trainers away',
        ],
        'cotton' => [
            'name' => 'Cotton', 'when' => 'When it doesn\'t rain',
            'falls' => [
                ['Drought ruins the cotton', 'Cotton needs a lot of water.'],
                ['Cotton costs more', 'There is less of it.'],
                ['T-shirts and jeans cost more', 'They are made of cotton.'],
                ['Brands use more polyester', 'It is cheaper and doesn\'t grow in a field.'],
                ['More oil is needed', 'Polyester is made from oil.'],
            ],
            'also' => [
                ['Second-hand clothes sell more', 'They cost less.'],
                ['Farmers in other countries plant cotton', 'In a year, its price falls.'],
            ],
            'stays' => 'Jeans get cheaper',
        ],
        'rates' => [
            'name' => 'Interest rates', 'when' => 'When prices rise too fast',
            'falls' => [
                ['The central bank raises interest rates', 'It wants to slow inflation down.'],
                ['Loans and mortgages cost more', 'Banks lend at a higher rate.'],
                ['Fewer homes and cars are sold', 'The monthly payments are too high for many.'],
                ['Fewer homes are built', 'Builders sell less and hire fewer people.'],
                ['Inflation slows down', 'With less spending, prices rise more slowly.'],
            ],
            'also' => [
                ['Savers earn more interest', 'The bank pays more for their money.'],
                ['The currency gets stronger', 'It attracts money from abroad.'],
            ],
            'stays' => 'Loans get cheaper',
        ],
        'zed' => [
            'name' => 'The zed', 'when' => 'Zedland',
            'falls' => [
                ['The zed is worth less against other currencies', 'For example, because interest rates fall.'],
                ['Phones and fuel from abroad cost more', 'They are paid for in foreign money.'],
                ['Shops raise the price of those products', 'They pay more for them too.'],
                ['Zedland is cheaper for tourists', 'Their money buys more zeds.'],
                ['Hotels fill up and hire more people', 'More tourists come.'],
            ],
            'also' => [
                ['Zedland sells more abroad', 'There, its products are cheaper.'],
                ['Travelling abroad costs more', 'Your zeds buy less there.'],
            ],
            'stays' => 'Foreign phones get cheaper',
        ],
        'sugar' => [
            'name' => 'Sugary drinks', 'when' => 'United Kingdom, 2018',
            'falls' => [
                ['A tax on very sugary drinks', 'The government wants people to take less sugar.'],
                ['Those drinks cost more', 'The maker adds the tax to the price.'],
                ['People buy fewer fizzy drinks', 'When the price goes up, we buy less.'],
                ['Makers take sugar out', 'With less sugar, they don\'t pay the tax.'],
                ['People take less sugar', 'The same drinks have less in them.'],
            ],
            'also' => [
                ['The tax pays for sport at school', 'The money is for everyone.'],
                ['Water and sugar-free drinks sell more', 'They don\'t pay the tax.'],
            ],
            'stays' => 'Sugary drinks get cheaper',
        ],
        'wage' => [
            'name' => 'Minimum wage', 'when' => 'Many countries',
            'falls' => [
                ['The minimum wage goes up', 'The lowest pay should be enough to live on.'],
                ['Each worker costs the company more', 'It pays more to those on the minimum.'],
                ['Some restaurants raise their prices', 'Their customers pay a part of the cost.'],
                ['Other restaurants put in screens to order', 'They need fewer people for the same work.'],
                ['Shops sell more', 'People on the minimum wage have more to spend.'],
            ],
            'also' => [
                ['Some small companies hire fewer people', 'They can\'t pay any more.'],
                ['People change jobs less often', 'They are happier with their pay.'],
            ],
            'stays' => 'Companies pay their workers less',
        ],
        'wheat' => [
            'name' => 'Wheat', 'when' => 'Ukraine, 2022',
            'falls' => [
                ['War blocks the ports', 'The wheat left by ship.'],
                ['Much less wheat reaches the world', 'It can\'t leave the country.'],
                ['Wheat costs more everywhere', 'Many countries used to buy it there.'],
                ['Bread and pasta cost more', 'They are made of wheat.'],
                ['Some families can\'t buy enough food', 'In poor countries, food takes almost all their money.'],
            ],
            'also' => [
                ['Other wheat countries earn more', 'They sell at the higher price.'],
                ['Some governments help to pay for bread', 'They spend more of their budget.'],
            ],
            'stays' => 'Pasta gets cheaper',
        ],
        'washers' => [
            'name' => 'Washing machines', 'when' => 'United States, 2018',
            'falls' => [
                ['A tax on foreign washing machines', 'A tariff is a tax on what comes from other countries.'],
                ['Foreign washing machines cost more', 'The shop pays the tax and adds it to the price.'],
                ['Those made in the country cost more too', 'With less competition, their makers can charge more.'],
                ['Even dryers cost more', 'They are sold together with washing machines.'],
                ['Each new job costs buyers a fortune', 'About 1,800 jobs, and some 815,000 dollars a year for each one.'],
            ],
            'also' => [
                ['The factories hire more people', 'They sell more machines made at home.'],
                ['The State collects more money', 'The tax is paid at the border.'],
            ],
            'stays' => 'Washing machines get cheaper',
        ],
        'copper' => [
            'name' => 'Copper mine', 'when' => 'Panama, November 2023',
            'falls' => [
                ['A big copper mine closes', 'The Supreme Court says its contract is against the constitution.'],
                ['Thousands of people lose their jobs', 'The mine and its suppliers gave work to about 40,000.'],
                ['Panama sells much less to other countries', 'The mine was 5% of its whole economy.'],
                ['The country gets a lower credit rating', 'Less tax comes in, and lenders have more doubts.'],
                ['Borrowing costs the country more', 'Lenders ask for more interest.'],
            ],
            'also' => [
                ['Foundries fight for the copper', 'Some in China make less (2024).'],
                ['Shops near the mine sell less', 'The miners were their customers.'],
            ],
            'stays' => 'More tax money comes in',
        ],
        'strike' => [
            'name' => 'Miners\' strike', 'when' => 'Chile, 2017',
            'falls' => [
                ['The biggest copper mine goes on strike', 'The workers and the company don\'t agree on pay.'],
                ['The mine stops', 'Nobody takes the copper out.'],
                ['Copper costs more', 'Buyers are afraid it will run short.'],
                ['Chile\'s economy hardly grows', 'Copper is what it sells most abroad.'],
                ['The company and the workers lose money', 'After 43 days, they go back with the old contract.'],
            ],
            'also' => [
                ['The price soon falls again', 'There was a lot of copper in the warehouses.'],
                ['Other copper mines earn more', 'They sell at the higher price.'],
            ],
            'stays' => 'The mine works faster',
        ],
        'iron' => [
            'name' => 'Iron', 'when' => 'Brazil, January 2019',
            'falls' => [
                ['A dam at an iron mine breaks', 'More than 270 people die. It was a cheap, less safe kind of dam.'],
                ['The government bans those dams', 'The company has to stop several mines.'],
                ['Much less iron leaves Brazil', 'The company was the biggest producer in the world.'],
                ['Iron costs much more', 'From 70 to more than 120 dollars a tonne.'],
                ['Mines in Australia earn more', 'They sell the same iron at a higher price.'],
            ],
            'also' => [
                ['Steel makers earn less', 'Their main material costs more.'],
                ['The company pays for the damage', 'About 7 billion dollars (2021).'],
            ],
            'stays' => 'Iron gets cheaper',
        ],
        'ecar' => [
            'name' => 'Electric cars', 'when' => 'All over the world, 2021–23',
            'falls' => [
                ['Many more electric cars are sold', 'Many governments help people to buy them.'],
                ['Battery makers need more lithium', 'Opening a new mine takes years.'],
                ['Lithium costs ten times more', 'Everyone wants the little there is.'],
                ['New mines open', 'At that price, lithium makes a lot of money.'],
                ['The price of lithium falls by almost 90%', 'All the new lithium arrives at the same time.'],
            ],
            'also' => [
                ['Batteries cost more', 'For the first time since 2010 (2022).'],
                ['Some mines close', 'At that price they lose money (2024).'],
            ],
            'stays' => 'Nobody wants lithium',
        ],
        'magnets' => [
            'name' => 'Magnets', 'when' => 'Sweden, January 2023',
            'falls' => [
                ['Rare earths are found in Sweden', 'They make the magnets of electric cars and wind turbines.'],
                ['The mine needs 10 to 15 years', 'First come the studies and the permits.'],
                ['Europe still buys from China', 'China makes more than 90% of these magnets.'],
                ['China sells far fewer magnets', 'Since April 2025, they need a permit.'],
                ['Some car factories stop', 'Every car has many small magnets.'],
            ],
            'also' => [
                ['A European law speeds up some mines', 'Their permits take about two years (2024).'],
                ['New factories in Europe and the USA', 'They cost more, but they depend less on China.'],
            ],
            'stays' => 'Europe sells its magnets to China',
        ],
    ],
];
