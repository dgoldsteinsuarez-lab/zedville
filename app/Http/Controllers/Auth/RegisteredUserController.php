<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Mailbox;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * A new account. The students make their own, so the school only has to send each class its link (SchoolClass::joinLink,
 * 2026-12-26: "quiero que la escuela haga el mínimo trabajo posible"): the e-mail's domain says the school and the
 * code the class. In the visitor's language (SetGuestLocale).
 */
class RegisteredUserController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.register', ['code' => old('classCode', $request->query('code'))]);
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        // An admin may have already created this student's account (real
        // name + a shared temporary password, no nickname set yet - see
        // AdminStudentController::add_student()). If so, this submission
        // is the student CLAIMING that account (setting their own nickname
        // + password), not creating a new one - a nickname is the signal
        // an account has already been claimed, since add_student() never
        // sets one. Daniel, 2026-10-19.
        $staged = User::where('email', $request->email)
            ->where('role', User::ROLE_STUDENT)
            ->whereNull('nickname')
            ->first();

        if ($staged) {
            return $this->claimStagedAccount($request, $staged);
        }

        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'nickname' => self::nicknameRule(),
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'classCode' => ['required', 'string'],
            'password' => ['required', 'string', Rules\Password::defaults()],
        ], self::messages());

        if (!$school = SchoolDomain::where('school_domain', Str::after($request->email, '@'))->first()) {
            return $this->refuse('email', 'not_school');
        }
        // The class must belong to the same school as the email domain; otherwise a
        // student of school A could join (or probe) a class of school B.
        if (!$class = $this->classOf($request->classCode, $school->id)) {
            return $this->refuse('classCode', 'bad_code');
        }

        $user = User::create([
            'sid' => $school->id,
            'name' => $request->name,
            'nickname' => $request->nickname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'citizenId' => User::nextCitizenId(),
            'role' => User::ROLE_STUDENT,
            'avatar' => random_int(1, 9),
            'grade' => $class->id, // Store class ID
        ]);

        event(new Registered($user));

        return $this->done($request, $user);
    }

    /**
     * A student finishing an account an admin already created for them
     * (real name + a shared temporary password set via
     * AdminStudentController::add_student()). Requires the current
     * (admin-given) password as proof - the class code and new password
     * alone aren't enough, since the class code and the shared starting
     * password are both known to every student in the class, not just the
     * account owner.
     */
    private function claimStagedAccount(Request $request, User $staged): RedirectResponse
    {
        $request->validate([
            'nickname' => self::nicknameRule(),
            'classCode' => ['required', 'string'],
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', Rules\Password::defaults()],
        ], self::messages());

        if (!Hash::check($request->current_password, $staged->password)) {
            return $this->refuse('current_password', 'wrong_given');
        }
        // The class must belong to the same school this account was
        // already created under - never re-derived from the email, since
        // the account's sid is already fixed by the admin.
        if (!$class = $this->classOf($request->classCode, $staged->sid)) {
            return $this->refuse('classCode', 'bad_code');
        }
        if ($staged->grade && (int) $staged->grade !== $class->id) {
            return $this->refuse('classCode', 'other_class');
        }

        $staged->nickname = $request->nickname;
        $staged->password = Hash::make($request->password);
        $staged->grade = $class->id;
        $staged->save();

        return $this->done($request, $staged);
    }

    /** Single word only, so nobody enters a full name (first + family name): public views show this, never 'name'. */
    private static function nicknameRule(): array
    {
        return ['required', 'string', 'min:2', 'max:15', 'regex:/^\S+$/'];
    }

    /** What went wrong, under each field, in the visitor's language. */
    private static function messages(): array
    {
        $say = fn (string $key) => __('login.register.' . $key);

        return [
            'name.*' => $say('bad_name'), 'nickname.*' => $say('bad_nickname'), 'classCode.*' => $say('bad_code'),
            'email.unique' => $say('taken'), 'email.*' => __('login.reset.bad_email'),
            'password.*' => __('login.reset.short'), 'current_password.*' => $say('need_given'),
        ];
    }

    private function refuse(string $field, string $why): RedirectResponse
    {
        return back()->withErrors([$field => __('login.register.' . $why)])->withInput(request()->except('password', 'current_password'));
    }

    private function classOf(string $code, int|string $school): ?SchoolClass
    {
        return SchoolClass::where('classCode', trim($code))->where('sid', (string) $school)->first();
    }

    /** The welcome in the student's mailbox, and on to the log-in page: writing the password once more helps to remember it. */
    private function done(Request $request, User $user): RedirectResponse
    {
        $zone = $request->input('timezone');
        $now = Carbon::now(in_array($zone, timezone_identifiers_list(), true) ? $zone : 'UTC')->format('Y-m-d H:i:s');
        Mailbox::create([
            'student_id' => $user->id,
            'subject' => 'Welcome to Zedville, ' . ($user->nickname ?: $user->name) . '!',
            'content' => view('mailbox_templates.welcome', ['user' => $user])->render(),
            'type' => 'primary',
            'template' => 'welcome',   // shown in the reader's language (Mailbox model)
            'read' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->route('login')->withInput($request->only('email'))->with('success', true);
    }
}
