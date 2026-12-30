<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

/** Some days without class in a whole school, or in one of its grades (grade_id) or classes (class_id): "Winter holidays" from its first day to its last one (App\Services\SchoolCalendar). */
class SchoolHoliday extends Model
{
    use OfASchool;

    public const REACH = ['school_id' => 'school'];

    protected $fillable = ['school_id', 'grade_id', 'class_id', 'name', 'start_date', 'end_date', 'created_by'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /** Who has them: "Whole school", "Grade 7" or "7 A". */
    public function whose(): string
    {
        return match (true) {
            (bool) $this->class_id => trim(optional($this->schoolClass?->grade)->name . ' ' . optional($this->schoolClass)->name),
            (bool) $this->grade_id => (string) optional($this->grade)->name,
            default => 'Whole school',
        };
    }

    public function school()
    {
        return $this->belongsTo(SchoolDomain::class, 'school_id');
    }
}
