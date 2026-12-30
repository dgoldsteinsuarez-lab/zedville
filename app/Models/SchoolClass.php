<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use App\Services\SchoolCalendar;
use App\Services\SpendingAutomation;
use App\Support\ClassLabel;
use App\Support\LanguageLevel;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A single Class (e.g. "8A") — its own Tutor(s) and its own student roster.
 * Table `classes`. Was formerly (confusingly) the `Grade` model, before the
 * real Grade/Class split: a Grade (e.g. "Grade 8") can contain several of
 * these Classes, each with a different Tutor, sharing the Grade's
 * curriculum/Level. See `App\Models\Grade` for the parent entity.
 */
class SchoolClass extends Model
{
    use OfASchool;

    public const REACH = ['sid' => 'school'];

    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'spending4', // low | high: which Spending 4 the class gets (App\Services\WantsPlanService)
        'referendum_as', // optional | required | none: how it has its referendums (App\Services\ReferendumActivity)
        // the month it started the Intermediate (App\Services\IntermediateClassService)
        'intermediate_started_on',
        'sid',
        'name',
        'classCode',
        'section',
        'description',
        'grade_id',
        'first_month', // "2027-02": it began in Zedville in the middle of its school year (App\Models\SchoolMonthSetting)
        'status',
        'language_mode',
        'default_language',
        'language_level',
        'created_at',
        'updated_at',
    ];

    protected $casts = ['intermediate_started_on' => 'date'];

    protected static function booted()
    {
        static::deleted(fn (self $class) => SchoolHoliday::where('class_id', $class->id)->delete());
        // its texts get simple or stop being so: the months of its automation that haven't begun go with them
        static::updated(function (self $class) {
            if ($class->wasChanged('language_level') && LanguageLevel::isSimple($class->getOriginal('language_level')) !== $class->readsSimply()) {
                SpendingAutomation::followLanguage($class);
            }
        });
    }

    /** Whether it reads in simple words or mixed with English: it practises the language too. */
    public function readsSimply(): bool
    {
        return LanguageLevel::isSimple($this->language_level);
    }

    /** With its grade, «Grade 9 · 9A»: how the Admin names it (App\Support\ClassLabel). */
    public function getFullNameAttribute(): string
    {
        return ClassLabel::make($this->grade?->name, $this->name);
    }

    /** For a sentence: «9A», which already says its grade, or «Grade 7 · A». */
    public function getShortNameAttribute(): string
    {
        return ClassLabel::short($this->grade?->name, $this->name);
    }

    /** A free six-digit class code, the one students write when they sign up. */
    public static function newCode(): string
    {
        do {
            $code = (string) random_int(100000, 999999);
        } while (self::anywhere()->where('classCode', $code)->exists());

        return $code;
    }

    /** Its Month 1: a month in the middle of its school year, or with the year (null, the year's own first month, or one between two school years). Not saved yet. */
    public function beginIn(?Carbon $first): self
    {
        $number = $first ? SchoolYear::courseMonth(SchoolYear::startMonth($this->grade, $this->sid), $first) : 1;
        $this->first_month = $number > 1 && $number <= SchoolCalendar::monthsInYear($this->grade, $this->sid) ? $first->format('Y-m') : null;

        return $this;
    }

    /** Where its students make their accounts, with the code already written: all the school has to send them. */
    public function joinLink(): string
    {
        return route('register', ['code' => $this->classCode]);
    }

    /** Students of this class (they point at it through users.grade). */
    public function students()
    {
        return $this->hasMany(User::class, 'grade')->where('role', 4);
    }

    /** The Grade this Class belongs to — carries the shared curriculum/Level. */
    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function tutors()
    {
        return $this->belongsToMany(User::class, 'class_tutor', 'class_id', 'user_id');
    }
}
