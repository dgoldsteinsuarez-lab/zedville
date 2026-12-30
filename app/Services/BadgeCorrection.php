<?php

namespace App\Services;

use App\Models\FinheroBadgeRecord;
use App\Models\StudentBadgeRecord;
use Illuminate\Database\Eloquent\Model;

/**
 * Putting a month's badge right (Admin > Students > Open > What this student has done): after an activity given late, or any other
 * mistake, the month is counted again with everything done until now, or its badge is set by hand. The year's points follow.
 */
class BadgeCorrection
{
    /** the badge => its records and who counts it */
    public const TYPES = [
        'engagement' => [StudentBadgeRecord::class, BadgeCalculatorService::class],
        'finhero' => [FinheroBadgeRecord::class, FinheroBadgeCalculatorService::class],
    ];

    /** @param string|null $badge null: as Zedville counts it */
    public static function put(string $type, int $studentId, int $month, int $year, ?string $badge = null): Model
    {
        [$model, $calculator] = self::TYPES[$type];
        $calculator = app($calculator);
        $record = $calculator->calculateForStudent($studentId, $month, $year);
        $record->update(['is_overridden' => $badge !== null, 'override_badge' => $badge, 'overridden_at' => $badge !== null ? now() : null]);

        $points = 0;
        foreach ($model::forStudent($studentId)->forYear($record->academic_year)->orderBy('year')->orderBy('month')->get() as $one) {
            $points += self::points($one);
            $one->update(['accumulated_points' => $points, 'accumulated_badge' => $calculator->determineAccumulatedBadge($points)]);
        }

        return $record->fresh();
    }

    /** What a month gives to the year: the points of the badge set by hand, or of the one counted. */
    public static function points(Model $record): int
    {
        return $record->is_overridden && $record->override_badge ? $record::BADGE_POINTS[$record->override_badge] : (int) $record->monthly_badge_points;
    }

    /** The levels of a badge, the best first: PLATINUM => Platinum. */
    public static function levels(string $type): array
    {
        return array_map(fn ($meta) => $meta['label'] ?? $meta['label_en'], self::TYPES[$type][0]::BADGE_META);
    }
}
