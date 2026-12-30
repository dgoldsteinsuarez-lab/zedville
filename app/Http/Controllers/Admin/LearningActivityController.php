<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\Elections;
use App\Services\LearningActivities;
use App\Support\AdminLevel;
use App\Support\ClassLabel;
use App\Support\IbEconomics;
use App\Support\Learning;
use App\Support\Level;
use App\Support\Market;
use App\Support\PisaRounds;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Admin > level > Holistonomy games, Maths, Language School, Discover the city, Kiosk, Investments, PISA practice and Economics (IB) (Daniel, 2026-12-25): a list to tick as many
 * activities as wanted and give them, all at once, to one class or more. Economics follows the IB syllabus from
 * 1.1 to 4.10, with everything Zedville has about each topic, and it is also for the class's tutor or economics
 * teacher («una forma fácil y cronológica, según el progreso del IB, para que el mismo tutor o profesor de
 * economía pueda asignar él mismo estas tareas, todas las que quiera que estén relacionadas»); the others are
 * the Super Admin's. The PISA practice says what to teach before each round.
 *
 * An activity goes by its code of App\Services\AutomationActivities (learn:game-routes, task:task_30,
 * library:lib_economist_8) and what a class has is read from its calendar.
 */
class LearningActivityController extends Controller
{
    /** The sections and the levels (sort_order) each is for. */
    public const SECTIONS = ['games' => [1, 5], 'maths' => [1, 3], 'talks' => [1, 5], 'city' => [1, 5], 'news' => [1, 5], 'invest' => [3, 5], 'pisa' => [1, 5], 'economics' => [4, 5]];

    /** What the menu by level and the calendar's «+ Add activity» call them: one list, so that neither forgets one. */
    public const NAMES = ['games' => 'Holistonomy games', 'maths' => 'Maths', 'talks' => 'Language School', 'city' => 'Discover the city', 'news' => 'Kiosk', 'invest' => 'Investments', 'pisa' => 'PISA practice', 'economics' => 'Economics (IB)'];

    /** What each kind of activity is called on the screen. */
    public const KINDS = ['graphs' => 'Graphs', 'game' => 'Holistonomy game', 'maths' => 'Maths', 'pisa' => 'PISA practice', 'talk' => 'Language School', 'city' => 'Discover the city', 'news' => 'Kiosk', 'invest' => 'Investments', 'task' => 'FinHero task', 'library' => 'Library'];

    public function index(string $section)
    {
        $classes = $this->classes($section);
        $groups = $this->groups($section);
        $items = $groups->flatMap(fn ($group) => $group['items'])->unique('code')->keyBy('code');
        $events = $this->events($classes, $items->keys());
        $students = User::where('role', 4)->whereIn('grade', $classes->pluck('id'))->selectRaw('grade, count(*) as n')->groupBy('grade')->pluck('n', 'grade');
        $done = DB::table('activity_completions')->whereIn('activity_id', $events->pluck('id'))
            ->whereIn('student_id', User::where('role', 4)->whereIn('grade', $classes->pluck('id'))->select('id'))
            ->selectRaw('activity_id, count(distinct student_id) as n')->groupBy('activity_id')->pluck('n', 'activity_id');
        foreach ($events as $event) {
            $event->done = min($done[$event->id] ?? 0, $students[$event->classId] ?? 0);
            $event->of = $students[$event->classId] ?? 0;
            $event->last = $event->end->copy()->subDay();
            $event->state = $event->end->lte(now()) ? 'past' : ($event->start->gt(now()) ? 'soon' : 'now');
        }

        return view('admin.learning.index', [
            'section' => $section,
            'classes' => $classes,
            'groups' => $groups,
            'items' => $items,
            // the last time each class had each: code => class id => event
            'had' => $events->groupBy('code')->map(fn ($some) => $some->keyBy('classId')),
            'current' => $events->where('state', '!=', 'past')->sortBy([['classId', 'asc'], ['end', 'asc'], ['id', 'asc']])->values(),
            'level' => AdminLevel::current(),
            'coming' => $section === 'invest' ? self::coming() : [],
            'elections' => $section === 'news' ? Elections::lastOf($classes->pluck('id')) : collect(),
        ]);
    }

