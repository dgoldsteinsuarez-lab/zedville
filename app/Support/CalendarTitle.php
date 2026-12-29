<?php

namespace App\Support;

use App\Services\ReferendumActivity;

/**
 * Calendar events keep internal prefixes in their titles ("task-Classify
 * Your Salary", "library-Introduction to Budget", "exam-...") because
 * completions are matched by title (ActivityCompletionService). Students
 * should only see the activity's name - and the built-in activities in
 * their own language. The stored title is never changed.
 */
class CalendarTitle
{
    private const PREFIXES = ['task-', 'library-', 'exam-', 'easy-', ReferendumActivity::PREFIX];

    // Titles the app itself creates (Mba/EmergencyFund/HighBudgetActivity/
    // SpendingActivity admin controllers).
    private const BUILT_IN = [
        'Needs, Wants & Savings Match' => 'efd.needs_wants_savings',
        'Emergency Fund' => 'efd.emergency_fund',
        'Spending budget activity' => 'efd.spending_activity',
        'Low spending activity' => 'efd.low_spending_activity',
        'Substitute Goods: My Shopping Basket' => 'engagement.substitute_goods_title',
        // not on the calendar: the plan of the month, on its fine (MonthEndPenaltyService)
        'Monthly plan' => 'plans.activity',
        // a month's missions as one activity, on its fine and the Money Market's list (App\Support\Missions)
        \App\Models\EasyActivity::MISSION => 'engagement.mission',
        'Monthly Donation' => 'npos.activity',
    ];

    // a FinHero task kept under its old working name: the student reads the name its page has (2026-12-29)
    private const RENAMED = ['task-IT TASK 4 Budgeting' => 'finhero.task4.title'];

    /** Whether the app itself puts the activity on the calendar, from one of its own Admin screens. */
    public static function builtIn(?string $title): bool
    {
        return isset(self::BUILT_IN[(string) $title]);
    }

    public static function forStudent(?string $title): string
    {
        $title = (string) $title;

        if (isset(self::BUILT_IN[$title])) {
            return __(self::BUILT_IN[$title]);
        }

        if (isset(self::RENAMED[$title])) {
            return __(self::RENAMED[$title]);
        }

        // a Holistonomy game, a maths lesson or an IB graph topic: its key is the title
        if (Learning::is($title)) {
            return Learning::title($title);
        }

        foreach (self::PREFIXES as $prefix) {
            if (str_starts_with($title, $prefix)) {
                // FinHero tasks, Library modules, exams and missions, in the student's language.
                $name = substr($title, strlen($prefix));

                return match ($prefix) {
                    ReferendumActivity::PREFIX => __('referendums.activity', ['question' => ReferendumActivity::question($title)]),
                    'exam-' => ct('curriculum', $name),
                    'library-' => ct('library', $name),
                    default => ct('activities', $name),
                };
            }
        }

        return ct('activities', $title);
    }

    /** An event's description as the student sees it: a mission's says what to do, in their language. */
    public static function descriptionForStudent(?string $title, ?string $description): ?string
    {
        if (str_starts_with((string) $title, \App\Models\EasyActivity::CALENDAR_PREFIX)) {
            $activity = \App\Models\EasyActivity::where('title', substr($title, strlen(\App\Models\EasyActivity::CALENDAR_PREFIX)))->first();

            return $activity ? implode(' ', $activity->steps()) : $description;
        }
        if (ReferendumActivity::is($title)) {
            return __('referendums.activity_what');
        }
        if (Learning::is($title) && Learning::get($title)) {
            return Learning::what($title);
        }

        return $description;
    }
}
