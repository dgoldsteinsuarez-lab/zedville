<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * One month of a class's automation: its Spending activity, Spending 4 and donation (App\Services\SpendingAutomation),
 * and its other activities, `others`: code => required|required-2|required-3|optional (App\Services\AutomationActivities).
 * `course` and `minutes` are the school year it is a month of and the class's time a month (App\Support\AutomationCourses);
 * `number`, which month of the course it is - none in the holidays -; `by_hand`, that an admin has changed it.
 */
class ClassSpendingMonth extends Model
{
    use OfASchool;

    public const REACH = ['class_id' => 'class'];

    protected $fillable = ['class_id', 'month', 'plan', 'number', 'activity_id', 'spending4', 'npo_id', 'others', 'course', 'minutes', 'applied_at', 'by_hand', 'created_by'];

    protected $casts = ['applied_at' => 'datetime', 'plan' => 'integer', 'number' => 'integer', 'minutes' => 'integer', 'by_hand' => 'boolean', 'others' => 'array'];

    protected $attributes = ['course' => 'first', 'minutes' => 30];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function npo()
    {
        return $this->belongsTo(Npo::class);
    }

    /** How many times a month the class comes in. */
    public function visits(): int
    {
        return \App\Support\AutomationCourses::VISITS[$this->minutes] ?? 1;
    }

    /** A month of holidays: the plan has nothing for it. */
    public function isHoliday(): bool
    {
        return !$this->number && !$this->activity_id && !$this->npo_id && !$this->others;
    }

    /** Its first day. */
    public function start(): Carbon
    {
        return Carbon::parse($this->month . '-01')->startOfDay();
    }

    public function isPast(): bool
    {
        return $this->month < now()->format('Y-m');
    }

    public function isNow(): bool
    {
        return $this->month === now()->format('Y-m');
    }
}
