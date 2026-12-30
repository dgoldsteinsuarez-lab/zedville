<?php

namespace App\Services;

use App\Helpers\MailboxScheduler;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * How the students of a class get their accounts (Admin > Register students; Daniel, 2026-12-29: «en Admin es difícil entender
 * cómo se puede registrar un alumno ... hacerlo más sencillo para alguien que use el Admin sin conocerlo ... también con un
 * template para mandar a los alumnos o al colegio»). Three ways, the first one with the least work for the school:
 *
 *  - link: the class gets its link and everyone makes their own account; the code of the class is already in it.
 *  - code: the same page with the code written by hand, from the classroom's board.
 *  - made: the school makes the accounts from a list, and each student finishes theirs with the password they are given.
 *
 * The messages are ready to send in the four languages (lang/<locale>/registration.php).
 */
class StudentRegistration
{
    /** Accounts made at once. */
    public const MAX = 60;

    /** The classes this person may register students in: all of the chosen school's, or a tutor's own. */
    public static function classes(User $viewer): Collection
    {
        $query = $viewer->isTutor() ? $viewer->tutoredClasses() : SchoolClass::where('sid', (string) session('selected_school'));

        return $query->with('grade.level')->get()->each(fn ($class) => $class->classCode || $class->update(['classCode' => SchoolClass::newCode()]))
            ->sortBy([fn ($a, $b) => strnatcasecmp(optional($a->grade)->name . ' ' . $a->name, optional($b->grade)->name . ' ' . $b->name)])->values();
    }

    /** A school without addresses of its own has a made-up one (SchoolSetup): the students make theirs up too. */
    private static function madeUp(SchoolDomain $school): bool
    {
        return str_ends_with((string) $school->school_domain, '.zedville.com');
    }

    private static function say(string $key, string $locale, array $values = []): string
    {
        return __("registration.$key", $values, $locale);
    }

    private static function page(): string
    {
        return preg_replace('~^https?://~', '', route('register'));
    }

    /**
     * The message for the students of a class: 'link' or 'code'. Without a class, with a gap for its name and its link.
     *
     * @return array{subject: string, body: string}
     */
    public static function forStudents(SchoolDomain $school, ?SchoolClass $class, string $way, string $locale): array
    {
        $say = fn (string $key, array $values = []) => self::say($key, $locale, $values);
        $name = $class ? $class->short_name : $say('class_here');
        $code = $class ? $class->classCode : $say('code_here');
        $open = $way === 'code' ? $say('code', ['page' => self::page(), 'code' => $code]) : $say('link', ['link' => $class ? $class->joinLink() : $say('link_here')]);

        return ['subject' => $say('subject', ['class' => $name]), 'body' => implode("\n", [
            $say('hello', ['class' => $name]) . "\n", $open, $say(self::madeUp($school) ? 'who_made_up' : 'who', ['domain' => $school->school_domain]), $say('choose') . "\n",
            $way === 'code' ? Str::after($say('help'), "\n") : $say('help', ['code' => $code]),
        ])];
    }

    /** The message for a student whose account the school has made. */
    public static function forOne(SchoolClass $class, string $email, string $password, string $locale): string
    {
        $say = fn (string $key, array $values = []) => self::say($key, $locale, $values);

        return implode("\n", [
            $say('hello', ['class' => $class->short_name]) . "\n", $say('given_open', ['email' => $email, 'link' => $class->joinLink()]),
            $say('given_password', ['tick' => __('login.register.given', [], $locale), 'password' => $password]), $say('given_choose') . "\n", $say('help', ['code' => $class->classCode]),
        ]);
    }

    /**
     * The message for the school: every class with its link, and the text to send them.
     *
     * @return array{subject: string, body: string}
     */
    public static function forSchool(SchoolDomain $school, Collection $classes, string $locale): array
    {
        $say = fn (string $key, array $values = []) => self::say($key, $locale, $values);
        $one = $classes->count() === 1 ? $classes->first() : null;

        return ['subject' => $say('school_subject'), 'body' => $say('school', [
            'school' => $school->school_name,
            'classes' => $classes->map(fn ($class) => $say('school_line', ['class' => $class->short_name, 'link' => $class->joinLink(), 'code' => $class->classCode]))->implode("\n"),
            'address' => $say(self::madeUp($school) ? 'school_made_up' : 'school_address', ['domain' => $school->school_domain]),
            'message' => self::forStudents($school, $one, 'link', $locale)['body'],
        ])];
    }

