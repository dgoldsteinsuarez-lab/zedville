# FinHero PISA tasks: the pictures

Tasks 19 to 30 and 32 (App\Services\Finhero\Pisa) teach what the PISA financial literacy questions ask. Their pictures were drawn as
SVG for now (2026-11-15). This list is for whoever makes new ones.

**Every `scene` is done (2026-12-23)**: tasks 6 to 32 have a 3D picture in `public/images/finhero/<folder>/scene.webp`, with people
like the City Hall's. They are made by code, in `tools/pictures` (its README says how to change one). What is left is optional: the
pictures inside the questions, which are drawn as SVG with the exact numbers.

## How to replace a picture

- Each task has its folder: `public/images/finhero/<folder>/`.
- Save the new picture there with the same name and the extension `.webp`, `.png` or `.jpg`: it is used instead of the SVG,
  with nothing else to change (App\Support\FinheroPicture).
- `scene` is the wide picture at the top of the task: about 1440 × 480 px (3 : 1), with no words or numbers.
- The other pictures belong to questions, about 720 px wide. When a picture has words or amounts, make one copy for each
  language: `name.png` (English), `name.es.png`, `name.fr.png` and `name.de.png`. Keep exactly the same numbers: the
  questions use them. Money is written `Ƶ 2.40` in English and `2,40 Ƶ` in Spanish, French and German.
- Words must stay readable on a phone: no smaller than about 28 px in a 720 px wide picture.

## Task 19, «Which is cheaper?»: `prices`

- `scene`: shop shelves with packs of every size, and a shopping basket. No words.
- `apples` (+ `.es`, `.fr`, `.de`): Apples: 1 kg for Ƶ 2.00, 2 kg for Ƶ 3.60
- `juice` (+ `.es`, `.fr`, `.de`): Juice: 1.5 l for Ƶ 2.25, 1 l for Ƶ 1.40
- `rice` (+ `.es`, `.fr`, `.de`): Rice: 500 g for Ƶ 1.20, 2 kg for Ƶ 4.40
- `yogurts` (+ `.es`, `.fr`, `.de`): Yogurts: a pack of 4 for Ƶ 2.00, a pack of 6 for Ƶ 2.70 (added 2026-11-15)

## Task 32, «Which is cheaper? 2»: `passes` (the second half of Task 19, 2026-12-22)

- `scene`: a city bus at its stop, tickets, a membership card and a dumbbell. No words.
- `bus` (+ `.es`, `.fr`, `.de`): Zedville buses: Single ticket Ƶ 2.50, 10-ride card Ƶ 21.00, Monthly pass Ƶ 45.00
- `strawberries` (+ `.es`, `.fr`, `.de`): Strawberries: 250 g for Ƶ 1.50, 1 kg for Ƶ 4.00
- `gym` (+ `.es`, `.fr`, `.de`): ZedFit: Per month Ƶ 30.00, Per year Ƶ 300.00 (paid at once)

## Task 20, «Receipts and invoices»: `receipts`

- `scene`: a shop counter with a till and a card reader. No words.
- `check` (+ `.es`, `.fr`, `.de`): The ZedSport invoice with the hoodie line circled: it charges 2 hoodies, but the parcel had 1 hoodie and 1 cap
- `invoice` (+ `.es`, `.fr`, `.de`): ZedSport invoice to Leo Santos, 2 June: 2 hoodies × Ƶ 20.00 = Ƶ 40.00, 1 cap Ƶ 9.00, delivery Ƶ 5.00, total before VAT Ƶ 54.00, VAT 10% Ƶ 5.40, total Ƶ 59.40, already paid Ƶ 0.00, to pay Ƶ 59.40 by 30 June
- `receipt` (+ `.es`, `.fr`, `.de`): Receipt from the Zedville Paper Shop: notebook Ƶ 3.20, pencil case Ƶ 5.40, glue stick Ƶ 1.30, ruler Ƶ 0.90, total Ƶ 10.80, paid in cash Ƶ 20.00
- `return` (+ `.es`, `.fr`, `.de`): A pencil case with a broken zip and its receipt: Zedville Paper Shop, 14 May, pencil case Ƶ 5.40. Today is 16 May

## Task 21, «Sales and discounts»: `sales`

