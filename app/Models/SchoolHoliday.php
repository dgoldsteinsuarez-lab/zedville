<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Some days without class in a whole school, "Christmas" from its first day to its last one (App\Services\SchoolCalendar). */
class SchoolHoliday extends Model
{
    protected $fillable = ['school_id', 'name', 'start_date', 'end_date', 'created_by'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function school()
    {
        return $this->belongsTo(SchoolDomain::class, 'school_id');
    }
}
