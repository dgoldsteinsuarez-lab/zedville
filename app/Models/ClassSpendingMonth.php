<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * One month of a class's automation: its Spending activity, Spending 4 and donation (App\Services\SpendingAutomation),
 * and its other activities, `others`: code => required|optional (App\Services\AutomationActivities).
 */
class ClassSpendingMonth extends Model
{
    protected $fillable = ['class_id', 'month', 'plan', 'activity_id', 'spending4', 'npo_id', 'others', 'applied_at', 'created_by'];

    protected $casts = ['applied_at' => 'datetime', 'plan' => 'integer', 'others' => 'array'];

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
