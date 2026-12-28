<?php

namespace App\Support;

use App\Console\Commands\CleanPersonalData;
use App\Models\LegalDetail;
use App\Models\MailSender;
use App\Models\SchoolContract;
use App\Services\CityMood;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

/**
 * The legal pages (lang/<language>/legal.php) and what makes them true: the periods, the companies that help and who runs
 * Zedville come from the code and the database, never from the text (Daniel, 2026-12-26: "céntrate en hacerlo bien").
 * A change of the contract, or of what the other pages promise, needs a new VERSION: the schools are told 30 days before.
 */
class Legal
{
    public const VERSION = '2026-12-28';

    /** page => its public address; a school with a contract has the last three with its own details (legal.school.*). */
    public const PAGES = [
        'notice' => 'legal.notice', 'privacy' => 'privacy-policy', 'terms' => 'terms-conditions',
        'contract' => 'legal.contract', 'families' => 'legal.families', 'sheet' => 'legal.sheet',
    ];
    public const SCHOOL_PAGES = ['contract', 'families', 'sheet'];

    /** How long the browser remembers who ticked "Remember me" (Illuminate\Auth\SessionGuard, 576,000 minutes). */
    private const REMEMBER_DAYS = 400;

    /** The companies that keep or carry the schools' data: name, address and contact. */
    private const COMPANIES = [
        'hostinger' => ['Hostinger International Ltd.', '61 Lordou Vironos Street, 6023 Larnaca, Cyprus. gdpr@hostinger.com'],
        'google' => ['Google Cloud EMEA Limited (Google Workspace)', '70 Sir John Rogerson’s Quay, Dublin 2, Ireland'],
        // with a billing address there it is another company (cloud.google.com/terms/google-entity, read 2026-12-26)
        'google-FR' => ['Google Cloud France (Google Workspace)', '8 Rue de Londres, 75009 Paris, France'],
        'google-IT' => ['Google Cloud Italy S.r.l. (Google Workspace)', 'Via Federico Confalonieri 4, 20124 Milan, Italy'],
        'google-PL' => ['Google Cloud Poland Sp. z o.o. (Google Workspace)', 'Rondo Daszyńskiego 2C, 00-843 Warsaw, Poland'],
    ];

    /** What was asked for (?lang=), else the class's language, the one chosen before logging in or the browser's. */
    public static function language(Request $request, ?string $default = null): string
    {
        $languages = array_keys(config('zedville.languages'));
        if (in_array($request->input('lang'), $languages, true)) {
            Auth::check() || $request->session()->put('guest_locale', $request->input('lang'));

            return $request->input('lang');
        }

        return $default ?? (Auth::user()?->isStudent() ? StudentLanguage::of(Auth::user())['language']
            : ($request->session()->get('guest_locale') ?? $request->getPreferredLanguage($languages) ?? 'en'));
    }

    public static function url(string $page, string $language, ?SchoolContract $contract = null): string
    {
        return $contract && in_array($page, self::SCHOOL_PAGES, true)
            ? $contract->link($page, ['lang' => $language]) : route(self::PAGES[$page], ['lang' => $language]);
    }

    public static function date($date, string $language): string
    {
        return Carbon::parse($date)->locale($language)->isoFormat('LL');
    }

    /** What the texts say with a :placeholder. */
    public static function facts(string $language, ?SchoolContract $contract = null): array
    {
        $text = fn (string $key) => Hybrid::without(fn () => __('legal.' . $key, [], $language));
        $owner = LegalDetail::current();
        $email = (string) config('zedville.contact_email');
        $keep = CleanPersonalData::KEEP;
        $privacy = self::url('privacy', $language);

        return [
            ':owner' => $owner->name ?: $text('blank.owner'),
            ':address' => $owner->address ?: $text('blank.address'),
            ':country' => $owner->country ? $text('countries.' . $owner->country) : $text('blank.country'),
            ':email' => new HtmlString('<a href="mailto:' . e($email) . '">' . e($email) . '</a>'),
            ':date' => self::date(self::VERSION, $language),
            ':mailbox' => implode(', ', array_map(fn ($company) => $text('mailbox.' . $company), self::mailboxes())),
            ':subprocessors' => implode(', ', array_column(self::subprocessors(), 'name')),
            ':session_cookie' => config('session.cookie'),
            ':session_hours' => (int) round(config('session.lifetime') / 60),
            ':remember_days' => self::REMEMBER_DAYS,
            ':mood_min' => CityMood::MIN_STUDENTS,
            ':privacy_link' => new HtmlString('<a href="' . e($privacy) . '">' . e(preg_replace('~^https?://|\?.*$~', '', $privacy)) . '</a>'),
            ':school' => $contract->school_name ?? $text('blank.school'),
            ':school_address' => $contract?->school_address ?: $text('blank.school_address'),
            ':dpo' => $contract?->dpo ?: ($contract?->isSigned() ? '—' : $text('blank.dpo')),
        ] + collect($keep)->mapWithKeys(fn ($number, $name) => [':' . $name => $number])->all();
    }