    /**
     * The next pieces of news of the market (App\Support\Market), for whoever plans the months: a year of them for each of the
     * levels on the screen. A student only sees the one of the day.
     *
     * @return array<string, array<int, object{from: Carbon, title: string, situation: string, up: string, down: string}>>
     */
    private static function coming(): array
    {
        $order = (int) optional(AdminLevel::current())->sort_order;
        $paces = array_filter(['quarter' => $order < Level::ADVANCE, 'month' => $order === 0 || $order >= Level::ADVANCE]);

        return collect($paces)->map(function ($on, $pace) {
            $now = Market::period($pace);

            return collect(range($now, $now + ($pace === 'quarter' ? 4 : 11)))->map(function ($period) use ($pace) {
                $moves = Market::moves($story = Market::story($pace, $period));
                $some = fn ($way) => collect($moves)->filter(fn ($move) => $move * $way > 0)->sortByDesc(fn ($move) => abs($move))->take(3)
                    ->map(fn ($move, $place) => __("invest.places.$place", [], 'en') . ' ' . ($move > 0 ? '+' : '−') . abs($move) . '%')->implode(', ');

                return (object) ['from' => Market::begins($pace, $period), 'title' => __("invest.stories.$story.title", [], 'en'),
                    'situation' => __('invest.situations.' . Market::situation($story), [], 'en'), 'up' => $some(1), 'down' => $some(-1)];
            })->all();
        })->all();
    }

    /** Gives the ticked activities to the ticked classes, for the same days. */
    public function store(Request $request, string $section)
    {
        $classes = $this->classes($section);
        $codes = $this->groups($section)->flatMap(fn ($group) => $group['items'])->pluck('code');
        $data = $request->validate([
            'classes' => ['required', 'array'],
            'classes.*' => ['integer', 'in:' . $classes->pluck('id')->implode(',')],
            'activities' => ['required', 'array'],
            'activities.*' => ['string', 'in:' . $codes->implode(',')],
            'position' => ['required', 'in:required,optional'],
            'first' => ['required', 'date', 'after_or_equal:today'],
            'last' => ['required', 'date', 'after_or_equal:first'],
        ], ['classes.required' => 'Choose a class.', 'activities.required' => 'Tick at least one activity.']);

        $given = $classes->whereIn('id', $data['classes']);
        foreach ($given as $class) {
            foreach (array_unique($data['activities']) as $code) {
                AutomationActivities::give($class, $code, $data['position'], Carbon::parse($data['first']), Carbon::parse($data['last']), Auth::id());
            }
        }
        $n = count(array_unique($data['activities']));

        return redirect()->route('admin.learning.index', $section)->with('success', $n . ($n === 1 ? ' activity' : ' activities') . ' given to ' . $given->pluck('label')->implode(', ')
            . ', from ' . Carbon::parse($data['first'])->format('j F') . ' to ' . Carbon::parse($data['last'])->format('j F') . '.');
    }

    /** Takes an activity off a class's calendar. */
    public function destroy(Request $request, string $section)
    {
        $classes = $this->classes($section);
        $data = $request->validate(['class' => ['required', 'integer', 'in:' . $classes->pluck('id')->implode(',')], 'activity' => ['required', 'string', 'regex:/^(learn|task|library):/']]);
        $class = $classes->firstWhere('id', (int) $data['class']);
        AutomationActivities::take($class, $data['activity']);

        return redirect()->route('admin.learning.index', $section)->with('success', 'Taken off ' . $class->label . '’s calendar.');
    }

