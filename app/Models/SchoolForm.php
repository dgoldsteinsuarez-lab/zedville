<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use App\Support\AutomationCourses;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * The form a school fills in before it starts with Zedville (Daniel, 2026-12-25), behind a private link: about
 * the school and, for each class, its level, its minutes a month and its language. The Super Admin makes the
 * link, reads the answers and creates the school from them (Admin > Schools and classes > School forms, App\Services\SchoolSetup).
 */
class SchoolForm extends Model
{
    use OfASchool;

    /** Until it has a school, a form is of whoever made the link; from then on, of whoever looks after the school. */
    public const REACH = ['school_id' => 'school', 'created_by' => 'mine'];

    protected static function within(Builder $query, array $schools): void
    {
        $query->whereIn('school_forms.school_id', $schools)
            ->orWhere(fn ($q) => $q->whereNull('school_forms.school_id')->where('school_forms.created_by', Auth::id()));
    }

    /** The levels a class can ask for => their order (grade_levels.sort_order). */
    public const LEVELS = ['junior' => 1, 'rookie' => 2, 'intermediate' => 3, 'advance' => 4, 'economist' => 5];

    /** The ages each level is for, as on the home page (lang login.levels). */
    public const AGES = ['junior' => [12, 14], 'rookie' => [14, 15], 'intermediate' => [15, 16], 'advance' => [16, 17], 'economist' => [17, 18]];

    /** How long a class stays in the Rookie => its course in the automation. */
    public const YEARS = ['one' => AutomationCourses::ONLY, 'two' => AutomationCourses::FIRST, 'second' => AutomationCourses::PISA];

    /** With only one Rookie year, the minutes a month that leave time for everything PISA asks (App\Support\AutomationCourses). */
    public const PISA_MINUTES = 45;

    protected $fillable = ['token', 'name', 'language', 'answers', 'sent_at', 'closed_at', 'school_id', 'created_by'];

    protected $casts = ['answers' => 'array', 'sent_at' => 'datetime', 'closed_at' => 'datetime'];

    public static function start(string $name, string $language, ?int $by = null): self
    {
        return self::create(['token' => Str::random(40), 'name' => $name, 'language' => $language, 'created_by' => $by]);
    }

    public function school()
    {
        return $this->belongsTo(SchoolDomain::class, 'school_id');
    }

    /** The answers have arrived and the school isn't created yet: something for the Super Admin to do. */
    public function scopeToSetUp($query)
    {
        return $query->whereNotNull('sent_at')->whereNull('school_id')->whereNull('closed_at');
    }

    /** ready: the school is created; closed: the link doesn't work; answered; waiting. */
    public function state(): string
    {
        return $this->school_id ? 'ready' : ($this->closed_at ? 'closed' : ($this->sent_at ? 'answered' : 'waiting'));
    }

    /** The school can still write in it. */
    public function isOpen(): bool
    {
        return in_array($this->state(), ['waiting', 'answered'], true);
    }

    public function link(): string
    {
        return route('school-form.show', $this->token);
    }

    /** What to send to the school with the link, in the form's language. */
    public function message(): string
    {
        return __('school_form.message', ['link' => $this->link()], $this->language);
    }

    /** One Rookie year with too little time to prepare for PISA: the form, the answers and the Super Admin say so. */
    public static function shortOfTime(array $class): bool
    {
        return ($class['level'] ?? '') === 'rookie' && ($class['years'] ?? '') === 'one' && (int) ($class['minutes'] ?? 0) < self::PISA_MINUTES;
    }

    /** @return array<int, array<string, mixed>> */
    public function classes(): array
    {
        return array_values($this->answers['classes'] ?? []);
    }
}
