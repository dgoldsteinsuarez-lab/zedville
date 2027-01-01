<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

use App\Models\Transaction1;
use App\Models\Transfer;
use App\Models\BankStatement;
use App\Models\BankAccount;
use App\Models\CalendarEvent;
use App\Models\StudentBadgeRecord;
use App\Models\FinheroBadgeRecord;
use App\Models\Mailbox;
use App\Models\Donation;
use App\Models\ReferendumVote;
use App\Models\PetitionSignature;
use App\Models\Petition;

use App\Observers\TransactionNotificationObserver;
use App\Observers\TransferNotificationObserver;
use App\Observers\BankStatementNotificationObserver;
use App\Observers\BankAccountNotificationObserver;
use App\Observers\CalendarEventNotificationObserver;
use App\Observers\StudentBadgeNotificationObserver;
use App\Observers\FinheroBadgeNotificationObserver;
use App\Observers\MailboxNotificationObserver;
use App\Observers\DonationNotificationObserver;
use App\Observers\ReferendumVoteNotificationObserver;
use App\Observers\PetitionSignatureNotificationObserver;
use App\Observers\PetitionNotificationObserver;
use App\Services\NotificationService;
use App\Support\Hybrid;
use App\Support\Money;
use Illuminate\Support\Facades\Validator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Beginner (A2/B1) versions of the student languages - see
        // BeginnerTranslationLoader and SetStudentLocale.
        $this->app->extend('translation.loader', function ($loader, $app) {
            return new \App\Support\BeginnerTranslationLoader($app['files'], $app['path.lang']);
        });

        // Hybrid classes: the language to learn mixed with English, text by
        // text - see App\Support\Hybrid (switched on by SetStudentLocale).
        $this->app->extend('translator', function ($translator, $app) {
            $hybrid = new \App\Support\HybridTranslator($translator->getLoader(), $translator->getLocale());
            $hybrid->setFallback($translator->getFallback());

            return $hybrid;
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // The dates of the pages, the way each language writes them, in one place. English is British, like its texts:
        // "12/06/2026" is the 12th of June for half of the world. French says «1er février», and German puts its dots.
        $written = fn (string $month, bool $year) => function () use ($month, $year) {
            $language = substr($this->locale, 0, 2);
            $day = $this->day . ($language === 'de' ? '.' : ($language === 'fr' && $this->day === 1 ? 'er' : ''));
            $name = $language === 'de' && $month === 'MMM'
                ? ['Jan.', 'Feb.', 'März', 'Apr.', 'Mai', 'Juni', 'Juli', 'Aug.', 'Sept.', 'Okt.', 'Nov.', 'Dez.'][$this->month - 1]
                : $this->isoFormat($month);
            $of = $language === 'es' && $month === 'MMMM' ? ' de ' : ' ';
            $date = $day . $of . $name . ($year ? $of . $this->year : '');
            if ($language !== 'en') { // for the English next to it in a hybrid class
                Hybrid::means($date, $this->day . ' ' . $this->copy()->locale('en')->isoFormat($month) . ($year ? ' ' . $this->year : ''));
            }

            return $date;
        };
        \Carbon\Carbon::macro('shortDay', $written('MMM', false));  // 1 Feb · 1 feb. · 1er févr. · 1. Feb.
        \Carbon\Carbon::macro('shortDate', $written('MMM', true));  // 1 Feb 2027 · 1 feb. 2027 · 1er févr. 2027 · 1. Feb. 2027
        \Carbon\Carbon::macro('dayMonth', $written('MMMM', false)); // 1 February · 1 de febrero · 1er février · 1. Februar
        \Carbon\Carbon::macro('longDate', $written('MMMM', true));  // 1 February 2027 · 1 de febrero de 2027 · 1er février 2027 · 1. Februar 2027
        \Carbon\Carbon::macro('longDateTime', function () {
            $date = $this->longDate() . ', ' . $this->format('H:i');
            Hybrid::means($date, $this->copy()->locale('en')->longDate() . ', ' . $this->format('H:i'));

            return $date;
        });
        \Carbon\Carbon::macro('monthYear', function () {
            $month = $this->isoFormat(str_starts_with($this->locale, 'es') ? 'MMMM [de] YYYY' : 'MMMM YYYY');
            Hybrid::means($month, $this->copy()->locale('en')->isoFormat('MMMM YYYY'));

            return $month;
        });

        // the limits of a form (lang/*/validation.php) as each language writes numbers: «1.000.000», not "1000000"
        foreach (['min', 'max'] as $limit) {
            Validator::replacer($limit, function ($message, $attribute, $rule, $parameters) use ($limit) {
                $side = fn (string $which, string $language) => str_replace(":{$limit}", Money::plain((float) $parameters[0], 2, $language), Hybrid::side($message, $which));

                return Hybrid::has($message) ? Hybrid::mix($side('target', app()->getLocale()), $side('english', 'en')) : $side('target', app()->getLocale());
            });
        }

        // ZEDVILLE — real notification system: each Observer turns an
        // existing model write into a notification row, without touching
        // the controller that performs the original action.
        Transaction1::observe(TransactionNotificationObserver::class);
        Transfer::observe(TransferNotificationObserver::class);
        BankStatement::observe(BankStatementNotificationObserver::class);
        BankAccount::observe(BankAccountNotificationObserver::class);
        CalendarEvent::observe(CalendarEventNotificationObserver::class);
        StudentBadgeRecord::observe(StudentBadgeNotificationObserver::class);
        FinheroBadgeRecord::observe(FinheroBadgeNotificationObserver::class);
        Mailbox::observe(MailboxNotificationObserver::class);
        Donation::observe(DonationNotificationObserver::class);
        ReferendumVote::observe(ReferendumVoteNotificationObserver::class);
        PetitionSignature::observe(PetitionSignatureNotificationObserver::class);
        Petition::observe(PetitionNotificationObserver::class);

        // Feed the bell icon on every page that extends layouts.profile,
        // without touching each controller individually.
        View::composer('layouts.profile', function ($view) {
            if (! Auth::check()) {
                return;
            }
            $notifications = app(NotificationService::class);
            $view->with('notificationFeed', $notifications->feed(Auth::id(), 20));
            $view->with('notificationUnreadCount', $notifications->unreadCount(Auth::id()));
        });
    }
}
