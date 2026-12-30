<?php

namespace App\Providers;

use App\Models\MailSender;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Notifications\Messages\MailMessage;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // The e-mail with the link to choose a new password (Daniel, 2026-12-26), from the mailbox connected in Admin > E-mails > The mailbox.
        ResetPassword::toMailUsing(function (User $user, string $token) {
            // the address of the site as it is set, never the one the request says it is
            $link = rtrim(config('app.url'), '/') . route('password.reset', ['token' => $token, 'email' => $user->email, 'lang' => app()->getLocale()], false);
            $mail = (new MailMessage)->subject(__('login.reset.mail_subject') . ' · Zedville')
                ->view(['emails.new-password', 'emails.new-password-text'], ['name' => $user->nickname ?: $user->name, 'link' => $link]);

            return ($sender = MailSender::connected()) ? $mail->mailer($sender->mailer())->from($sender->address, 'Zedville') : $mail;
        });
    }
}
