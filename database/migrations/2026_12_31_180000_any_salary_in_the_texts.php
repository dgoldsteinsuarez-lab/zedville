<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Owner can change the salary since 2026-12-30 (App\Models\CitySalary), so the Library, the daily questions and the final exams
 * no longer say that the student's is 3,950: that is their example («With a salary of 3,950 zeds…»), and they are right with any
 * other. The new texts are the seeders' and the keys of resources/content-translations.
 */
return new class extends Migration
{
    private const COLUMNS = [
        'curriculum_questions' => ['question_text', 'explanation'],
        'curriculum_question_options' => ['option_text'],
        'finhero_library_questions' => ['question_text'],
        'finhero_library_options' => ['option_text'],
        'login_questions' => ['question'],
        'login_options' => ['option_text'],
    ];

    private const TEXTS = [
        'Your bank statement starts with a balance of Ƶ 150. Then your salary of Ƶ 3,950 comes in by direct deposit, and the electricity bill of Ƶ 75 goes out by auto-debit. What is the balance at the end?'
            => 'A bank statement starts with a balance of Ƶ 150. Then a salary of Ƶ 3,950 comes in by direct deposit, and the electricity bill of Ƶ 75 goes out by auto-debit. What is the balance at the end?',
        'Your salary of Ƶ 3,950 arrives by direct deposit. Then your monthly Emergency Fund transfer goes out, and auto-debits pay the rent (Ƶ 580) and the School Fees (Ƶ 1,000). How much of the salary is left?'
            => 'A salary of Ƶ 3,950 arrives by direct deposit. Then the monthly Emergency Fund transfer goes out, and auto-debits pay the rent (Ƶ 580) and the School Fees (Ƶ 1,000). How much of the salary is left?',
        'Your salary is Ƶ 3,950. In the bank, you set up a standing order for your monthly donation to a charity. Which of these amounts can you choose?'
            => 'With a salary of Ƶ 3,950, you set up a standing order in the bank for your monthly donation to a charity. Which of these amounts can you choose?',
        'In Zedville the donation is 4% to 6% of the salary: from Ƶ 158 to Ƶ 237 a month. Only Ƶ 210 is in that range.'
            => 'In Zedville the donation is 4% to 6% of the salary: with Ƶ 3,950, from Ƶ 158 to Ƶ 237 a month. Only Ƶ 210 is in that range.',
        'You already pay a Ƶ 350 instalment, and all your instalments may total at most Ƶ 790 a month. A Ƶ 2,800 loan costs Ƶ 477.23 a month over 6 months, Ƶ 243.21 over 12 or Ƶ 126.28 over 24. Which term should you choose?'
            => 'You already pay a Ƶ 350 instalment, and with a salary of Ƶ 3,950 all your instalments may total at most Ƶ 790 a month. A Ƶ 2,800 loan costs Ƶ 477.23 a month over 6 months, Ƶ 243.21 over 12 or Ƶ 126.28 over 24. Which term should you choose?',
        'In Zedville, your salary goes up this school year to keep up with prices.'
            => 'In Zedville, your salary goes up by itself when prices rise.',
        'Your monthly donation must be between 4% and 6% of your salary of 3,950 zeds. What is the most you can give each month?'
            => 'Your monthly donation must be between 4% and 6% of your salary. With a salary of 3,950 zeds, what is the most you can give each month?',
        'All your loan instalments together can be at most 20% of your 3,950-zed salary: about 790 zeds a month. You already pay 450 zeds a month for one loan. What is the biggest new instalment the bank would accept?'
            => 'All your loan instalments together can be at most 20% of your salary: with 3,950 zeds, 790 zeds a month. You already pay 450 zeds a month for one loan. What is the biggest new instalment the bank would accept?',
        'Your salary is 3,950 zeds. Universal Bank only lends while all your loan instalments together stay at or below 20% of your salary. You already pay a 300-zed instalment. About how big can a new loan\'s instalment be, at most?'
            => 'Universal Bank only lends while all your loan instalments together stay at or below 20% of your salary. With a salary of 3,950 zeds, you already pay a 300-zed instalment. About how big can a new loan\'s instalment be, at most?',
        'Each month you also give to a charity: a standing order of 4% to 6% of your salary (about 158 to 237 zeds).'
            => 'Each month you also give to a charity: a standing order of 4% to 6% of your salary (with 3,950 zeds, 158 to 237).',
        'Your salary is 3,950 zeds and you choose 30%. About how much goes to your fund each month?'
            => 'With a salary of 3,950 zeds, you choose 30%. About how much goes to your fund each month?',
        'Your youth tax is a direct tax: on payday, 2% of your salary is withheld for the Tax Office. That\'s 79 zeds of 3,950.'
            => 'Your youth tax is a direct tax: on payday, 2% of your salary is withheld for the Tax Office. With a salary of 3,950 zeds, that\'s 79.',
        'Your salary is 3,950 zeds. How much is withheld every payday for the youth tax (2%)?'
            => 'With a salary of 3,950 zeds, how much is withheld every payday for the youth tax (2%)?',
        'Your salary stays at 3,950 zeds all year. With higher prices, it buys less.'
            => 'Your salary doesn\'t go up with prices. When they are higher, it buys less.',
        'Universal Bank only lends while all your instalments together are at most 20% of your salary: about 790 zeds a month.'
            => 'Universal Bank only lends while all your instalments together are at most 20% of your salary: with 3,950 zeds, 790 a month.',
        'Your salary is 3,950 zeds a month, paid on the 6th into your current account at Universal Bank.'
            => 'Your salary is paid on the 6th of every month into your current account at Universal Bank.',
        'In the Rookie level your salary has no deductions: your gross pay and your net pay are both 3,950 zeds.'
            => 'In the Rookie level your salary has no deductions: your gross pay and your net pay are the same.',
        'In the Rookie level, how much of your 3,950-zed salary reaches your current account on payday?'
            => 'In the Rookie level, how much of your salary reaches your current account on payday?',
        '3,950 zeds minus the 2% youth tax'
            => 'All of it minus the 2% youth tax',
        'All of it: 3,950 zeds, because it has no deductions'
            => 'All of it, because it has no deductions',
        '• Gross pay — your salary of 3,950 zeds, plus any bonus'
            => '• Gross pay — your salary, plus any bonus',
        'Universal Bank checks it: all your instalments together can be at most 20% of your salary, about 790 zeds a month.'
            => 'Universal Bank checks it: all your instalments together can be at most 20% of your salary. With 3,950 zeds, that\'s 790 a month.',
        'Your salary is 3,950 zeds and a loan already takes 250 zeds a month. About how big can a new instalment be at Universal Bank?'
            => 'With a salary of 3,950 zeds, a loan already takes 250 zeds a month. About how big can a new instalment be at Universal Bank?',
        'All your instalments together can be at most 20% of your salary: about 790 zeds a month.'
            => 'All your instalments together can be at most 20% of your salary: with 3,950 zeds, 790 a month.',
        'Your salary is 3,950 zeds and you already pay a 250-zed loan instalment. You ask for a new loan with a 600-zed instalment. What does Universal Bank say?'
            => 'With a salary of 3,950 zeds, you already pay a 250-zed loan instalment. You ask for a new loan with a 600-zed instalment. What does Universal Bank say?',
        'Your salary stays at 3,950 zeds. With prices 5% higher, it\'s worth about 3,762 zeds at the old prices: 3,950 ÷ 1.05.'
            => 'If a salary stays at 3,950 zeds and prices rise 5%, it\'s worth about 3,762 zeds at the old prices: 3,950 ÷ 1.05.',
        'Prices in Zedville rise 5%, and your salary is 3,950 zeds. About what salary would you need to buy the same as before?'
            => 'Prices in Zedville rise 5%. About what salary would you need, instead of 3,950 zeds, to buy the same as before?',
    ];

    public function up(): void
    {
        $this->change(self::TEXTS);
    }

    public function down(): void
    {
        $this->change(array_flip(self::TEXTS));
    }

    private function change(array $texts): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            foreach ($columns as $column) {
                foreach ($texts as $from => $to) {
                    DB::table($table)->where($column, $from)->update([$column => $to]);
                }
            }
        }
        // a module's lesson is a list of sections with their lines
        foreach (DB::table('finhero_library_modules')->whereNotNull('lesson')->get(['id', 'lesson']) as $module) {
            $lesson = json_decode($module->lesson, true);
            if (!is_array($lesson)) {
                continue;
            }
            $before = $lesson;
            array_walk_recursive($lesson, function (&$text) use ($texts) {
                $text = is_string($text) ? ($texts[$text] ?? $text) : $text;
            });
            if ($lesson !== $before) {
                DB::table('finhero_library_modules')->where('id', $module->id)->update(['lesson' => json_encode($lesson)]);
            }
        }
    }
};