- `scene`: a shop window with sale signs (% shapes), T-shirts on a rail and shopping bags. No words.
- `extra` (+ `.es`, `.fr`, `.de`): Trainers for Ƶ 70.00 with 20% off, and a sign at the till: extra 10% off
- `shops` (+ `.es`, `.fr`, `.de`): The same headphones in two shops: Shop A Ƶ 80.00 with 20% off, Shop B Ƶ 75.00 with Ƶ 15.00 off
- `tags` (+ `.es`, `.fr`, `.de`): Sale tags: backpack Ƶ 40.00 with 50% off, jacket Ƶ 60.00 with 15% off
- `tshirts` (+ `.es`, `.fr`, `.de`): T-shirts at Ƶ 12.00 each: second one half price
- `updown` (+ `.es`, `.fr`, `.de`): A video game: Ƶ 50.00 now, 10% more in January, 10% less in July

## Task 22, «Gross and net pay»: `pay`

- `scene`: a café counter with a coffee machine, cups and a tip jar. No words.
- `grossnet` (+ `.es`, `.fr`, `.de`): Ana's pay: gross pay Ƶ 2,400.00, deductions Ƶ 600.00, net pay to work out
- `payslip` (+ `.es`, `.fr`, `.de`): Sara's pay slip for March, Zedville Café: 160 hours × Ƶ 10.00, gross pay Ƶ 1,600.00, income tax −Ƶ 192.00, social security contributions −Ƶ 128.00, total deductions −Ƶ 320.00, net pay Ƶ 1,280.00
- `shifts` (+ `.es`, `.fr`, `.de`): Omar's week: 5 hours on Friday, Saturday and Sunday evenings, Ƶ 8.00 an hour, and about Ƶ 60.00 a week in tips
- `youthtax` (+ `.es`, `.fr`, `.de`): Universal Bank current account on payday: Monthly Salary Credit +Ƶ 3,952.40, then Youth tax withheld (2%). How much is withheld, and how much is left?

## Task 23, «Contracts and safe giving»: `contracts`

- `scene`: a phone shop: a wall of phones, a counter with a contract and a pen, a donation box with a heart. No words.
- `call` (+ `.es`, `.fr`, `.de`): A call from an unknown number: someone says they are calling from ZedPaws and asks for Ƶ 20.00, the card number and the 3 digits on the back of the card
- `charity` (+ `.es`, `.fr`, `.de`): ZedPaws' official website, www.zedpaws.zv: to donate, a transfer to its account ZV41 2000 7310
- `contract` (+ `.es`, `.fr`, `.de`): ZedMobile contract summary: customer Omar Reyes, 24 months, Ƶ 15.00 a month, Ƶ 49.00 for the phone at the start, Ƶ 50.00 to end it early, signed by Omar
- `giveback` (+ `.es`, `.fr`, `.de`): At the ZedMobile counter, Leo gives his phone back to the shop assistant
- `sign` (+ `.es`, `.fr`, `.de`): A gym contract: Nora Lind, Ƶ 20.00 a month for 12 months, signed by Nora
- `switch` (+ `.es`, `.fr`, `.de`): Omar's ZedMobile contract: Ƶ 15.00 a month, 6 months left, Ƶ 50.00 to end it early. TalkZed's new offer: Ƶ 9.00 a month, no minimum period

## Task 24, «Read your bank statement»: `statement`

- `scene`: a bank counter with a clerk and a customer. No words.
- `fees` (+ `.es`, `.fr`, `.de`): Universal Bank, prices for Sara's account: each transfer sent costs Ƶ 1.50, whatever the amount; money coming in and the monthly statement are free
- `interest` (+ `.es`, `.fr`, `.de`): The end of Sara's statement for March: a transfer to Tom and a transfer fee in “Money out”, and Ƶ 2.80 of interest in “Money in” on 31 March
- `statement` (+ `.es`, `.fr`, `.de`): Universal Bank statement for March, Sara's current account: opening balance Ƶ 1,150.40, money in Ƶ 2,562.80, money out Ƶ 1,266.00, closing balance Ƶ 2,447.20

## Task 25, «Reach your savings goal»: `goals`

- `scene`: a piggy bank, a goal flag and a bike shop window. No words.
- `bike` (+ `.es`, `.fr`, `.de`): Lucas's goal: a bike for Ƶ 420.00
- `chart` (+ `.es`, `.fr`, `.de`): Bar chart of what Lucas saved each month: January Ƶ 35.00, February Ƶ 25.00, March Ƶ 40.00, April Ƶ 30.00, May Ƶ 65.00, June Ƶ 45.00
- `job` (+ `.es`, `.fr`, `.de`): Kai's job at Café Luna: 2 evenings a week, 4 hours each evening, Ƶ 9.00 an hour and Ƶ 18.00 in tips a week

