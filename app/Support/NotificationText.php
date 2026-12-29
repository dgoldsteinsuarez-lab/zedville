<?php

namespace App\Support;

use App\Models\AppNotification;
use App\Models\Transaction1;
use App\Models\Transfer;

/**
 * A notification in the reader's language. Notifications are stored in
 * English; the bank's (bank review, 2026-10-29) and the badges'
 * (Daniel, 2026-10-30: "mood and badges can be in the language to learn")
 * are written again from their source when shown, so a Spanish student reads
 * Spanish - and a hybrid class gets them mixed like the rest of its pages. The
 * others too since 2026-12-25 (new activities, letters, the account, petitions):
 * a new activity came in English and with its internal name, "referendum-...".
 * A tutor's own notices are shown as stored.
 */
class NotificationText
{
    /** @return array{0: string, 1: ?string} title and body */
    public static function for(AppNotification $notification): array
    {
        $source = $notification->source_id ? $notification->source : null;

        if ($source instanceof Transaction1) {
            return self::line($source);
        }
        if ($source instanceof Transfer) {
            return self::transfer($source, $notification->type);
        }
        // never what was voted: the vote is secret (2026-12-24)
        if ($source instanceof \App\Models\ReferendumVote) {
            return [__('notifications.vote_title'), __('notifications.vote_body', ['question' => optional($source->referendum)->title()])];
        }
        // the level when it was earned, from the stored text (a month can be recalculated later)
        $level = preg_match('/earned the (\w+) /i', (string) $notification->body, $m) ? strtolower($m[1]) : null;
        if ($source instanceof \App\Models\StudentBadgeRecord && $level) {
            return [__('notifications.engagement_badge_title'), __('notifications.engagement_badge_body', ['badge' => self::level('levels', $level)])];
        }
        if ($source instanceof \App\Models\FinheroBadgeRecord && $level) {
            return [__('notifications.finhero_badge_title'), __('notifications.finhero_badge_body', ['badge' => self::level('fh_levels', $level)])];
        }

        return self::other($notification, $source) ?? [$notification->title, Hybrid::side((string) $notification->body, 'target') ?: null];
    }

    /** The rest, by their type: each from its source, or from its stored text when the source is gone. */
    private static function other(AppNotification $notification, ?object $source): ?array
    {
        $body = (string) $notification->body;
        $text = fn (string $name, array $values = []) => [__("notifications.{$name}_title"), __("notifications.{$name}_body", $values)];
        $dated = fn (string $name, string $value, callable $date) => [__("notifications.{$name}_title"), Hybrid::text("notifications.{$name}_body", fn ($locale) => [$value => $date($locale)])];

        switch ($notification->type) {
            case 'activity_assigned':
                // "task-Classify Your Salary (required)"
                preg_match('/^(.*?)(?: \((required|optional)\))?$/s', $body, $m);

                return [__('notifications.activity_title'), CalendarTitle::forStudent($m[1]) . (isset($m[2]) ? ' · ' . __("calendar.{$m[2]}_one") : '')];
            case 'mailbox_message':
                return [__('notifications.mail_title'), $source instanceof \App\Models\Mailbox ? $source->subject : Hybrid::side($body, 'target')];
            case 'account_opened':
                return $text('account');
            case 'new_device':
                return $text('device');
            case 'statement_ready':
                return $source instanceof \App\Models\BankStatement
                    ? $dated('statement', 'month', fn ($locale) => \Carbon\Carbon::create($source->year, $source->month)->locale($locale)->isoFormat(__('transactions.month_year', [], $locale)))
                    : null;
            case 'password_changed':
                return $dated('password', 'date', fn ($locale) => $notification->created_at->copy()->locale($locale)->isoFormat('LL'));
            case 'donation_sent':
                return $source instanceof \App\Models\Donation
                    ? $text('donation', ['amount' => zeds($source->amount), 'name' => ct('activities', $source->npo_name)]) : null;
            case 'present_received':
                return $source instanceof \App\Models\User ? $text('present', ['name' => $source->display_name]) : null;
            // the piece of news that moves the prices, by its key (App\Services\Investments)
            case 'market_news':
                return [__('notifications.market_title'), isset(MarketNews::SOURCES[$body]) ? __("invest.stories.$body.title") : null];
            case 'petition_submitted':
                return $source instanceof \App\Models\Petition ? $text('petition', ['title' => $source->title]) : null;
            case 'petition_signed':
                return $source instanceof \App\Models\PetitionSignature && $source->petition ? $text('signature', ['title' => $source->petition->title]) : null;
        }

        return null;
    }

    private static function level(string $list, string $level): string
    {
        $key = 'badges.js.' . $list . '.' . $level;
        $name = __($key);

        return $name === $key ? ucfirst($level) : $name;
    }

    private static function line(Transaction1 $line): array
    {
        $description = txn_text($line->description);
        $amount = zeds($line->amount);

        if ($line->type === 'credit') {
            $title = match ($line->category) {
                'Income' => __('notifications.salary_title'),
                default => __('notifications.money_received_title'),
            };

            return [$title, __('notifications.credit_body', ['description' => $description, 'amount' => $amount])];
        }

        $title = (float) $line->amount >= \App\Observers\TransactionNotificationObserver::LARGE
            ? __('notifications.large_payment_title')
            : __('notifications.payment_title');

        return [$title, __('notifications.debit_body', ['description' => $description, 'amount' => $amount])];
    }

    private static function transfer(Transfer $transfer, ?string $type): array
    {
        $name = $transfer->targetLabel(\App\Models\BankAccount::where('student_id', $transfer->user_id)->first());
        $amount = zeds($transfer->amount);

        if ($type === 'transfer_scheduled') {
            $first = $transfer->next_run_at ?? $transfer->scheduled_at ?? $transfer->start_date;
            $date = $first ? $first->copy()->locale(app()->getLocale())->isoFormat('LL') : '';
            $key = $transfer->type === 'recurring' ? 'notifications.standing_order_body' : 'notifications.transfer_scheduled_body';

            return [__('notifications.transfer_scheduled_title'), __($key, ['amount' => $amount, 'name' => $name, 'date' => $date])];
        }

        return [__('notifications.transfer_done_title'), __('notifications.transfer_done_body', ['amount' => $amount, 'name' => $name])];
    }
}
