<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\ClassSpendingMonth;
use App\Models\SchoolClass;
use App\Support\AdminMap;
use App\Support\CalendarTitle;
use App\Support\Learning;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * What some classes have to do, month by month (Daniel, 2026-12-30: «when giving an activity in Admin, if there is an
 * Automation, instead of showing the calendar, I should be able to also see the automation activities»). The calendar only
 * knows what a class has been given already, and the Automation gives each month's on its first day: here are its months to come
 * too, with what was given by hand and the referendums. It is seen where something is given - the pages of a level, «+ Add
 * activity» in the Calendar - and on the page of each level (admin/partials/class-months).
 */
class ClassMonths
{
    /** The months shown at least: this one and the next two. At most, a year. */
    private const LEAST = 3;
    private const MOST = 12;

    /** The activities with a page of their own in the Admin, by their title on the calendar: [page of App\Support\AdminMap, colour of the Automation's page]. */
    private const SCREENS = [
        'Spending budget activity' => ['spending', 'act'], 'Low spending activity' => ['spending', 'act'], DonationService::ACTIVITY => ['donation', 'don'],
        'Needs, Wants & Savings Match' => ['finhero', 'class'], 'Emergency Fund' => ['fund', 'class'], 'Substitute Goods: My Shopping Basket' => ['substitutes', 'class'],
    ];

    /** The pages of App\Support\Learning's activities. */
    private const LEARNING = ['game' => 'games', 'maths' => 'maths', 'graphs' => 'economics', 'pisa' => 'pisa', 'talk' => 'talks', 'city' => 'city', 'invest' => 'invest', 'news' => 'news'];

    /**
     * @param Collection<int, SchoolClass> $classes
     * @return Collection<string, object> "2027-01" => {start, count, groups}; a group is the classes that have the same that month:
     *                                    {classes, plan, given, away, items: [{title, mark, name, where, kind, required, visit, automatic, last}]}
     */
    public static function of(Collection $classes): Collection
    {
        $each = $classes->mapWithKeys(fn (SchoolClass $class) => [$class->id => self::ofClass($class)]);
        $last = $each->map(fn ($months) => $months->keys()->last())->max();
        if (!$last) {
            return collect();
        }

        return self::from(now())->takeUntil(fn (Carbon $month) => $month->format('Y-m') > $last)->mapWithKeys(function (Carbon $month) use ($classes, $each) {
            $key = $month->format('Y-m');
            $groups = $classes->map(fn ($class) => $each[$class->id][$key] ?? (object) ['class' => $class, 'plan' => null, 'given' => false, 'away' => null, 'items' => collect()])
                ->groupBy(fn ($one) => $one->plan . '|' . $one->away . '|' . $one->items->map(fn ($item) => $item->mark . $item->required . $item->visit . $item->automatic . $item->last?->toDateString())->implode('|'))
                ->map(fn ($same) => (object) (['classes' => $same->pluck('class')] + get_object_vars($same[0])))->values();

            return [$key => (object) ['start' => $month, 'count' => $groups->max(fn ($group) => $group->items->count()), 'groups' => $groups]];
        });
    }

    /** The months in which the Automation gives each thing: its mark => ["March", …]. For the lists to choose from, so nothing is given twice by mistake. */
    public static function automatic(Collection $months): Collection
    {
        return $months->flatMap(fn ($month) => $month->groups->flatMap(fn ($group) => $group->items->where('automatic')
            ->map(fn ($item) => [$item->mark, $month->start->format('F')])))->groupBy(0)->map(fn ($some) => $some->pluck(1)->unique()->values()->all());
    }

