<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use App\Support\ReferendumCatalogue;
use Illuminate\Database\Eloquent\Model;

/**
 * A question students vote on in the Civic Chamber: Zedville's own (`key`, App\Support\ReferendumCatalogue,
 * opened by App\Services\CityReferendums) or a tutor's. It opens and closes by itself on its dates; its
 * result is only told once it has closed, and nobody ever sees who voted what.
 */
class Referendum extends Model
{
    use OfASchool;

    public const REACH = ['sid' => 'school', 'class_id' => 'class'];

    protected $table = 'referendums';

    protected $fillable = ['key', 'question', 'description', 'yes_text', 'no_text', 'status', 'start_date', 'end_date', 'created_by', 'sid', 'class_id', 'grade_id', 'activity_as'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    /** What a referendum is today, whatever its status says: its dates open and close it. */
    public const SKIPPED = 'skipped'; // taken out by the tutor
    public const SOON = 'soon';
    public const OPEN = 'open';
    public const CLOSED = 'closed';

    // ── Who sees it, and when ───────────────────────────────────────

    /**
     * Referendums a given student may see/vote on: same school, and one of —
     * their own Class, their whole Grade, or school-wide (all null).
     */
    public function scopeVisibleToStudent($query, $student)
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

    public function scopeOpenNow($query)
    {
        return $query->where('status', 'open')
            ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', today()->toDateString()))
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', today()->toDateString()));
    }

    /** Closed by hand, or its last day has passed. */
    public function scopeOver($query)
    {
        return $query->where(fn ($q) => $q->where('status', 'closed')
            ->orWhere(fn ($q) => $q->where('status', 'open')->where('end_date', '<', today()->toDateString())));
    }

    public function state(): string
    {
        return match (true) {
            $this->status === 'skipped' => self::SKIPPED,
            $this->status === 'closed', $this->end_date && $this->end_date->lt(today()) => self::CLOSED,
            $this->start_date && $this->start_date->gt(today()) => self::SOON,
            default => self::OPEN,
        };
    }

    /** «Broken windows», the only one whose result is paid (App\Services\BrokenWindows). */
    public function changesMoney(): bool
    {
        return $this->key === \App\Services\BrokenWindows::KEY;
    }

    // ── What it says ────────────────────────────────────────────────

    /** One of Zedville's own. */
    public function isZedvilles(): bool
    {
        return ReferendumCatalogue::has($this->key);
    }

    /** The question, in the reader's language when it is one of Zedville's (or in $locale). */
    public function title(?string $locale = null): string
    {
        return $this->isZedvilles() ? ReferendumCatalogue::text($this->key, $locale)['q'] : (string) $this->question;
    }

    /** How things are today: what the ballot says besides the question - a tutor's explanation in their own words. */
    public function situation(): ?string
    {
        return ($this->isZedvilles() ? ReferendumCatalogue::text($this->key)['now'] : $this->description) ?: null;
    }

    /**
     * What is read after voting: with a Yes and with a No, [what is won, what it costs] - or the tutor's
     * own words in one text - and the real place that tried it. Empty when a tutor wrote nothing.
     *
     * @return array{yes?: string[], no?: string[], real?: array}
     */
    public function consequences(): array
    {
        if ($this->isZedvilles()) {
            $text = ReferendumCatalogue::text($this->key);

            return ['yes' => $text['yes'], 'no' => $text['no'],
                'real' => ['where' => $text['where'], 'lines' => $text['real'], 'source' => ReferendumCatalogue::source($this->key)]];
        }

        return array_filter(['yes' => array_filter([trim((string) $this->yes_text)]), 'no' => array_filter([trim((string) $this->no_text)])]);
    }

    // ── Its votes ───────────────────────────────────────────────────

    public function votes()
    {
        return $this->hasMany(ReferendumVote::class);
    }

    /**
     * The count, for a closed one. The result: 'yes', 'no', 'tie' or 'none' (nobody voted).
     *
     * @return array{yes: int, no: int, total: int, yes_pct: int, no_pct: int, result: string}
     */
    public function tally(): array
    {
        $count = $this->votes()->selectRaw('vote, count(*) as n')->groupBy('vote')->pluck('n', 'vote');
        [$yes, $no] = [(int) $count->get('yes', 0), (int) $count->get('no', 0)];
        $share = $yes + $no ? (int) round($yes / ($yes + $no) * 100) : 0;

        return ['yes' => $yes, 'no' => $no, 'total' => $yes + $no, 'yes_pct' => $share, 'no_pct' => $yes + $no ? 100 - $share : 0,
            'result' => $yes + $no === 0 ? 'none' : ($yes === $no ? 'tie' : ($yes > $no ? 'yes' : 'no'))];
    }

    /** The students who can vote on it. */
    public function voters()
    {
        return User::where('role', 4)->where('sid', $this->sid)
            ->when($this->class_id, fn ($q) => $q->where('grade', $this->class_id))
            ->when(!$this->class_id && $this->grade_id, fn ($q) => $q->whereIn('grade', SchoolClass::where('grade_id', $this->grade_id)->pluck('id')));
    }
}