    /** The classes the admin gives to: the level's, or - in Economics - the tutor's own of the Advance and the Advance Economist. */
    private function classes(string $section): Collection
    {
        $user = Auth::user();
        abort_unless($user->isSuperAdmin() || ($user->isTutor() && $section === 'economics'), 403);
        if ($user->isSuperAdmin()) {
            return ClassLabel::classes(session('selected_school'))->filter(fn ($class) => AdminLevel::id() || self::covers($section, $class->grade_id))->values();
        }

        return $user->tutoredClasses()->with('grade.level')->get()->filter(fn ($class) => self::covers($section, $class->grade_id))
            ->each(function ($class) {
                $class->label = $class->full_name;
                $class->short = $class->short_name;
            })->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    private static function covers(string $section, $gradeId): bool
    {
        $level = (int) DB::table('grades as g')->join('grade_levels as l', 'l.id', '=', 'g.grade_level_id')->where('g.id', $gradeId)->value('l.sort_order');

        return $level >= self::SECTIONS[$section][0] && $level <= self::SECTIONS[$section][1];
    }

    /** Whether a tutor has classes of the IB levels, for the menu. */
    public static function forTutor(User $tutor): bool
    {
        return $tutor->tutoredClasses()->get()->contains(fn (SchoolClass $class) => self::covers('economics', $class->grade_id));
    }

    /**
     * What can be given, in groups: [title, note, items], an item being {code, kind, name, what, minutes, picture, url, hl},
     * and for a PISA round also its PISA levels and what to give before it.
     */
    private function groups(string $section): Collection
    {
        $order = (int) optional(AdminLevel::current())->sort_order;
        if ($section === 'economics') {
            return IbEconomics::groups();
        }
        if ($section === 'pisa') {
            return self::rounds();
        }
        $all = collect(Learning::all(['games' => 'game', 'maths' => 'maths', 'talks' => 'talk', 'city' => 'city', 'news' => 'news', 'invest' => 'invest'][$section]));
        [$own, $others] = $all->partition(fn ($one) => !$order || in_array($order, $one->levels, true));
        $items = fn ($some) => $some->map(fn ($one) => self::item('learn:' . $one->key))->values();

        return collect([['title' => null, 'note' => null, 'items' => $items($own)]])
            ->when($others->isNotEmpty(), fn ($groups) => $groups->push(['title' => 'Of other levels', 'note' => 'A class can do them too.', 'items' => $items($others)]));
    }

    /** The PISA practice by topic, each round with its activities, their PISA levels and what teaches it. */
    private static function rounds(): Collection
    {
        $levels = PisaRounds::levels();
        $junior = (int) optional(AdminLevel::current())->sort_order === 1;

        return collect(PisaRounds::all())->filter(fn ($round) => isset($levels[$round->key]))->groupBy('group')->map(fn ($rounds, $group) => [
            'title' => PisaRounds::GROUPS[$group], 'note' => null,
            'items' => $rounds->map(fn ($round) => ['what' => implode(' + ', $round->titles), 'levels' => $levels[$round->key],
                'before' => collect($round->maths)->map(fn ($lesson) => 'learn:maths-' . $lesson)->merge($junior && $round->junior ? $round->junior : $round->taught)
                    ->map(fn ($code) => self::item($code))->map(fn ($one) => $one['name'] . ' (' . self::KINDS[$one['kind']] . ')')->all(),
            ] + self::item('learn:pisa-' . $round->key))->values(),
        ])->values();
    }

    /** What the screen says about an activity, by its code. */
    public static function item(string $code): array
    {
        [$type, $key] = explode(':', $code, 2);
        if ($type === 'learn') {
            $one = Learning::get($key);

            return ['code' => $code, 'kind' => $one->kind, 'name' => Learning::name($key), 'what' => Learning::what($key), 'minutes' => $one->minutes, 'picture' => $one->picture, 'url' => Learning::url($key), 'hl' => str_ends_with($key, '_hl')];
        }
        // every task and module, looked up once a page
        if (!app()->bound('admin.learning.all')) {
            app()->instance('admin.learning.all', AutomationActivities::flat(AutomationActivities::catalogue(Level::ADVANCE_ECONOMIST)));
        }
        [$name, $minutes] = AutomationActivities::about(app('admin.learning.all'), $code);

        return ['code' => $code, 'kind' => $type, 'name' => $name, 'what' => '', 'minutes' => $minutes, 'picture' => null, 'url' => null, 'hl' => false];
    }

    /** The classes' calendar events of these activities, each with its code; the newest one of each class wins. */
    private function events(Collection $classes, Collection $codes): Collection
    {
        $titles = $codes->mapWithKeys(fn ($code) => [AutomationActivities::calendarTitle($code) => $code])->forget('');

        return CalendarEvent::whereIn('classId', $classes->pluck('id'))->whereIn('title', $titles->keys())->orderBy('start')->orderBy('id')->get()
            ->each(fn ($event) => $event->code = $titles[$event->title]);
    }
}
