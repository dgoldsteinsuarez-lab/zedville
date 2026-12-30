<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * A student who has forgotten the password and can't get an e-mail asks the tutor to be let in (Daniel, 2026-12-26:
 * "quiero que la escuela haga el mínimo trabajo posible"). The student's screen shows a number; whoever teaches them
 * sees the same one in a notice, on any page of Zedville, and one click lets that browser choose a new password.
 * Only that one: it keeps a secret whose hash is here. Nobody gives, reads or writes down a password.
 */
class PasswordHelp extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    /** How long a request waits for the tutor, and how long the student has to go in after the click, in minutes. */
    public const MINUTES = 60;
    public const ENTER = 15;

    public const WAITING = 'waiting';
    public const APPROVED = 'approved';
    public const REFUSED = 'refused';
    public const OVER = 'over';

    protected $fillable = ['user_id', 'number', 'secret', 'approved_by', 'approved_at', 'refused_at', 'used_at', 'expires_at'];

    protected $hidden = ['secret'];

    protected $casts = ['number' => 'integer', 'approved_at' => 'datetime', 'refused_at' => 'datetime', 'used_at' => 'datetime', 'expires_at' => 'datetime'];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Still waiting for an answer. */
    public function scopeWaiting(Builder $query): void
    {
        $query->whereNull('approved_at')->whereNull('refused_at')->whereNull('used_at')->where('expires_at', '>', now());
    }

    /**
     * A student's new request, in place of the one before.
     *
     * @return array{0: self, 1: string} the request, and the secret for the browser that asks
     */
    public static function ask(User $student): array
    {
        self::where('user_id', $student->id)->waiting()->update(['expires_at' => now()]);
        // no two students of a school with the same number
        $taken = self::waiting()->whereHas('student', fn ($q) => $q->where('sid', $student->sid))->pluck('number');
        $free = collect(range(10, 99))->diff($taken);
        $secret = Str::random(48);

        return [self::create([
            'user_id' => $student->id, 'number' => ($free->isEmpty() ? collect(range(10, 99)) : $free)->random(),
            'secret' => self::hash($secret), 'expires_at' => now()->addMinutes(self::MINUTES),
        ]), $secret];
    }

    /** A browser's request, from what it kept when it asked; null when it isn't its own. */
    public static function ofBrowser(?int $id, ?string $secret): ?self
    {
        $help = $id && $secret ? self::find($id) : null;

        return $help && hash_equals($help->secret, self::hash($secret)) ? $help : null;
    }

    public function state(): string
    {
        return match (true) {
            $this->refused_at !== null => self::REFUSED,
            $this->used_at !== null, $this->expires_at->isPast() => self::OVER,
            $this->approved_at !== null => self::APPROVED,
            default => self::WAITING,
        };
    }

    /**
     * The requests someone of the staff can answer: a tutor's classes', a School Admin's school's. A Super Admin's are
     * those of the school they are managing and, of their other schools, the ones nobody else can answer; and so the
     * Owner's, of the schools without a Super Admin.
     */
    public static function waitingFor(User $staff): Collection
    {
        $waiting = self::waiting()->with('student.gradeRelation')->orderBy('id')->get()->filter(fn (self $help) => $help->student)->values();
        if ($waiting->isEmpty()) {
            return $waiting;
        }
        if ($staff->isSuperAdmin()) {
            return $waiting->filter(fn (self $help) => (string) $help->student->sid === (string) session('selected_school')
                || (!self::hasStaff($help->student) && !($staff->isOwner() && self::hasSuperAdmin($help->student))))->values();
        }

        return $waiting->whereIn('user_id', $staff->manageableStudentIds())->values();
    }

    /** The tutor's (or another of the staff's) answer. False when it was answered, or asked again, meanwhile. */
    public function answer(User $staff, bool $yes): bool
    {
        return (bool) self::whereKey($this->id)->waiting()->update($yes
            ? ['approved_by' => $staff->id, 'approved_at' => now(), 'expires_at' => now()->addMinutes(self::ENTER)]
            : ['approved_by' => $staff->id, 'refused_at' => now()]);
    }

    private static function hasStaff(User $student): bool
    {
        return User::where('role', User::ROLE_SCHOOL_ADMIN)->where('sid', $student->sid)->exists()
            || DB::table('class_tutor')->where('class_id', $student->grade)->exists();
    }

    private static function hasSuperAdmin(User $student): bool
    {
        return DB::table('school_domains')->where('id', (int) $student->sid)->whereNotNull('super_admin_id')->exists();
    }

    private static function hash(string $secret): string
    {
        return hash('sha256', $secret);
    }
}
