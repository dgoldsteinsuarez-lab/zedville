<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\SchoolDomain;
use App\Models\SchoolMonthSetting;
use App\Services\SpendingAutomation;
use App\Support\ClassLabel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * School year and holidays (Admin > Schools and classes): the school year of the school
 * being managed and of each of its Grades - Month 1, the last month (the final
 * exam's) and, for a Grade, the tax return's (App\Support\SchoolYear). Daniel,
 * 2026-11-15: "puede darse el caso de que grados en la misma escuela tengan un
 * inicio de mes diferente, debo poder modificarlo para cada grado". A Grade
 * left on "As the school" follows the school; its own page (General
 * Information) changes the same months. The holidays, in the same page, are
 * SchoolCalendarController's.
 */
class SchoolMonthSettingsController extends Controller
{
    public function index()
    {
        $schools = $this->schools();
        $grades = ClassLabel::inOrder(Grade::with('level')->whereIn('sid', $schools->pluck('id'))->get())->groupBy('sid');

        return view('admin.loginQuestion.school-month-settings', compact('schools', 'grades'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'schools.*.start_month' => 'nullable|integer|between:1,12',
            'schools.*.end_month' => 'nullable|integer|between:1,12',
            'grades.*.start_month' => 'nullable|integer|between:1,12',
            'grades.*.end_month' => 'nullable|integer|between:1,12',
            'grades.*.tax_month' => 'nullable|integer|between:1,12',
        ]);
        $month = fn ($row, string $key) => filled($row[$key] ?? null) ? (int) $row[$key] : null;

        // only the school being managed and its Grades, whatever else is sent
        $schools = $this->schools();
        $grades = Grade::whereIn('sid', $schools->pluck('id'))->get();

        $saving = [];
        foreach ($schools as $school) {
            $row = $request->input('schools.' . $school->id);
            if (!is_array($row)) {
                continue;
            }
            // a school's start month can't be emptied, only changed
            $start = $month($row, 'start_month') ?? $school->start_month;
            if ($start === null) {
                if ($month($row, 'end_month') !== null) {
                    throw ValidationException::withMessages(['schools' => 'Choose the month ' . $school->school_name . ' starts in, then its last month.']);
                }
                continue;
            }
            $saving[$school->id] = ['start_month' => (int) $start, 'end_month' => $month($row, 'end_month')];
        }

        foreach ($saving as $schoolId => $months) {
            SchoolMonthSetting::updateOrCreate(['school_id' => $schoolId], $months);
        }
        foreach ($grades as $grade) {
            $row = $request->input('grades.' . $grade->id);
            if (is_array($row)) {
                $grade->update(['start_month' => $month($row, 'start_month'), 'end_month' => $month($row, 'end_month'), 'tax_month' => $month($row, 'tax_month')]);
            }
        }

        // the months of the plans that haven't begun follow them
        $plans = $schools->flatMap(fn ($school) => SpendingAutomation::followSchool($school->id, Auth::id()))->filter()->implode(' ');

        return redirect()->route('admin.school-month-settings', array_filter(['school' => $request->input('school')]))
            ->with('months_saved', trim('Month settings saved. ' . $plans));
    }

    /**
     * The school being managed, with its months: a School Admin's own; for a
     * Super Admin the one chosen in the banner, or every school if none is.
     */
    private function schools()
    {
        $user = Auth::user();
        $query = SchoolDomain::leftJoin('school_month_settings as sms', 'sms.school_id', '=', 'school_domains.id')
            ->select('school_domains.id', 'school_domains.school_name', 'sms.start_month', 'sms.end_month')
            ->orderBy('school_domains.school_name');

        if (!$user->isSuperAdmin()) {
            $query->whereKey($user->sid);
        } elseif ($school = request('school') ?: session('selected_school')) {
            $query->whereKey($school);
        }

        return $query->get();
    }
}
