<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Everything Zedville keeps about one person: to show it, or to delete it for good (Daniel, 2026-12-26: "céntrate en
 * hacerlo bien"). A family can ask their school for either at any time (arts. 15 and 17 GDPR), and an account nobody has
 * used for 12 months is deleted by itself (App\Console\Commands\CleanPersonalData).
 *
 * A new table with a user_id or a student_id has to be added here: PersonalDataTest fails until it is.
 */
class PersonalData
{
    /** What the family reads as one section => its tables, each with the column that says whose row it is. */
    public const TABLES = [
        'account' => [
            'addresses' => 'student_id', 'notification_preferences' => 'user_id', 'user_login_sessions' => 'user_id',
            'password_helps' => 'user_id', 'autopilot_periods' => 'student_id', 'student_closet' => 'student_id',
        ],
        'learning' => [
            'activity_completions' => 'student_id', 'assignment_extensions' => 'student_id', 'curriculum_attempts' => 'student_id',
            'learning_progress' => 'student_id', 'login_quiz_attempts' => 'user_id', 'login_practice_attempts' => 'student_id',
            'finhero_student_points' => 'student_id', 'finhero_badge_records' => 'student_id', 'student_badge_records' => 'student_id',
            'participation_logs' => 'student_id', 'user_mba' => 'user_id',
        ],
        'bank' => [
            'bank_accounts' => 'student_id', 'transactions1' => 'user_id', 'transactions' => 'user_id', 'bank_statements' => 'user_id',
            'savings_transactions' => 'user_id', 'transfers' => 'user_id', 'beneficiaries' => 'user_id', 'auto_debit_requests' => 'user_id',
            'direct_deposite' => 'user_id', 'pay_bills' => 'user_id', 'credit_cards' => 'user_id', 'card_movements' => 'user_id',
            'card_statements' => 'user_id', 'loans' => 'user_id', 'insurance_policies' => 'user_id', 'emergencies' => 'user_id', 'vandalism_effects' => 'user_id',
            'frauds' => 'user_id', 'currency_exchanges' => 'user_id', 'tax_returns' => 'user_id', 'salary_bonuses' => 'student_id',
            'activity_fines' => 'student_id', 'investment_moves' => 'user_id',
        ],
        'shopping' => [
            'orders' => 'user_id', 'wants_plan_choices' => 'user_id', 'wants_plan_charges' => 'user_id', 'donations' => 'user_id',
            'substitute_goods_picks' => 'student_id', 'consumer_surveys' => 'user_id',
        ],
        'city' => [
            'petitions' => 'created_by', 'petition_signatures' => 'student_id', 'referendum_votes' => 'student_id', 'city_proposals' => 'proposed_by',
        ],
        'mood' => ['mood_logs' => 'user_id'],
        'messages' => ['mailbox' => 'student_id', 'app_notifications' => 'user_id', 'email_campaign_sends' => 'student_id'],
        'staff' => ['class_tutor' => 'user_id', 'impersonation_logs' => 'impersonated_id'],
    ];

    /** Rows that hang from one of those: table => [its column, the table it hangs from]. */
    public const CHILDREN = [
        'curriculum_attempt_answers' => ['attempt_id', 'curriculum_attempts'],
        'order_items' => ['order_id', 'orders'],
        'loan_instalments' => ['loan_id', 'loans'],
        'petition_signatures' => ['petition_id', 'petitions'],
    ];

    /** Tables with such a column that say who in the team wrote a content, not something about a student. */
    public const CONTENT = ['activitiestype', 'mba_position', 'room_poster'];

    /** Never shown: they would only help somebody get in. */
    private const SECRET = ['password', 'remember_token', 'secret', 'device_hash', 'token', 'signature'];

    /** A school's own rows, without its people: table => column. Shared contents (shops, questions...) are never touched. */
    private const SCHOOL = [
        'calendar_events' => 'sid', 'referendums' => 'sid', 'petitions' => 'sid', 'city_proposals' => 'sid', 'autopilot_periods' => 'sid',
        'mailbox' => 'sid', 'school_month_settings' => 'school_id', 'school_holidays' => 'school_id', 'finhero_monthly_settings' => 'school_id',
        'school_forms' => 'school_id', 'classes' => 'sid', 'grades' => 'sid',
    ];

    /**
     * section => [table => its rows], only where there is something. The votes are secret and the mood is the student's
     * own: the person from the school who prints this only learns how many there are. $own: for the student, with them.
     */
    public function of(User $person, bool $own = false): array
    {
        $all = ['account' => ['users' => collect([(object) $person->getAttributes()])]];
        $counted = $own ? [] : (CityMood::tutorsSee($person) ? ['referendum_votes'] : ['referendum_votes', 'mood_logs']);
        foreach (self::TABLES as $section => $tables) {
            foreach ($tables as $table => $column) {
                $rows = DB::table($table)->where($column, $person->id)->orderBy(DB::raw('1'))->get();
                if ($rows->isNotEmpty()) {
                    $all[$section][$table] = in_array($table, $counted, true) ? collect([(object) ['how_many' => $rows->count()]]) : $rows;
                }
                foreach (self::CHILDREN as $child => [$key, $parent]) {
                    if ($parent === $table && $child !== 'petition_signatures' && $rows->isNotEmpty()) {
                        $all[$section][$child] = DB::table($child)->whereIn($key, $rows->pluck('id'))->get();
                    }
                }
            }
        }

        return array_map(fn ($tables) => array_filter(array_map([$this, 'readable'], $tables), fn (Collection $rows) => $rows->isNotEmpty()), array_filter($all));
    }

    /** Without the secrets and without the columns that are empty in every row. */
    private function readable(Collection $rows): Collection
    {
        $rows = $rows->map(fn ($row) => array_diff_key((array) $row, array_flip([...self::SECRET, 'user_id', 'student_id', 'recipient_id', 'updated_at'])));
        $used = collect($rows->first())->keys()->filter(fn ($column) => $rows->contains(fn ($row) => ($row[$column] ?? null) !== null && $row[$column] !== ''));

        return $rows->map(fn ($row) => array_intersect_key($row, $used->flip()->all()))->values();
    }

    /** For good, with everything that is theirs. $why: deleted (somebody asked) | expired (12 months without coming) | school. */
    public function delete(User $person, ?User $by = null, string $why = 'deleted'): void
    {
        abort_if($person->isOwner(), 403);

        DB::transaction(function () use ($person, $by, $why) {
            $this->forgetInOthersStatements($person);
            foreach (self::CHILDREN as $child => [$key, $parent]) {
                $owner = collect(self::TABLES)->collapse()[$parent];
                DB::table($child)->whereIn($key, DB::table($parent)->where($owner, $person->id)->select('id'))->delete();
            }
            // the house is free for the next citizen, and the city keeps the name or the motto it already chose
            DB::table('addresses')->where('student_id', $person->id)->update(['student_id' => null]);
            DB::table('city_proposals')->where('proposed_by', $person->id)->where('status', 'approved')->update(['proposed_by' => 0]);
            // what a classmate bought for them stays among the classmate's purchases, without saying for whom it was
            DB::table('orders')->where('recipient_id', $person->id)->update(['recipient_id' => null]);
            foreach (collect(self::TABLES)->collapse()->except('addresses') as $table => $column) {
                DB::table($table)->where($column, $person->id)->delete();
            }
            DB::table('password_resets')->where('email', $person->email)->delete();
            DB::table('personal_access_tokens')->where('tokenable_type', User::class)->where('tokenable_id', $person->id)->delete();
            DB::table('users')->where('id', $person->id)->delete();
            $this->note($why, $person->id, $person->sid, $by);
        });
    }

    /** The school with its people, its classes and its calendar. Its accepted contract stays: it is the proof. */
    public function deleteSchool(SchoolDomain $school, ?User $by = null): void
    {
        DB::transaction(function () use ($school, $by) {
            User::where('sid', $school->id)->get()->reject->isSuperAdmin()->each(fn (User $person) => $this->delete($person, $by, 'school'));
            $classes = DB::table('classes')->where('sid', $school->id)->pluck('id');
            DB::table('class_spending_months')->whereIn('class_id', $classes)->delete();
            DB::table('exam_sessions')->whereIn('class_id', $classes)->delete();
            DB::table('addresses')->whereIn('grade_id', DB::table('grades')->where('sid', $school->id)->select('id'))->delete();
            foreach (self::SCHOOL as $table => $column) {
                DB::table($table)->where($column, $school->id)->delete();
            }
            // a contract that was signed stays as long as the law may ask for it (App\Console\Commands\CleanPersonalData)
            DB::table('school_contracts')->where('school_id', $school->id)->whereNull('accepted_at')->delete();
            DB::table('school_contracts')->where('school_id', $school->id)->whereNull('ended_at')->update(['ended_at' => now()]);
            $school->delete();
            $this->note('school', null, $school->id, $by);
        });
    }

    /** How many people would go with a school, for the window that asks. */
    public static function peopleOf(SchoolDomain $school): array
    {
        // as text, as the column is: compared with a number, the whole table is read for each school
        $roles = User::where('sid', (string) $school->id)->selectRaw('role, count(*) as n')->groupBy('role')->pluck('n', 'role');

        return ['students' => (int) ($roles[4] ?? 0), 'staff' => (int) ($roles[3] ?? 0) + (int) ($roles[2] ?? 0)];
    }

    /** Someone has been shown or deleted: when, and by whom - never what was there. */
    public function note(string $action, ?int $person, $sid, ?User $by = null): void
    {
        DB::table('privacy_actions')->insert([
            'action' => $action, 'person' => $person, 'sid' => is_numeric($sid) ? (int) $sid : null, 'done_by' => $by?->id, 'created_at' => now(),
        ]);
    }

    /** A classmate's statement says "Transfer to Riley (2141322727)": it keeps the line, without the name. */
    private function forgetInOthersStatements(User $person): void
    {
        $account = BankAccount::where('student_id', $person->id)->first();
        $numbers = $account ? collect(['primary_savings_account_number', 'emergency_fund_account_number', 'money_market_account_number', 'card_iban'])
            ->map(fn ($column) => (string) $account->{$column})->filter()->unique() : collect();
        foreach ($numbers as $number) {
            foreach (['Transfer to ' => 'Transfer to a former citizen', 'Received from ' => 'Received from a former citizen'] as $start => $text) {
                $lines = DB::table('transactions1')->where('user_id', '!=', $person->id)->where('description', 'like', $start . '%(' . addcslashes($number, '%_\\') . ')');
                DB::table('app_notifications')->where('source_type', \App\Models\Transaction1::class)->whereIn('source_id', (clone $lines)->pluck('id'))->delete();
                $lines->update(['description' => $text]);
            }
            $transfers = DB::table('transfers')->where('user_id', '!=', $person->id)->where('account_number', $number);
            DB::table('app_notifications')->where('source_type', \App\Models\Transfer::class)->whereIn('source_id', (clone $transfers)->pluck('id'))->delete();
            (clone $transfers)->where('status', 'scheduled')->update(['status' => 'cancelled', 'next_run_at' => null]);
            $transfers->update(['beneficiary_name' => 'Former citizen', 'account_number' => '—', 'memo' => null]);
            DB::table('beneficiaries')->where('user_id', '!=', $person->id)->where('account_number', $number)->delete();
        }
    }
}
