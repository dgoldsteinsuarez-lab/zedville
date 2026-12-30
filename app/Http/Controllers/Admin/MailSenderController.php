<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MailSender;
use App\Support\MailProblem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

/** Admin > E-mails > The mailbox: the mailbox Zedville sends its e-mails from (App\Models\MailSender). Super Admin only. */
class MailSenderController extends Controller
{
    public function edit()
    {
        return view('admin.mail-sender.edit', ['sender' => MailSender::connected()]);
    }

    /** Connects a mailbox - only if it works: a test message goes out with it first. */
    public function update(Request $request)
    {
        $data = $request->validate([
            'provider' => ['required', Rule::in(array_keys(MailSender::PROVIDERS))],
            'address' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);
        // Google shows the app password in groups of four letters
        $data['password'] = $data['provider'] === 'gmail' ? preg_replace('/\s+/', '', $data['password']) : $data['password'];

        $sender = new MailSender($data + ['updated_by' => Auth::id()]);
        try {
            $sender->test();
        } catch (Throwable $e) {
            report($e);

            return back()->withInput($request->only('provider', 'address'))->withErrors(['password' => MailProblem::text($e, $data['provider'])]);
        }
        DB::transaction(function () use ($sender) {
            MailSender::query()->delete();
            $sender->save();
        });

        return redirect()->route('admin.mail-sender')->with('success', 'Connected. A test message is on its way to ' . $sender->address . ': look at its inbox.');
    }

    public function destroy()
    {
        MailSender::query()->delete();

        return redirect()->route('admin.mail-sender')->with('success', 'Disconnected. Zedville sends no e-mails now.');
    }
}
