<?php

namespace App\Models;

use App\Support\FinheroTaskCatalog;
use Illuminate\Database\Eloquent\Model;

/**
 * One row per activity_key: the global default point value (and, for task
 * activities, default salary) that applies across every school unless a
 * specific finhero_activity_registry row explicitly overrides it.
 */
class FinheroActivityDefault extends Model
{
    protected $table = 'finhero_activity_defaults';

    protected $fillable = [
        'activity_key',
        'activity_name',
        'type',
        'max_points',
        'salary',
    ];

    /**
     * task => the salary in its exercise, the same for every school: the one written here or, without one, the city's.
     *
     * @return array<string, float>
     */
    public static function salaries(): array
    {
        $written = self::whereIn('activity_key', FinheroTaskCatalog::WITH_SALARY)->pluck('salary', 'activity_key');

        return collect(FinheroTaskCatalog::WITH_SALARY)
            ->mapWithKeys(fn ($task) => [$task => (float) (($written[$task] ?? null) ?: CitySalary::of())])->all();
    }
}
