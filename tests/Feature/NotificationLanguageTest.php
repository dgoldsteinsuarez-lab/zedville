<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\MoodLog;
use App\Models\User;
use App\Services\BadgeCalculatorService;
use App\Support\Hybrid;
use App\Support\NotificationText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Daniel, 2026-10-30: "mood and badges can be in the language to learn, so,
 * you can translate them for hybrid".
 */
class NotificationLanguageTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Hybrid::enable(false);
        app()->setLocale('en');
        parent::tearDown();
    }

    /** How the student feels stays with the student: no second copy in the bell (privacy, 2026-12-26). */
    public function test_a_mood_makes_no_notice(): void
    {
        $student = User::factory()->create(['role' => 4]);
        MoodLog::create(['user_id' => $student->id, 'mood' => 'ecstatic', 'sid' => 1, 'energy' => 8, 'pleasantness' => 9]);

        $this->assertSame(0, AppNotification::where('user_id', $student->id)->count());
    }

    public function test_a_badge_notice_comes_with_the_first_calculation_and_reads_in_the_students_language(): void
    {
        $student = User::factory()->create(['role' => 4]);
        $record = \App\Models\StudentBadgeRecord::create([
            'student_id' => $student->id, 'month' => now()->month, 'year' => now()->year, 'academic_year' => '2026-2027',
            'required_assigned' => 1, 'required_completed' => 1, 'optional_completed' => 3, 'participation_points' => 10,
            'monthly_badge' => 'GOLD', 'monthly_badge_points' => 3, 'accumulated_points' => 3, 'accumulated_badge' => 'NONE',
        ]);
        $notice = AppNotification::where('user_id', $student->id)->where('type', 'badge_earned')->sole();

        // recalculated later: the notice keeps the level it was earned with
        $record->update(['monthly_badge' => 'SILVER']);
        app()->setLocale('fr');
        $this->assertSame(['Badge Participation obtenu', "Ce mois-ci, tu as obtenu le badge Participation de niveau Or\u{00A0}!"], NotificationText::for($notice));
        app()->setLocale('es');
        $this->assertSame('¡Este mes has conseguido la insignia de Participación de nivel Oro!', NotificationText::for($notice)[1]);
    }

    public function test_a_hybrid_class_gets_them_mixed_with_english(): void
    {
        $student = User::factory()->create(['role' => 4]);
        $referendum = \App\Models\Referendum::create(['question' => 'More trees?', 'status' => 'open', 'sid' => '1']);
        \App\Models\ReferendumVote::create(['referendum_id' => $referendum->id, 'student_id' => $student->id, 'vote' => 'yes']);
        $notice = AppNotification::where('user_id', $student->id)->sole();

        app()->setLocale('es');
        Hybrid::enable();
        [$title, $body] = array_map([Hybrid::class, 'plain'], NotificationText::for($notice));

        $this->assertSame('Voto guardado', $title); // 2 words: the language to learn
        $this->assertSame('Your vote on “More trees?” is saved. It is secret.', $body); // two sentences: in English
    }

    /** A new activity came in English and with its internal name, "referendum-Should the bus..." (2026-12-25). */
    public function test_activities_letters_and_the_rest_read_in_the_students_language(): void
    {
        \Carbon\Carbon::setTestNow('2026-12-10 09:00');
        $class = \App\Models\SchoolClass::create(['sid' => '1', 'name' => '8A']);
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        $notice = fn (string $type) => AppNotification::where('user_id', $student->id)->where('type', $type)->latest('id')->first();
        $assign = fn (string $title, ?string $position) => \App\Models\CalendarEvent::create(['title' => $title, 'classId' => $class->id, 'sid' => '1',
            'position' => $position, 'start' => '2026-12-01', 'end' => '2027-01-01']);
        app()->setLocale('es');

        $event = $assign('Emergency Fund', 'required');
        $this->assertSame(['Nueva actividad', __('efd.emergency_fund') . ' · Obligatoria'], NotificationText::for($notice('activity_assigned')));
        $event->delete(); // also once it is off the calendar
        $this->assertSame(__('efd.emergency_fund') . ' · Obligatoria', NotificationText::for($notice('activity_assigned')->fresh())[1]);
        $assign('task-Classify Your Salary', 'optional');
        $this->assertSame(ct('activities', 'Classify Your Salary') . ' · Opcional', NotificationText::for($notice('activity_assigned'))[1]);
        $assign('Trae un tique (mañana)', null); // a tutor's own notice
        $this->assertSame('Trae un tique (mañana)', NotificationText::for($notice('activity_assigned'))[1]);

        $letter = \App\Models\Mailbox::create(['student_id' => $student->id, 'sid' => '1', 'subject' => 'The result of the referendum', 'content' => 'x', 'type' => 'primary', 'read' => 0,
            'template' => 'referendum-result', 'template_data' => ['referendum' => 1, 'news' => 'yes']]);
        $this->assertSame(['Nuevo mensaje', 'Referéndum: ganó el sí'], NotificationText::for($notice('mailbox_message')));
        $letter->delete();
        $notice('mailbox_message')->update(['body' => '[[zvhy:Referéndum: ganó el sí::zven::Referendum: Yes won:zvhy]]']); // stored in a hybrid class
        $this->assertSame('Referéndum: ganó el sí', NotificationText::for($notice('mailbox_message'))[1]);

        \App\Models\BankAccount::create(['student_id' => $student->id, 'sid' => '1', 'student_name' => 'A', 'student_email' => 'a@a.example', 'card_pin' => '1234']);
        $this->assertSame('Cuenta bancaria abierta', NotificationText::for($notice('account_opened'))[0]);
        \App\Models\Donation::create(['user_id' => $student->id, 'npo_name' => "Children's Orphanage", 'account_no' => '1', 'amount' => 50]);
        $this->assertSame('Has donado ' . zeds(50) . ' a ' . ct('activities', "Children's Orphanage") . '. ¡Gracias!', NotificationText::for($notice('donation_sent'))[1]);
        app(\App\Services\NotificationService::class)->log($student->id, 'Settings', 'password_changed', 'Password Changed', 'Your account password was successfully updated.');
        $this->assertSame('Cambiaste tu contraseña el 10 de diciembre de 2026.', NotificationText::for($notice('password_changed'))[1]);

        // a hybrid class: each side with its own date
        Hybrid::enable();
        $this->assertSame('Cambiaste tu contraseña el 10 de diciembre de 2026. (You changed your password on December 10, 2026.)', Hybrid::plain(NotificationText::for($notice('password_changed'))[1]));
    }

    public function test_every_language_has_the_notice_texts(): void
    {
        foreach (['es', 'fr', 'de'] as $locale) {
            foreach (array_keys(trans('notifications', [], 'en')) as $key) {
                $this->assertNotSame(trans('notifications.' . $key, [], 'en'), trans('notifications.' . $key, [], $locale), "$locale: $key");
            }
        }
    }
}