    /** A text with its **bold** words, its [links](address) and its facts. Links go to https or to another legal page (#privacy). */
    public static function html(string $text, array $facts, string $language, ?SchoolContract $contract = null): HtmlString
    {
        $html = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', e($text));
        $html = preg_replace_callback('/\[([^\]]+)\]\((#([a-z]+)|https:\/\/[^\s)]+)\)/u', fn ($link) => isset($link[3])
            ? '<a href="' . e(self::url($link[3], $language, $contract)) . '">' . $link[1] . '</a>'
            : '<a href="' . $link[2] . '" target="_blank" rel="noopener">' . $link[1] . '</a>', $html);

        return new HtmlString(strtr($html, array_map(fn ($fact) => $fact instanceof HtmlString ? $fact->toHtml() : e($fact), $facts)));
    }

    /**
     * The Commission's clauses (Implementing Decision (EU) 2021/915) with its options for the GDPR, word for word.
     *
     * @return array<int, array{0: string, 1: string, 2: string}> [s section | c clause | h heading | p text | a (a) | n (1), its number, its text]
     */
    public static function clauses(string $language): array
    {
        return array_map(fn ($line) => explode('|', $line, 3), file(resource_path("legal/clauses/$language.txt"), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
    }

    /** The whole contract with a school, as it is kept when it signs. */
    public static function contractHtml(SchoolContract $contract, string $language): string
    {
        return Hybrid::without(function () use ($contract, $language) {
            $was = app()->getLocale();
            app()->setLocale($language);
            try {
                return view('legal._contract_text', ['contract' => $contract, 'language' => $language, 'facts' => self::facts($language, $contract)])->render();
            } finally {
                app()->setLocale($was);
            }
        });
    }

    /**
     * The companies that work with the schools' data (annex IV). A personal Gmail isn't one of them: Google gives no contract
     * for it, so Zedville doesn't write from it to the people of a school with a contract (App\Models\MailSender::reaches).
     *
     * @return array<int, array{name: string, address: string, does: array<int, string>}>
     */
    public static function subprocessors(): array
    {
        $does = ['hostinger' => ['hosting']];
        $sender = MailSender::connected();
        if ($sender && !$sender->isPersonal()) {
            $does[$sender->provider === 'gmail' ? 'google' : 'hostinger'][] = 'mailbox';
        }

        $country = LegalDetail::current()->country;

        return collect($does)->map(function ($tasks, $company) use ($country) {
            [$name, $address] = self::COMPANIES["$company-$country"] ?? self::COMPANIES[$company];

            return ['name' => $name, 'address' => $address, 'does' => $tasks];
        })->values()->all();
    }

    /** Whose mailboxes Zedville writes from and is written to: google, hostinger or both. @return array<int, string> */
    private static function mailboxes(): array
    {
        $sender = MailSender::connected();
        $contact = (string) config('zedville.contact_email');
        $company = fn (?string $provider) => $provider === 'gmail' ? 'google' : 'hostinger';
        $sameDomain = $sender && substr(strrchr($sender->address, '@'), 1) === substr((string) strrchr($contact, '@'), 1);

        return array_values(array_unique(array_filter([
            MailSender::personal($contact) || ($sameDomain && $sender->provider === 'gmail') ? 'google' : 'hostinger',
            $sender ? $company($sender->provider) : null,
        ])));
    }
}
