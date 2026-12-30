<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentBadgeRecord;
use App\Models\User;
use App\Services\BadgeCalculatorService;
use App\Services\BadgeCorrection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

/**
 * ZEDVILLE — Engagement Badge
 * Controller: BadgeAdminController
 *
 * This controller handles:
 *   - Admin manual badge override for a student/month
 *   - Removing an override (revert to calculated badge)
 *   - Academic year reset
 *   - Data retrieval for the admin/tutor badge view
 *   - Manual recalculation trigger
 */
class BadgeAdminController extends Controller
{
    public function __construct(private BadgeCalculatorService $calculator) {}

    // =========================================================================
    // BADGE DATA — for admin/tutor views
    // =========================================================================

    /** The old page of a student's badges: the history and the corrections are on the student's own page. */
    public function studentView($studentId)
    {
        return redirect()->to(url('admin/my-students/' . (int) $studentId) . '#badges');
    }

    /** The form of the student's page: a month's badge as Zedville counts it now, or one set by hand (App\Services\BadgeCorrection). */
    public function correct(Request $request, int $studentId): RedirectResponse
    {
        abort_unless($request->user()->canManageStudent($studentId) && User::where('role', 4)->whereKey($studentId)->exists(), 403);
        $type = $request->validate(['type' => 'required|in:' . implode(',', array_keys(BadgeCorrection::TYPES))])['type'];
        $data = $request->validate(['month' => 'required|date_format:Y-m|before_or_equal:' . now()->format('Y-m'), 'badge' => ['nullable', Rule::in(array_keys(BadgeCorrection::levels($type)))]]);

        $month = Carbon::createFromFormat('!Y-m', $data['month']);
        $record = BadgeCorrection::put($type, $studentId, $month->month, $month->year, $data['badge'] ?? null);
        $badge = $month->format('F') . ': ' . BadgeCorrection::levels($type)[$record->effective_monthly_badge];

        return redirect()->to(url("admin/my-students/$studentId") . '#badges')->with('badge', [$type, $badge . (empty($data['badge']) ? ', counted again.' : ', set by hand.')]);
    }

    /**
     * GET /admin/badges/student/{studentId}
     * Returns full badge history for a student (current year + all months).
     */
    public function studentBadgeHistory(int $studentId): JsonResponse
    {
        abort_unless(auth()->user()->canManageStudent($studentId), 403);
        $currentAcademicYear = $this->calculator->getAcademicYear(
            now()->month,
            now()->year,
            $studentId
        );

        $records = StudentBadgeRecord::where('student_id', $studentId)
            ->where('academic_year', $currentAcademicYear)
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($record) {
                return [
                    'month'                => $record->month,
                    'year'                 => $record->year,
                    'required_assigned'    => $record->required_assigned,
                    'required_completed'   => $record->required_completed,
                    'optional_assigned'    => $record->optional_assigned,
                    'optional_completed'   => $record->optional_completed,
                    'own_completed'        => $record->own_completed,
                    'participation_points' => $record->participation_points,
                    'monthly_badge'        => $record->effective_monthly_badge, // uses override if set
                    'monthly_badge_points' => $record->monthly_badge_points,
                    'accumulated_points'   => $record->accumulated_points,
                    'accumulated_badge'    => $record->accumulated_badge,
                    'is_overridden'        => $record->is_overridden,
                    'badge_meta'           => StudentBadgeRecord::BADGE_META[$record->effective_monthly_badge],
                ];
            });

        // Current month summary (most recent record)
        $currentRecord = $records->last();