    /** What the sheet for the board says, in the language of the class. */
    public static function sheet(SchoolClass $class, SchoolDomain $school): array
    {
        $locale = $class->default_language ?: 'en';
        $say = fn (string $key, array $values = []) => self::say($key, $locale, $values);

        return ['locale' => $locale, 'title' => $say('sheet'), 'print' => $say('sheet_print'), 'steps' => [
            [$say('sheet_open'), self::page()],
            [$say('sheet_code', ['class' => $class->short_name]), $class->classCode],
            [$say(self::madeUp($school) ? 'sheet_who_made_up' : 'sheet_who'), $say('sheet_ends') . ' @' . $school->school_domain],
            [$say('sheet_choose'), null],
        ]];
    }

    /**
     * Makes the accounts of a list, one student per line: a name and an e-mail, however they are separated (also pasted from
     * a spreadsheet). All of them or, with a line that isn't right, none.
     *
     * @return array<int, array{name: string, email: string, password: string}> with their passwords, to show once
     */
    public static function make(SchoolClass $class, SchoolDomain $school, string $list): array
    {
        $lines = collect(preg_split('/\R/u', $list))->map(fn ($line) => trim($line))->filter()->values();
        $wrong = [];
        $students = $lines->map(function (string $line, int $i) use ($school, &$wrong) {
            $n = $i + 1;
            if (!preg_match('/[^\s,;<>()"]+@[^\s,;<>()"]+/u', $line, $found)) {
                $wrong[] = "Line $n («{$line}») has no e-mail.";

                return null;
            }
            $email = Str::lower($found[0]);
            $name = trim(preg_replace('/\s+/u', ' ', str_replace([$found[0], ',', ';', '<', '>', '(', ')', '"'], ' ', $line)));
            if (Str::after($email, '@') !== Str::lower($school->school_domain) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $wrong[] = "Line $n: $email isn't an address of this school. They end in @{$school->school_domain}.";
            }

            return ['name' => Str::limit($name !== '' ? $name : Str::ucfirst(preg_split('/[._\d-]/', Str::before($email, '@'))[0] ?: Str::before($email, '@')), 250, ''), 'email' => $email];
        })->filter()->values();

        foreach ($students->pluck('email')->duplicates()->unique() as $email) {
            $wrong[] = "$email is there twice.";
        }
        foreach (User::anywhere()->whereIn('email', $students->pluck('email'))->pluck('email') as $email) {
            $wrong[] = "$email already has an account.";
        }
        if ($lines->isEmpty()) {
            $wrong[] = 'Write at least one student.';
        } elseif ($lines->count() > self::MAX) {
            $wrong[] = 'At most ' . self::MAX . ' students at once.';
        }
        if ($wrong) {
            throw ValidationException::withMessages(['students' => $wrong]);
        }

        return DB::transaction(fn () => $students->map(function (array $student) use ($class, $school) {
            $password = self::password();
            // no nickname: the sign-up page lets the student finish this account (Auth\RegisteredUserController)
            $user = User::create($student + [
                'sid' => $school->id, 'password' => Hash::make($password), 'citizenId' => User::nextCitizenId(),
                'role' => User::ROLE_STUDENT, 'avatar' => random_int(1, 9), 'grade' => $class->id,
            ]);
            MailboxScheduler::scheduleForEvent('registration', $user->id);

            return $student + ['password' => $password];
        })->all());
    }

    /** One that a child can copy from paper: four syllables and three figures, like "mitokasu482". */
    private static function password(): string
    {
        $pick = fn (string $letters) => $letters[random_int(0, strlen($letters) - 1)];

        return implode('', array_map(fn () => $pick('bdfgkmnprstvz') . $pick('aeiou'), range(1, 4))) . random_int(100, 999);
    }
}