## Task 26, «Insurance and the excess»: `excess`

- `scene`: a young rider on a scooter in a city street, with an insurance shield. No words.
- `ages` (+ `.es`, `.fr`, `.de`): ZedSafe premiums per year for the same scooter: Ƶ 360 for riders aged 16 to 18, Ƶ 240 for 19 to 24, Ƶ 150 for 25 and over
- `health` (+ `.es`, `.fr`, `.de`): The City Hall's Basic health plan: premium Ƶ 30 a month, deductible Ƶ 500 for each health problem, co-payment 30% of the rest. A bill for a broken arm: Ƶ 800
- `policy` (+ `.es`, `.fr`, `.de`): ZedSafe scooter insurance: premium Ƶ 360 a year for riders aged 16 to 18, excess Ƶ 250 for each claim, covers accidents and theft, 10% off next year's premium with no claims
- `repairs` (+ `.es`, `.fr`, `.de`): Two repair bills: Elif's crash, Ƶ 1,000, and Kai's scratch, Ƶ 180. The ZedSafe excess is Ƶ 250 per claim

## Task 27, «Longer loan, more interest»: `loanterm`

- `scene`: a bank, a calendar and a sound system. No words.
- `contract` (+ `.es`, `.fr`, `.de`): Part of Ana's loan contract: «9. Paying back early. Fee: 1% of the amount still owed»
- `offer` (+ `.es`, `.fr`, `.de`): Personal loan of Ƶ 2,700 at 8% APR. 12 months: Ƶ 234.52 a month, Ƶ 2,814.24 repaid in total. 24 months: Ƶ 121.77 a month, Ƶ 2,922.48 repaid in total
- `switch` (+ `.es`, `.fr`, `.de`): Ana still owes Ƶ 5,000 with 2 years left. Her bank now: 11% interest a year, no fee. Other bank: 7% a year and a one-off fee of Ƶ 250 to switch. Simple count: each year, rate × Ƶ 5,000

## Task 28, «Income tax in bands»: `bands`

- `scene`: the Tax Office building, piles of coins of growing height, a street lamp and a park. No words.
- `bands` (+ `.es`, `.fr`, `.de`): Zedville income tax for adults: up to Ƶ 12,000, 0% (tax-free); from Ƶ 12,000 to Ƶ 40,000, 20%; above Ƶ 40,000, 35%
- `return` (+ `.es`, `.fr`, `.de`): Sara's tax return from the Tax Office: income Ƶ 32,000, withheld during the year Ƶ 5,000; the income tax and the refund or payment are still to work out

## Task 29, «Shop safely online»: `online`

- `scene`: a desk with a laptop showing a shop page with a padlock, a phone paying with a shield, a parcel and a bag. No words.
- `advert` (+ `.es`, `.fr`, `.de`): An advert: a joke every day for Ƶ 2.00, and its small print
- `cafe` (+ `.es`, `.fr`, `.de`): An internet café with public computers
- `fakeshop` (+ `.es`, `.fr`, `.de`): A shop page with a padlock: trainers for Ƶ 18.00 instead of Ƶ 120.00, a countdown, and no address or phone
- `payment` (+ `.es`, `.fr`, `.de`): A payment page with a padlock and https: football boots for Ƶ 45.00

## Task 30, «What is a share?»: `shares`

- `scene`: a company tower and a market board with a line going up and down, green and red arrows. No words.
- `app` (+ `.es`, `.fr`, `.de`): Omar's app: 1 ZedTech share, Ƶ 20.00
- `chart` (+ `.es`, `.fr`, `.de`): Price of one ZedTech share at the end of each month: January Ƶ 20.00, February Ƶ 24.00, March Ƶ 18.00, April Ƶ 32.00, May Ƶ 26.00, June Ƶ 25.00
- `companies` (+ `.es`, `.fr`, `.de`): Zedville companies and the price of one share: ZedTech (technology) Ƶ 25.00, ZedPhone (technology) Ƶ 30.00, ZedFood (food) Ƶ 10.00, ZedPower (energy) Ƶ 50.00
