<?php

namespace App\Support;

use App\Http\Controllers\Admin\LearningActivityController;
use Illuminate\Support\Collection;

/**
 * The IB Economics course in its own order (guide for first assessment 2022), with what Zedville has about each
 * topic: the graphs to practise, the Holistonomy games, the FinHero tasks and the Library modules. It is what
 * Admin > Economics (IB) shows, so that a class's tutor or economics teacher finds the activities of the topic
 * they are teaching (Daniel, 2026-12-25). An activity's code is App\Services\AutomationActivities'.
 */
class IbEconomics
{
    public const UNITS = [1 => 'Introduction to economics', 2 => 'Microeconomics', 3 => 'Macroeconomics', 4 => 'The global economy'];

    /** Topic => [its name in the guide, HL only, its activities besides its graphs]. */
    public const TOPICS = [
        '1.1' => ['What is economics?', false, ['learn:game-cost']], // choice and opportunity cost
        '1.2' => ['How do economists approach the world?', false, ['library:lib_advance_8', 'learn:game-proof', 'learn:game-swan']], // the two games: a proof, and the black swan that refutes
        '2.1' => ['Demand', false, ['task:task_14', 'library:lib_economist_1']],
        '2.2' => ['Supply', false, ['task:task_14', 'library:lib_economist_1']],
        '2.3' => ['Competitive market equilibrium', false, ['learn:game-domino', 'library:lib_advance_6', 'library:lib_economist_1']],
        '2.4' => ['Critique of the maximizing behaviour of consumers and producers', true, ['learn:pisa-print', 'learn:game-later']], // a free trial that renews by itself: the default option; and present bias
        '2.5' => ['Elasticities of demand', false, ['library:lib_economist_2']],
        '2.6' => ['Elasticity of supply', false, ['library:lib_economist_2']],
        '2.7' => ['Role of government in microeconomics', false, ['task:task_18', 'library:lib_economist_4']],
        '2.8' => ['Market failure: externalities and common pool resources', false, ['library:lib_economist_3', 'learn:game-proof']],
        '2.9' => ['Market failure: public goods', false, ['library:lib_economist_3']],
        '2.10' => ['Market failure: asymmetric information', true, ['task:task_15', 'task:task_26', 'library:lib_advance_1']],
        '2.11' => ['Market failure: market power', true, ['learn:game-pact', 'learn:game-patent']],
        '2.12' => ['The market’s inability to achieve equity', true, ['learn:graphs-3_4', 'library:lib_advance_9']],
        '3.1' => ['Measuring economic activity and illustrating its variations', false, ['library:lib_advance_8']],
        '3.2' => ['Aggregate demand and aggregate supply', false, []],
        '3.3' => ['Macroeconomic objectives', false, ['learn:game-machines', 'task:task_9', 'task:task_11', 'library:lib_advance_4', 'library:lib_economist_5']], // the game: structural unemployment
        '3.4' => ['Economics of inequality and poverty', false, ['task:task_28', 'library:lib_advance_9', 'library:lib_economist_9']],
        '3.5' => ['Demand management: monetary policy', false, ['task:task_13', 'library:lib_advance_5', 'library:lib_economist_6']],
        '3.6' => ['Demand management: fiscal policy', false, ['learn:game-later', 'library:lib_advance_7', 'library:lib_economist_7']], // the game: what an election does to a budget
        '3.7' => ['Supply-side policies', false, ['learn:game-hours']], // labour productivity and human capital
        '4.1' => ['Benefits of international trade', false, ['learn:game-routes', 'library:lib_economist_8']],
        '4.2' => ['Types of trade protection', false, ['learn:game-tariff', 'library:lib_economist_8']],
        '4.3' => ['Arguments for and against trade protection', false, ['learn:game-tariff', 'learn:game-share']],
        '4.4' => ['Economic integration', false, ['learn:game-tariff', 'library:lib_economist_8']],
        '4.5' => ['Exchange rates', false, ['library:lib_economist_8']],
        '4.6' => ['Balance of payments', false, []],
        '4.7' => ['Sustainable development', false, ['library:lib_economist_3', 'library:lib_economist_9']],
        '4.8' => ['Measuring development', false, ['library:lib_economist_9']],
        '4.9' => ['Barriers to economic growth and development', false, ['learn:game-patent']],
        '4.10' => ['Economic growth and development strategies', false, ['learn:game-mine', 'library:lib_economist_9']],
    ];

    /** The topic's graphs, SL and - apart, so that the teacher chooses - HL. */
    public static function graphs(string $topic): array
    {
        $key = 'graphs-' . str_replace('.', '_', $topic);

        return array_values(array_filter([$key, $key . '_hl'], fn ($one) => Learning::get($one) !== null));
    }

    /** The topics in order for the Admin screen: [title, unit, hl, note, items]. */
    public static function groups(): Collection
    {
        return collect(self::TOPICS)->map(function ($topic, $code) {
            [$name, $hl, $codes] = $topic;
            $codes = array_merge(array_map(fn ($key) => 'learn:' . $key, self::graphs((string) $code)), $codes);
            // a PISA round is only there while the practice is on
            $codes = array_filter($codes, fn ($one) => !str_starts_with($one, 'learn:') || Learning::get(substr($one, 6)));

            return ['title' => $code . ' ' . $name, 'unit' => 'Unit ' . (int) $code . ': ' . self::UNITS[(int) $code], 'hl' => $hl,
                'note' => $codes ? null : 'Zedville has nothing about this topic yet.', 'items' => collect($codes)->map(fn ($one) => LearningActivityController::item($one))];
        })->values();
    }
}
