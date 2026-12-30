<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * The quote of the city, proposed by its students and chosen by their Tutor: one for each Grade. The city's name can't be changed
 * any more (Daniel, 2026-12-30): every text of Zedville says «Zedville».
 */
class CityProposal extends Model
{
    use OfASchool;

    public const REACH = ['sid' => 'school'];

    /** The longest one: it fits in one line of the Dashboard and on the sign beside the City Map. */
    public const LONGEST = 140;

    protected $table = 'city_proposals';

    protected $fillable = [
        'sid',
        'grade_id',
        'type',
        'value',
        'proposed_by',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    /** Whose proposals someone of the Admin sees and answers: a tutor, those of every Grade they have a class in. */
    public function scopeSeenBy($query, User $user)
    {
        return match (true) {
            $user->isSuperAdmin() => $query,
            $user->isSchoolAdmin() => $query->where('sid', $user->sid),
            $user->isTutor() => $query->whereIn('grade_id', $user->tutoredClasses()->pluck('classes.grade_id')->filter()->unique()),
            default => $query->whereRaw('1 = 0'),
        };
    }

    public function proposer()
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    /** The one a Grade reads now: the last one approved. Always of the whole Grade, never of a class or of the school. */
    public static function current($gradeId): ?self
    {
        return $gradeId ? static::with('proposer:id,nickname')->where('grade_id', $gradeId)->where('status', 'approved')->latest('reviewed_at')->latest('id')->first() : null;
    }

    /**
     * What a student reads on the Dashboard, beside the City Map and in City Hall (Daniel, 2026-12-30: «City Quote is ok, but where do
     * you put it? … several?»): the quote of their Grade with the nickname of who proposed it, or Zedville's own.
     */
    public static function quote(?User $user): object
    {
        $chosen = self::current($user?->gradeRelation?->grade_id);

        return (object) [
            'text' => $chosen ? $chosen->value : __('cityhall.default_quote'),
            'credit' => $chosen ? ($chosen->proposer?->nickname ? __('cityhall.quote_by', ['name' => $chosen->proposer->nickname]) : null) : 'John C. Maxwell',
        ];
    }

    /** What a student has written, without the quotation marks: each language puts its own (cityhall.quoted). */
    public static function clean(string $text): string
    {
        return Str::squish(preg_replace('/^[\s"“”„«»]+|[\s"“”„«»]+$/u', '', $text));
    }
}
