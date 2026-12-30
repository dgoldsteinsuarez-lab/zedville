<?php

namespace App\Models;

use App\Helpers\MailboxHelper;
use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class EmailCampaign extends Model
{
    use OfASchool;

    /** Of whoever made it: a Super Admin's goes to the students of their schools (resolveRecipientIds). */
    public const REACH = ['created_by' => 'mine'];

    protected $table = 'email_campaigns';

    protected $fillable = [
        'template_id',
        'name',
        'created_by',
        'scope_type',
        'scope_school_id',
        'scope_grade_id',
        'selected_user_ids',
        'trigger_type',
        'fixed_date',
        'relative_days_offset',
        'recurring_day_of_month',
        'status',
        'last_run_at',
    ];

    protected $casts = [
        'selected_user_ids' => 'array',
        'fixed_date' => 'datetime',
        'last_run_at' => 'datetime',
    ];

    public function template()
    {
        return $this->belongsTo(EmailTemplate::class, 'template_id');
    }

    public function sends()
    {
        return $this->hasMany(EmailCampaignSend::class, 'campaign_id');
    }

    /**
     * Resolve this campaign's scope into the student user ids it targets.
     * Reuses the same role=4 + sid/grade filtering already used
     * throughout the admin side (StaffController, ConsumerSurveySummaryService,
     * CityBasket, etc.) rather than a new targeting primitive.
     */
    public function resolveRecipientIds(): array
    {
        // of a Super Admin, only the students of their schools, also when a command sends it months later (App\Support\Reach)
        $maker = $this->created_by ? User::anywhere()->find($this->created_by) : null;
        if ($this->created_by && !$maker) {
            return []; // whoever made it is gone, and with them the schools it was for
        }
        $schools = $maker?->isLimited() ? $maker->schools()->pluck('id')->map(fn ($id) => (string) $id)->all() : null;

        if ($this->scope_type === 'selected') {
            $chosen = array_map('intval', $this->selected_user_ids ?? []);

            return $schools === null ? $chosen : User::whereIn('id', $chosen)->whereIn('sid', $schools)->pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        $query = User::where('role', 4)->when($schools !== null, fn ($q) => $q->whereIn('sid', $schools));

        if ($this->scope_type === 'school' || $this->scope_type === 'grade') {
            $query->where('sid', $this->scope_school_id);
        }

        if ($this->scope_type === 'grade') {
            // users.grade is the student's Class; scope_grade_id is a Grade
            $query->whereIn('grade', SchoolClass::where('grade_id', $this->scope_grade_id)->pluck('id'));
        }

        return $query->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    /**
     * Render this campaign's template and deliver it to exactly the given
     * student ids - bulk-inserts into `mailbox` (same shape
     * AdminEmailTemplateController::send() already used) and logs each
     * delivery to email_campaign_sends for DispatchDueEmailCampaigns'
     * idempotency checks. Shared by that command (for due recipients of a
     * scheduled campaign) and the controller (for an `immediate` campaign's
     * full recipient list) so the actual send path only exists once.
     */
    public function sendToStudents(array $studentIds): int
    {
        if (empty($studentIds)) {
            return 0;
        }

        $now = Carbon::now();
        $template = $this->template ?? $this->template()->first();
        $users = User::whereIn('id', $studentIds)->get()->keyBy('id');

        $mailboxRows = [];
        $sendLogRows = [];

        foreach ($studentIds as $studentId) {
            $user = $users->get($studentId);
            if (!$user) {
                continue;
            }

            $mailboxRows[] = [
                'student_id' => $studentId,
                'sid' => $user->sid,
                'subject' => $template->subject,
                'content' => MailboxHelper::applyPlaceholders($template->content, ['user' => $user]),
                // The versions in other languages - the student reads theirs.
                'template_data' => ($versions = $template->versionsFor(['user' => $user])) ? json_encode($versions) : null,
                'type' => 'primary',
                'read' => 0,
                'adminemail' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $sendLogRows[] = [
                'campaign_id' => $this->id,
                'student_id' => $studentId,
                'sent_at' => $now,
            ];
        }

        if (!empty($mailboxRows)) {
            Mailbox::insert($mailboxRows);
            EmailCampaignSend::insert($sendLogRows);
        }

        return count($mailboxRows);
    }
}