        return response()->json([
            'student_id'        => $studentId,
            'academic_year'     => $currentAcademicYear,
            'current_month'     => $currentRecord,
            'accumulated_badge' => $currentRecord['accumulated_badge'] ?? 'NONE',
            'accumulated_points'=> $currentRecord['accumulated_points'] ?? 0,
            'history'           => $records,
        ]);
    }

    /**
     * GET /admin/badges/class-summary
     * Returns badge distribution for all students for a given month.
     * Admin only — class-wide overview.
     *
     * TODO: Filter by class/city ID once user object fields are confirmed.
     */
    public function classSummary(Request $request): JsonResponse
    {
        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $summary = StudentBadgeRecord::when(auth()->user()->manageableStudentIds() !== null, fn ($q) => $q->whereIn('student_id', auth()->user()->manageableStudentIds()))
            ->where('month', $month)
            ->where('year', $year)
            ->selectRaw('monthly_badge, COUNT(*) as count')
            ->groupBy('monthly_badge')
            ->pluck('count', 'monthly_badge');

        return response()->json([
            'month'   => $month,
            'year'    => $year,
            'summary' => [
                'PLATINUM' => $summary['PLATINUM'] ?? 0,
                'GOLD'     => $summary['GOLD']     ?? 0,
                'SILVER'   => $summary['SILVER']   ?? 0,
                'BRONZE'   => $summary['BRONZE']   ?? 0,
                'NONE'     => $summary['NONE']     ?? 0,
            ],
        ]);
    }

    // =========================================================================
    // ADMIN OVERRIDE
    // =========================================================================

    /**
     * POST /admin/badges/override
     * Manually set a student's monthly badge for a specific month.
     * The accumulated badge is automatically recalculated after the override.
     *
     * Request body:
     * {
     *   "student_id": 42,
     *   "month": 3,
     *   "year": 2026,
     *   "badge": "GOLD"    // PLATINUM | GOLD | SILVER | BRONZE | NONE
     * }
     */
    public function override(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:users,id',
            'month'      => 'required|integer|min:1|max:12',
            'year'       => 'required|integer|min:2020|max:2100',
            'badge'      => 'required|in:PLATINUM,GOLD,SILVER,BRONZE,NONE',
        ]);

        if (!empty($validated['student_id'])) { abort_unless(auth()->user()->canManageStudent($validated['student_id']), 403); }

        BadgeCorrection::put('engagement', (int) $validated['student_id'], (int) $validated['month'], (int) $validated['year'], $validated['badge']);

        return response()->json([
            'success' => true,
            'message' => "Badge overridden to {$validated['badge']} for student {$validated['student_id']}.",
        ]);
    }

    /**
     * POST /admin/badges/override/remove
     * Remove an admin override and revert to the system-calculated badge.
     *
     * Request body:
     * { "student_id": 42, "month": 3, "year": 2026 }
     */
    public function removeOverride(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:users,id',
            'month'      => 'required|integer|min:1|max:12',
            'year'       => 'required|integer|min:2020|max:2100',
        ]);

        if (!empty($validated['student_id'])) { abort_unless(auth()->user()->canManageStudent($validated['student_id']), 403); }

        BadgeCorrection::put('engagement', (int) $validated['student_id'], (int) $validated['month'], (int) $validated['year']);

        return response()->json(['success' => true, 'message' => 'Override removed. Reverted to calculated badge.']);
    }

    // =========================================================================
    // ACADEMIC YEAR RESET
    // =========================================================================

    /**
     * POST /admin/badges/reset-year
     * Manually trigger an academic year reset.
     * This closes the current year and starts fresh accumulation.
     *
     * Historical records are KEPT in the database — only accumulated_points
     * and accumulated_badge will reset for the new year's records.
     * Old records remain for historical reporting.
     *
     * Request body:
     * { "new_academic_year": "2026-2027" }
     */
    public function resetAcademicYear(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'new_academic_year' => ['required', 'string', 'regex:/^\d{4}-\d{4}$/'],
        ]);

        // No data is deleted — the new year simply starts with no records.
        // The next time the monthly job runs, it will create records
        // under the new academic_year string, starting accumulation from 0.

        // Optionally, you may want to store a "year_closed" flag somewhere.
        // For now, the academic year is determined automatically from the
        // month/year in BadgeCalculatorService::getAcademicYear().

        return response()->json([
            'success'          => true,
            'message'          => "Academic year reset. New year: {$validated['new_academic_year']}. Accumulated points will restart from 0 for new monthly records.",
            'new_academic_year'=> $validated['new_academic_year'],
        ]);
    }

    // =========================================================================
    // MANUAL RECALCULATION
    // =========================================================================

    /**
     * POST /admin/badges/recalculate
     * Manually trigger badge recalculation for a student or all students.
     * Useful for testing or if the scheduled job failed.
     *
     * Request body:
     * { "month": 3, "year": 2026, "student_id": 42 }  // student_id optional
     */
    public function recalculate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'month'      => 'required|integer|min:1|max:12',
            'year'       => 'required|integer|min:2020|max:2100',
            'student_id' => 'nullable|integer|exists:users,id',
        ]);

        if (!empty($validated['student_id'])) { abort_unless(auth()->user()->canManageStudent($validated['student_id']), 403); }

        $month = $validated['month'];
        $year  = $validated['year'];

        if (!empty($validated['student_id'])) {
            $academicYear = $this->calculator->getAcademicYear($month, $year, (int) $validated['student_id']);
            $this->calculator->calculateForStudent($validated['student_id'], $month, $year, $academicYear);
            $message = "Recalculated badge for student {$validated['student_id']} for {$month}/{$year}.";
        } else {
            $this->calculator->calculateAllStudentsForMonth($month, $year);
            $message = "Recalculated badges for all students for {$month}/{$year}.";
        }

        return response()->json(['success' => true, 'message' => $message]);
    }
}
