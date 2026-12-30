<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, OfASchool;

    /** A Super Admin sees the people of their schools, and themself (App\Support\Reach). */
    public const REACH = ['sid' => 'school', 'id' => 'mine'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sid',
        'name',
        'nickname',
        'must_change_password',
        'email',
        'password',
        'citizenId',
        'avatar',
        'grade',
        'address',
        'mascot',
        'role',
        'loginTime',
        'password_changed_at',
        'autopilot_enabled',
        'anonymized_at',
        'preferred_language',
        // the tutor's choice for this student, null = as the class (App\Support\StudentLanguage)
        'tutor_language',
        'tutor_language_level',
        'welcome_seen_at',
        // a Super Admin's: when they promised to keep the students' data secret (Middleware\WithinReach)
        'promised_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'autopilot_enabled' => 'boolean',
        'anonymized_at' => 'datetime',
        'welcome_seen_at' => 'datetime',
        'promised_at' => 'datetime',
    ];

    /**
     * Classes this user tutors. Many-to-many — a Tutor may be assigned to more
     * than one class (school-configurable).
     */
    public function tutoredClasses()
    {
        return $this->belongsToMany(SchoolClass::class, 'class_tutor', 'user_id', 'class_id');
    }

    /** The schools a Super Admin looks after. The Owner has them all without being in any of them. */
    public function schools()
    {
        return $this->hasMany(SchoolDomain::class, 'super_admin_id');
    }

    /**
     * Ids of the students this admin-tier user may look at / act on:
     * Owner = all, Super Admin = their schools, School Admin = own school, Tutor = own classes.
     * Returns null for "no restriction" (the Owner).
     */
    public function manageableStudentIds()
    {
        if ($this->isOwner()) {
            return null;
        }
        $students = User::where('role', 4);
        if ($this->isSuperAdmin()) {
            return $students->whereIn('sid', $this->schools()->pluck('id')->map(fn ($id) => (string) $id))->pluck('id');
        }
        if ($this->isSchoolAdmin()) {
            return $students->where('sid', $this->sid)->pluck('id');
        }
        return $students->where('sid', $this->sid)
            ->whereIn('grade', $this->tutoredClasses()->pluck('classes.id'))
            ->pluck('id');
    }

    /**
     * The classes this person looks after: a tutor's own ones, a School Admin's school's, and a Super Admin's: those of the
     * school being managed or, with none chosen, of every school of theirs (App\Support\Reach).
     */
    public function classesInReach(): \Illuminate\Database\Eloquent\Builder
    {
        $school = $this->isSuperAdmin() ? session('selected_school') : $this->sid;

        return SchoolClass::query()
            ->when(!$this->isSuperAdmin() || $school, fn ($q) => $q->where('classes.sid', $school))
            ->when(!$this->isAdmin(), fn ($q) => $q->whereIn('classes.id', $this->tutoredClasses()->select('classes.id')));
    }

    /**
     * Ids of the students in the Admin's lists: the ones above and, while a school is open, only that school's. What is done to one
     * student goes by canManageStudent(): a notice can be about a school that isn't the open one. null = every student.
     */
    public function studentIdsShown()
    {
        $school = $this->isSuperAdmin() ? session('selected_school') : null;

        return $school ? User::where('role', 4)->where('sid', (string) $school)->pluck('id') : $this->manageableStudentIds();
    }

    public function canManageStudent($studentId): bool
    {
        // one question instead of the list of thousands of students
        if ($this->isLimited()) {
            return User::whereKey((int) $studentId)->where('role', 4)->whereIn('sid', $this->schools()->pluck('id')->map(fn ($id) => (string) $id))->exists();
        }
        $ids = $this->manageableStudentIds();
        return $ids === null || $ids->contains((int) $studentId);
    }

    /** The student's Class (legacy column name `grade` — it has always pointed at a Class, not a Grade). */
    public function gradeRelation()
    {
        return $this->belongsTo(\App\Models\SchoolClass::class, 'grade', 'id');
    }

    public function mascotRelation()
    {
        return $this->belongsTo(\App\Models\Mascot::class, 'mascot', 'id');
    }

    public function avatarRelation()
    {
        return $this->belongsTo(\App\Models\Avatar::class, 'avatar', 'id');
    }
    public function schoolRelation()
    {
        return $this->belongsTo(\App\Models\SchoolDomain::class, 'sid', 'id');
    }

    // ==========================================
    // AUTHORITATIVE ROLE CONSTANTS
    // ==========================================
    /** Whoever runs Zedville: every school, what is the same for all of them, and the Super Admins (Daniel, 2026-12-30). */
    const ROLE_OWNER        = 1;
    const ROLE_SCHOOL_ADMIN = 2;
    const ROLE_TUTOR        = 3;
    const ROLE_STUDENT      = 4;
    /** Looks after the schools the Owner gives them, up to twenty or so, and only those (App\Support\Reach). */
    const ROLE_SUPER_ADMIN  = 5;

    // ==========================================
    // ROLE HELPER METHODS
    // ==========================================

    /** Whoever runs Zedville. */
    public function isOwner(): bool
    {
        return (int) $this->role === self::ROLE_OWNER;
    }

    /**
     * Whoever looks after schools from outside them: a Super Admin, with theirs, and the Owner, with all of them. What only the
     * Owner may do asks isOwner(), or has the middleware role:owner.
     */
    public function isSuperAdmin(): bool
    {
        return in_array((int) $this->role, [self::ROLE_OWNER, self::ROLE_SUPER_ADMIN], true);
    }

    /** A Super Admin who isn't the Owner: only sees their schools (App\Support\Reach). */
    public function isLimited(): bool
    {
        return (int) $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * Check if user is School Admin (Scoped to their school)
     */
    public function isSchoolAdmin(): bool
    {
        return in_array($this->role, [2, '2']);
    }

    /**
     * Check if user is any Admin (the Owner, a Super Admin or a School Admin)
     */
    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->isSchoolAdmin();
    }

    /**
     * Check if user is Tutor
     */
    public function isTutor(): bool
    {
        return in_array($this->role, [3, '3', 'tutor']);
    }

    /**
     * Check if user is Staff (Admin or Tutor)
     */
    public function isAdminOrTutor(): bool
    {
        return $this->isAdmin() || $this->isTutor();
    }

    /** The link to choose a new password, in the language of the page it is asked from (App\Providers\AuthServiceProvider writes the e-mail). */
    public function sendPasswordResetNotification($token)
    {
        $this->notify((new \Illuminate\Auth\Notifications\ResetPassword($token))->locale(app()->getLocale()));
    }

    /** For a new staff account: shown once to whoever creates it, and changed at the first log-in (must_change_password). */
    public static function temporaryPassword(): string
    {
        return \Illuminate\Support\Str::random(10) . random_int(10, 99) . '!';
    }

    /**
     * The next free Citizen ID, "ZV-2026-0011". Counting students breaks as soon as one is deleted - it would
     * hand out an existing ID again - so it keeps going until the ID is unused.
     */
    public static function nextCitizenId(): string
    {
        $number = self::anywhere()->where('role', 4)->count() + 1;
        do {
            $id = 'ZV-' . now()->year . '-' . str_pad((string) $number++, 4, '0', STR_PAD_LEFT);
        } while (self::anywhere()->where('citizenId', $id)->exists());

        return $id;
    }

    /**
     * Check if user is Student
     */
    public function isStudent(): bool
    {
        return in_array($this->role, [4, '4', 'student']);
    }

    /**
     * Get readable role name
     */
    public function getRoleNameAttribute(): string
    {
        return match ((int) $this->role) {
            self::ROLE_OWNER        => 'Owner',
            self::ROLE_SUPER_ADMIN  => 'Super Admin',
            self::ROLE_SCHOOL_ADMIN => 'School Admin',
            self::ROLE_TUTOR        => 'Tutor',
            self::ROLE_STUDENT      => 'Student',
            default                 => 'Unknown',
        };
    }

    /**
     * The name students see - their own and their classmates': the nickname
     * they chose, or the account's name while there is none, as for an
     * account an admin created and the student never claimed (Daniel,
     * 2026-11-07: "put the name of the account where it is visible, in the
     * Good morning and maybe somewhere else").
     */
    public function getDisplayNameAttribute(): string
    {
        return (string) ($this->nickname ?: $this->name);
    }

    /**
     * Pseudonym Accessor (Uses existing citizenId without extra DB fields)
     * NOT CURRENTLY USED ANYWHERE (confirmed 2026-09-30). The 'nickname' column
     * and User::$nickname is the adopted student-facing identity going forward —
     * use that instead of this accessor in any new code.
     */
    public function getPseudonymAttribute(): string
    {
        if ($this->isStudent()) {
            return $this->citizenId ?? ('Citizen #' . $this->id);
        }
        return $this->name;
    }
}

