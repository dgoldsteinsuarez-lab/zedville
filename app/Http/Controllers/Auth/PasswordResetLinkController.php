<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\MailSender;
use App\Models\PasswordHelp;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * "Forgot password?" on the log-in page: the student gets back in without the school (Daniel, 2026-12-26: "quiero que
 * la escuela haga el mínimo trabajo posible"). A link by e-mail, when Zedville has a mailbox to send it from
 * (App\Models\MailSender) and the student has one to read it; if not, or if it doesn't arrive, a number on the
 * screen that the tutor answers with one click (App\Models\PasswordHelp). What this browser has asked for is in its session.
 * A Super Admin gets neither: only the Owner gives them a password (Daniel, 2026-12-30: Admin\SuperAdminController::password).
 */
class PasswordResetLinkController extends Controller
{
    private const SESSION = 'forgot';

    public function create(Request $request): View
    {
        return view('auth.forgot-password', ['email' => old('email', $request->query('email'))]);
    }

    public function store(Request $request): RedirectResponse
    {
        $email = Str::lower(trim((string) $request->input('email')));
        $refuse = fn (string $why) => back()->withInput($request->only('email'))->withErrors(['email' => __('login.reset.' . $why)]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $refuse('bad_email');
        }
        // for each account, not for each school: a whole class comes from the same address
        if (RateLimiter::tooManyAttempts($key = 'forgot|' . $email, 6)) {
            return $refuse('too_many');
        }
        RateLimiter::hit($key, 600);
        if (!$user = User::where('email', $email)->first()) {
            return $refuse('no_account');
        }

        $sent = !$user->isLimited() && MailSender::reaches($user->email, $user) && $this->send($user);
        session([self::SESSION => ['email' => $user->email, 'sent' => $sent]]);

        return $sent || !$user->isStudent() ? redirect()->route('password.sent') : $this->ask($request);
    }

    /** Look at your e-mail - or, for the staff without one, whom to write to. */
    public function sent(): View|RedirectResponse
    {
        [$user, $sent] = [$this->user(), (bool) session(self::SESSION . '.sent')];

        return $user ? view('auth.forgot-sent', ['email' => $user->email, 'sent' => $sent, 'student' => $user->isStudent(), 'superAdmin' => $user->isLimited()])
            : redirect()->route('password.request');
    }

    /** The number for the tutor: when there is no e-mail, when it doesn't arrive, and again when the number is over. */
    public function ask(Request $request): RedirectResponse
    {
        $user = $this->user();
        if (!$user || !$user->isStudent()) {
            return redirect()->route('password.request');
        }
        [$help, $secret] = PasswordHelp::ask($user);
        session([self::SESSION . '.help' => $help->id, self::SESSION . '.secret' => $secret]);

        return redirect()->route('password.wait');
    }

    public function wait(): View|RedirectResponse
    {
        $help = $this->help();

        return match ($help?->state()) {
            null => redirect()->route('password.request'),
            PasswordHelp::APPROVED => redirect()->route('password.enter'),
            default => view('auth.forgot-wait', ['help' => $help, 'state' => $help->state()]),
        };
    }

    /** Asked by the waiting page every few seconds. */
    public function state(): JsonResponse
    {
        return response()->json(['state' => $this->help()?->state() ?? PasswordHelp::OVER]);
    }

    /** The tutor has said yes: this browser goes on to choose the new password. Once. */
    public function enter(): RedirectResponse
    {
        $help = $this->help();
        if (!$help || !$help->student || $help->state() !== PasswordHelp::APPROVED) {
            return redirect()->route('password.wait');
        }
        $help->update(['used_at' => now()]);
        session()->forget(self::SESSION);

        return redirect()->route('password.reset', ['token' => Password::broker()->createToken($help->student), 'email' => $help->student->email]);
    }

    private function user(): ?User
    {
        return ($email = session(self::SESSION . '.email')) ? User::where('email', $email)->first() : null;
    }

    private function help(): ?PasswordHelp
    {
        return PasswordHelp::ofBrowser(session(self::SESSION . '.help'), session(self::SESSION . '.secret'));
    }

    /** The link by e-mail; asked again within a minute, the one already sent. False when it can't be sent. */
    private function send(User $user): bool
    {
        try {
            return in_array(Password::sendResetLink(['email' => $user->email]), [Password::RESET_LINK_SENT, Password::RESET_THROTTLED], true);
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
