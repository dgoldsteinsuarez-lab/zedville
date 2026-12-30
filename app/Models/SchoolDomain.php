<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use App\Support\Reach;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SchoolDomain extends Model
{
    use OfASchool;

    /** A Super Admin has the schools that say so in super_admin_id (App\Support\Reach). */
    public const REACH = ['id' => 'school'];

    /**
     * Who sees how the students say they feel. The school decides: the mood of a child can say something about their
     * health, so nobody in the school sees a student's unless the school has asked for it (App\Services\CityMood).
     */
    public const MOOD = [
        'off' => 'Never ask them',
        'class' => 'The class only sees percentages',
        'tutor' => "Tutors see each student's too",
    ];

    /** Under the choice, in Admin. */
    public const MOOD_HELP = "Percentages appear from 5 students. For the tutors to see each student's, the families have to accept in writing.";

    /** Under the switch of the investments, in Admin (App\Services\Investments). */
    public const INVESTMENTS_HELP = "Invented companies and gold, with Zedville's money. Off: nobody can invest, and whoever already has something can still sell it.";

    protected $table = 'school_domains';  // explicitly set table name

    protected $fillable = [
        'school_name',
        'school_code',
        'school_phone',
        'country_region',
        'timezone',
        'school_domain',
        'mood',
        'investments',
        'super_admin_id',
    ];

    protected $casts = ['investments' => 'boolean'];

    /** By name, as people read them: «School 9» before «School 10», «École» with the E. */
    public static function inOrder(Collection $schools): Collection
    {
        return $schools->sortBy(fn ($school) => Str::ascii($school->school_name) . ' ' . $school->school_name, SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    protected static function booted(): void
    {
        // the school a Super Admin makes is theirs
        static::creating(function (self $school) {
            if (Auth::hasUser() && Auth::user()->isLimited()) {
                $school->super_admin_id = Auth::id();
            }
        });
        static::saved(fn () => Reach::forget());
        static::deleted(fn () => Reach::forget());
    }

    /** Who looks after it; null: the Owner does (Daniel, 2026-12-30). */
    public function superAdmin()
    {
        return $this->belongsTo(User::class, 'super_admin_id');
    }

}

