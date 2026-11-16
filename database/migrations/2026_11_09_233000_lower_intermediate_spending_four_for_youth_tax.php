<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Intermediate's Spending 4 plans 80 Ƶ cheaper each, Ƶ 330-480 (Daniel,
 * 2026-11-09: "con este mini impuesto, se puede incluso bajar más la tarea de
 * Spending"): the youth tax withholds 2 % of the salary, about 79 Ƶ a month
 * (App\Services\YouthTax), so with a Low Spending activity of Ƶ 50-200 a plan
 * now comes to about 13 % of the salary (WantsPlanService::MID_TOTAL). Each
 * plan's parts still add up to its cost, in every language: the prices that
 * change are listed in the order they appear ('last' when a price appears
 * twice and the second one changes).
 */
return new class extends Migration {
    private const PLANS = [
        'Games nights with friends' => [410, 330, [[130, 50, 'last']]],
        'Football day out' => [420, 340, [[140, 60, 'last']]],
        'Cycling day trip' => [430, 350, [[160, 120], [100, 60]]],
        'Climbing taster' => [440, 360, [[220, 160], [60, 40, 'last']]],
        'Dance taster month' => [440, 360, [[110, 70], [170, 130]]],
        'Cinema afternoons' => [450, 370, [[150, 110], [240, 200]]],
        'Science museum and planetarium' => [460, 380, [[200, 160], [190, 150]]],
        'Taster cooking classes' => [480, 400, [[320, 280], [90, 50]]],
        'Wellness weekend' => [500, 420, [[130, 110], [180, 140], [120, 100]]],
        'Day at the theme park' => [520, 440, [[80, 70], [90, 80], [280, 220]]],
        'Photography weekend' => [540, 460, [[130, 110], [240, 180]]],
        'Concert with a friend' => [560, 480, [[220, 140]]],
    ];

    public function up()
    {
        $this->apply(false);
    }

    public function down()
    {
        $this->apply(true);
    }

    private function apply(bool $back): void
    {
        foreach (self::PLANS as $name => [$old, $new, $changes]) {
            $plan = DB::table('wants_plans')->where('kind', 'mid')->where('name', $name)->where('cost', $back ? $new : $old)->first();
            if (!$plan) {
                continue;   // changed by an admin since: left as it is
            }
            $steps = $back ? array_reverse(array_map(fn ($c) => [$c[1], $c[0], $c[2] ?? null], $changes)) : $changes;
            $translations = json_decode((string) $plan->translations, true) ?: [];
            foreach ($translations as $lang => $text) {
                $translations[$lang]['description'] = $this->prices((string) ($text['description'] ?? ''), $steps);
            }
            DB::table('wants_plans')->where('id', $plan->id)->update([
                'cost' => $back ? $old : $new,
                'description' => $this->prices((string) $plan->description, $steps),
                'translations' => json_encode($translations, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
        }
    }

    /** "(Ƶ 130)" → "(Ƶ 50)", each change in turn; 'last': its last appearance. */
    private function prices(string $text, array $steps): string
    {
        foreach ($steps as $step) {
            [$from, $to] = $step;
            $needle = '(Ƶ ' . $from . ')';
            $at = ($step[2] ?? null) === 'last' ? strrpos($text, $needle) : strpos($text, $needle);
            if ($at !== false) {
                $text = substr_replace($text, '(Ƶ ' . $to . ')', $at, strlen($needle));
            }
        }

        return $text;
    }
};
