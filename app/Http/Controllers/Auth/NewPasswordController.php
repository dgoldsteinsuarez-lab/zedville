<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/** The new password, from the link in the e-mail or after the tutor's click (PasswordResetLinkController). */
class NewPasswordController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['token' => $request->route('token'), 'email' => old('email', $request->query('email'))]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', Rules\Password::defaults()],
        ], ['password.*' => __('login.reset.short'), 'email.*' => __('login.reset.bad_email')]);

        // a link from before somebody was a Super Admin: only the Owner gives them a password
        abort_if((bool) User::where('email', $request->email)->first()?->isLimited(), 403);

        $status = Password::reset($request->only('email', 'password', 'token'), function (User $user) use ($request) {
            $user->forceFill([
                'password' => Hash::make($request->password),
                'remember_token' => Str::random(60),
                'must_change_password' => false, // a temporary one is no longer in use
            ])->save();

            event(new PasswordReset($user));
        });

        // writing it once more to log in helps to remember it, and lets the browser save it
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->withInput($request->only('email'))->with('password_saved', true)
            : redirect()->route('password.request')->withInput($request->only('email'))->withErrors(['email' => __('login.reset.link_over')]);
    }
}
