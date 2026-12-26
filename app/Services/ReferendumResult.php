<?php

namespace App\Services;

use App\Models\Mailbox;
use App\Models\Referendum;
use App\Models\User;
use App\Support\Hybrid;

/**
 * Tells the class how its referendum ended (Daniel, 2026-12-25: "al final del mes, le llegará el mensaje por email
 * y en la pantalla al entrar, ¿o es demasiado?"): a letter from the City Hall in the mailbox, with the result and
 * what would happen with each answer. Its subject says who won, so the Home page's mailbox notice tells it on
 * entering. It isn't another window: some days there are already two or three.
 */
class ReferendumResult
{
    public const TEMPLATE = 'referendum-result';

    /** A result is told for this many days after the last one to vote. */
    public const DAYS = 62;

    /** The letters the student hasn't had yet: written when they come in (DashboardController). */
    public static function announce(User $student): void
    {
        if (!$student->grade) {
            return;
        }
        $told = Mailbox::where('student_id', $student->id)->where('template', self::TEMPLATE)->get()
            ->map(fn ($mail) => (int) ($mail->template_data['referendum'] ?? 0));
        $since = today()->subDays(self::DAYS)->max(optional($student->created_at)->copy()?->startOfDay() ?? today());

        Referendum::visibleToStudent($student)->over()->where('end_date', '>=', $since->toDateString())
            ->whereNotIn('id', $told)->whereHas('votes')->orderBy('end_date')->orderBy('id')->get()
            ->each(function (Referendum $referendum) use ($student) {
                $data = ['referendum' => $referendum->id, 'news' => $referendum->tally()['result']];
                Mailbox::create([
                    'student_id' => $student->id,
                    'sid' => $student->sid,
                    'subject' => 'The result of the referendum',
                    'content' => Hybrid::without(fn () => view('mailbox_templates.' . self::TEMPLATE, $data + ['user' => $student])->render()),
                    'type' => 'primary',
                    'template' => self::TEMPLATE,
                    'template_data' => $data,
                    'read' => 0,
                ]);
            });
    }

    /** Its letters are taken back: it was deleted, or it is open again and there is no result yet. */
    public static function takeBack(Referendum $referendum): void
    {
        Mailbox::where('template', self::TEMPLATE)->where('sid', $referendum->sid)->where('created_at', '>=', $referendum->created_at)->get()
            ->filter(fn ($mail) => (int) ($mail->template_data['referendum'] ?? 0) === (int) $referendum->id)
            ->each(fn ($mail) => $mail->delete());
    }
}
