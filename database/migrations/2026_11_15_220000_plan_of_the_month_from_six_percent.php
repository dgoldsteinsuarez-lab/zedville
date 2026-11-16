<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The plan of the month of the Junior and the Rookie a third of its price,
 * from 6 % of the salary (Daniel, 2026-11-15: "baja el plan de Rookie a 6% o
 * más, ya que quiero penalizar a los que no hacen nada con ese gasto o multa
 * hasta casi el 99% del sueldo"). With the rent at 580 Ƶ the needs are half
 * the salary: a student who does the month's activities now spends about
 * 85-93 % of it and keeps the rest; one who chooses no plan is fined up to
 * 99 % (App\Services\MonthEndPenaltyService). The Low plans Ƶ 710-900 become
 * 240-300, the High ones Ƶ 1,100-1,600 become 370-530, to tens
 * (WantsPlanService::LOW_TOTAL and HIGH_MIN).
 *
 * Each description's prices are scaled to add up to the new cost, to fives,
 * the dearest part taking what rounding leaves, in English and in each
 * translation. The trips' "Ƶ 380" prices too, which the fit of 2026-11-08
 * (2026_11_08_220000) didn't see: the Low long weekends add up again.
 * down() triples the costs again, to tens (Ƶ 710 comes back as 720).
 */
return new class extends Migration {
    /** "Ƶ 380", "(Ƶ 80)", and Ƶ 1,300 / 1.300 / 1 300 as each language writes it. */
    private const PRICE = '/Ƶ\s?(\d{1,3}(?:[,. \x{00A0}\x{202F}]\d{3})+|\d+)/u';

    public function up()
    {
        $this->scale(1 / 3);
    }

    public function down()
    {
        $this->scale(3);
    }

    private function scale(float $factor): void
    {
        foreach (DB::table('wants_plans')->whereIn('kind', ['low', 'high'])->get(['id', 'cost', 'description', 'translations']) as $plan) {
            $cost = (int) (round($plan->cost * $factor / 10) * 10);
            $translations = json_decode((string) $plan->translations, true) ?: [];
            foreach ($translations as $lang => $fields) {
                if (isset($fields['description'])) {
                    $translations[$lang]['description'] = self::fit($fields['description'], $cost, $lang);
                }
            }
            DB::table('wants_plans')->where('id', $plan->id)->update([
                'cost' => $cost,
                'description' => self::fit($plan->description, $cost, 'en'),
                'translations' => json_encode($translations, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
        }
    }

    /** The prices of a text, scaled to add up to $target. */
    private static function fit(?string $text, int $target, string $lang): ?string
    {
        if (!$text || !preg_match_all(self::PRICE, $text, $m)) {
            return $text;
        }
        $amounts = array_map(fn ($a) => (int) preg_replace('/\D/u', '', $a), $m[1]);
        $sum = array_sum($amounts);
        if ($sum === 0) {
            return $text;
        }
        $scaled = array_map(fn ($a) => (int) (round($a * $target / $sum / 5) * 5), $amounts);
        $scaled[array_search(max($scaled), $scaled, true)] += $target - array_sum($scaled);
        $i = 0;

        return preg_replace_callback(self::PRICE, function () use (&$i, $scaled, $lang) {
            $n = $scaled[$i++];

            return 'Ƶ ' . ($n < 1000 ? $n : number_format($n, 0, '', ['es' => '.', 'de' => '.', 'fr' => ' '][$lang] ?? ','));
        }, $text);
    }
};
