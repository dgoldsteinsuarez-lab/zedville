<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The salary is a round 3,950 zeds since 2026-12-29 (Daniel: "redondea el sueldo"; it was 3,952.40), so the Library, the
 * daily questions and the final exams say it too, with every amount worked out from it (20 % = 790, 2 % = 79...). The
 * new texts are the seeders' and the keys of resources/content-translations; what students were paid stays as it was.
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
        'Your monthly donation must be between 4% and 6% of your salary of 3,952.40 zeds. What is the most you can give each month?'
            => 'Your monthly donation must be between 4% and 6% of your salary of 3,950 zeds. What is the most you can give each month?',
        'All your loan instalments together can be at most 20% of your 3,952.40-zed salary: about 790 zeds a month. You already pay 450 zeds a month for one loan. What is the biggest new instalment the bank would accept?'
            => 'All your loan instalments together can be at most 20% of your 3,950-zed salary: about 790 zeds a month. You already pay 450 zeds a month for one loan. What is the biggest new instalment the bank would accept?',
        'Zedville\'s youth tax: 2% of the salary is withheld every payday, but the real youth tax is only 1.5%. With a salary of 3,952.40 zeds a month, about 47,400 zeds a year, about how much is a whole year\'s refund?'
            => 'Zedville\'s youth tax: 2% of the salary is withheld every payday, but the real youth tax is only 1.5%. With a salary of 3,950 zeds a month, about 47,400 zeds a year, about how much is a whole year\'s refund?',
        'Your salary is 3,952.40 zeds. Universal Bank only lends while all your loan instalments together stay at or below 20% of your salary. You already pay a 300-zed instalment. About how big can a new loan\'s instalment be, at most?'
            => 'Your salary is 3,950 zeds. Universal Bank only lends while all your loan instalments together stay at or below 20% of your salary. You already pay a 300-zed instalment. About how big can a new loan\'s instalment be, at most?',
        'Your salary is 3,952.40 zeds and you already pay a 250-zed loan instalment. You ask for a new loan with a 600-zed instalment. What does Universal Bank say?'
            => 'Your salary is 3,950 zeds and you already pay a 250-zed loan instalment. You ask for a new loan with a 600-zed instalment. What does Universal Bank say?',
        'Your salary stays at 3,952.40 zeds. With prices 5% higher, it\'s worth about 3,764 zeds at the old prices: 3,952.40 ÷ 1.05.'
            => 'Your salary stays at 3,950 zeds. With prices 5% higher, it\'s worth about 3,762 zeds at the old prices: 3,950 ÷ 1.05.',
        'To buy as much as before a 5% price rise, about how much would a 3,952.40-zed salary have to be?'
            => 'To buy as much as before a 5% price rise, about how much would a 3,950-zed salary have to be?',
        'About 3,957 zeds'
            => 'About 3,955 zeds',
        'About 3,764 zeds'
            => 'About 3,762 zeds',
        'About 3,952 zeds: the same'
            => 'About 3,950 zeds: the same',
        'Prices in Zedville rise 5%, and your salary is 3,952.40 zeds. About what salary would you need to buy the same as before?'
            => 'Prices in Zedville rise 5%, and your salary is 3,950 zeds. About what salary would you need to buy the same as before?',
        'About 3,755 zeds'
            => 'About 3,753 zeds',
        '3,952.40 zeds: the same salary buys the same'
            => '3,950 zeds: the same salary buys the same',
        'Your bank statement starts with a balance of Ƶ 150. Then your salary of Ƶ 3,952.40 comes in by direct deposit, and the electricity bill of Ƶ 75 goes out by auto-debit. What is the balance at the end?'
            => 'Your bank statement starts with a balance of Ƶ 150. Then your salary of Ƶ 3,950 comes in by direct deposit, and the electricity bill of Ƶ 75 goes out by auto-debit. What is the balance at the end?',
        'Ƶ 4,177.40'
            => 'Ƶ 4,175',
        'Ƶ 4,027.40'
            => 'Ƶ 4,025',
        'Ƶ 3,877.40'
            => 'Ƶ 3,875',
        'Ƶ 3,727.40'
            => 'Ƶ 3,725',
        'Direct deposit is money in and auto-debit is money out: 150 + 3,952.40 − 75 = 4,027.40, so the balance at the end is Ƶ 4,027.40.'
            => 'Direct deposit is money in and auto-debit is money out: 150 + 3,950 − 75 = 4,025, so the balance at the end is Ƶ 4,025.',
        'Your salary of Ƶ 3,952.40 arrives by direct deposit. Then your monthly Emergency Fund transfer goes out, and auto-debits pay the rent (Ƶ 580) and the School Fees (Ƶ 1,000). How much of the salary is left?'
            => 'Your salary of Ƶ 3,950 arrives by direct deposit. Then your monthly Emergency Fund transfer goes out, and auto-debits pay the rent (Ƶ 580) and the School Fees (Ƶ 1,000). How much of the salary is left?',
        'Ƶ 2,372.40 left'
            => 'Ƶ 2,370 left',
        'Ƶ 1,897.92 left'
            => 'Ƶ 1,896 left',
        'Ƶ 2,293.35 left'
            => 'Ƶ 2,291 left',
        'Ƶ 1,581.92 left'
            => 'Ƶ 1,580 left',
        'In the Rookie level, the Emergency Fund gets 20% of the salary: Ƶ 3,952.40 × 20% = Ƶ 790.48. Then Ƶ 3,952.40 − Ƶ 790.48 − Ƶ 580 − Ƶ 1,000 = Ƶ 1,581.92.'
            => 'In the Rookie level, the Emergency Fund gets 20% of the salary: Ƶ 3,950 × 20% = Ƶ 790. Then Ƶ 3,950 − Ƶ 790 − Ƶ 580 − Ƶ 1,000 = Ƶ 1,580.',
        'Your salary is Ƶ 3,952.40. In the bank, you set up a standing order for your monthly donation to a charity. Which of these amounts can you choose?'
            => 'Your salary is Ƶ 3,950. In the bank, you set up a standing order for your monthly donation to a charity. Which of these amounts can you choose?',
        'In Zedville the donation is 4% to 6% of the salary: from Ƶ 159 to Ƶ 237 a month. Only Ƶ 210 is in that range.'
            => 'In Zedville the donation is 4% to 6% of the salary: from Ƶ 158 to Ƶ 237 a month. Only Ƶ 210 is in that range.',
        '• Example: 30% of 3,952.40 zeds is about 1,186 zeds a month'
            => '• Example: 30% of 3,950 zeds is about 1,185 zeds a month',
        'Your salary is 3,952.40 zeds and you choose 30%. About how much goes to your fund each month?'
            => 'Your salary is 3,950 zeds and you choose 30%. About how much goes to your fund each month?',
        'About 1,976 zeds'
            => 'About 1,975 zeds',
        'About 1,186 zeds'
            => 'About 1,185 zeds',
        'Your donation must be 4% to 6% of your salary. Which amount fits a salary of 3,952.40 zeds?'
            => 'Your donation must be 4% to 6% of your salary. Which amount fits a salary of 3,950 zeds?',
        'Your youth tax is a direct tax: on payday, 2% of your salary is withheld for the Tax Office. That\'s 79.05 zeds of 3,952.40.'
            => 'Your youth tax is a direct tax: on payday, 2% of your salary is withheld for the Tax Office. That\'s 79 zeds of 3,950.',
        'Your salary is 3,952.40 zeds. How much is withheld every payday for the youth tax (2%)?'
            => 'Your salary is 3,950 zeds. How much is withheld every payday for the youth tax (2%)?',
        '39.52 zeds'
            => '39.50 zeds',
        '395.24 zeds'
            => '395 zeds',
        '79.05 zeds'
            => '79 zeds',
        'Your salary stays at 3,952.40 zeds all year. With higher prices, it buys less.'
            => 'Your salary stays at 3,950 zeds all year. With higher prices, it buys less.',
        'With a salary of 3,952.40 zeds, what is the most all your instalments together can be each month?'
            => 'With a salary of 3,950 zeds, what is the most all your instalments together can be each month?',
        'About 3,952 zeds'
            => 'About 3,950 zeds',
        '• Gross pay — your salary of 3,952.40 zeds, plus any bonus'
            => '• Gross pay — your salary of 3,950 zeds, plus any bonus',
        'Your salary is 3,952.40 zeds and a loan already takes 250 zeds a month. About how big can a new instalment be at Universal Bank?'
            => 'Your salary is 3,950 zeds and a loan already takes 250 zeds a month. About how big can a new instalment be at Universal Bank?',
        'Your statement shows an opening balance of 460.00 zeds, money in of 3,952.40 zeds and money out of 1,300.00 zeds. What is the closing balance?'
            => 'Your statement shows an opening balance of 460.00 zeds, money in of 3,950 zeds and money out of 1,300.00 zeds. What is the closing balance?',
        '2,652.40 zeds'
            => '2,650 zeds',
        '3,112.40 zeds'
            => '3,110 zeds',
        '4,412.40 zeds'
            => '4,410 zeds',
        '5,712.40 zeds'
            => '5,710 zeds',
        '“Monthly salary +3,952.40”'
            => '“Monthly salary +3,950”',
        'Your salary is 3,952.40 zeds a month, paid on the 6th into your current account at Universal Bank.'
            => 'Your salary is 3,950 zeds a month, paid on the 6th into your current account at Universal Bank.',
        'In the Rookie level your salary has no deductions: your gross pay and your net pay are both 3,952.40 zeds.'
            => 'In the Rookie level your salary has no deductions: your gross pay and your net pay are both 3,950 zeds.',
        'In the Rookie level, how much of your 3,952.40-zed salary reaches your current account on payday?'
            => 'In the Rookie level, how much of your 3,950-zed salary reaches your current account on payday?',
        '3,952.40 zeds minus the 2% youth tax'
            => '3,950 zeds minus the 2% youth tax',
        'All of it: 3,952.40 zeds, because it has no deductions'
            => 'All of it: 3,950 zeds, because it has no deductions',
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
