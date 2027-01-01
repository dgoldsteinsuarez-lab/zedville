<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * The review of every text by level (31 December 2026). The database keeps the English texts; Spanish, French
 * and German are found by the English text, so a corrected English text has to change here too. Each text is
 * changed only where it is still the old one, letter by letter.
 */
return new class extends Migration
{
    private const COLUMNS = [
        'curriculum_items' => ['title', 'description'],
        'curriculum_questions' => ['question_text', 'explanation'],
        'curriculum_question_options' => ['option_text'],
        'finhero_library_modules' => ['title'],
        'finhero_library_questions' => ['question_text'],
        'finhero_library_options' => ['option_text'],
        'login_questions' => ['question'],
        'login_options' => ['option_text'],
    ];

    /** The Library, the questions of the day, the final exams and the PISA practice. */
    private const TEXTS = [
        'A bill that is paid by itself'
            => 'A bill that gets paid automatically',
        'In Zedville, your rent and school fees are needs. Your plan of the month is a want: check what is left in your current account before you choose it.'
            => 'In Zedville, your rent and school fees are needs. The plan of the month, the fun activity you choose, is a want: check what is left in your current account before you choose it.',
        'Savings are for later, not for never: once you reach your goal, spend them on it.'
            => 'You save in order to use the money one day: once you reach your goal, spend it on that.',
        'Yes: savings are for later, not for never'
            => 'Yes: that is what you were saving for',
        'That\'s fine: wants can be any amount'
            => 'That\'s fine: you can spend any amount on wants',
        'Example: 5% means 5 zeds of every 100, so 5% of your salary is about 198 zeds.'
            => 'Example: 5% means 5 zeds of every 100. With a salary of 3,950 zeds, 5% is about 198 zeds.',
        '• Allowance from parents'
            => '• Pocket money from your parents',
        'Allowance from parents'
            => 'Pocket money',
        'Why do we have to choose? The money we have is limited. Whether it\'s your Zedville salary, an allowance or a gift, there\'s only so much of it — so we have to decide what matters most. A budget helps us make those choices wisely.'
            => 'Why do we have to choose? The money we have is limited. Whether it\'s your Zedville salary, pocket money or a gift, there\'s only so much of it — so we have to decide what matters most. A budget helps us make those choices wisely.',
        '• For goals — a new game, a school trip, or even college'
            => '• For goals — a new game, a school trip, or even university',
        '• 30% Wants — things you enjoy, like games, treats or movie tickets'
            => '• 30% Wants — things you enjoy, like games, treats or cinema tickets',
        'A movie ticket, then bus fare'
            => 'A cinema ticket, then a bus ticket',
        'Candy, then concert tickets'
            => 'Sweets, then concert tickets',
        'Designer sneakers'
            => 'Designer trainers',
        'A broken refrigerator'
            => 'A broken fridge',
        'A one-time birthday gift'
            => 'A one-off birthday gift',
        '• Entertainment — movies or games cost different amounts each time'
            => '• Entertainment — the cinema or games cost different amounts each time',
        'Snacks, movie tickets, gifts'
            => 'Snacks, cinema tickets, gifts',
        'Movie tickets'
            => 'Cinema tickets',
        'Money saved for a vacation'
            => 'Money saved for a holiday',
        'A new pair of sneakers'
            => 'A new pair of trainers that are on sale this week only',
        'Fixing your bike after an unexpected flat tire'
            => 'Fixing your bike after an unexpected flat tyre',
        'To pay for a big vacation'
            => 'To pay for a big holiday',
        'A one-time concert ticket'
            => 'A one-off concert ticket',
        'Your movie tickets'
            => 'Your cinema tickets',
        'Your salary arriving by direct deposit is a deposit into your account.'
            => 'When your salary arrives by direct deposit, it is a deposit into your account.',
        'Which is the simple interest formula?'
            => 'What is the formula for simple interest?',
        'How much simple interest does 500 zeds earn at 4% per year over 2 years?'
            => 'How much simple interest do 500 zeds earn at 4% a year over 2 years?',
        'Press the link: it\'s for a good cause'
            => 'Tap the link: it\'s for a good cause',
        'Don\'t press it: look the charity up yourself'
            => 'Don\'t tap it: look the charity up yourself',
        'Which helps you reach a savings goal faster?'
            => 'Which of these helps you reach a savings goal faster?',
        'Ana starts saving at 15. Bea starts at 25 and saves more every month. They get the same interest rate. Who has more at 45?'
            => 'Ana saves 100 zeds a month from the age of 15. Bea saves 150 zeds a month from the age of 25. Both get 7% a year. Who has more at 45?',
        'Both have the same'
            => 'Both have the same: each put in 36,000 zeds',
        'It comes in a letter, and you have 30 days to pay it in “Sort out your unexpected expense”. You can pay:'
            => 'It comes in a letter, and you have 30 days to pay for it in “Sort out your unexpected expense”. You can pay:',
        'What is usually the best way to pay an emergency?'
            => 'What is usually the best way to pay for an emergency?',
        'An emergency arrives. How long do you have to pay it?'
            => 'An emergency comes up. How long do you have to pay for it?',
        'By not paying it'
            => 'By not paying',
        'You didn\'t pay an emergency in 30 days, and there\'s no money in your current account. What happens?'
            => 'You didn\'t pay for an emergency within 30 days, and there\'s no money in your current account. What happens?',
        'In the Intermediate level, Universal Bank lends only to pay an emergency or a fraud\'s loss: a simple loan over 6 months.'
            => 'In the Intermediate level, Universal Bank lends only to pay for an emergency or to cover what a fraud took from you: a simple loan over 6 months.',
        'Of the ways you can choose to pay an emergency, a loan costs the most. Your Emergency Fund costs you nothing extra.'
            => 'Of all the ways to pay for an emergency, a loan costs the most. Your Emergency Fund costs you nothing extra.',
        'Only to pay an emergency or a fraud\'s loss'
            => 'Only to pay for an emergency or to cover what a fraud took from you',
        'Which way of paying an emergency costs you the most?'
            => 'Which way of paying for an emergency costs you the most?',
        'Mia pays a 600-zed family trip with her Emergency Fund. Leo pays the same trip with a 6-month loan. Who pays more in total?'
            => 'Mia pays for a 600-zed family trip with her Emergency Fund. Leo pays for the same trip with a 6-month loan. Who pays more in total?',
        'Shopping that cost 200 zeds goes up 5%. What does it cost now?'
            => 'Your weekly shop used to cost 200 zeds, and prices go up 5%. What does it cost now?',
        'Don\'t press the link: press “Report as fraud” instead.'
            => 'Don\'t click the link: click “Report as fraud” instead.',
        'Press the link to check'
            => 'Click the link to check',
        'Don\'t press the link, and report it as fraud'
            => 'Don\'t click the link, and report it as fraud',
        'Press the link quickly so your account isn\'t blocked'
            => 'Click the link quickly so your account isn\'t blocked',
        '• Electricity — up 15%, because gas got dearer and part of the electricity is made with gas'
            => '• Electricity — up 15%, because gas got more expensive and part of the electricity is made with gas',
        'Why did electricity get dearer in Zedville?'
            => 'Why did electricity get more expensive in Zedville?',
        'Gas got dearer, and part of the electricity is made with gas'
            => 'Gas got more expensive, and part of the electricity is made with gas',
        '• Demand — how much people want to buy at each price. It slopes down: the dearer something is, the less people buy.'
            => '• Demand — how much people want to buy at each price. It slopes down: the more expensive something is, the less people buy.',
        '• Demand moves right when people have more money, a product becomes fashionable or a substitute (a product that does the same job) gets dearer. The opposite moves it left.'
            => '• Demand moves right when people have more money, a product becomes fashionable or a substitute (a product that does the same job) gets more expensive. The opposite moves it left.',
        'Demand for streaming moves left, because films got dearer'
            => 'Demand for streaming moves left, because films got more expensive',
        'A bad harvest makes strawberries dearer, and people buy fewer of them. What happened to the demand line?'
            => 'A bad harvest makes strawberries more expensive, and people buy fewer of them. What happened to the demand line?',
        'It moved right, because strawberries are dearer'
            => 'It moved right, because strawberries are more expensive',
        'Or: “The Central Bank of Zedland raises interest rates.” Loans get dearer, people spend less and prices rise more slowly.'
            => 'Or: “The Central Bank of Zedland raises interest rates.” Loans get more expensive, people spend less and prices rise more slowly.',
        'A stronger zed makes trips and goods from abroad cheaper, but Zedland\'s exports dearer for foreign buyers. A weaker zed does the opposite.'
            => 'A stronger zed makes trips and goods from abroad cheaper, but Zedland\'s exports more expensive for foreign buyers. A weaker zed does the opposite.',
        'It goes from 440 to 500 dollars: dearer for them'
            => 'It goes from 440 to 500 dollars: more expensive for them',
        'Loans get dearer, and the zed goes down as investors leave'
            => 'Loans get more expensive, and the zed goes down as investors leave',
        'Loans get dearer, people spend less, prices rise more slowly and the zed goes up'
            => 'Loans get more expensive, people spend less, prices rise more slowly and the zed goes up',
        '• Demand shifts with incomes, tastes, expectations, the number of buyers and related prices: a dearer substitute or a cheaper complement raises it (tea when coffee gets dearer; games when consoles get cheaper)'
            => '• Demand shifts with incomes, tastes, expectations, the number of buyers and related prices: a more expensive substitute or a cheaper complement raises it (tea when coffee gets more expensive; games when consoles get cheaper)',
        'A heatwave makes more people want ice cream, and at the same time the milk used to make it gets dearer. What can we say for sure?'
            => 'A heatwave makes more people want ice cream, and at the same time the milk used to make it gets more expensive. What can we say for sure?',
        'Imports get dearer, because the Zed gets weaker'
            => 'Imports get more expensive, because the zed gets weaker',
        '• Appreciation — the Zed buys more, say 1.50 dollars: imports get cheaper and exports dearer abroad'
            => '• Appreciation — the zed buys more, say 1.50 dollars: imports get cheaper and exports more expensive abroad',
        '• Depreciation — the Zed buys less, say 1 dollar: imports get dearer and exports cheaper abroad'
            => '• Depreciation — the zed buys less, say 1 dollar: imports get more expensive and exports cheaper abroad',
        'Imports get dearer in zeds; exports get cheaper abroad'
            => 'Imports get more expensive in zeds; exports get cheaper abroad',
        'Imports get cheaper in zeds; exports get dearer abroad'
            => 'Imports get cheaper in zeds; exports get more expensive abroad',
        'Your transport costs 70 zeds a month, and fuel made transportation 8% dearer. How much more do you pay over a whole year?'
            => 'Your transport costs 75 zeds a month, and fuel made transport 8% more expensive. How much more do you pay over a whole year?',
        'After the drought, olive oil is much dearer, so many shoppers switch to sunflower oil, which does the same job. What happens to the demand for sunflower oil?'
            => 'After the drought, olive oil is much more expensive, so many shoppers switch to sunflower oil, which does the same job. What happens to the demand for sunflower oil?',
        'The Central Bank of Zedland raises interest rates: loans get dearer and people spend less. On the supply-and-demand chart, which line moves, and which way?'
            => 'The Central Bank of Zedland raises interest rates: loans get more expensive and people spend less. On the supply-and-demand chart, which line moves, and which way?',
        'They get dearer in zeds'
            => 'They get more expensive in zeds',
        'The zed goes up and loans get dearer'
            => 'The zed goes up and loans get more expensive',
        'The zed goes down and loans get dearer'
            => 'The zed goes down and loans get more expensive',
        'Cinema tickets themselves get dearer'
            => 'Cinema tickets themselves get more expensive',
        'Coffee gets much dearer in Zedville. What happens in the market for tea, a substitute?'
            => 'Coffee gets much more expensive in Zedville. What happens in the market for tea, a substitute?',
        'If people expect phones to get dearer next month, the demand for phones can rise today.'
            => 'If people expect phones to get more expensive next month, the demand for phones can rise today.',
        'Olive oil got much dearer after the drought, yet the olive groves couldn\'t produce much more within six months. Why?'
            => 'Olive oil got much more expensive after the drought, yet the olive groves couldn\'t produce much more within six months. Why?',
        'Petrol gets 20% dearer. Why do people usually cut back on petrol more after five years than in the first six months?'
            => 'Petrol gets 20% more expensive. Why do people usually cut back on petrol more after five years than in the first six months?',
        'Tickets would get dearer and fewer people would take the bus'
            => 'Tickets would get more expensive and fewer people would take the bus',
        'Gas gets much dearer around the world. In Zedland, prices rise fast and, at the same time, firms cut jobs. What is this mix called?'
            => 'Gas gets much more expensive around the world. In Zedland, prices rise fast and, at the same time, firms cut jobs. What is this mix called?',
        '900 euros: dearer abroad, so Zedland may sell fewer'
            => '900 euros: more expensive abroad, so Zedland may sell fewer',
        '900 euros: dearer abroad, so Zedland will sell more'
            => '900 euros: more expensive abroad, so Zedland will sell more',
        'Zedland\'s bikes become dearer abroad, so they lose customers'
            => 'Zedland\'s bikes become more expensive abroad, so they lose customers',
        'Imagine gas gets much dearer: prices rise fast while companies sell less and unemployment rises. Why is this hard for the central bank?'
            => 'Imagine gas gets much more expensive: prices rise fast while companies sell less and unemployment rises. Why is this hard for the central bank?',
        'Because a central bank can\'t change rates when gas gets dearer'
            => 'Because a central bank can\'t change rates when gas gets more expensive',
        'News: electricity gets much dearer for Zedland\'s greenhouses, and tomatoes cost more in the shops. On the supply-and-demand chart, which line moved, and what is this kind of price rise called?'
            => 'News: electricity gets much more expensive for Zedland\'s greenhouses, and tomatoes cost more in the shops. On the supply-and-demand chart, which line moved, and what is this kind of price rise called?',
        'The zed goes up, and the laptops get dearer in zeds'
            => 'The zed goes up, and the laptops get more expensive in zeds',
        'The zed goes down, and the laptops get dearer in zeds'
            => 'The zed goes down, and the laptops get more expensive in zeds',
        'Firms borrow more to build factories, and imports get dearer'
            => 'Firms borrow more to build factories, and imports get more expensive',
        'Dollars into zeds: divide by the rate, so the price goes from 80 ÷ 1.60 = Ƶ 50 to 80 ÷ 1.25 = Ƶ 64. A weaker Zed makes imports dearer.'
            => 'Dollars into zeds: divide by the rate, so the price goes from 80 ÷ 1.60 = Ƶ 50 to 80 ÷ 1.25 = Ƶ 64. A weaker zed makes imports more expensive.',
        'A weaker Zed makes imports dearer: the same gas and petrol cost more zeds, so prices rise. To cool inflation, the central bank may raise its rate, which also tends to make the Zed stronger.'
            => 'A weaker zed makes imports more expensive: the same gas and petrol cost more zeds, so prices rise. To cool inflation, the central bank may raise its rate, which also tends to make the zed stronger.',
        'Electricity a year: A 240 × 0.25 = 60 zeds, B 120 × 0.25 = 30 zeds. Over 12 years: A 480 + 12 × 60 = 1,200 and B 720 + 12 × 30 = 1,080, so B is dearer to buy but cheaper in total, and using half the electricity is also better for the environment.'
            => 'Electricity a year: A 240 × 0.25 = 60 zeds, B 120 × 0.25 = 30 zeds. Over 12 years: A 480 + 12 × 60 = 1,200 and B 720 + 12 × 30 = 1,080, so B is more expensive to buy but cheaper in total, and using half the electricity is also better for the environment.',
        'B\'s yearly saving grows to 120 × 0.30 = 36 zeds, so 240 ÷ 36 ≈ 6.7 years. The dearer electricity is, the sooner an efficient appliance pays for itself.'
            => 'B\'s yearly saving grows to 120 × 0.30 = 36 zeds, so 240 ÷ 36 ≈ 6.7 years. The more expensive electricity is, the sooner an efficient appliance pays for itself.',
        'That\'s a loss of purchasing power. A pay rise smaller than inflation loses some too: pay 3% up and prices 5% up means about 2% less (3% − 5%).'
            => 'That\'s a loss of purchasing power. With a pay rise smaller than inflation you lose some too: pay up 3% and prices up 5% means about 2% less (3% − 5%).',
        'Cash at home earns 0%: with prices 5% up, its real interest is −5%.'
            => 'Cash at home earns 0%: with prices up 5%, its real interest is −5%.',
        'With prices 5% up, this is what your savings really earn:'
            => 'With prices up 5%, this is what your savings really earn:',
        'With prices 5% up, which of these has a negative real interest?'
            => 'With prices up 5%, which of these has a negative real interest?',
        '• Basic — 30 zeds a month. For each health problem you pay the first 500 zeds (the deductible) and 30% of the rest (the co-payment)'
            => '• Basic — 30 zeds a month. For each health problem you pay the first 500 zeds (the excess) and 30% of the rest (the co-payment)',
        '• Complete — 80 zeds a month. No deductible: you pay 10% of each health problem'
            => '• Complete — 80 zeds a month. No excess: you pay 10% of each health problem',
        'Careful: each health problem has its own deductible, so two problems can mean paying up to 500 zeds twice.'
            => 'Careful: each health problem has its own excess, so two problems can mean paying up to 500 zeds twice.',
        '• Basic — if you are healthy and keep at least 500 zeds in your Emergency Fund to pay the deductible'
            => '• Basic — if you are healthy and keep at least 500 zeds in your Emergency Fund to pay the excess',
        'Only the deductible and the co-payment'
            => 'Only the excess and the co-payment',
        'One premium and one deductible'
            => 'One premium and one excess',
        'Basic: its premiums cost 600 zeds less a year, and she can pay the deductible if she needs to'
            => 'Basic: its premiums cost 600 zeds less a year, and she can pay the excess if she needs to',
        'Basic, because the deductible is only 500 zeds'
            => 'Basic, because the excess is only 500 zeds',
        'To pay the deductible if a health problem comes'
            => 'To pay the excess if a health problem comes',
        'The Emergency Fund loses value, but its money is there the day a surprise comes: keep in it what you may need soon, like the Basic plan\'s 500-zed deductible.'
            => 'The Emergency Fund loses value, but its money is there the day a surprise comes: keep in it what you may need soon, like the Basic plan\'s 500-zed excess.',
        'Its money is there the day a surprise comes, like a 500-zed deductible'
            => 'Its money is there the day a surprise comes, like a 500-zed excess',
        'With the Basic plan, what is the 500-zed deductible?'
            => 'With the Basic plan, what is the 500-zed excess?',
        'A knee operation costs 1,500 zeds. How much do you pay with the Basic plan: a 500-zed deductible, then a 30% co-payment on the rest?'
            => 'A knee operation costs 1,500 zeds. How much do you pay with the Basic plan: a 500-zed excess, then a 30% co-payment on the rest?',
        'With the Complete plan there is no deductible and you pay 10% of each health problem. A hospital stay costs 2,400 zeds. How much do you pay?'
            => 'With the Complete plan there is no excess and you pay 10% of each health problem. A hospital stay costs 2,400 zeds. How much do you pay?',
        'You break your leg and the hospital bill is 1,500 zeds. With the Basic plan (a 500-zed deductible, then a 30% co-payment on the rest), how much do you pay?'
            => 'You break your leg and the hospital bill is 1,500 zeds. With the Basic plan (a 500-zed excess, then a 30% co-payment on the rest), how much do you pay?',
        'With the Basic plan (a Ƶ 500 deductible, then a 30% co-payment on the rest), you sprain your wrist (Ƶ 300) and, months later, need a shoulder operation (Ƶ 1,700). Not counting the premiums, how much do you pay?'
            => 'You have the Basic plan (a Ƶ 500 excess, then a 30% co-payment on the rest). You sprain your wrist (Ƶ 300) and, months later, you need a shoulder operation (Ƶ 1,700). Not counting the premiums, how much do you pay?',
        'Each health problem has its own deductible: the wrist\'s Ƶ 300 is under Ƶ 500, so it is all yours. The shoulder costs you Ƶ 500 + 30% of Ƶ 1,200 = Ƶ 860: Ƶ 1,160 in all.'
            => 'Each health problem has its own excess: the wrist\'s Ƶ 300 is under Ƶ 500, so it is all yours. The shoulder costs you Ƶ 500 + 30% of Ƶ 1,200 = Ƶ 860: Ƶ 1,160 in all.',
        'Vera will need a Ƶ 2,000 operation this year. Basic costs Ƶ 30 a month (a Ƶ 500 deductible, then 30% of the rest) and Complete Ƶ 80 a month (10% of every cost). Premiums included, which plan costs her less this year?'
            => 'Vera will need a Ƶ 2,000 operation this year. Basic costs Ƶ 30 a month (a Ƶ 500 excess, then 30% of the rest) and Complete Ƶ 80 a month (10% of every cost). Premiums included, which plan costs her less this year?',
        'You have the Basic plan and Ƶ 2,500 of savings: Ƶ 500 you may need any day for the deductible, and Ƶ 2,000 you won\'t need for at least six months. Prices rise 5%. Where should you keep them?'
            => 'You have the Basic plan and Ƶ 2,500 of savings: Ƶ 500 you may need any day for the excess, and Ƶ 2,000 you won\'t need for at least six months. Prices rise 5%. Where should you keep them?',
        'You took out a loan a few days ago, before its first instalment, and now you see you don\'t need the money. What can you do?'
            => 'You took out a loan a few days ago and haven\'t paid any instalment yet. Now you see that you don\'t need the money. What can you do?',
        'Never: every purchase pays 20% interest'
            => 'Never: you pay 20% interest on every purchase',
        'Your month\'s shopping had 40 zeds of olive oil and 150 zeds of fruit and vegetables. Olive oil went up 20% and fruit and vegetables 12%. What do these two cost you now?'
            => 'Your monthly shopping included 25 zeds of olive oil and 75 zeds of fruit and vegetables. Olive oil went up 20% and fruit and vegetables 12%. What do these two cost you now?',
        'Your month\'s shopping went from 400 to 424 zeds, while prices in Zedville went up 5% on average. What does that tell you?'
            => 'Your monthly shopping went from 400 to 424 zeds, while prices in Zedville went up 5% on average. What does that tell you?',
        'On the supply-and-demand chart, what does the point where the two lines cross show?'
            => 'On the supply-and-demand chart for everything sold in Zedville, what does the point where the two lines cross show?',
        'Last year: the interest beat the price rise by 2%'
            => 'Last year: the interest beat the price rise by 2 percentage points',
        'Eva earns 34,000 zeds a year and gets a raise of 10,000 zeds. With Zedville\'s bands, how much of the raise does she keep after tax?'
            => 'Eva earns 34,000 zeds a year and gets a pay rise of 10,000 zeds. With Zedville\'s bands, how much of the pay rise does she keep after tax?',
        'Alex earns 38,000 zeds a year and gets a raise of 4,000 zeds. With Zedville\'s bands (20% up to 40,000 zeds, 35% above), how much more income tax does Alex pay?'
            => 'Alex earns 38,000 zeds a year and gets a pay rise of 4,000 zeds. With Zedville\'s bands (20% up to 40,000 zeds, 35% above), how much more income tax does Alex pay?',
        'With income tax in bands, a raise can leave you with less money than before.'
            => 'With income tax in bands, a pay rise can leave you with less money than before.',
        'Clara gets a raise of Ƶ 1,000. How much more income tax will she pay?'
            => 'Clara gets a pay rise of Ƶ 1,000. How much more income tax will she pay?',
        'Iris earns Ƶ 38,500 a year and gets a raise of Ƶ 2,500. With Zedville\'s bands (20% up to Ƶ 40,000, 35% above), how much of the raise does she keep after tax?'
            => 'Iris earns Ƶ 38,500 a year and gets a pay rise of Ƶ 2,500. With Zedville\'s bands (20% up to Ƶ 40,000, 35% above), how much of the pay rise does she keep after tax?',
        'Ƶ 1,500 of the raise stays in the 20% band (Ƶ 300 of tax) and Ƶ 1,000 goes above Ƶ 40,000, at 35% (Ƶ 350). That is Ƶ 650 of tax, so she keeps Ƶ 2,500 − Ƶ 650 = Ƶ 1,850.'
            => 'Ƶ 1,500 of the pay rise stays in the 20% band (Ƶ 300 of tax) and Ƶ 1,000 goes above Ƶ 40,000, at 35% (Ƶ 350). That is Ƶ 650 of tax, so she keeps Ƶ 2,500 − Ƶ 650 = Ƶ 1,850.',
        'If your tax ends up below what was withheld, you get the difference back: a refund. The Intermediate\'s youth tax worked like this: 2% withheld, 1.5% due.'
            => 'If your tax ends up below what was withheld, you get the difference back: a refund. In the Intermediate level, the youth tax worked like this: 2% withheld, 1.5% due.',
        'Remember the Intermediate\'s youth tax: 2% withheld every payday, 1.5% due. Suppose your salary were 4,000 zeds a month for 12 months. How big would the refund be?'
            => 'Remember the youth tax of the Intermediate level: 2% withheld every payday, 1.5% due. Suppose your salary were 4,000 zeds a month for 12 months. How big would the refund be?',
        'In your first month of the Advance you choose your health plan, in the FinHero task “Choose your health insurance”.'
            => 'In your first month in the Advance level you choose your health plan, in the FinHero task “Choose your health insurance”.',
        '• Deductions — in the Intermediate, the youth tax: 2% of your salary'
            => '• Deductions — in the Intermediate level, the youth tax: 2% of your salary',
        'In the Intermediate you don\'t buy shares yet: investing comes later.'
            => 'In the Intermediate level you don\'t buy shares yet: investing comes later.',
        'From the Advance you can choose the Complete plan: 80 zeds a month, no excess, and you pay 10% of every bill.'
            => 'From the Advance level you can choose the Complete plan: 80 zeds a month, no excess, and you pay 10% of every bill.',
        'From the Advance you can choose the term: 6, 12 or 24 months, always at 8% a year.'
            => 'From the Advance level you can choose the term: 6, 12 or 24 months, always at 8% a year.',
        'In the Advance you can borrow 500 to 4,000 zeds from Universal Bank over 6, 12 or 24 months, at an 8% APR.'
            => 'In the Advance level you can borrow 500 to 4,000 zeds from Universal Bank over 6, 12 or 24 months, at an 8% APR.',
        'Time in the Advance'
            => 'Time in the Advance level',
        'In the Advance, each month of play counts as 3 months for your saved money: every month you get 3 months of interest.'
            => 'In the Advance level, each month of play counts as 3 months for your saved money: every month you get 3 months of interest.',
        'In the Advance, you have 2,400 zeds in your Money Market Account at 6% a year. How much interest do you get each month of play?'
            => 'In the Advance level, you have 2,400 zeds in your Money Market Account at 6% a year. How much interest do you get each month of play?',
        'In the Advance, what counts as 3 months in each month of play?'
            => 'In the Advance level, what counts as 3 months in each month of play?',
        'In the Intermediate level, the City Hall gives you the Basic plan: 30 zeds a month, paid with your bills.'
            => 'In the Intermediate level, City Hall gives you the Basic plan: 30 zeds a month, paid with your bills.',
        'The City Hall pays it'
            => 'City Hall pays it',
        'In the City Hall\'s letters'
            => 'In City Hall\'s letters',
        'To the City Hall'
            => 'To City Hall',
        'Money the City Hall adds to your salary'
            => 'Money City Hall adds to your salary',
        'The City Hall'
            => 'City Hall',
        'In cash at the City Hall'
            => 'In cash at City Hall',
        'No plan by the end of your first month? The City Hall gives you Basic, and you can still choose your own.'
            => 'No plan by the end of your first month? City Hall gives you Basic, and you can still choose your own.',
        'The City Hall sets the rent'
            => 'City Hall sets the rent',
        'Suppose the City Hall pays a subsidy of 0.40 zeds for each bus ride, and rides go up to 25,000 a week. How much does the subsidy cost each week?'
            => 'Suppose City Hall pays a subsidy of 0.40 zeds for each bus ride, and rides go up to 25,000 a week. How much does the subsidy cost each week?',
        'Suppose the City Hall caps the price of tickets for a big concert at 20 zeds, below the market price. What often happens?'
            => 'Suppose City Hall caps the price of tickets for a big concert at 20 zeds, below the market price. What often happens?',
        'You didn\'t choose your health insurance in your first month of the Advance. What happens?'
            => 'You didn\'t choose your health insurance in your first month in the Advance level. What happens?',
        'In the Intermediate, who decides how much of your salary goes to your Emergency Fund on payday?'
            => 'In the Intermediate level, who decides how much of your salary goes to your Emergency Fund on payday?',
        'Nobody: there is no saving in the Intermediate'
            => 'Nobody: there is no saving in the Intermediate level',
        'In the Advance, each month of play counts as 3 months for your saved money. You have 1,200 zeds in Zed Directo\'s savings account, at 7% a year. How much interest do you get each month of play?'
            => 'In the Advance level, each month of play counts as 3 months for your saved money. You have 1,200 zeds in Zed Directo\'s savings account, at 7% a year. How much interest do you get each month of play?',
        'Zed Directo\'s deposit lasts 6 months. In the Advance, where each month of play counts as 3 months for saved money, how many months of play does it last?'
            => 'Zed Directo\'s deposit lasts 6 months. In the Advance level, where each month of play counts as 3 months for saved money, how many months of play does it last?',
        'In the Advance, each month of play is 3 months for your saved money. Zed Directo\'s savings account pays 7% a year. How much interest do 2,000 zeds earn there in one month of play?'
            => 'In the Advance level, each month of play is 3 months for your saved money. Zed Directo\'s savings account pays 7% a year. How much interest do 2,000 zeds earn there in one month of play?',
        'The City Hall: a different amount each month'
            => 'City Hall: a different amount each month',
        'The City Hall gave you health insurance, the Basic plan: 30 zeds a month, paid with your bills. What do you get in return?'
            => 'City Hall gave you health insurance, the Basic plan: 30 zeds a month, paid with your bills. What do you get in return?',
        'To pay for the City Hall\'s parks'
            => 'To pay for City Hall\'s parks',
        'The City Hall pays it for you'
            => 'City Hall pays it for you',
        'The City Hall pays half of it'
            => 'City Hall pays half of it',
        'Ask the City Hall to pay it'
            => 'Ask City Hall to pay it',
        'The City Hall gives you the Basic plan, and you can still choose your own'
            => 'City Hall gives you the Basic plan, and you can still choose your own',
        'The City Hall gives you the Complete plan for free'
            => 'City Hall gives you the Complete plan for free',
        'The price that the City Hall sets for each product in the city'
            => 'The price that City Hall sets for each product in the city',
        'The City Hall decides how much oil the olive groves may produce'
            => 'City Hall decides how much oil the olive groves may produce',
        'It can be switched off at any time by the City Hall'
            => 'It can be switched off at any time by City Hall',
        'Suppose the City Hall wants a factory to stop polluting the river so much. Which policy makes the factory pay for the harm it causes?'
            => 'Suppose City Hall wants a factory to stop polluting the river so much. Which policy makes the factory pay for the harm it causes?',
        'Suppose the City Hall paid bus companies 0.50 zeds for every ticket sold, to cut traffic and fumes. What would usually happen?'
            => 'Suppose City Hall paid bus companies 0.50 zeds for every ticket sold, to cut traffic and fumes. What would usually happen?',
        'Suppose the City Hall set a maximum rent for flats, below the market rent. What is the most likely result?'
            => 'Suppose City Hall set a maximum rent for flats, below the market rent. What is the most likely result?',
        'Suppose the City Hall set a maximum rent below the market rent. Who would gain from it?'
            => 'Suppose City Hall set a maximum rent below the market rent. Who would gain from it?',
        'The City Hall builds a new park with its taxes'
            => 'City Hall builds a new park with its taxes',
        'You put Ƶ 1,750 in Zed Directo\'s 6-month deposit, at 8% a year. In the Advance, when does it pay you, and how much interest?'
            => 'You put Ƶ 1,750 in Zed Directo\'s 6-month deposit, at 8% a year. In the Advance level, when does it pay you the interest, and how much is it?',
        'In the Advance a month of play counts as 3 months for saved money, so 6 months are 2 months of play. The deposit then pays half a year\'s interest: Ƶ 1,750 × 8% × 6 ÷ 12 = Ƶ 70.'
            => 'In the Advance level a month of play counts as 3 months for saved money, so 6 months are 2 months of play. The deposit then pays half a year\'s interest: Ƶ 1,750 × 8% × 6 ÷ 12 = Ƶ 70.',
        'At the equilibrium price, the quantity demanded equals the quantity supplied: the market clears.'
            => 'At the equilibrium price, the quantity demanded equals the quantity supplied: everything offered is sold, and the market clears.',
        'At 6 zeds a ticket, 1,500 people want to see the school play, but the hall has only 1,200 seats. What is this?'
            => 'At 6 zeds a ticket, 1,500 people want to see the school play, but the hall has only 1,200 seats. What is there at this price?',
        'Nothing: the market already buys the right amount'
            => 'Nothing: the market already provides the right amount',
        'Where to Keep Each Zed'
            => 'Where to Keep Each Zed',
        'Headlines That Move the Zed'
            => 'Headlines That Move the Zed',
        '• The Zed tends to get stronger — saving in Zedland pays more, so investors want zeds, and imports get cheaper'
            => '• The zed tends to get stronger — saving in Zedland pays more, so investors want zeds, and imports get cheaper',
        'The Zed gets stronger, so imports cost fewer zeds'
            => 'The zed gets stronger, so imports cost fewer zeds',
        'When the Central Bank of Zedland raises its rate, the Zed often gets stronger. Why?'
            => 'When the Central Bank of Zedland raises its rate, the zed often gets stronger. Why?',
        'A strong Zed helps importers and travellers and keeps inflation down, but hurts exporters and tourism; a weak one, the opposite.'
            => 'A strong zed helps importers and travellers and keeps inflation down, but hurts exporters and tourism; a weak one, the opposite.',
        'Before a trip abroad, check the Money Factory\'s exchange rates: the stronger the Zed, the more you get.'
            => 'Before a trip abroad, check the Money Factory\'s exchange rates: the stronger the zed, the more you get.',
        'Suppose 1 zed = 1.20 dollars, and then the Zed appreciates to 1.50 dollars. What happens to the price abroad of a 200-zed jacket made in Zedland?'
            => 'Suppose 1 zed = 1.20 dollars, and then the zed appreciates to 1.50 dollars. What happens to the price abroad of a 300-zed jacket made in Zedland?',
        'The Zed depreciates against other currencies. Who in Zedland is most likely to gain?'
            => 'The zed depreciates against other currencies. Who in Zedland is most likely to gain?',
        'The Zed appreciates. What happens to Zedland\'s imports and exports?'
            => 'The zed appreciates. What happens to Zedland\'s imports and exports?',
        'In the Money Factory you compared the price of the same burger in different countries, changed into zeds. It costs 6 zeds in Zedville and 8 zeds in another country. Against that country\'s currency, the Zed is…'
            => 'In the Money Factory you compared the price of the same burger in different countries, changed into zeds. It costs 6 zeds in Zedville and 8 zeds in another country. Against that country\'s currency, the zed is…',
        'Raise its rate to 10% at once, so that people trust the Zed more'
            => 'Raise its rate to 10% at once, so that people trust the zed more',
        'A bike made in Zedland costs 1,000 zeds. At 0.85 euros per zed, it costs 850 euros abroad. If the Zed rose to 0.90 euros, what would it cost abroad?'
            => 'A bike made in Zedland costs 1,000 zeds. At 0.85 euros per zed, it costs 850 euros abroad. If the zed rose to 0.90 euros, what would it cost abroad?',
        'The Zed gets stronger against other currencies. Who in Zedland is most likely to gain?'
            => 'The zed gets stronger against other currencies. Who in Zedland is most likely to gain?',
        'The Zed gets weaker, so Zedland\'s bikes get cheaper abroad. When will Zedland sell many more bikes?'
            => 'The zed gets weaker, so Zedland\'s bikes get cheaper abroad. When will Zedland sell many more bikes?',
        'When the central bank raises interest rates, the Zed often gets stronger. How does that also help bring inflation down?'
            => 'When the central bank raises interest rates, the zed often gets stronger. How does that also help bring inflation down?',
        'Instalments on variable-rate loans rise, and the Zed gets weaker'
            => 'Instalments on variable-rate loans rise, and the zed gets weaker',
        'Banks pay less on savings, and the Zed gets stronger'
            => 'Banks pay less on savings, and the zed gets stronger',
        'Instalments on variable-rate loans rise, and the Zed gets stronger'
            => 'Instalments on variable-rate loans rise, and the zed gets stronger',
        'Banks pass the higher rate on to loans and savings, so variable-rate instalments go up. Saving in Zedland pays more, so investors want zeds: the Zed gets stronger and imports get cheaper.'
            => 'Banks pass the higher rate on to loans and savings, so variable-rate instalments go up. Saving in Zedland pays more, so investors want zeds: the zed gets stronger and imports get cheaper.',
        'Suppose 1 zed = 1.60 dollars, and a pair of trainers costs 80 dollars on a foreign website. If the Zed depreciates to 1.25 dollars, what happens to their price in zeds?'
            => 'Suppose 1 zed = 1.60 dollars, and a pair of trainers costs 80 dollars on a foreign website. If the zed depreciates to 1.25 dollars, what happens to their price in zeds?',
        'Zedland buys most of its gas and petrol abroad. If the Zed depreciates sharply, what is likely to happen to inflation, and how might the Central Bank of Zedland respond?'
            => 'Zedland buys most of its gas and petrol abroad. If the zed depreciates sharply, what is likely to happen to inflation, and how might the Central Bank of Zedland respond?',
        'Tickets for a concert in Zedville\'s park cost 30 zeds. At that price 5,000 fans want a ticket, but there are only 2,000. What is this?'
            => 'Tickets for a concert in Zedville\'s park cost 30 zeds. At that price 5,000 fans want a ticket, but there are only 2,000. What is there at this price?',
        'A country produces 50 billion zeds a year and has 5 million people. What is its GDP per person?'
            => 'A country produces goods and services worth 50 billion zeds a year and has 5 million people. What is its GDP per person?',
        'Economists sometimes compare the price of the same fast-food burger in different countries to judge whether a currency is cheap or dear. Why is this only a rough guide?'
            => 'Economists sometimes compare the price of the same fast-food burger in different countries to judge whether a currency is cheap or expensive. Why is this only a rough guide?',
        '7 single rides cost 7 x 2.50 = 17.50 zeds. A 10-ride card costs 20 zeds and the monthly pass 48 zeds, so single rides are cheapest.'
            => '7 single rides cost 7 × 2.50 = 17.50 zeds. A 10-ride card costs 20 zeds and the monthly pass 48 zeds, so single rides are cheapest.',
        'Single rides: 40 x 2.50 = 100 zeds. 10-ride cards: 4 x 20 = 80 zeds. The monthly pass is only 48 zeds.'
            => 'Single rides: 40 × 2.50 = 100 zeds. 10-ride cards: 4 × 20 = 80 zeds. The monthly pass is only 48 zeds.',
        '5 kg loose cost 5 x 2.40 = 12.00 zeds. The box costs 10.00 zeds. 12.00 - 10.00 = 2.00 zeds saved.'
            => '5 kg loose cost 5 × 2.40 = 12 zeds. The box costs 10 zeds. 12 − 10 = 2 zeds saved.',
        'Basic includes 2 GB, so Mia needs 3 extra GB: 3 x 4 = 12 zeds. 8 + 12 = 20 zeds per month.'
            => 'Basic includes 2 GB, so Mia needs 3 extra GB: 3 × 4 = 12 zeds. 8 + 12 = 20 zeds per month.',
        '14 zeds x 24 months = 336 zeds. Always look at the total cost of a contract, not just the monthly price.'
            => '14 zeds × 24 months = 336 zeds. Always look at the total cost of a contract, not just the monthly price.',
        'The price went from 20 to 31 zeds: a gain of 11 zeds per share. 10 shares x 11 = 110 zeds.'
            => 'The price went from 20 to 31 zeds: a gain of 11 zeds per share. 10 shares × 11 = 110 zeds.',
        '12% of 6,000 = 0.12 x 6,000 = 720 zeds per year.'
            => '12% of 6,000 = 0.12 × 6,000 = 720 zeds per year.',
        'Current loan: 2 x 720 = 1,440 zeds. New offer: 1,260 zeds. 1,440 - 1,260 = 180 zeds saved - much less than the 4% rate difference suggests, because of the fee.'
            => 'Current loan: 2 × 720 = 1,440 zeds. New offer: 1,260 zeds. 1,440 − 1,260 = 180 zeds saved – much less than the difference of 4 percentage points suggests, because of the fee.',
        'The first 12,000 is tax-free. The next 18,000 (30,000 - 12,000) is taxed at 20%: 0.2 x 18,000 = 3,600 zeds.'
            => 'The first 12,000 is tax-free. The next 18,000 (30,000 − 12,000) is taxed at 20%: 0.2 × 18,000 = 3,600 zeds.',
        '3 evenings x 5 hours x Ƶ 8 = Ƶ 120. Plus Ƶ 60 tips = Ƶ 180.'
            => '3 evenings × 5 hours × Ƶ 8 = Ƶ 120. Plus Ƶ 60 tips = Ƶ 180.',
        'TalkNow: 18 + 1,250 x 0.20 = 268. ZedCall: 18 + 1,250 x 0.18 = 243. Ringo: 25 + 1,150 x 0.22 = 278. Vox: 25 + 1,300 x 0.18 = 259. ZedCall is cheapest. Texts barely matter for Max.'
            => 'TalkNow: 18 + 1,250 × 0.20 = 268. ZedCall: 18 + 1,250 × 0.18 = 243. Ringo: 25 + 1,150 × 0.22 = 278. Vox: 25 + 1,300 × 0.18 = 259. ZedCall is cheapest. Texts barely matter for Max.',
        'There are 4 transfer fees of Ƶ 1.20: 4 x 1.20 = Ƶ 4.80. The fees are listed one by one, not as a total.'
            => 'There are 4 transfer fees of Ƶ 1.20: 4 × 1.20 = Ƶ 4.80. The fees are listed one by one, not as a total.',
        'Four wage payments of Ƶ 610: 4 x 610 = Ƶ 2,440.'
            => 'Four wage payments of Ƶ 610: 4 × 610 = Ƶ 2,440.',
        'The small print says a new pack arrives (and is paid) every day: 7 x 2 = Ƶ 14. 25 - 14 = Ƶ 11.'
            => 'The small print says a new pack arrives (and is paid) every day: 7 × 2 = Ƶ 14. 25 − 14 = Ƶ 11.',
        'Membership Ƶ 18. School trips are under 45 minutes, so free. Two rides of 91+ minutes: 2 x 5 = Ƶ 10. Total Ƶ 28.'
            => 'Membership Ƶ 18. School trips are under 45 minutes, so free. Two rides of 91+ minutes: 2 × 5 = Ƶ 10. Total Ƶ 28.',
        'Monthly: 6 x 28 = Ƶ 168. Yearly: Ƶ 160, long rides included. Yearly is Ƶ 8 cheaper, even though Leo only rides for 6 months.'
            => 'Monthly: 6 × 28 = Ƶ 168. Yearly: Ƶ 160, long rides included. Yearly is Ƶ 8 cheaper, even though Leo only rides for 6 months.',
        'Change = money given - total cost = 20.00 - 11.20 = 8.80 zeds.'
            => 'Change = money given − total cost = 20 − 11.20 = 8.80 zeds.',
        'Needs cost 12 + 20 = 32 zeds. 50 - 32 = 18 zeds left.'
            => 'Needs cost 12 + 20 = 32 zeds. 50 − 32 = 18 zeds left.',
        '40 single rides cost 100 zeds. The pass costs 48 zeds. 100 - 48 = 52 zeds saved.'
            => '40 single rides cost 100 zeds. The pass costs 48 zeds. 100 − 48 = 52 zeds saved.',
        'Bag: 7.50 / 3 = 2.50 zeds per kg. Loose: 3.00 zeds per kg. 3.00 - 2.50 = 0.50 zeds cheaper per kg.'
            => 'Bag: 7.50 ÷ 3 = 2.50 zeds per kg. Loose: 3 zeds per kg. 3 − 2.50 = 0.50 zeds cheaper per kg.',
        'The money paid into the account is the NET PAY: gross pay minus all deductions, 1,800 - 432 = 1,368 zeds.'
            => 'The money paid into the account is the NET PAY: gross pay minus all deductions, 1,800 − 432 = 1,368 zeds.',
        'Deductions are 432 / 1,800 = 24% of gross. 24% of 2,000 = 480. Net pay = 2,000 - 480 = 1,520 zeds.'
            => 'Deductions are 432 ÷ 1,800 = 24% of gross. 24% of 2,000 = 480. Net pay = 2,000 − 480 = 1,520 zeds.',
        'She still needs 360 - 220 = 140 zeds. 140 / 35 = 4 months.'
            => 'She still needs 360 − 220 = 140 zeds. 140 ÷ 35 = 4 months.',
        'Change = 36 - 20 = 16 zeds. 16 / 20 = 0.8 = 80%.'
            => 'Change = 36 − 20 = 16 zeds. 16 ÷ 20 = 0.8 = 80%.',
        'Ana pays the excess, the first 150 zeds. The insurer pays the rest: 600 - 150 = 450 zeds.'
            => 'Ana pays the excess, the first 150 zeds. The insurer pays the rest: 600 − 150 = 450 zeds.',
        'With no claim he gets 10% off: 10% of 420 = 42. 420 - 42 = 378 zeds.'
            => 'With no claim he gets 10% off: 10% of 420 = 42. 420 − 42 = 378 zeds.',
        'Total paid back 1,650 - 1,500 borrowed = Ƶ 150 of interest.'
            => 'He pays back 1,650 and borrowed 1,500: 1,650 − 1,500 = Ƶ 150 of interest.',
        'Total before tax: 74 - 25 = 49. New tax: 10% of 49 = 4.90. Delivery stays 6. Total: 49 + 4.90 + 6 = Ƶ 59.90. If you kept the old tax (7.40) you got 62.40 - the tax must change too.'
            => 'Total before tax: 74 − 25 = 49. New tax: 10% of 49 = 4.90. Delivery stays 6. Total: 49 + 4.90 + 6 = Ƶ 59.90. If you kept the old tax (7.40) you got 62.40 – the tax must change too.',
        '87.40 - 59.90 = Ƶ 27.50: the hoodie (25) plus its tax (2.50). Always check invoices against what you received.'
            => '87.40 − 59.90 = Ƶ 27.50: the hoodie (25) plus its tax (2.50). Always check invoices against what you received.',
        'Start from the March closing balance 2,269.10 + 610 - 80 - 1.20 (the transfer fee) = Ƶ 2,797.90. Forgetting the fee gives 2,799.10.'
            => 'Start from the March closing balance 2,269.10 + 610 − 80 − 1.20 (the transfer fee) = Ƶ 2,797.90. Forgetting the fee gives 2,799.10.',
        'The card costs 20 zeds for 10 rides: 20 / 10 = 2 zeds per ride.'
            => 'The card costs 20 zeds for 10 rides: 20 ÷ 10 = 2 zeds per ride.',
        '10.00 zeds for 5 kg: 10 / 5 = 2.00 zeds per kg - cheaper than 2.40 loose.'
            => '10 zeds for 5 kg: 10 ÷ 5 = 2 zeds per kg – cheaper than 2.40 loose.',
        '270 / 1,800 = 0.15, which is 15%.'
            => '270 ÷ 1,800 = 0.15, which is 15%.',
        'Average = total / number of months = 220 / 6 ≈ 36.67 zeds.'
            => 'Average = total ÷ number of months = 220 ÷ 6 ≈ 37 zeds.',
        '9,100 / 50,000 = 0.182, about 18% - much lower than her top rate of 35%.'
            => '9,100 ÷ 50,000 = 0.182, about 18% – much lower than her top rate of 35%.',
        'He saves half: 180 / 2 = Ƶ 90.'
            => 'He saves half: 180 ÷ 2 = Ƶ 90.',
        '720 / 90 = 8 weeks.'
            => '720 ÷ 90 = 8 weeks.',
        'Monthly membership - 18'
            => 'Monthly membership: 18',
        'Rides up to 45 minutes - 12'
            => 'Rides up to 45 minutes: 12',
        'Rides of 46 to 90 minutes - 0'
            => 'Rides of 46 to 90 minutes: 0',
        'Rides of 91 minutes or more - 10'
            => 'Rides of 91 minutes or more: 10',
        '15 + 9 = 24 zeds, but after her needs she only has 18 zeds. Skipping the bus ticket would mean not getting to school - needs come first.'
            => '15 + 9 = 24 zeds, but after her needs she only has 18 zeds. Skipping the bus ticket would mean not getting to school – needs come first.',
        'The line goes down in March, June, July and October. Past rises never guarantee future rises - that is the risk of investing.'
            => 'The line goes down in March, June, July and October. Past rises never guarantee future rises – that is the risk of investing.',
        'First pack Ƶ 2 + cancelling Ƶ 4 = Ƶ 6 - three times the advertised price.'
            => 'First pack Ƶ 2 + cancelling Ƶ 4 = Ƶ 6 – three times the advertised price.',
        'Nothing - it costs more'
            => 'Nothing – it costs more',
        'About +3%: in real terms, borrowing is dear'
            => 'About +3%: in real terms, borrowing is expensive',
        'About +11%: borrowing is very dear'
            => 'About +11%: borrowing is very expensive',
        'An email says it comes from the Education Finance Department, but the sender\'s address is “educacion-financiera@zedvi11e.zv”. What gives it away?'
            => 'An email says it comes from the Educational Finance Department, but the sender\'s address is “educacion-financiera@zedvi11e.zv”. What gives it away?',
        'If the sender\'s name says “Education Finance Department”, the email must be real.'
            => 'If the sender\'s name says “Educational Finance Department”, the email must be real.',
        'The extra 1,000 falls in the top band, so only that 1,000 is taxed at 35%: 350 zeds. A raise never makes you lose money because of a higher band.'
            => 'The extra 1,000 falls in the top band, so only that 1,000 is taxed at 35%: 350 zeds. A pay rise never makes you lose money because of a higher band.',
        'Lina has Ƶ 50 for the whole week. She must pay her school bus ticket (Ƶ 12) and her lunches (Ƶ 20). She would also like a new phone case (Ƶ 15) and a cinema ticket (Ƶ 9).'
            => 'Lina has Ƶ 50 for the whole week. She must pay for her school bus ticket (Ƶ 12) and her lunches (Ƶ 20). She would also like a new phone case (Ƶ 15) and a cinema ticket (Ƶ 9).',
        'How much money does Lina have left after paying the bus ticket and her lunches?'
            => 'How much money does Lina have left after paying for her bus ticket and her lunches?',
        'Omar uses ZedPay, an app to pay and send money with his phone. ZedPay is linked to his current account at Universal Bank. Yesterday he paid the pizza dinner for himself and three friends. This is his ZedPay screen today.'
            => 'Omar uses ZedPay, an app to pay and send money with his phone. ZedPay is linked to his current account at Universal Bank. Yesterday he paid for a pizza dinner for himself and three friends. This is his ZedPay screen today.',
        'Your credit card statement is Ƶ 720. On the 7th you pay only the minimum: 3% of what you owe, but at least Ƶ 25. How much do you leave unpaid, at 20% APR?'
            => 'Your credit card statement is Ƶ 700. On the 7th you pay only the minimum: 3% of what you owe, but at least Ƶ 25. How much do you leave unpaid? (You pay interest on that part, at 20% APR.)',
        'Each can specialise in what it makes best and buy the rest, so both can have more'
            => 'Because each can specialise in what it makes best and buy the rest, so both can have more',
        'The central bank\'s rate is what banks pay to borrow from it, so they pass changes on'
            => 'Because the central bank\'s rate is what banks pay to borrow from it, so they pass changes on',
        'The Tax Office orders every bank to change its rates'
            => 'Because the Tax Office orders every bank to change its rates',
        'Children from poorer families may get less education, and later earn less'
            => 'Because children from poorer families may get less education, and later earn less',
        'Raising rates fights inflation but can push unemployment up even more'
            => 'Because raising rates fights inflation but can push unemployment up even more',
        'Prices also depend on local wages, rents and taxes, and burgers aren\'t traded'
            => 'Because prices also depend on local wages, rents and taxes, and burgers aren\'t traded',
        'Healthier, better-trained workers can produce more'
            => 'Because healthier, better-trained workers can produce more',
        'The real interest rate is now positive: saving pays and borrowing costs'
            => 'Because the real interest rate is now positive: saving pays off',
        'Because second-hand things are cheaper'
            => 'Second-hand things are cheaper',
        '• Example: 30% of 3,950 zeds is about 1,185 zeds a month'
            => '• Example: 30% of 3,950 zeds is 1,185 zeds a month',
        'Building It with the 50-30-20 Rule'
            => 'Building It with the 50/30/20 Rule',
        'What is the 50-30-20 rule used for?'
            => 'What is the 50/30/20 rule used for?',
        'With a 3,000-zed salary, how much goes to savings under the 50-30-20 rule?'
            => 'With a 3,000-zed salary, how much goes to savings under the 50/30/20 rule?',
        'In the 50-30-20 rule, what does the 50% go to?'
            => 'In the 50/30/20 rule, what does the 50% go to?',
        'Zedville moves 20% of your salary into your Emergency Fund Account. Which part of the 50-30-20 rule is that?'
            => 'Zedville moves 20% of your salary into your Emergency Fund Account. Which part of the 50/30/20 rule is that?',
        'Using the 50-30-20 rule, how much of a 4,000-zed salary goes to wants?'
            => 'Using the 50/30/20 rule, how much of a 4,000-zed salary goes to wants?',
        'In the 50-30-20 rule, wants get the largest share of your income.'
            => 'In the 50/30/20 rule, wants get the largest share of your income.',
        'The 50-30-20 rule splits your money into three parts. What are they?'
            => 'The 50/30/20 rule splits your money into three parts. What are they?',
        'In the 50-30-20 rule, which part gets 20%?'
            => 'In the 50/30/20 rule, which part gets 20%?',
        'Imagine you have 100 zeds. With the 50-30-20 rule, how much goes to wants?'
            => 'Imagine you have 100 zeds. With the 50/30/20 rule, how much goes to wants?',
        'In the 50-30-20 rule, half of your money goes to needs.'
            => 'In the 50/30/20 rule, half of your money goes to needs.',
        'You get 10 zeds of pocket money. With the 50-30-20 rule, how much do you save?'
            => 'You get 10 zeds of pocket money. With the 50/30/20 rule, how much do you save?',
        'Yara earns Ƶ 2,700 a month. She spends Ƶ 1,290 on needs and Ƶ 920 on wants, and saves the rest. Compared with the 50-30-20 rule, which is true?'
            => 'Yara earns Ƶ 2,700 a month. She spends Ƶ 1,290 on needs and Ƶ 920 on wants, and saves the rest. Compared with the 50/30/20 rule, which is true?',
        'It works for debts too: a debt at 20% a year that isn\'t paid back doubles in about 72 ÷ 20 ≈ 3.6 years.'
            => 'It works for debts too: a debt at 20% a year that isn\'t paid back doubles in about 72 ÷ 20 = 3.6 years.',
        'Pays your bills automatically each month'
            => 'Takes your bills out of your bank account automatically each month',
        'You must remember to pay the school yourself'
            => 'The school tells you the amount, and you send the money yourself before a set date',
        'To apply for a loan'
            => 'To tell you how much you can spend next month without going over your budget',
        'It lets you spend more on wants'
            => 'It raises the interest the bank pays on your current account',
        'Because the bank requires it'
            => 'Because without a budget the bank doesn\'t let you pay with your card',
        'It lets you borrow the money'
            => 'It shows the shop that you can pay, so it gives you a lower price',
        'You saved 200 zeds'
            => 'You still have 200 zeds left over to save — a surplus',
        'Wants are always cheaper'
            => 'Wants are always cheaper, so it doesn\'t matter when you pay for them',
        'Only paying with cash'
            => 'Paying with cash instead of a card, so you spend a little less',
        'Because spending is always bad'
            => 'To have the highest balance of the whole class in the bank',
        'Borrow money for wants'
            => 'Pay for your wants with a loan, so your balance doesn\'t go down',
        'It means you must spend more'
            => 'It means the shop keeps the bike for you until you can pay',
        'Money borrowed from the bank'
            => 'Money the bank lends you when something breaks or goes wrong',
        'To invest for quick profits'
            => 'To invest it all at once and earn a lot of money in a very short time',
        'Money the government gives every saver'
            => 'Money the government adds to the savings of everyone who has a bank account',
        'Only how much you deposit'
            => 'Your salary, your expenses, and the day you open the account',
        'Only the interest rate'
            => 'The principal, the interest rate, and the price of things',
        'How many times you check your balance'
            => 'The principal, how long you save, and how many cards you have',
        'Snacks you buy now and then'
            => 'Snacks you buy at a different shop each week',
        'Ignore it'
            => 'Wait until next month\'s statement, in case it disappears',
        'Variable costs never need planning'
            => 'Variable costs never need planning, because nobody can know them',
        'What you spend at the Supermarket, which changes each time'
            => 'What you spend at the Supermarket',
        'A monthly subscription'
            => 'A music subscription you pay every month',
        'Assume they will be zero'
            => 'Plan zero for them, and use your Emergency Fund if you spend something',
        'The charity takes any amount it wants from your account'
            => 'The charity takes the money from your account, and each month it decides the amount',
        'Interest on your savings'
            => 'If you don\'t get ill, you get your 30 zeds back at the end of the month',
        'It sends money only once, today'
            => 'It sends a different amount each month, the one the charity asks for',
        'Your own phone and clothes'
            => 'The salaries of everyone who works in shops and companies',
        'Only food went up'
            => 'Food went up 5% and everything else stayed the same',
        'The bank closes the account'
            => 'The bank closes the account and you have to open a new one',
        'Earning interest on your money and also on the interest it has already earned'
            => 'Interest on your money and also on the interest it has already earned',
        'The interest you pay on a loan'
            => 'Interest that goes up every year because the bank raises the rate',
        'In a link in an email'
            => 'In the email with a link that the bank has just sent you',
        'I send half, just in case'
            => 'I ask for their full name and birthday, and then I send it',
        'With your health insurance'
            => '200 zeds from your fund and 100 zeds with a 6-month loan',
        'It is cancelled'
            => 'It is cancelled, but you can\'t choose a plan the next month',
        'Its price doubles'
            => 'The bank pays it with a loan that you give back over 6 months',
        'It earns extra interest'
            => 'It is empty: you have exactly 0 zeds left',
        'Both pay 600 zeds'
            => 'Both pay 600 zeds, because the trip costs the same',
        'It never runs out'
            => 'It fills up again by itself the next month',
        'Wait until the 30 days are over'
            => 'Wait until the last day, in case the price goes down',
        'Never pay unexpected expenses'
            => 'Pay it a few days late, so that the interest is lower',
        'When the expense is very small'
            => 'When you don\'t want to see your Emergency Fund go down, even if it has enough',
        'The current account charges a fee for big payments'
            => 'The bank charges a fee when you pay more than 400 zeds from the current account',
        'The ending “.zv”'
            => 'The ending “.zv”: official addresses end in “.com”',
        'A fake email or message that tries to trick you into giving your details or money'
            => 'A fake message that tries to get your details or your money',
        'A safe way to pay online'
            => 'A message from your bank asking you to sign a document',
        'A kind of savings account'
            => 'A program that protects your computer from viruses and fake pages',
        'By lowering that share to 0%'
            => 'By asking for a loan and putting that money into the fund',
        'Ignore it: it will go away by itself'
            => 'Pay the 100 zeds now, and the other 500 zeds are cancelled',
        'Your saver bonus'
            => 'How much you spent during the year, compared with how much you saved',
        'Because you get it back with interest'
            => 'Because the Tax Office keeps it for you and gives it all back at the end of the year',
        'The bank keeps it as savings'
            => 'The bank sets it aside as savings and you can use it later',
        'Nothing happens'
            => 'You pay the whole tax for the year again',
        'A letter from your school'
            => 'A letter in which the bank tells you your salary has gone up',
        'You must pay 100 zeds'
            => 'You must pay 100 zeds before the end of the month',
        'The latest video game'
            => 'The latest video game, when it comes out',
        'Your bills are paid from it'
            => 'The money left from your bills goes into it',
        'You can buy more toys'
            => 'You can buy the toys that your friends have',
        'Presents for friends'
            => 'Presents for friends, each one at a different price',
        'Only adults can use it'
            => 'The bank gives it to everyone who needs it',
        'A QR code'
            => 'A QR code that opens the bank\'s website',
        'A shop that sells toys'
            => 'A shop that sells toys at a very low price',
        'The same as today: there is no real gain'
            => 'The same as today',
        'For your first 3 months on the plan, it doesn\'t cover the dentist; emergencies are always covered'
            => 'For your first 3 months, the plan doesn\'t pay the dentist, except in an emergency',
        'You have to wait 3 months for every dentist appointment'
            => 'You have to book every dentist appointment 3 months before the day you need it',
        'Shops raise their prices'
            => 'Prices in Zedland go up faster, so things cost more zeds',
        'That Universal Bank has checked the shop'
            => 'That Universal Bank has checked the shop and will pay you back if it cheats you',
        'Paying everyone the same salary'
            => 'Deciding the prices of the things that shops sell',
        'Keeps money in accounts'
            => 'Keeps people\'s money safe in their accounts',
        'Because banks tell us to'
            => 'Because the bank must approve everything we want to buy',
        'Always having extra money'
            => 'Always having money left over at the end of the month',
        '0 zeds — every zed has a job'
            => '0 zeds',
        'Whatever you feel like each day'
            => 'Needs first, then wants, and savings only if there\'s money left over',
        'Borrow money every month'
            => 'Take the money from your Emergency Fund every time it happens',
        'Needs always cost more'
            => 'Needs always cost more; wants are the cheap things you buy',
        'Nothing — it disappears'
            => 'Nothing — City Hall takes it back at the end of the month',
        'So you can spend faster'
            => 'So the bank can see that you spend enough money every month',
        'It gives you extra salary'
            => 'It keeps your salary at City Hall until you have paid all your bills',
        'Never spend anything'
            => 'Save as much as possible, as soon as possible',
        'It forces you to borrow'
            => 'It makes the interest on your loans go down',
        'Buying snacks every day'
            => 'Buying two of everything, in case you need it later',
        'Borrow the missing money every month'
            => 'Borrow the missing 50 zeds every month until you get there',
        'So it earns the most interest'
            => 'So it earns more interest than in any other account',
        'Calculating interest'
            => 'Working out how much interest your savings will earn',
        'Money you borrow'
            => 'Money you borrow from the bank and pay back little by little',
        'Simple interest is a fee'
            => 'Simple interest is a fee that the bank takes every month',
        'Read your messages'
            => 'Take any amount it wants from your account at any time',
        'They are always free'
            => 'The bank lends you the money and you pay it back later',
        'They let you skip budgeting'
            => 'They check for you that the amount on every bill is right',
        'To delete old transactions'
            => 'To delete the old ones and make room for new ones',
        'Your salary was too high'
            => 'The internet company has given you a 30-zed discount',
        'They are rarely paid'
            => 'They are paid only when you have money left over',
        'It\'s paid only once'
            => 'You pay it only once, when you sign up for it',
        'Costs paid once a year'
            => 'Costs that you pay only once a year, in the same month',
        'About 40 zeds, and then track it'
            => '40 zeds',
        'They are paid automatically'
            => 'They are paid automatically from your savings account',
        'Fixed bills like School Fees'
            => 'Fixed bills, like School Fees and health insurance',
        'The bank doesn\'t allow it'
            => 'The rule only works for people who earn less than 1,000 zeds',
        'Your phone bill'
            => 'The interest that banks pay on people\'s savings',
        'You only pay it if you want to'
            => 'The Tax Office takes it from your Emergency Fund every month',
        'Your salary stops'
            => 'The Tax Office keeps it for next year',
        'Only food rose'
            => 'Food rose 5%, and everything else costs the same',
        'The internet contract changed'
            => 'City Hall raised the price so that people would switch off the lights',
        'A fee for taking money out'
            => 'Interest that the bank pays only if you never take money out',
        'From the savers\' salaries'
            => 'From the fees that savers pay to open an account',
        'Shops must lower their prices'
            => 'The law says that shops must lower their prices when interest rates go up',
        'Send the code by email instead'
            => 'Read it if the number on your screen is the bank\'s real number',
        'It\'s a spelling game'
            => 'It\'s real: official addresses often have numbers in them',
        'Exactly 600 zeds'
            => 'Exactly 600 zeds, divided into 6 payments',
        'It\'s forgotten'
            => 'You get another 30 days to pay it, at no extra cost',
        '2%, only once'
            => '2% of what you owe, paid only once',
        '8 zeds a year'
            => '8 zeds a year, however much you owe',
        'Your share of the rest of the bill'
            => 'The part the insurer gives back if nothing happens all year',
        'Nothing: the bill is less than the excess'
            => '0 zeds: it is less than the excess',
        '245 zeds: 70% of it'
            => '245 zeds: 70% of the whole bill',
        'Whenever you want to buy something'
            => 'Whenever you want to buy something that costs more than your salary',
        'The loan is cancelled'
            => 'The bank adds one more month to the loan, at no extra cost',
        'The shop is honest'
            => 'The shop is honest, because not everybody gets a padlock',
        'The shop can see your balance'
            => 'The shop can see your balance and take more money later',
        'The shop needs it to send the parcel'
            => 'The shop needs it before it can send you the parcel',
        'A secret code for your card'
            => 'Money you take to the bank yourself, in cash',
        'Yes: the shop pays the rest'
            => 'Yes: you pay 40 zeds now and the shop waits for the rest',
        'Treats for the weekend'
            => 'Treats for the weekend, because you have waited all week',
        'Yes: 5 zeds are left over'
            => 'Yes: it adds up to 45 zeds, so 5 zeds are left over',
        'Your school fees'
            => 'The school fees you pay every month',
        'What your friends chose'
            => 'What your friends chose, so you all do the same',
        '20 zeds your aunt gives you for your birthday'
            => '20 zeds for your birthday',
        'Your plan for next month'
            => 'Your plan for next month and what it will cost',
        'You must fill it by hand every day'
            => 'You must fill it by hand with what is left at the end of the month',
        'Your friend\'s party next month'
            => 'Your friend\'s party is next month and you have no present',
        'To a friend\'s account'
            => 'To your current account, so you can spend it on wants',
        'In the Statements tab'
            => 'In the Statements tab, next to your balance',
        'Bus tickets on rainy days'
            => 'Bus tickets you buy only on the days when it rains',
        'They are always small'
            => 'They are always smaller than your other expenses',
        'Plan nothing: it changes anyway'
            => 'Plan nothing and use your Emergency Fund for the presents',
        'Keeping money in a bank'
            => 'Buying things at a lower price in a street market',
        'Eggs are worth nothing'
            => 'The law says that food can\'t be swapped for other things',
        'Swapping was against the law'
            => 'Kings ordered people to stop swapping their things',
        'A kind of bank card'
            => 'A bank card that you can use only in other countries',
        'A pet shop that sells dog food'
            => 'A pet shop that sells dog food at a lower price at the weekend',
        'The charity takes it from your Emergency Fund each month'
            => 'The charity takes it from your Emergency Fund each month and decides the amount',
        'Wait a year, then pay it all at once'
            => 'Pay the minimum now and pay off the whole debt in a year, when she has saved enough',
        'Only the 12 premiums'
            => 'Only the 12 premiums, because the insurance pays the rest',
        'Complete: it\'s always cheaper in the end'
            => 'Complete: she pays more each month, but by the end of the year it\'s always cheaper',
        'Olive oil isn\'t in the index'
            => 'Olive oil isn\'t in the index because its price changes too much',
        'Nothing: cash keeps its value'
            => 'Nothing: cash keeps its value even when prices rise',
        '2 zeds: people want the most'
            => '2 zeds: the lowest price is the one that suits people best',
        'The socks were also wrong'
            => 'The socks were also wrong, so their price must be taken off too',
        'You get a new phone every month'
            => 'The longer you talk, the less you pay for each minute of your calls',
        'Ana sent money back'
            => 'Mr Ruiz paid Ƶ 3.40 because his account went below zero',
        'How many customers the new bank has'
            => 'How many customers the new bank has, because a big bank is always cheaper',
        'Spend it all before the next pay day'
            => 'Spend it all before the next pay day, because prices keep going up',
        'She paid by card instead of cash'
            => 'She paid by card instead of taking cash to the charity',
        'Pocket money from your parents'
            => 'Pocket money',
        'Because you pay it before you get your salary'
            => 'Because you are already paying next year\'s tax',
        'Only that your data travel encrypted: fake shops can have one too'
            => 'Only that your data is sent encrypted: fake shops can have one too',
        'It is probably a fake shop: a padlock only means the data travel encrypted'
            => 'It is probably a fake shop: a padlock only means that the data is sent encrypted',
        'A price far too good, no address or phone and a rush to pay by transfer are signs of a fake shop. A padlock only means the data travel encrypted: fake shops can have one too.'
            => 'A price far too good, no address or phone and a rush to pay by transfer are signs of a fake shop. A padlock only means that the data is sent encrypted: fake shops can have one too.',
        'Because banks want fewer customers when prices rise'
            => 'Because the law says that banks must always pay exactly the same rate as the central bank',
        'Because richer families pay no fees'
            => 'Because richer families pay no fees, so they can spend more on other things',
        'When the price of a good rises, firms want to sell more of it'
            => 'When the price of a good rises, firms offer more of it, other things being equal',
        'A good that a country buys from abroad'
            => 'A cost that a firm has abroad, left out of the price at home',
        'With 2% inflation, everyone\'s savings grow 2% a year'
            => 'With 2% inflation, everyone\'s savings grow 2% a year without any risk',
        'Prices in Zedland rise faster'
            => 'Prices in Zedland rise faster, so everyone needs more zeds',
        'A cut in the central bank\'s policy rate'
            => 'A cut in the policy rate that the central bank decides in a recession',
        'The central bank will have to pay for the hospital'
            => 'The central bank will have to pay for the hospital by printing new banknotes',
        'Zedland: it produces more apples a day, 10 kilos against 6'
            => 'Zedland: it produces more apples a day, 10 kilos against its neighbour\'s 6',
        'Growth is a rise in prices; development is a rise in exports'
            => 'Growth is a rise in the population; development is a rise in what the country sells abroad',
        'Every income is taxed at the same rate'
            => 'Everyone pays the same tax: the poorest 20% pay 20% of all taxes',
        'Incomes became more unequal'
            => 'Incomes became more unequal: the Lorenz curve moved away from the line of equality',
        'It gives money that never has to be paid back'
            => 'It gives the poorest families money for food that never has to be paid back',
        'How much you pay back each month'
            => 'How much you pay back each month, with the interest',
        'Your shopping went up 4%, less than the average'
            => 'Your shopping went up 4%: it has more of the things that went up least',
        'It would go up 3%'
            => 'It would go up, by about 3%',
        'It would go up 8%'
            => 'It would go up, by about 8%',
        'Keep buying the same and save less each month'
            => 'Keep buying the same, because prices always go down again after a while',
        'Shops sell more, because everything gets cheaper'
            => 'Shops sell more, because everything gets cheaper, and they need more workers',
        'So that it can close the banks it doesn\'t like'
            => 'So that it can lend the government as much money as the country needs',
        'The debt is paid off in about 3 months, with no interest'
            => 'The debt goes down quickly: about 6 months and about 30 zeds of interest (20% APR)',
        'Your loan instalments'
            => 'The instalments of your loans and your card',
        'Every price rose exactly 5%'
            => 'Every price rose exactly 5%, from bread to rent',
        'Leo pays higher prices than other people'
            => 'Leo pays higher prices than other people for the same things',
        'It falls: about 1%'
            => 'It falls a little: about 1%',
        'Pay for the shopping with your Emergency Fund'
            => 'Pay for the shopping with your Emergency Fund until prices go down again',
        'How many more zeds you will have'
            => 'How many more zeds you will have at the end of the year',
        'The bank doesn\'t let you save anywhere else'
            => 'The bank doesn\'t let you have another account until this one is full',
        'It creates half of it, to keep everyone happy'
            => 'It creates half of it, and the government pays it back the next year',
        'Loans get cheaper, people spend more and prices rise faster'
            => 'Loans get cheaper, people spend more, prices rise faster and the zed goes down',
        'It shows how much money is in your bank account'
            => 'It shows how much money is left in your bank account after you pay',
        'Yes, if she skips the bus ticket'
            => 'Yes, if she skips the bus ticket, because it isn\'t a need',
        'Borrow money from a friend for both'
            => 'Borrow money from a friend and buy both this week',
        'Click the button quickly so the account is not closed'
            => 'Click the button quickly so the account is not closed, and check it later',
        'Wait to see if money disappears'
            => 'Wait a few days to see if any money disappears',
        'Their scooters are more expensive'
            => 'Their scooters are more expensive to repair',
        'Theo, because he uses the phone'
            => 'Theo, because he is the one who uses the phone',
        'Call the number back and ask for a receipt'
            => 'Call the number back and ask for a receipt for the donation',
        'Price per text and free texts'
            => 'Monthly fee, price per text and free texts',
        'The page has a countdown timer'
            => 'The page says “100% secure” next to the pay button',
        'No: insurance never pays for bikes'
            => 'No: home insurance never pays for a bike, wherever it is',
        'The address starts with https and shows a lock'
            => 'The address starts with https and shows a padlock',
        'https and the lock mean the connection is encrypted. An online shop never needs your PIN.'
            => 'https and the padlock mean that the connection is encrypted. Anyone can write “100% secure” on a page, and an online shop never needs your PIN.',
        'Example: 14 hours at 9.50 zeds an hour = 133.00 zeds.'
            => 'Example: 14 hours at 10 zeds an hour = 140 zeds.',
        'Example: 2 cartons of milk × 0.95 = 1.90 zeds and 3 kg of potatoes × 0.70 = 2.10 zeds. Total: 4.00 zeds. If you pay with a 10-zed note, your change is 6.00 zeds.'
            => 'Example: 2 cartons of milk × 0.95 = 1.90 zeds and 3 kg of potatoes × 0.70 = 2.10 zeds. Total: 4 zeds. If you pay with a 10-zed note, your change is 6 zeds.',
        'Example: an invoice says 3 T-shirts × 7.00 = 21.00 zeds, but you got 2. It should say 14.00 zeds: ask the seller to correct it.'
            => 'Example: an invoice says 3 T-shirts × 7 = 21 zeds, but you got 2. It should say 14 zeds: ask the seller to correct it.',
        'An invoice charges 4 notebooks × 2.50 = 10.00 zeds, but the parcel had only 3. What should the right amount be?'
            => 'An invoice charges 4 notebooks × 2 = 8 zeds, but the parcel had only 3. What should the right amount be?',
        'Example: a juice cost 2.00 zeds; with a tax of 0.50 zeds it costs 2.40. Buyers pay 0.40 and sellers 0.10: they now keep 1.90 instead of 2.00.'
            => 'Example: a juice cost 2 zeds; with a tax of 0.50 zeds it costs 2.40. Buyers pay 0.40 and sellers 0.10: they now keep 1.90 instead of 2.',
        'A sandwich cost 4.00 zeds. After a tax of 0.60 zeds per sandwich, it costs 4.45 zeds. How is the tax shared?'
            => 'A concert ticket cost 30 zeds. After a tax of 4 zeds per ticket, it costs 33 zeds. How is the tax shared?',
        'At the Zedville pool, one entry costs 3.50 zeds and a monthly pass costs 25.00 zeds. You will swim 8 times this month. Which is cheaper?'
            => 'At the Zedville pool, one entry costs 4 zeds and a monthly pass costs 24 zeds. You will swim 8 times this month. Which is cheaper?',
        'Single entries: 24.00 zeds in all'
            => 'Single entries: 12 zeds in all',
        'The monthly pass: 25.00 zeds instead of 28.00'
            => 'The monthly pass: 24 zeds instead of 32',
        'A music app costs 5.00 zeds a month, or 50.00 zeds a year paid at once. You will use it all year. Which is cheaper?'
            => 'A music app costs 5 zeds a month, or 50 zeds a year paid at once. You will use it all year. Which is cheaper?',
        'Paying every month, because 5.00 is less than 50.00'
            => 'Paying every month, because 5 is less than 50',
        'The yearly price: 50.00 zeds instead of 60.00'
            => 'The yearly price: 50 zeds instead of 60',
        'Paying every month: 45.00 zeds less'
            => 'Paying every month: 45 zeds less',
        'In the sale, a hoodie that costs 35.00 zeds has 20% off. What is the sale price?'
            => 'In the sale, a hoodie that costs 35 zeds has 20% off. What is the sale price?',
        '28.00 zeds'
            => '28 zeds',
        '15.00 zeds'
            => '15 zeds',
        '7.00 zeds'
            => '7 zeds',
        '42.00 zeds'
            => '42 zeds',
        'You babysit for 3 hours on Friday and 4 hours on Saturday, for 6.00 zeds an hour. How much do you earn?'
            => 'You babysit for 3 hours on Friday and 4 hours on Saturday, for 6 zeds an hour. How much do you earn?',
        '18.00 zeds'
            => '18 zeds',
        '24.00 zeds'
            => '24 zeds',
        '13.00 zeds'
            => '13 zeds',
        'Your statement shows an opening balance of 460.00 zeds, money in of 3,950 zeds and money out of 1,300.00 zeds. What is the closing balance?'
            => 'Your statement shows an opening balance of 460 zeds, money in of 3,950 zeds and money out of 1,300 zeds. What is the closing balance?',
        '“Transfer to Nina −20.00”'
            => '“Transfer to Nina −20”',
        '“Account fee −3.00”'
            => '“Account fee −3”',
        'The TOTAL line adds up all the items: 2.40 + 1.10 + 3.20 + 4.50 = 11.20 zeds. Ƶ 20.00 is the note Kai paid with, not the cost.'
            => 'The TOTAL line adds up all the items: 2.40 + 1.10 + 3.20 + 4.50 = 11.20 zeds. Ƶ 20 is the note Kai paid with, not the cost.',
        'Kai paid with a Ƶ 20.00 note. How much change should he get back?'
            => 'Kai paid with a Ƶ 20 note. How much change should he get back?',
        'The line "Delivery (fixed)" shows Ƶ 6.00. Ƶ 7.40 is the tax.'
            => 'The line "Delivery (fixed)" shows Ƶ 6. Ƶ 7.40 is the tax.',
        'Buy 1 kg loose for Ƶ 3.00'
            => 'Buy 1 kg loose for Ƶ 3',
        'Gain or loss = (selling price − buying price) × number of shares: (Ƶ 7.60 − Ƶ 8.40) × 15 = −Ƶ 12.00, a loss of Ƶ 12.00. A share\'s price can fall as well as rise.'
            => 'Gain or loss = (selling price − buying price) × number of shares: (Ƶ 7 − Ƶ 9) × 15 = −Ƶ 30, a loss of Ƶ 30. A share\'s price can fall as well as rise.',
        'A plus sign (+) means money in, and a minus sign (−) means money out. Dad\'s transfer of Ƶ 20.00 came in; the two phone payments went out.'
            => 'A plus sign (+) means money in, and a minus sign (−) means money out. Dad\'s transfer of Ƶ 20 came in; the two phone payments went out.',
        'Amara wants a T-shirt of her favourite band for Ƶ 25.00. Can she pay for it with her phone now?'
            => 'Amara wants a T-shirt of her favourite band for Ƶ 25. Can she pay for it with her phone now?',
        'A phone payment uses the money in her account, so she can only spend what is there. Ƶ 25.00 is more than her balance of Ƶ 23.80.'
            => 'A phone payment uses the money in her account, so she can only spend what is there. Ƶ 25 is more than her balance of Ƶ 23.80.',
        'Ƶ 30.00'
            => 'Ƶ 30',
        'Ƶ 40.00'
            => 'Ƶ 40',
        'New price − second-hand price: Ƶ 30.00 − Ƶ 10.00 = Ƶ 20.00 cheaper.'
            => 'New price − second-hand price: Ƶ 30 − Ƶ 10 = Ƶ 20 cheaper.',
        'The second-hand football boots cost Ƶ 14.00, less than his Ƶ 15. A new calculator costs Ƶ 20.00, the second-hand helmet and backpack Ƶ 22.00 together, and a new helmet Ƶ 30.00: all more than he has.'
            => 'The second-hand football boots cost Ƶ 14, less than his Ƶ 15. A new calculator costs Ƶ 20, the second-hand helmet and backpack Ƶ 22 together, and a new helmet Ƶ 30: all more than he has.',
        'Ƶ 14.00'
            => 'Ƶ 14',
        'Ƶ 29.00'
            => 'Ƶ 29',
        'Ƶ 35.00'
            => 'Ƶ 35',
        'What is left = what he had − what he paid: Ƶ 15.00 − Ƶ 14.00 = Ƶ 1.00.'
            => 'What is left = what he had − what he paid: Ƶ 15 − Ƶ 14 = Ƶ 1.',
        'Take the extra juice off the total: Ƶ 9.95 − Ƶ 1.95 = Ƶ 8.00.'
            => 'Take the extra juice off the total: Ƶ 9.95 − Ƶ 1.95 = Ƶ 8.',
        'Ƶ 1,800.00'
            => 'Ƶ 1,800',
        'Ƶ 432.00'
            => 'Ƶ 432',
        'Ƶ 2,232.00'
            => 'Ƶ 2,232',
        'Ƶ 1,368.00'
            => 'Ƶ 1,368',
        'Ƶ 36.67'
            => 'Ƶ 37',
        'Ƶ 45.00'
            => 'Ƶ 45',
        'Choosing one want now and saving for the other keeps Lina inside her money without giving up her needs or going into debt.'
            => 'Choosing one want now and saving for the other keeps Lina within her budget, without giving up her needs or going into debt.',
        'They have money left after the needs. What is the wisest plan?'
            => 'They have money left after paying for their needs. What is the wisest plan?',
        'Write it on a paper and keep it in her wallet'
            => 'Write it on a piece of paper and keep it in her wallet',
        'The person who signs a contract must keep it. Theo\'s promise is between him and his father, not with the phone company.'
            => 'The person who signs a contract must do what it says. Theo\'s promise is between him and his father, not with the phone company.',
        'Use the café computer but shout his card number'
            => 'Use the café computer when there is nobody else in the room',
        'Pay faster'
            => 'Type his card details more quickly',
        'Send the money in cash by post'
            => 'Make the transfers from another branch of the same bank',
        'Ask the bank to show the fee in another colour'
            => 'Make the transfers at the weekend, not during the week',
        'Leo uses ZedRide with a monthly membership. This is his bill for May. (Prices: membership Ƶ 18 per month or Ƶ 160 per year; rides up to 45 minutes free; 46-90 minutes Ƶ 3; 91 minutes or more Ƶ 5.)'
            => 'Leo uses ZedRide with a monthly membership. This is his bill for May. (Monthly membership: Ƶ 18, with rides up to 45 minutes free, Ƶ 3 for 46 to 90 minutes and Ƶ 5 for 91 minutes or more. Yearly membership: Ƶ 160, all rides included.)',
        'Priya buys the jacket from MegaZed. It arrives on 5 March, and she doesn\'t like it. Until which date can she still send it back?'
            => 'Priya buys the jacket from MegaZed. It arrives on 5 March, and she doesn\'t like it. What is the last day she can send it back?',
        'Ƶ 40 leave his account and go to the stranger'
            => 'Ƶ 40 leaves his account and goes to the stranger',
        'A payment request asks Omar to pay. If he accepts it, Ƶ 40 leave his current account at once, and that money is very hard to get back.'
            => 'A payment request asks Omar to pay. If he accepts it, Ƶ 40 leaves his current account at once, and that money is very hard to get back.',
        'Decline it: no Ƶ 40 has come into his account'
            => 'Decline it: he hasn\'t received Ƶ 40 from anybody',
        'His movements show no Ƶ 40 coming in, only money going out. Asking you to \'send back\' money that never arrived is a common scam.'
            => 'His transactions show no Ƶ 40 coming in, only money going out. Asking you to \'send back\' money that never arrived is a common scam.',
        'A buyer who offers more than you ask and wants to leave the website\'s payment is a typical scam. Keep every message and every payment inside the website.'
            => 'When a buyer offers more than you ask and wants to pay outside the website, it is usually a scam. Keep every message and every payment inside the website.',
        'Why may refusing Max\'s offer be a good financial decision for Nadia?'
            => 'Why might refusing Max\'s offer be a good financial decision for Nadia?',
        'A summer camp costs 250 zeds and is in 4 months. You already have 30 zeds. How much must you save each month to have the money in time?'
            => 'A summer camp costs 240 zeds and is in 4 months. You already have 40 zeds. How much must you save each month to have the money in time?',
        'Single entries, because one entry costs only 3.50 zeds'
            => 'Single entries, because one entry costs only 4 zeds',
        '“Interest +1.25”'
            => '“Interest +2”',
        'Tins of tuna cost 1.20 zeds each, with a “3 for 2” offer: take 3, pay for 2. How much do 3 tins cost, and what does each one really cost?'
            => 'Tins of tuna cost 3 zeds each, with a “3 for 2” offer: take 3, pay for 2. How much do 3 tins cost, and what does each one really cost?',
        '3.60 zeds: 1.20 zeds a tin'
            => '9 zeds: 3 zeds a tin',
        '1.20 zeds: 0.40 zeds a tin'
            => '3 zeds: 1 zed a tin',
        '2.40 zeds: 0.80 zeds a tin'
            => '6 zeds: 2 zeds a tin',
        '2.40 zeds: 1.20 zeds a tin'
            => '6 zeds: 3 zeds a tin',
        'A 200 g bar of chocolate costs 1.30 zeds. What is its price per kilo? (1 kg = 1,000 g)'
            => 'A 200 g bar of chocolate costs 3 zeds. What is its price per kilo? (1 kg = 1,000 g)',
        '2.60 zeds per kilo'
            => '6 zeds per kilo',
        '0.26 zeds per kilo'
            => '3 zeds per kilo',
        '6.50 zeds per kilo'
            => '15 zeds per kilo',
        '13.00 zeds per kilo'
            => '30 zeds per kilo',
        'A job pays 8.50 zeds an hour. How much do you earn for 7 hours?'
            => 'A job pays 9 zeds an hour. How much do you earn for 7 hours?',
        'Example: pasta. A 500 g pack for 0.90 zeds is 1.80 zeds a kilo; a 2 kg bag for 3.20 zeds is 3.20 ÷ 2 = 1.60 zeds a kilo. The bag is cheaper per kilo.'
            => 'Example: rice. A 500 g pack for 2 zeds is 4 zeds a kilo; a 2 kg bag for 6 zeds is 6 ÷ 2 = 3 zeds a kilo. The bag is cheaper per kilo.',
        'Example: a baguette costs 1.50 zeds, and a pack of 3 costs 3.30 zeds (1.10 each). If you eat only one before the others go stale, you paid 1.80 zeds more.'
            => 'Example: a baguette costs 2 zeds, and a pack of 3 costs 5 zeds. If you eat only one before the others go stale, you paid 3 zeds more.',
        'A 250 g pack of cheese costs 2.50 zeds. What is its price per kilo?'
            => 'A 250 g pack of cheese costs 3 zeds. What is its price per kilo?',
        'Cereal: a 500 g box costs 2.30 zeds and a 1 kg box costs 4.10 zeds. Which is cheaper per kilo?'
            => 'Cereal: a 500 g box costs 3 zeds and a 1 kg box costs 5 zeds. Which is cheaper per kilo?',
        'The 1 kg box: 4.10 zeds a kilo'
            => 'The 1 kg box: 5 zeds a kilo',
        'The 500 g box: 4.60 zeds a kilo'
            => 'The 500 g box: 6 zeds a kilo',
        'Juice cartons cost 1.20 zeds each, and the sign says “3 for 2”. You take 3. How much do you pay in all?'
            => 'Juice cartons cost 2 zeds each, and the sign says “3 for 2”. You take 3. How much do you pay in all?',
        'She has Ƶ 900.41'
            => 'She has Ƶ 812',
        'The invoice from the phone shop says: screen repair Ƶ 48, 2 phone cases × Ƶ 6.50 = Ƶ 13, total Ƶ 61. You got only one case. What should you pay once it is corrected?'
            => 'The invoice from the phone shop says: screen repair Ƶ 48, 2 phone cases × Ƶ 7 = Ƶ 14, total Ƶ 62. You got only one case. What should you pay once it is corrected?',
        'You pay Ƶ 54.50'
            => 'You pay Ƶ 55',
        'You pay Ƶ 61'
            => 'You pay Ƶ 62',
        'You pay Ƶ 67.50'
            => 'You pay Ƶ 69',
        'With one case: Ƶ 48 + Ƶ 6.50 = Ƶ 54.50. Check every line of an invoice before you pay, and ask the seller to correct any mistake.'
            => 'With one case: Ƶ 48 + Ƶ 7 = Ƶ 55. Check every line of an invoice before you pay, and ask the seller to correct any mistake.',
        'At the Supermarket, a 250 g pack of coffee costs Ƶ 2.90 and a 500 g pack costs Ƶ 5.40. Which is cheaper per kilo?'
            => 'At the Supermarket, a 250 g pack of coffee costs Ƶ 3 and a 500 g pack costs Ƶ 5. Which is cheaper per kilo?',
        'The 250 g pack: Ƶ 5.80 a kilo'
            => 'The 250 g pack: Ƶ 6 a kilo',
        'The 500 g pack: Ƶ 10.80 a kilo'
            => 'The 500 g pack: Ƶ 10 a kilo',
        '250 g is a quarter of a kilo: Ƶ 2.90 × 4 = Ƶ 11.60 a kilo. 500 g is half a kilo: Ƶ 5.40 × 2 = Ƶ 10.80 a kilo, so the 500 g pack is cheaper.'
            => '250 g is a quarter of a kilo: Ƶ 3 × 4 = Ƶ 12 a kilo. 500 g is half a kilo: Ƶ 5 × 2 = Ƶ 10 a kilo, so the 500 g pack is cheaper.',
        'Marta\'s statement for May: opening balance Ƶ 640; money in: salary Ƶ 1,480; money out: rent Ƶ 700 and card payments Ƶ 385.60. There is also an account fee of Ƶ 4. What is her closing balance?'
            => 'Marta\'s statement for May: opening balance Ƶ 640; money in: salary Ƶ 1,480; money out: rent Ƶ 700 and card payments Ƶ 385. There is also an account fee of Ƶ 4. What is her closing balance?',
        'Opening balance + money in − money out: Ƶ 640 + Ƶ 1,480 − Ƶ 700 − Ƶ 385.60 − Ƶ 4 = Ƶ 1,030.40. A fee is money out too.'
            => 'Opening balance + money in − money out: Ƶ 640 + Ƶ 1,480 − Ƶ 700 − Ƶ 385 − Ƶ 4 = Ƶ 1,031. A fee is money out too.',
        'Example: 1,000 zeds at 5% a year:'
            => 'Example: 2,000 zeds at 5% a year:',
        '• After 1 year: 1,000 + 50 = 1,050 zeds'
            => '• After 1 year: 2,000 + 100 = 2,100 zeds',
        '• After 2 years: 1,050 + 52.50 = 1,102.50 zeds'
            => '• After 2 years: 2,100 + 105 = 2,205 zeds',
        'Those extra 2.50 zeds are interest on interest. Like a snowball, your money grows faster and faster.'
            => 'Those extra 5 zeds are interest on interest. Like a snowball, your money grows faster and faster.',
        '1,000 zeds at 5% become 1,102.50 zeds in 2 years with compound interest, but 1,100 with simple interest. Where do the extra 2.50 zeds come from?'
            => '2,000 zeds at 5% become 2,205 zeds in 2 years with compound interest, but 2,200 with simple interest. Where do the extra 5 zeds come from?',
        'Before prices rose, Jon spent Ƶ 70 a month on fruit and vegetables and Ƶ 30 on electronics. Fruit and vegetables went up 12% and electronics went down 3%. What do the same things cost him now?'
            => 'Before prices rose, Jon spent Ƶ 100 a month on fruit and vegetables and Ƶ 100 on electronics. Fruit and vegetables went up 12% and electronics went down 3%. What do the same things cost him now?',
        'Fruit and vegetables: Ƶ 70 + 12% (Ƶ 8.40) = Ƶ 78.40. Electronics: Ƶ 30 − 3% (Ƶ 0.90) = Ƶ 29.10. In all Ƶ 107.50: each thing changes by its own rate, not by the 5% average.'
            => 'Fruit and vegetables: Ƶ 100 + 12% (Ƶ 12) = Ƶ 112. Electronics: Ƶ 100 − 3% (Ƶ 3) = Ƶ 97. In all Ƶ 209: each thing changes by its own rate, not by the 5% average.',
        'Zoe puts Ƶ 3,000 in a savings account that pays 7% a year. At the end of each year the interest is added to her money, and she takes nothing out. How much does she have after 2 years?'
            => 'Zoe puts Ƶ 4,000 in a savings account that pays 5% a year. At the end of each year the interest is added to her money, and she takes nothing out. How much does she have after 2 years?',
        'Year 1: Ƶ 3,000 + 7% (Ƶ 210) = Ƶ 3,210. Year 2: Ƶ 3,210 + 7% (Ƶ 224.70) = Ƶ 3,434.70. The second year pays more because the first year\'s interest earns interest too.'
            => 'Year 1: Ƶ 4,000 + 5% (Ƶ 200) = Ƶ 4,200. Year 2: Ƶ 4,200 + 5% (Ƶ 210) = Ƶ 4,410. The second year pays more because the first year\'s interest earns interest too.',
        'Ivo paid Ƶ 8.40 each for 15 shares. A year later he sold them all at Ƶ 7.60 each. Did he gain or lose money, and how much?'
            => 'Ivo paid Ƶ 9 each for 15 shares. A year later he sold them all at Ƶ 7 each. Did he gain or lose money, and how much?',
        'He gained Ƶ 12.00'
            => 'He gained Ƶ 30',
        'He lost Ƶ 0.80'
            => 'He lost Ƶ 2',
        'He lost Ƶ 12.00'
            => 'He lost Ƶ 30',
        'He lost Ƶ 1.20'
            => 'He lost Ƶ 13',
        'You owe 650 zeds on your credit card. The minimum payment is 3% of what you owe, but at least 25 zeds. How much is it?'
            => 'You owe 600 zeds on your credit card. The minimum payment is 3% of what you owe, but at least 25 zeds. How much is it?',
        '1.5 million zeds'
            => '150 million zeds',
        'Before the rise you spent 60 zeds a month on transport, which rose 8%. What do you spend now?'
            => 'Before the rise you spent 50 zeds a month on transport, which rose 8%. What do you spend now?',
        'Suppose 1 zed = 0.80 pounds. A concert ticket in London costs 48 pounds. How many zeds is that, before any commission?'
            => 'Suppose 1 zed = 0.80 pounds. A concert ticket in London costs 80 pounds. How many zeds is that, before any commission?',
        'Headline: “Inflation in Zedland falls from 5% to 3%.” A basket cost 200 zeds a year ago and 210 zeds today. If the 3% comes true, what will it cost a year from now?'
            => 'Headline: “Inflation in Zedland falls from 5% to 3%.” A basket of goods cost 2,000 zeds a year ago and 2,100 zeds today. If the 3% comes true, what will it cost a year from now?',
        '205.80 zeds: prices fall 2%'
            => '2,058 zeds: prices fall 2%',
        '3% of Ƶ 720 is Ƶ 21.60, less than Ƶ 25, so the minimum is Ƶ 25. You leave Ƶ 720 − Ƶ 25 = Ƶ 695 unpaid at 20% APR; paying all Ƶ 720 on the 7th would cost nothing.'
            => '3% of Ƶ 700 is Ƶ 21, less than Ƶ 25, so the minimum is Ƶ 25. You leave Ƶ 700 − Ƶ 25 = Ƶ 675 unpaid at 20% APR; paying all Ƶ 700 on the 7th would cost nothing.',
        'This year Zedland\'s government spends Ƶ 215 million and collects Ƶ 200 million in taxes. It covers the gap by selling bonds at 4% a year. How much interest will those bonds cost it each year?'
            => 'This year Zedland\'s government spends Ƶ 225 million and collects Ƶ 200 million in taxes. It covers the gap by selling bonds at 4% a year. How much interest will those bonds cost it each year?',
        'Ƶ 0.6 million'
            => 'Ƶ 1 million',
        'Ƶ 8.6 million'
            => 'Ƶ 9 million',
        'The deficit is Ƶ 215 million − Ƶ 200 million = Ƶ 15 million, borrowed by selling bonds. Their interest is 4% of Ƶ 15 million = Ƶ 0.6 million, that is Ƶ 600,000 every year.'
            => 'The deficit is Ƶ 225 million − Ƶ 200 million = Ƶ 25 million, borrowed by selling bonds. Their interest is 4% of Ƶ 25 million = Ƶ 1 million every year.',
        '72 ÷ 4 = 18, so the money doubles about every 18 years. In 36 years it doubles twice: Ƶ 1,250 → Ƶ 2,500 → Ƶ 5,000 (Ƶ 5,129.92 exactly).'
            => '72 ÷ 4 = 18, so the money doubles about every 18 years. In 36 years it doubles twice: Ƶ 1,250 → Ƶ 2,500 → Ƶ 5,000 (more exactly, Ƶ 5,130).',
        'The Statistics Office\'s price index rose from 100 to 105 this year. If next year it goes from 105 to 110.25, what will next year\'s inflation be?'
            => 'The Statistics Office\'s price index rose from 112 to 120 this year. If next year it goes from 120 to 126, what will next year\'s inflation be?',
        '1.2 million zeds'
            => '30 million zeds',
        'Zedland puts a 20% tariff on imported cheese. A kilo of cheese costs 50 zeds when it arrives from abroad. What does it cost in Zedland if the whole tariff goes into the price?'
            => 'Zedland puts a 20% tariff on imported cheese. A kilo of cheese costs 10 zeds when it arrives from abroad. What does it cost in Zedland if the whole tariff goes into the price?',
        'A sugary drink cost 2 zeds. After a new tax of 1 zed per drink, it costs 2.70 zeds. Who really pays the tax?'
            => 'A pack of sugary drinks cost 8 zeds. After a new tax of 4 zeds per pack, it costs 11 zeds. Who really pays the tax?',
        'Customers pay 0.70 zeds and shops 0.30 zeds'
            => 'Customers pay 3 zeds and shops 1 zed',
        'Customers pay 0.30 zeds and shops 0.70 zeds'
            => 'Customers pay 1 zed and shops 3 zeds',
        'Each car journey into the town centre causes 3 zeds of harm to others in jams and fumes. Suppose Zedland wanted drivers to pay for it. What charge per journey would do that?'
            => 'Each car journey into the town centre causes 4 zeds of harm to others in jams and fumes. Suppose Zedland wanted drivers to pay for it. What charge per journey would do that?',
        '3 zeds a journey: the harm each journey does to others'
            => '4 zeds a journey: the harm each journey does to others',
        '1.50 zeds: drivers and others share the harm'
            => '2 zeds: drivers and others share the harm',
        'Buyers pay all 0.60 zeds'
            => 'Buyers pay all 4 zeds',
        'Buyers pay 0.45 zeds and sellers 0.15 zeds'
            => 'Buyers pay 3 zeds and sellers 1 zed',
        'Buyers pay 0.15 zeds and sellers 0.45 zeds'
            => 'Buyers pay 1 zed and sellers 3 zeds',
        'Buyers pay 0.45 zeds and sellers 0.60 zeds'
            => 'Buyers pay 3 zeds and sellers 4 zeds',
        'A basket of goods cost 400 zeds in the base year, when the CPI was 100. Today the same basket costs 430 zeds. What is the CPI today?'
            => 'A basket of goods cost 400 zeds in the base year, when the CPI was 100. Today the same basket costs 440 zeds. What is the CPI today?',
        'With a multiplier of 2.5, the government spends 8 million zeds more on new schools. In the simple model, by how much does GDP rise in the end?'
            => 'With a multiplier of 2, the government spends 10 million zeds more on new schools. In the simple model, by how much does GDP rise in the end?',
        '8 million zeds'
            => '10 million zeds',
        '3.2 million zeds'
            => '5 million zeds',
        '10.5 million zeds'
            => '12 million zeds',
        'It falls from 240 to 192 dollars'
            => 'It falls from 360 to 288 dollars',
        'It stays at 240 dollars: its price is set in zeds'
            => 'It stays at 360 dollars: its price is set in zeds',
        'It rises from 240 to 300 dollars'
            => 'It rises from 360 to 450 dollars',
        'It falls from 166.67 to 133.33 dollars'
            => 'It falls from 250 to 200 dollars',
        'Suppose 1 zed = 1.25 dollars. A game costs 50 dollars on a foreign website. How many zeds is that?'
            => 'Suppose 1 zed = 1.25 dollars. A game costs 60 dollars on a foreign website. How many zeds is that?',
        'Making a tonne of cement costs a Zedland plant Ƶ 80, and its dust does Ƶ 25 of harm to the people living nearby. Which policy makes the plant pay the full social cost of each tonne?'
            => 'Making a tonne of cement costs a Zedland plant Ƶ 80, and its dust does Ƶ 20 of harm to the people living nearby. Which policy makes the plant pay the full social cost of each tonne?',
        'A tax of Ƶ 105 a tonne, so each tonne costs it Ƶ 185'
            => 'A tax of Ƶ 100 a tonne, so each tonne costs it Ƶ 180',
        'A subsidy of Ƶ 25 a tonne, so each tonne costs it Ƶ 55'
            => 'A subsidy of Ƶ 20 a tonne, so each tonne costs it Ƶ 60',
        'A tax of Ƶ 25 a tonne, so each tonne costs it Ƶ 105'
            => 'A tax of Ƶ 20 a tonne, so each tonne costs it Ƶ 100',
        'A tax of Ƶ 12.50 a tonne, so each tonne costs it Ƶ 92.50'
            => 'A tax of Ƶ 10 a tonne, so each tonne costs it Ƶ 90',
        'Social cost = private cost + external cost = 80 + 25 = Ƶ 105 a tonne. A tax equal to the harm, Ƶ 25 a tonne, puts that external cost into the plant\'s own costs.'
            => 'Social cost = private cost + external cost = 80 + 20 = Ƶ 100 a tonne. A tax equal to the harm, Ƶ 20 a tonne, puts that external cost into the plant\'s own costs.',
        'This year Zedland\'s nominal GDP rose from Ƶ 800 million to Ƶ 840 million, while the CPI rose from 120 to 124.8. About how much did real GDP grow?'
            => 'This year Zedland\'s nominal GDP rose from Ƶ 800 million to Ƶ 840 million, while the CPI rose from 125 to 130. About how much did real GDP grow?',
        'By about 0.2%'
            => 'It didn\'t grow',
        'Nominal GDP grew 40 ÷ 800 = 5%, and inflation was 4.8 ÷ 120 = 4%. Real growth ≈ nominal growth − inflation: 5% − 4% = about 1%.'
            => 'Nominal GDP grew 40 ÷ 800 = 5%, and inflation was 5 ÷ 125 = 4%. Real growth ≈ nominal growth − inflation: 5% − 4% = about 1%.',
        'In Zedland, 0.8 of each extra zed of income is spent again in the country. The government spends Ƶ 15 million on a new tram line. In the simple model, by how much does GDP rise?'
            => 'In Zedland, 0.8 of each extra zed of income is spent again in the country. The government spends Ƶ 20 million on a new tram line. In the simple model, by how much does GDP rise?',
        'By Ƶ 12 million'
            => 'By Ƶ 16 million',
        'By Ƶ 15 million'
            => 'By Ƶ 20 million',
        'By Ƶ 18.75 million'
            => 'By Ƶ 25 million',
        'By Ƶ 75 million'
            => 'By Ƶ 100 million',
        'MPC = 0.8, so the multiplier is 1 ÷ (1 − 0.8) = 5. GDP rises by 5 × 15 = Ƶ 75 million, because each zed spent becomes someone else\'s income.'
            => 'MPC = 0.8, so the multiplier is 1 ÷ (1 − 0.8) = 5. GDP rises by 5 × 20 = Ƶ 100 million, because each zed spent becomes someone else\'s income.',
        'Each month, a tax takes Ƶ 90 from Nadia, who earns Ƶ 1,200, and Ƶ 225 from Marco, who earns Ƶ 4,500. What kind of tax is it?'
            => 'Each month, a tax takes Ƶ 90 from Nadia, who earns Ƶ 1,500, and Ƶ 225 from Marco, who earns Ƶ 4,500. What kind of tax is it?',
        'Regressive: it takes 7.5% of Nadia\'s income and 5% of Marco\'s'
            => 'Regressive: it takes 6% of Nadia\'s income and 5% of Marco\'s',
        'Progressive: it takes 5% of Nadia\'s income and 7.5% of Marco\'s'
            => 'Progressive: it takes 5% of Nadia\'s income and 6% of Marco\'s',
        'Nadia pays 90 ÷ 1,200 = 7.5% of her income and Marco 225 ÷ 4,500 = 5%. The lower income pays the bigger share, so the tax is regressive, even though Marco pays more zeds.'
            => 'Nadia pays 90 ÷ 1,500 = 6% of her income and Marco 225 ÷ 4,500 = 5%. The lower income pays the bigger share, so the tax is regressive, even though Marco pays more zeds.',
        'Ƶ 15 million'
            => 'Ƶ 25 million',
        'Example: a free 30-day trial, then 9.99 zeds a month. Forget to cancel, and the next 12 months cost you 119.88 zeds.'
            => 'Example: a free 30-day trial, then 10 zeds a month. Forget to cancel, and the next 12 months cost you 120 zeds.',
        'A music app has a free 30-day trial, then costs 7.99 zeds a month. You forget to cancel. What do you pay in the 6 months after the trial?'
            => 'A music app has a free 30-day trial, then costs 8 zeds a month. You forget to cancel. What do you pay in the 6 months after the trial?',
        'An app says “Only 0.99 zeds*”. The small print says: “*0.99 zeds a week until you cancel”. If you never cancel, how much do you pay in a year (52 weeks)?'
            => 'An app says “Only 2 zeds*”. The small print says: “*2 zeds a week until you cancel”. If you never cancel, how much do you pay in a year (52 weeks)?',
    ];

    /** One table and one column each: the missions, the charities and the streets. */
    private const BY_COLUMN = [
        'activities.mission' => [
            'You\'re throwing a birthday party for your best friend! You need to buy food for 8–10 guests.'
                => 'Your best friend\'s birthday is coming up, and you\'re organising the party! Buy the food for 8 to 10 guests.',
            'Enhance your technology setup for better productivity and entertainment.'
                => 'Your old device is slow and the battery no longer lasts. Choose a new phone, tablet or laptop, with headphones and a charger.',
            'The local food bank helps hungry families in your community. They need donations to fill their shelves.'
                => 'The food bank gives food to families who can\'t afford to buy enough, and its shelves are nearly empty. Buy food for balanced meals: it will be delivered there.',
            'Create the perfect study environment at home to boost your academic performance.'
                => 'Set up a place at home where it\'s easy to study: something to write with, paper, something to keep it tidy and a good chair.',
            'The local orphanage wants to start a music program for kids. Help them by buying musical instruments!'
                => 'The orphanage wants to start music lessons for the children. Buy three instruments for them: two for beginners and a guitar.',
            'Transform your living space into the perfect personal sanctuary.'
                => 'Your room could be cosier. Choose something comfortable, something to decorate it and a lamp.',
            'Oh no! Thieves took all your clothes! You need to rebuild your wardrobe with the most important items.'
                => 'Oh no! Thieves have stolen all your clothes. First buy what you need (a T-shirt, trousers and shoes), then one thing you want from BeU - BeLuxury.',
            'The local orphanage wants to help children learn digital skills for their future, but they need a computer!'
                => 'The orphanage wants the children to learn to use a computer, but it doesn\'t have one. Buy a laptop, its charger and a printer.',
            'Your friend\'s phone was stolen and they need a replacement! You want to help them get back online.'
                => 'Your friend\'s phone has been stolen. Give them a new one as a present, with a charger and headphones.',
            'Your class is organising a sports afternoon. Bring a tennis racket, a table tennis paddle and a volleyball, and choose well: cheap or competition quality?'
                => 'Your class is organising a sports afternoon. Bring a tennis racket, a table tennis bat and a volleyball, and choose well: cheap or competition quality?',
        ],
        'npos.content' => [
            'The City Animal Rescue Center gives abandoned pets a second chance at finding a loving home. Help feed and care for dogs, cats, and other animals by donating food, blankets, toys, or contributing to their medical care.'
                => 'The City Animal Rescue Center takes in abandoned pets and looks for a new home for them. Your donation pays for food, blankets and the vet.',
            'Our Senior Living Community is home to elderly neighbors who could use some extra love and support. Brighten their days with personal care items, books, puzzles, or help fund special activities that bring joy to their lives.'
                => 'The Senior Living Community is home to older people in our city, and some of them have few visitors. Your donation pays for books, puzzles, outings and personal care items.',
            'The Sunshine Children\'s Home provides a safe, nurturing place for kids who need it most. Give them hope for a brighter future with clothing, school supplies, toys, or support their education and dreams.'
                => 'The Sunshine Children\'s Home looks after children who can\'t live with their families. Your donation pays for clothes, school supplies, toys and help with their studies.',
            'The Community Food Bank ensures no family in our community goes to bed hungry. Stock their shelves with canned goods, hygiene products, baby essentials, or help provide fresh, healthy meals.'
                => 'The Community Food Bank gives food to families who can\'t afford to buy enough. Your donation pays for tins, fresh food, hygiene products and things for babies.',
            'Our local library opens doors to knowledge and opportunity for everyone. Share the gift of reading and learning by donating books, computers, or supporting programs that help people of all ages discover new worlds.'
                => 'The local library is free for everyone: anyone can borrow a book, use a computer or join a reading club. Your donation pays for new books, computers and courses.',
            'The Community Center brings our neighbors together through classes, activities, and programs that strengthen our community. Your donations help create spaces where everyone belongs.'
                => 'The Community Center is where neighbours meet: there are classes, sport and activities for all ages. Your donation pays for the teachers, the materials and the rooms.',
            'EcoFun teaches us how to protect our planet for future generations. Join the movement by donating gardening supplies, reusable items, educational materials, or supporting local environmental projects.'
                => 'EcoFun teaches people of all ages to look after the planet. Your donation pays for trees, gardening tools, workshops and projects in our city.',
        ],
        'easy_activities.title' => [
            'Headlines that move the Zed'
                => 'Headlines that move the zed',
        ],
        'streets.bio' => [
            'Father of modern economics (1723-1790). Wrote \'The Wealth of Nations\' explaining how free markets and the \'invisible hand\' guide economies. His ideas form the foundation of capitalism.'
                => 'Adam Smith (1723–1790). Scottish philosopher, called the father of modern economics. In “The Wealth of Nations” he explained how markets can organise themselves, as if guided by an “invisible hand”, when everyone looks after their own interest.',
            'Warren Buffett (1930-present) - \'Oracle of Omaha.\' Billionaire investor who teaches that patience, compound interest, and buying good companies cheap creates lasting wealth.'
                => 'Warren Buffett (born 1930), the “Oracle of Omaha”. One of the richest investors in the world. His method: buy good companies at a good price and wait for many years.',
            'John Maynard Keynes (1883-1946) - British economist who showed how government spending can end recessions. Changed how we think about economic crises and recovery.'
                => 'John Maynard Keynes (1883–1946). British economist. During the Great Depression he argued that, when nobody buys, the government should spend more to get the economy going again.',
            'Karl Marx (1818-1883) - German philosopher who critiqued capitalism, predicting class struggle between workers and owners. His ideas inspired communist movements worldwide.'
                => 'Karl Marx (1818–1883). German philosopher who criticised capitalism. He saw history as a conflict between those who own the factories and those who work in them. His ideas inspired communist movements all over the world.',
            'Francisco de Vitoria (1483-1546) - Spanish theologian from University of Salamanca. Pioneer of \'just price\' theory and international trade ethics. Founded economic morality studies.'
                => 'Francisco de Vitoria (1483–1546). Spanish theologian at the University of Salamanca. He asked when a price is just, and which moral rules should guide trade between countries.',
            'Milton Friedman (1912-2006) - Nobel Prize winner who championed free markets and explained how money supply affects inflation. Advisor to presidents and central banks.'
                => 'Milton Friedman (1912–2006). American economist, Nobel Prize in 1976. He defended free markets and explained that prices go up when there is too much money.',
            'Alfred Marshall (1842-1924) - British economist who created supply and demand curves. His graphs help us understand how prices form in markets.'
                => 'Alfred Marshall (1842–1924). British economist. He made famous the supply and demand curves we still use today to see how a price forms.',
            'Jean-Baptiste Say (1767-1832) - French economist famous for \'Say\'s Law\': supply creates its own demand. Showed how production drives economic growth.'
                => 'Jean-Baptiste Say (1767–1832). French economist known for “Say\'s law”: supply creates its own demand, because whoever produces and sells something earns money to buy other things.',
            'Friedrich Hayek (1899-1992) - Austrian economist and Nobel winner. Proved free markets process information better than government planning. Defended individual freedom.'
                => 'Friedrich Hayek (1899–1992). Austrian economist, Nobel Prize in 1974. He argued that prices carry information that no government could ever gather, and he defended individual freedom against central planning.',
            'Luis de Molina (1535-1600) - Spanish Jesuit from University of Salamanca. Developed early banking theory and explained just interest rates in lending.'
                => 'Luis de Molina (1535–1600). Spanish Jesuit of the School of Salamanca, a group of thinkers who studied money and trade. He explained when it is fair to charge interest on a loan, and why prices go up when there is plenty of money.',
            'Benjamin Graham (1894-1976) - \'Father of value investing.\' Taught Warren Buffett how to analyze companies and buy stocks below their true worth.'
                => 'Benjamin Graham (1894–1976), the “father of value investing”. He taught Warren Buffett to study companies and buy their shares for less than they are worth.',
            'Irving Fisher (1867-1947) - American economist who explained the time value of money and how interest rates work. Pioneer of mathematical economics.'
                => 'Irving Fisher (1867–1947). American economist. He explained why money today is worth more than money tomorrow, and what interest rates have to do with inflation.',
            'Léon Walras (1834-1910) - French economist who created general equilibrium theory, showing how all markets connect. Used mathematics to explain economics.'
                => 'Léon Walras (1834–1910). French economist. With mathematics, he showed that all markets are connected: a change in one reaches the others.',
            'Joseph Schumpeter (1883-1950) - Austrian economist who coined \'creative destruction\' - how innovation destroys old industries while creating new ones.'
                => 'Joseph Schumpeter (1883–1950). Austrian economist. He made famous the idea of “creative destruction”: new inventions make old industries disappear and create others.',
            'Vilfredo Pareto (1848-1923) - Italian economist who discovered the 80/20 rule and Pareto efficiency. Studied how wealth distributes in society.'
                => 'Vilfredo Pareto (1848–1923). Italian economist. He saw that about 20% of the people owned 80% of the land in Italy; the 80/20 rule comes from there. “Pareto efficiency” is named after him too.',
            'Paul Samuelson (1915-2009) - First American to win economics Nobel Prize. Wrote the most influential economics textbook, teaching millions of students.'
                => 'Paul Samuelson (1915–2009). The first American to win the Nobel Prize in Economics, in 1970. Millions of students have learned economics with his textbook.',
            'Peter Lynch (1944-present) - Legendary fund manager who proved ordinary investors can beat Wall Street by \'investing in what you know.\''
                => 'Peter Lynch (born 1944). American fund manager who ran one of the most successful funds in history. His advice: “Invest in what you know.”',
            'John Bogle (1929-2019) - Founded Vanguard and created index funds, revolutionizing low-cost investing. Made Wall Street accessible to ordinary people.'
                => 'John Bogle (1929–2019). He founded Vanguard and, in 1976, opened the first index fund for ordinary people: a cheap way to invest in hundreds of companies at once.',
            'Thomas Piketty (1971-present) - French economist who studied wealth inequality. His book \'Capital in the 21st Century\' sparked global debates about fairness.'
                => 'Thomas Piketty (born 1971). French economist who studies why wealth is shared out so unequally. His book “Capital in the Twenty-First Century” opened a debate all over the world.',
            'Ludwig von Mises (1881-1973) - Austrian economist who defended free markets and showed why socialist economic calculation fails. Influenced libertarian thought.'
                => 'Ludwig von Mises (1881–1973). Austrian economist who defended free markets. He argued that an economy planned by the State, without market prices, can\'t work out what things are worth.',
            'Daniel Kahneman (1934-2024) - Nobel Prize-winning psychologist who revealed how emotions and biases affect financial decisions. Founded behavioral economics.'
                => 'Daniel Kahneman (1934–2024). Psychologist, Nobel Prize in Economics in 2002. With Amos Tversky, he showed how emotions and biases change our decisions, also with money. He is one of the founders of behavioural economics.',
            'Thorstein Veblen (1857-1929) - American economist who coined \'conspicuous consumption\' - buying expensive things to show status rather than utility.'
                => 'Thorstein Veblen (1857–1929). American economist who named “conspicuous consumption”: buying expensive things so that others see them.',
            'John Kenneth Galbraith (1908-2006) - Canadian-American economist who critiqued consumer culture and explained how advertising creates artificial demand.'
                => 'John Kenneth Galbraith (1908–2006). Economist born in Canada who worked in the United States. He criticised the consumer society and argued that advertising makes us want things we don\'t need.',
            'Thomas Sowell (1930-present) - American economist who makes complex economic ideas simple and accessible. Prolific author on economics and social policy.'
                => 'Thomas Sowell (born 1930). American economist who defends free markets and is known for explaining economics in simple words.',
            'John Templeton (1912-2008) - Pioneer of global investing who taught \'buy when others are selling.\' Founded one of the world\'s largest mutual fund companies.'
                => 'John Templeton (1912–2008). A pioneer of investing all over the world. His advice: “Buy when others are selling.”',
            'Friedrich Engels (1820-1895) - German philosopher and businessman who co-authored \'The Communist Manifesto\' with Marx. Funded Marx\'s work and developed dialectical materialism.'
                => 'Friedrich Engels (1820–1895). German philosopher and businessman. He wrote “The Communist Manifesto” with Karl Marx, paid many of his bills and finished his book “Capital” after he died.',
            'Antonio Gramsci (1891-1937) - Italian Marxist who explained \'cultural hegemony\' - how dominant classes control society through culture and ideas, not just economics.'
                => 'Antonio Gramsci (1891–1937). Italian Marxist thinker. He explained “cultural hegemony”: those who rule also shape what people think, through schools, books and the media.',
        ],
    ];

    /** The plans of the month: [column, name of the plan or * for all, language, piece, new piece]. */
    private const PLANS = [
        ['name', 'Luxury staycation in Zedville', 'es', 'Staycation de lujo en Zedville', 'Vacaciones de lujo sin salir de Zedville'],
        ['name', 'Luxury staycation in Zedville', 'fr', 'Staycation de luxe à Zedville', 'Vacances de luxe sans quitter Zedville'],
        ['name', 'Luxury staycation in Zedville', 'de', 'Luxus-Staycation in Zedville', 'Luxusurlaub zu Hause in Zedville'],
        ['name', 'Pop singer concert', 'es', 'Concierto de cantante pop', 'Concierto de una estrella del pop'],
        ['name', 'Dance taster month', 'es', 'Mes de prueba de baile', 'Un mes para probar el baile'],
        ['description', '*', 'en', 'sneakers for dancing', 'trainers for dancing'],
        ['description', '*', 'en', 'popcorn and a soda', 'popcorn and a soft drink'],
        ['description', '*', 'es', 'forfait', 'abono de esquí'],
    ];

    /** An answer that is only an amount stands in many questions, so it is found by its question: [question, answer, new answer]. */
    private const BY_QUESTION = [
        ['How much cheaper is the second-hand bike helmet than a new one?', 'Ƶ 10.00', 'Ƶ 10'],
        ['How much cheaper is the second-hand bike helmet than a new one?', 'Ƶ 20.00', 'Ƶ 20'],
        ['Yusuf buys the second-hand football boots. How much money does he have left?', 'Ƶ 1.00', 'Ƶ 1'],
        ['A summer camp costs 240 zeds and is in 4 months. You already have 40 zeds. How much must you save each month to have the money in time?', '62.50 zeds a month', '60 zeds a month'],
        ['A summer camp costs 240 zeds and is in 4 months. You already have 40 zeds. How much must you save each month to have the money in time?', '55 zeds a month', '50 zeds a month'],
        ['A summer camp costs 240 zeds and is in 4 months. You already have 40 zeds. How much must you save each month to have the money in time?', '220 zeds a month', '200 zeds a month'],
        ['A job pays 9 zeds an hour. How much do you earn for 7 hours?', '15.50 zeds', '16 zeds'],
        ['A job pays 9 zeds an hour. How much do you earn for 7 hours?', '59.50 zeds', '63 zeds'],
        ['A job pays 9 zeds an hour. How much do you earn for 7 hours?', '56.50 zeds', '56 zeds'],
        ['A job pays 9 zeds an hour. How much do you earn for 7 hours?', '5.95 zeds', '72 zeds'],
        ['A 250 g pack of cheese costs 3 zeds. What is its price per kilo?', '5.00 zeds', '6 zeds'],
        ['A 250 g pack of cheese costs 3 zeds. What is its price per kilo?', '10.00 zeds', '12 zeds'],
        ['A 250 g pack of cheese costs 3 zeds. What is its price per kilo?', '2.50 zeds', '3 zeds'],
        ['A 250 g pack of cheese costs 3 zeds. What is its price per kilo?', '25.00 zeds', '30 zeds'],
        ['Juice cartons cost 2 zeds each, and the sign says “3 for 2”. You take 3. How much do you pay in all?', '2.40 zeds', '4 zeds'],
        ['Juice cartons cost 2 zeds each, and the sign says “3 for 2”. You take 3. How much do you pay in all?', '3.60 zeds', '6 zeds'],
        ['Juice cartons cost 2 zeds each, and the sign says “3 for 2”. You take 3. How much do you pay in all?', '1.20 zeds', '2 zeds'],
        ['Juice cartons cost 2 zeds each, and the sign says “3 for 2”. You take 3. How much do you pay in all?', '0.80 zeds', '3 zeds'],
        ['An invoice charges 4 notebooks × 2 = 8 zeds, but the parcel had only 3. What should the right amount be?', '10.00 zeds', '8 zeds'],
        ['An invoice charges 4 notebooks × 2 = 8 zeds, but the parcel had only 3. What should the right amount be?', '7.50 zeds', '6 zeds'],
        ['An invoice charges 4 notebooks × 2 = 8 zeds, but the parcel had only 3. What should the right amount be?', '2.50 zeds', '2 zeds'],
        ['An invoice charges 4 notebooks × 2 = 8 zeds, but the parcel had only 3. What should the right amount be?', '12.50 zeds', '10 zeds'],
        ['Marta\'s statement for May: opening balance Ƶ 640; money in: salary Ƶ 1,480; money out: rent Ƶ 700 and card payments Ƶ 385. There is also an account fee of Ƶ 4. What is her closing balance?', 'Ƶ 1,034.40', 'Ƶ 1,035'],
        ['Marta\'s statement for May: opening balance Ƶ 640; money in: salary Ƶ 1,480; money out: rent Ƶ 700 and card payments Ƶ 385. There is also an account fee of Ƶ 4. What is her closing balance?', 'Ƶ 390.40', 'Ƶ 391'],
        ['Marta\'s statement for May: opening balance Ƶ 640; money in: salary Ƶ 1,480; money out: rent Ƶ 700 and card payments Ƶ 385. There is also an account fee of Ƶ 4. What is her closing balance?', 'Ƶ 1,038.40', 'Ƶ 1,039'],
        ['Marta\'s statement for May: opening balance Ƶ 640; money in: salary Ƶ 1,480; money out: rent Ƶ 700 and card payments Ƶ 385. There is also an account fee of Ƶ 4. What is her closing balance?', 'Ƶ 1,030.40', 'Ƶ 1,031'],
        ['With a salary of 3,950 zeds, how much is withheld every payday for the youth tax (2%)?', '7.90 zeds', '158 zeds'],
        ['With a salary of 3,950 zeds, how much is withheld every payday for the youth tax (2%)?', '39.50 zeds', '790 zeds'],
        ['Before prices rose, Jon spent Ƶ 100 a month on fruit and vegetables and Ƶ 100 on electronics. Fruit and vegetables went up 12% and electronics went down 3%. What do the same things cost him now?', 'Ƶ 105.00', 'Ƶ 210'],
        ['Before prices rose, Jon spent Ƶ 100 a month on fruit and vegetables and Ƶ 100 on electronics. Fruit and vegetables went up 12% and electronics went down 3%. What do the same things cost him now?', 'Ƶ 109.00', 'Ƶ 218'],
        ['Before prices rose, Jon spent Ƶ 100 a month on fruit and vegetables and Ƶ 100 on electronics. Fruit and vegetables went up 12% and electronics went down 3%. What do the same things cost him now?', 'Ƶ 108.40', 'Ƶ 212'],
        ['Before prices rose, Jon spent Ƶ 100 a month on fruit and vegetables and Ƶ 100 on electronics. Fruit and vegetables went up 12% and electronics went down 3%. What do the same things cost him now?', 'Ƶ 107.50', 'Ƶ 209'],
        ['Zoe puts Ƶ 4,000 in a savings account that pays 5% a year. At the end of each year the interest is added to her money, and she takes nothing out. How much does she have after 2 years?', 'Ƶ 3,420.00', 'Ƶ 4,400'],
        ['Zoe puts Ƶ 4,000 in a savings account that pays 5% a year. At the end of each year the interest is added to her money, and she takes nothing out. How much does she have after 2 years?', 'Ƶ 3,434.70', 'Ƶ 4,410'],
        ['Zoe puts Ƶ 4,000 in a savings account that pays 5% a year. At the end of each year the interest is added to her money, and she takes nothing out. How much does she have after 2 years?', 'Ƶ 3,224.70', 'Ƶ 4,210'],
        ['Zoe puts Ƶ 4,000 in a savings account that pays 5% a year. At the end of each year the interest is added to her money, and she takes nothing out. How much does she have after 2 years?', 'Ƶ 3,210.00', 'Ƶ 4,200'],
        ['You owe 600 zeds on your credit card. The minimum payment is 3% of what you owe, but at least 25 zeds. How much is it?', '19.50 zeds', '18 zeds'],
        ['You owe 600 zeds on your credit card. The minimum payment is 3% of what you owe, but at least 25 zeds. How much is it?', '65 zeds', '60 zeds'],
        ['You owe 600 zeds on your credit card. The minimum payment is 3% of what you owe, but at least 25 zeds. How much is it?', '650 zeds', '600 zeds'],
        ['Your monthly shopping included 25 zeds of olive oil and 75 zeds of fruit and vegetables. Olive oil went up 20% and fruit and vegetables 12%. What do these two cost you now?', '199.50 zeds', '105 zeds'],
        ['Your monthly shopping included 25 zeds of olive oil and 75 zeds of fruit and vegetables. Olive oil went up 20% and fruit and vegetables 12%. What do these two cost you now?', '216 zeds', '114 zeds'],
        ['Your monthly shopping included 25 zeds of olive oil and 75 zeds of fruit and vegetables. Olive oil went up 20% and fruit and vegetables 12%. What do these two cost you now?', '220.40 zeds', '116 zeds'],
        ['Your monthly shopping included 25 zeds of olive oil and 75 zeds of fruit and vegetables. Olive oil went up 20% and fruit and vegetables 12%. What do these two cost you now?', '250.80 zeds', '132 zeds'],
        ['Your transport costs 75 zeds a month, and fuel made transport 8% more expensive. How much more do you pay over a whole year?', '5.60 zeds', '6 zeds'],
        ['Your transport costs 75 zeds a month, and fuel made transport 8% more expensive. How much more do you pay over a whole year?', '42 zeds', '45 zeds'],
        ['Your transport costs 75 zeds a month, and fuel made transport 8% more expensive. How much more do you pay over a whole year?', '75.60 zeds', '81 zeds'],
        ['Your transport costs 75 zeds a month, and fuel made transport 8% more expensive. How much more do you pay over a whole year?', '67.20 zeds', '72 zeds'],
        ['Robin earns 70,000 zeds a year and pays 16,100 zeds of income tax. What is Robin\'s average tax rate: all the tax ÷ all the income?', '16.1%', '16%'],
        ['You put 2,000 zeds in Zed Directo\'s 6-month deposit at 8% a year. How much interest does it pay at its end?', '26.67 zeds', '40 zeds'],
        ['Before the rise you spent 50 zeds a month on transport, which rose 8%. What do you spend now?', '68 zeds', '58 zeds'],
        ['Before the rise you spent 50 zeds a month on transport, which rose 8%. What do you spend now?', '64.80 zeds', '54 zeds'],
        ['Before the rise you spent 50 zeds a month on transport, which rose 8%. What do you spend now?', '60.48 zeds', '52 zeds'],
        ['Before the rise you spent 50 zeds a month on transport, which rose 8%. What do you spend now?', '55.20 zeds', '46 zeds'],
        ['Suppose 1 zed = 0.80 pounds. A concert ticket in London costs 80 pounds. How many zeds is that, before any commission?', '38.40 zeds', '64 zeds'],
        ['Suppose 1 zed = 0.80 pounds. A concert ticket in London costs 80 pounds. How many zeds is that, before any commission?', '48 zeds', '80 zeds'],
        ['Suppose 1 zed = 0.80 pounds. A concert ticket in London costs 80 pounds. How many zeds is that, before any commission?', '60 zeds', '100 zeds'],
        ['Suppose 1 zed = 0.80 pounds. A concert ticket in London costs 80 pounds. How many zeds is that, before any commission?', '57.60 zeds', '96 zeds'],
        ['Headline: “Inflation in Zedland falls from 5% to 3%.” A basket of goods cost 2,000 zeds a year ago and 2,100 zeds today. If the 3% comes true, what will it cost a year from now?', '216.30 zeds', '2,163 zeds'],
        ['Headline: “Inflation in Zedland falls from 5% to 3%.” A basket of goods cost 2,000 zeds a year ago and 2,100 zeds today. If the 3% comes true, what will it cost a year from now?', '220.50 zeds', '2,205 zeds'],
        ['Headline: “Inflation in Zedland falls from 5% to 3%.” A basket of goods cost 2,000 zeds a year ago and 2,100 zeds today. If the 3% comes true, what will it cost a year from now?', '206 zeds', '2,060 zeds'],
        ['Your credit card statement is Ƶ 700. On the 7th you pay only the minimum: 3% of what you owe, but at least Ƶ 25. How much do you leave unpaid? (You pay interest on that part, at 20% APR.)', 'Ƶ 698.40', 'Ƶ 679'],
        ['Your credit card statement is Ƶ 700. On the 7th you pay only the minimum: 3% of what you owe, but at least Ƶ 25. How much do you leave unpaid? (You pay interest on that part, at 20% APR.)', 'Ƶ 695', 'Ƶ 675'],
        ['Your credit card statement is Ƶ 700. On the 7th you pay only the minimum: 3% of what you owe, but at least Ƶ 25. How much do you leave unpaid? (You pay interest on that part, at 20% APR.)', 'Ƶ 576', 'Ƶ 560'],
        ['The Statistics Office\'s price index rose from 112 to 120 this year. If next year it goes from 120 to 126, what will next year\'s inflation be?', '5.25%', '6%'],
        ['The Statistics Office\'s price index rose from 112 to 120 this year. If next year it goes from 120 to 126, what will next year\'s inflation be?', '10%', '14%'],
        ['The Statistics Office\'s price index rose from 112 to 120 this year. If next year it goes from 120 to 126, what will next year\'s inflation be?', '10.25%', '26%'],
        ['Zedland puts a 20% tariff on imported cheese. A kilo of cheese costs 10 zeds when it arrives from abroad. What does it cost in Zedland if the whole tariff goes into the price?', '60 zeds', '12 zeds'],
        ['Zedland puts a 20% tariff on imported cheese. A kilo of cheese costs 10 zeds when it arrives from abroad. What does it cost in Zedland if the whole tariff goes into the price?', '50.20 zeds', '20 zeds'],
        ['Zedland puts a 20% tariff on imported cheese. A kilo of cheese costs 10 zeds when it arrives from abroad. What does it cost in Zedland if the whole tariff goes into the price?', '40 zeds', '8 zeds'],
        ['Zedland puts a 20% tariff on imported cheese. A kilo of cheese costs 10 zeds when it arrives from abroad. What does it cost in Zedland if the whole tariff goes into the price?', '70 zeds', '30 zeds'],
        ['The CPI was 150 last year and is 156 this year. What is this year\'s inflation rate?', '3.8%', '104%'],
        ['A basket of goods cost 400 zeds in the base year, when the CPI was 100. Today the same basket costs 440 zeds. What is the CPI today?', '430', '440'],
        ['A basket of goods cost 400 zeds in the base year, when the CPI was 100. Today the same basket costs 440 zeds. What is the CPI today?', '130', '140'],
        ['A basket of goods cost 400 zeds in the base year, when the CPI was 100. Today the same basket costs 440 zeds. What is the CPI today?', '93', '91'],
        ['A basket of goods cost 400 zeds in the base year, when the CPI was 100. Today the same basket costs 440 zeds. What is the CPI today?', '107.5', '110'],
        ['Suppose Zedland\'s public debt is 450 million zeds and its GDP is 1,500 million zeds. What is the debt as a share of GDP?', '0.3%', '45%'],
        ['Suppose 1 zed = 1.25 dollars. A game costs 60 dollars on a foreign website. How many zeds is that?', '62.50 zeds', '75 zeds'],
        ['Suppose 1 zed = 1.25 dollars. A game costs 60 dollars on a foreign website. How many zeds is that?', '40 zeds', '48 zeds'],
        ['Suppose 1 zed = 1.25 dollars. A game costs 60 dollars on a foreign website. How many zeds is that?', '48.75 zeds', '45 zeds'],
        ['Suppose 1 zed = 1.25 dollars. A game costs 60 dollars on a foreign website. How many zeds is that?', '51.25 zeds', '60 zeds'],
        ['A music app has a free 30-day trial, then costs 8 zeds a month. You forget to cancel. What do you pay in the 6 months after the trial?', '7.99 zeds', '8 zeds'],
        ['A music app has a free 30-day trial, then costs 8 zeds a month. You forget to cancel. What do you pay in the 6 months after the trial?', '95.88 zeds', '96 zeds'],
        ['A music app has a free 30-day trial, then costs 8 zeds a month. You forget to cancel. What do you pay in the 6 months after the trial?', '47.94 zeds', '48 zeds'],
        ['An app says “Only 2 zeds*”. The small print says: “*2 zeds a week until you cancel”. If you never cancel, how much do you pay in a year (52 weeks)?', '51.48 zeds', '104 zeds'],
        ['An app says “Only 2 zeds*”. The small print says: “*2 zeds a week until you cancel”. If you never cancel, how much do you pay in a year (52 weeks)?', '0.99 zeds', '2 zeds'],
        ['An app says “Only 2 zeds*”. The small print says: “*2 zeds a week until you cancel”. If you never cancel, how much do you pay in a year (52 weeks)?', '99 zeds', '52 zeds'],
        ['An app says “Only 2 zeds*”. The small print says: “*2 zeds a week until you cancel”. If you never cancel, how much do you pay in a year (52 weeks)?', '11.88 zeds', '24 zeds'],
    ];

    /** The table of the answers => the table of its questions and the column with their text. */
    private const ANSWERS = [
        'curriculum_question_options' => ['curriculum_questions', 'question_text'],
        'finhero_library_options' => ['finhero_library_questions', 'question_text'],
        'login_options' => ['login_questions', 'question'],
    ];

    /** Pictures of the PISA practice drawn again: amounts without cents, the Spanish pay slip for any country, the words of an invoice and of a payment app. */
    private const PICTURES = ['pisa_pay_slip', 'pisa_a_second_hand', 'pisa_nimbus_invoice', 'pisa_b_phone_app'];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            foreach ($columns as $column) {
                $this->change($table, $column, self::TEXTS);
            }
        }
        foreach (self::BY_COLUMN as $place => $texts) {
            [$table, $column] = explode('.', $place);
            $this->change($table, $column, $texts);
        }
        $this->lessons();
        $this->plans();

        foreach (self::BY_QUESTION as [$question, $answer, $new]) {
            foreach (self::ANSWERS as $answers => [$questions, $column]) {
                DB::table($answers)
                    ->whereIn('question_id', DB::table($questions)->where($column, $question)->pluck('id'))
                    ->where('option_text', $answer)->update(['option_text' => $new]);
            }
        }

        foreach (self::PICTURES as $picture) {
            foreach (['', '.es', '.fr', '.de'] as $language) {
                $file = "$picture$language.svg";
                if (File::isDirectory(public_path('uploads/curriculum')) && File::exists(database_path("seeders/data/pisa_graphics/$file"))) {
                    File::copy(database_path("seeders/data/pisa_graphics/$file"), public_path("uploads/curriculum/$file"));
                }
            }
        }
    }

    public function down(): void
    {
        // corrected texts stay corrected
    }

    /** Compared here and not in the database, which doesn't tell «Zed» from «zed». */
    private function change(string $table, string $column, array $texts): void
    {
        foreach (DB::table($table)->whereNotNull($column)->pluck($column, 'id') as $id => $text) {
            if (isset($texts[$text])) {
                DB::table($table)->where('id', $id)->update([$column => $texts[$text]]);
            }
        }
    }

    /** A module's lesson is a list of sections with their lines. */
    private function lessons(): void
    {
        foreach (DB::table('finhero_library_modules')->whereNotNull('lesson')->get(['id', 'lesson']) as $module) {
            $lesson = json_decode($module->lesson, true);
            if (!is_array($lesson)) {
                continue;
            }
            $before = $lesson;
            array_walk_recursive($lesson, function (&$text) {
                $text = is_string($text) ? (self::TEXTS[$text] ?? $text) : $text;
            });
            if ($lesson !== $before) {
                DB::table('finhero_library_modules')->where('id', $module->id)->update(['lesson' => json_encode($lesson)]);
            }
        }
    }

    private function plans(): void
    {
        foreach (DB::table('wants_plans')->get(['id', 'name', 'description', 'translations']) as $plan) {
            $translations = json_decode($plan->translations ?? '', true) ?: [];
            $new = ['description' => $plan->description, 'translations' => $translations];
            foreach (self::PLANS as [$column, $name, $language, $from, $to]) {
                if ($name !== '*' && $name !== $plan->name) {
                    continue;
                }
                if ($language === 'en') {
                    $new[$column] = str_replace($from, $to, $new[$column]);
                } elseif (isset($new['translations'][$language][$column])) {
                    $new['translations'][$language][$column] = str_replace($from, $to, $new['translations'][$language][$column]);
                }
            }
            $update = [];
            if ($new['description'] !== $plan->description) {
                $update['description'] = $new['description'];
            }
            if ($new['translations'] !== $translations) {
                $update['translations'] = json_encode($new['translations'], JSON_UNESCAPED_UNICODE);
            }
            if ($update) {
                DB::table('wants_plans')->where('id', $plan->id)->update($update);
            }
        }
    }
};
