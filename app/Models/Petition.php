<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

class Petition extends Model
{
    use OfASchool;

    public const REACH = ['sid' => 'school', 'class_id' => 'class'];

    protected $table = 'petitions';

    protected $fillable = [

        'title',

        'description',

        'created_by',

        'sid',

        'class_id',

        'grade_id',

        'status',

        'tutor_feedback',

    ];

    /**
     * Petitions a student may see: same school, and one of —
     * their own Class (class_id match), their whole Grade (class_id null,
     * grade_id matches their Class's Grade), or school-wide/legacy (both null).
     */
    public function scopeInStudentScope($query, $student)
    {
        $gradeId = optional($student->gradeRelation)->grade_id;

        return $query->where('sid', $student->sid)
            ->where(function ($q) use ($student, $gradeId) {
                $q->where('class_id', $student->grade)
                    ->orWhere(function ($q2) use ($gradeId) {
                        $q2->whereNull('class_id')->where('grade_id', $gradeId);
                    })
                    ->orWhere(function ($q2) {
                        $q2->whereNull('class_id')->whereNull('grade_id');
                    });
            });
    }

    /**
     * Whose petitions someone of the Admin sees and answers: the Super Admin all, a School Admin their school's, a tutor those of
     * their classes and those for a whole grade in which they have a class (until 2026-12-30 no tutor saw these).
     */
    public function scopeSeenBy($query, User $user)
    {
        if ($user->isTutor()) {
            $classes = $user->tutoredClasses()->get(['classes.id', 'classes.grade_id']);

            return $query->where(fn ($q) => $q->whereIn('class_id', $classes->pluck('id'))
                ->orWhere(fn ($q) => $q->whereNull('class_id')->whereIn('grade_id', $classes->pluck('grade_id')->filter()->unique())));
        }

        return match (true) {
            $user->isSuperAdmin() => $query,
            $user->isSchoolAdmin() => $query->where('sid', $user->sid),
            default => $query->whereRaw('1 = 0'),
        };
    }

    /** Whom it is for: «Grade 8 · 8A», or «the whole Grade 8». */
    public function audience(): string
    {
        $grade = $this->grade->name ?? null;

        return $this->class_id ? \App\Support\ClassLabel::make($grade ?? $this->ofClass->grade->name ?? null, $this->ofClass->name ?? '—') : ($grade ? 'the whole ' . $grade : 'the whole school');
    }

    public function ofClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function signatures()
    {
        return $this->hasMany(PetitionSignature::class);
    }

    /**
     * The student who submitted this petition. The Tutor-facing views use
     * this; the public/student-facing civic-chamber view never does — only
     * the signature count is shown there.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function signatureCount()
    {
        return $this->signatures()->count();
    }

}