    /** @return Collection<string, object> "2027-01" => {class, plan, given, away, items}, from this month to the last one with something (at least LEAST) */
    private static function ofClass(SchoolClass $class): Collection
    {
        $rows = ClassSpendingMonth::with('activity', 'npo')->where('class_id', $class->id)->where('month', '>=', now()->format('Y-m'))->orderBy('month')->get()->keyBy('month');
        $events = DB::table('calendar_events')->where('classId', (string) $class->id)->where('end', '>', now()->startOfMonth())->orderBy('end')->orderBy('id')->get()
            // a notice isn't an activity
            ->reject(fn ($event) => CalendarSync::isNotice($event))
            ->map(fn ($event) => (object) ['title' => $event->title, 'required' => str_starts_with(strtolower((string) $event->position), 'requir'),
                'first' => Carbon::parse($event->start)->startOfDay(), 'last' => Carbon::parse($event->end)->subDay()->startOfDay()]);
        $votes = CityReferendums::activities($class)->filter(fn ($one, $month) => $month > now()->format('Y-m')); // this month's is on the calendar
        $lists = Activity::whereIn('id', DB::table('mba_position')->where('cid', $class->id)->whereNotNull('activity_id')->pluck('activity_id'))->get()->keyBy('id');
        $given = DB::table('mba_position')->where('cid', $class->id)->whereNotNull('activity_id')->pluck('activity_id', 'activity_key');
        $end = collect([$rows->keys()->last(), $events->max('last')?->format('Y-m'), now()->startOfMonth()->addMonths(self::LEAST - 1)->format('Y-m')])->filter()->max();

        return self::from(now())->takeUntil(fn (Carbon $month) => $month->format('Y-m') > $end)->mapWithKeys(function (Carbon $month) use ($class, $rows, $events, $votes, $lists, $given) {
            $key = $month->format('Y-m');
            $row = $rows->get($key);
            $running = $events->filter(fn ($event) => $event->first->lte($month->copy()->endOfMonth()) && $event->last->gte($month));
            $planned = $row ? self::planned($row) : collect();

            // what the calendar has: the Automation's of this month, with their last day, and what was given by hand
            $here = $running->map(function ($event) use ($planned, $lists, $given) {
                $plan = $planned->first(fn ($item) => $item->title === $event->title);
                $list = ['Spending budget activity' => 'hba_position', 'Low spending activity' => 'lba_position'][$event->title] ?? null;

                return self::item($event->title, $event->required, $plan ? $plan->visit : 0, (bool) $plan, $event->last, $plan ? null : ($list ? $lists->get($given->get($list)) : null), $plan);
            });
            // of the Automation, what the calendar doesn't have yet; once the month has been given, what isn't there was taken out by hand
            $coming = $planned->filter(fn ($item) => $item->title === null || (!$row->applied_at && !$running->contains('title', $item->title)));
            $items = $here->concat($coming);
            if ($votes->has($key)) {
                $items->push((object) ['title' => null, 'mark' => 'vote', 'name' => 'Referendum: ' . $votes[$key][1], 'where' => AdminMap::name('referendums'), 'kind' => 'ref',
                    'required' => $votes[$key][0] === 'required', 'visit' => 0, 'automatic' => false, 'last' => null]);
            }

            return [$key => (object) ['class' => $class, 'plan' => $row?->plan, 'given' => (bool) $row?->applied_at, 'away' => $row?->isHoliday() || (!$items->count() && SchoolCalendar::monthOff($class, $month)) ? 'Holidays' : null,
                'items' => $items->sortBy(fn ($item) => [!$item->required, $item->visit ?: 1, !$item->automatic, $item->last?->toDateString() ?? ''])->values()]];
        });
    }

    /** What a month of the Automation gives, as the calendar will call it. */
    private static function planned(ClassSpendingMonth $row): Collection
    {
        $items = collect();
        if ($row->activity) {
            $items->push(self::item($row->activity->slot()[1], true, 1, true, null, $row->activity));
        }
        if ($row->spending4 !== 'none') { // it isn't on the calendar: it comes after the question of the day
            $items->push((object) ['title' => null, 'mark' => 'spending4', 'name' => ucfirst($row->spending4) . ' Spending 4', 'where' => AdminMap::name('plans'), 'kind' => 's4',
                'required' => true, 'visit' => 1, 'automatic' => true, 'last' => null]);
        }
        if ($row->npo_id) {
            $donation = self::item(DonationService::ACTIVITY, true, 1, true);
            $donation->name .= $row->npo ? ': ' . $row->npo->name : '';
            $items->push($donation);
        }
        foreach ((array) $row->others as $code => $place) {
            if ($title = AutomationActivities::calendarTitle($code)) { // one that Zedville no longer has gives nothing
                $visit = AutomationActivities::visit($place);
                $items->push(self::item($title, $visit > 0, $visit, true));
            }
        }

        return $items;
    }

    /** An activity with its name, as the calendar says it, and the page it is given on. $list: the shopping list of a Spending activity; $like: the same one, as the Automation has it. */
    private static function item(string $title, bool $required, int $visit, bool $automatic, ?Carbon $last = null, ?Activity $list = null, ?object $like = null): object
    {
        [$page, $kind] = match (true) {
            isset(self::SCREENS[$title]) => self::SCREENS[$title],
            Learning::is($title) => [self::LEARNING[strstr($title, '-', true)] ?? 'games', str_starts_with($title, 'pisa-') ? 'pisa' : 'learn'],
            str_starts_with($title, 'task-') => ['finhero', 'task'],
            str_starts_with($title, 'library-') => ['library', 'library'],
            str_starts_with($title, 'exam-') => ['exams', 'exam'],
            ReferendumActivity::is($title) => ['referendums', 'ref'],
            default => ['bank', 'mission'],
        };

        return (object) [
            'title' => $title,
            // a shopping list says which one: every one of them has the same title on the calendar
            'mark' => $like->mark ?? ($list ? 'list-' . $list->id : $title),
            'name' => $like->name ?? ($list ? $list->title : CalendarTitle::forStudent($title)),
            'where' => $kind === 'mission' ? 'Zedville mission' : ($kind === 'exam' ? 'Exam' : AdminMap::name($page)),
            'kind' => $kind, 'required' => $required, 'visit' => $visit, 'automatic' => $automatic, 'last' => $last,
        ];
    }

    /** @return Collection<int, Carbon> the first day of each month, from this one */
    private static function from(Carbon $day): Collection
    {
        return collect(range(0, self::MOST - 1))->map(fn ($i) => $day->copy()->startOfMonth()->addMonths($i));
    }
}
