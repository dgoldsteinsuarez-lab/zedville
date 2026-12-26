<?php

namespace App\Support;

use App\Models\User;
use App\Support\Maths\Intermediate;
use App\Support\Maths\Junior;
use App\Support\Maths\Pisa;
use App\Support\Maths\Rookie;

/**
 * The maths lessons (Daniel, 2026-12-25: «Matemáticas por niveles para saber resolver las actividades, solo hasta
 * Intermediate y PISA, y para resolver casos de educación financiera personal»): nineteen short ones, each with the
 * maths of something the student has to do in Zedville - the change at the shop, the price per kilo, the tax in
 * bands -, and five problems, one of each PISA level. A lesson explains itself in three drawings and then has five
 * kinds of exercise; whoever gets one wrong sees how it is done and gets another like it with other numbers.
 *
 * The numbers and the drawings are in App\Support\Maths\{Junior, Rookie, Intermediate, Pisa}, the texts in
 * lang/<locale>/maths.php. An activity's key is "maths-<lesson>" (App\Support\Learning).
 */
class Maths
{
    /** Five kinds of exercise a lesson, and all five to finish it. */
    public const EXERCISES = 5;

    /** lesson => [the levels it is for (grade_levels.sort_order), minutes, picture, where it is written, the FinHero tasks it is for] */
    private const LESSONS = [
        'change' => [[1], 6, '🛒', [Junior::class, 'change'], ['task_4']],
        'round' => [[1], 5, '👛', [Junior::class, 'round'], []],
        'percent' => [[1], 6, '🍕', [Junior::class, 'percent'], ['task_31', 'task_2']],
        'currency' => [[1], 7, '💱', [Junior::class, 'currency'], []],
        'interest' => [[1], 6, '🏦', [Junior::class, 'interest'], []],
        'unit' => [[2], 7, '⚖️', [Rookie::class, 'unit'], ['task_19', 'task_32']],
        'discount' => [[2], 7, '🏷️', [Rookie::class, 'discount'], ['task_21']],
        'part' => [[2], 7, '📊', [Rookie::class, 'part'], ['task_3']],
        'vat' => [[2], 7, '🏛️', [Rookie::class, 'vat'], ['task_20']],
        'pay' => [[2], 7, '💼', [Rookie::class, 'pay'], ['task_22']],
        'goal' => [[2], 7, '🎯', [Rookie::class, 'goal'], ['task_25']],
        'statement' => [[2], 7, '🧾', [Rookie::class, 'statement'], ['task_24']],
        'cost' => [[2, 3], 7, 'washer', [Rookie::class, 'cost'], ['task_23']],
        'index' => [[3], 8, '📈', [Intermediate::class, 'index'], ['task_9', 'task_11']],
        'compound' => [[3], 8, '🌱', [Intermediate::class, 'compound'], ['task_7', 'task_17']],
        'loan' => [[3], 8, '🤝', [Intermediate::class, 'loan'], ['task_27']],
        'excess' => [[3], 8, '🛵', [Intermediate::class, 'excess'], ['task_26']],
        'bands' => [[3], 8, '🧱', [Intermediate::class, 'bands'], ['task_28']],
        'shares' => [[3], 8, '🪙', [Intermediate::class, 'shares'], ['task_30']],
        'pisa' => [[1, 2, 3], 10, '🎓', [Pisa::class, 'steps'], []],
    ];

    /** @return array<string, object{slug: string, levels: int[], minutes: int, icon: string, tasks: string[]}> */
    public static function all(): array
    {
        return collect(self::LESSONS)->map(fn ($one, $slug) => (object) ['slug' => $slug, 'levels' => $one[0], 'minutes' => $one[1], 'icon' => $one[2], 'tasks' => $one[4]])->all();
    }

    /** The lesson that has the maths of a FinHero task ("task_21"), if there is one. */
    public static function forTask(string $task): ?string
    {
        return collect(self::LESSONS)->search(fn ($one) => in_array($task, $one[4], true)) ?: null;
    }

    private static function lesson(string $slug): array
    {
        return call_user_func(self::LESSONS[$slug][3]);
    }

    /** Its three drawings: a list of them for each step. */
    public static function steps(string $slug): array
    {
        return array_map(fn ($step) => isset($step['kind']) ? [$step] : $step, self::lesson($slug)['learn']);
    }

    /** One exercise: the lesson's kind number $n (from 1), with its set of numbers $set (from 0). */
    public static function exercise(string $slug, int $n, int $set): ?array
    {
        [$sets, $make] = self::lesson($slug)['do'][$n - 1] ?? [[], null];
        if (!isset($sets[$set])) {
            return null;
        }

        return $make(...$sets[$set]) + ['n' => $n, 'set' => $set, 'sets' => count($sets)];
    }

    /** The first set a student gets of a kind: not everyone's the same, and another one each month. */
    public static function firstSet(string $slug, int $n, User $user): int
    {
        return ($user->id + $n + now()->month) % count(self::lesson($slug)['do'][$n - 1][0]);
    }

    /** Whether what the student wrote is right: the option, or the number, however they write it, to the nearest cent. */
    public static function right(array $exercise, ?string $typed): bool
    {
        if ($exercise['choose']) {
            return $typed === $exercise['answer'];
        }
        $number = self::read($typed);

        return $number !== null && abs($number - $exercise['answer']) < .0101;
    }

    /**
     * The number in what someone typed, or null: "1.234,50 Ƶ", "1,234.50", "12,5", "12.5 %", "1 234". With both marks
     * the last one is the decimal one; a single mark is the thousands' only where the language uses it for that and
     * three figures follow it.
     */
    public static function read(?string $typed): ?float
    {
        $text = preg_replace('/[^0-9.,\-]/u', '', str_replace(['−', '–'], '-', (string) $typed));
        if (!preg_match('/\d/', $text)) {
            return null;
        }
        $decimal = '.';
        if (str_contains($text, '.') && str_contains($text, ',')) {
            $decimal = strrpos($text, '.') > strrpos($text, ',') ? '.' : ',';
        } elseif (preg_match('/[.,]/', $text, $found)) {
            $mark = $found[0];
            $grouped = substr_count($text, $mark) > 1 || ($mark === Money::style()['thou'] && preg_match('/^-?[1-9]\d{0,2}[.,]\d{3}$/', $text));
            $decimal = $grouped ? ($mark === '.' ? ',' : '.') : $mark;
        }
        $text = str_replace($decimal, '.', str_replace($decimal === '.' ? ',' : '.', '', $text));

        return is_numeric($text) ? (float) $text : null;
    }
}
