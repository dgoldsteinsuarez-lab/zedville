<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolDomain;
use App\Models\SchoolHoliday;
use App\Models\SchoolMonthSetting;
use App\Services\AutopilotService;
use App\Services\SchoolCalendar;
use App\Services\SpendingAutomation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * A school's year and its holidays (App\Services\SchoolCalendar; Daniel, 2026-12-26: «no entiendo que German School no
 * tiene curso escolar puesto. ¿Dónde puedo poner las pausas por vacaciones? Esto debería reflejarse cuando hago
 * automation»). The box (admin.partials.school-calendar) is in Automation, where a plan is given, and in School year and
 * holidays, that the school's own admin has too. Each change shares out again the months of the plans that haven't begun.
 */
class SchoolCalendarController extends Controller
{
    /** Longer than this, a date is probably wrong; the summer goes by itself. */
    private const LONGEST = 100;

    public function update(Request $request, SchoolDomain $school)
    {
        $this->allow($school);
        $months = $request->validate(['start_month' => ['required', 'integer', 'between:1,12'], 'end_month' => ['required', 'integer', 'between:1,12']]);
        SchoolMonthSetting::updateOrCreate(['school_id' => $school->id], $months);
        $name = fn ($month) => Carbon::create(2000, (int) $month, 1)->format('F');

        return $this->back($school, $school->school_name . ': its school year goes from ' . $name($months['start_month']) . ' to ' . $name($months['end_month']) . '.');
    }

    public function store(Request $request, SchoolDomain $school)
    {
        $this->allow($school);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'start_date' => ['required', 'date_format:Y-m-d', 'after:' . now()->subYear()->toDateString(), 'before:' . now()->addYears(2)->toDateString()],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date', function ($attribute, $value, $fail) use ($request) {
                if (strtotime((string) $request->input('start_date')) && Carbon::parse($request->input('start_date'))->diffInDays(Carbon::parse($value)) >= self::LONGEST) {
                    $fail('That is more than ' . self::LONGEST . ' days: check the years. The months after the school’s last one are holidays by themselves.');
                }
            }],
        ], ['start_date.after' => 'Those holidays are over a year old.', 'start_date.before' => 'Those holidays are more than two years from now: check the year.',
            'end_date.after_or_equal' => 'The last day is before the first one.'], ['name' => 'name of the holidays', 'start_date' => 'first day', 'end_date' => 'last day']);

        $done = DB::transaction(function () use ($school, $data) {
            SchoolHoliday::firstOrCreate(['school_id' => $school->id] + $data, ['created_by' => Auth::id()]);

            return AutopilotService::forHolidays($school->id, Carbon::parse($data['start_date']), Carbon::parse($data['end_date']), $data['name'], Auth::id());
        });

        return $this->back($school, $school->school_name . ': ' . $data['name'] . ', ' . self::days(Carbon::parse($data['start_date']), Carbon::parse($data['end_date'])) . '.'
            . ($done['refunds'] ? ' ' . $done['refunds'] . ' ' . Str::plural('fine', $done['refunds']) . ' of those days given back (' . zeds($done['refunded']) . ').' : ''));
    }

    public function destroy(SchoolHoliday $holiday)
    {
        $this->allow($holiday->school);
        $holiday->delete();

        return $this->back($holiday->school, $holiday->school->school_name . ': ' . $holiday->name . ' taken out.');
    }

    /** "23 December – 7 January", with the years when they aren't this one's. */
    public static function days(Carbon $first, Carbon $last): string
    {
        $year = $first->year === $last->year ? ($first->year === now()->year ? '' : ' Y') : ' Y';

        return $first->isSameDay($last) ? $first->format('j F' . $year) : $first->format('j F' . ($first->year === $last->year ? '' : ' Y')) . ' – ' . $last->format('j F' . $year);
    }

    private function allow(?SchoolDomain $school): void
    {
        abort_unless($school && (Auth::user()->isSuperAdmin() || (string) $school->id === (string) Auth::user()->sid), 404);
    }

    /** Shares out again what the change moves, and back to the box. */
    private function back(SchoolDomain $school, string $message)
    {
        [$again, $kept] = SpendingAutomation::followSchool($school->id, Auth::id());

        return redirect()->to(strtok(url()->previous(), '#') . '#school-' . $school->id)
            ->with('calendar_school', $school->id)
            ->with('calendar_saved', trim($message . ' ' . $again))
            ->with('calendar_kept', $kept ?: null);
    }
}
