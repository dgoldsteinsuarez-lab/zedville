<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolDomain extends Model
{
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
    ];

    protected $casts = ['investments' => 'boolean'];

}

