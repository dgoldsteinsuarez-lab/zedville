<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalDetail;
use App\Models\MailSender;
use App\Models\SchoolContract;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Support\Legal;
use App\Support\Reach;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Admin > Schools and classes > Privacy and contracts: who runs Zedville and whether everything is ready for real students, which
 * are the Owner's, and the contract of each school, also for a Super Admin with theirs (Daniel, 2026-12-26 and 30). The texts
 * themselves are in lang/<language>/legal.php.
 */
class PrivacyController extends Controller
{
    public function index()
    {
        $contracts = SchoolContract::whereNotNull('school_id')->whereNull('ended_at')->orderBy('id')->get()->groupBy('school_id');
        $students = User::where('role', User::ROLE_STUDENT)->selectRaw('sid, count(*) as n')->groupBy('sid')->pluck('n', 'sid');

        return view('admin.privacy.index', [
            'details' => LegalDetail::current(),
            'countries' => collect(__('legal.countries', [], 'en'))->sort(),
            'schools' => SchoolDomain::orderBy('school_name')->get()->map(fn (SchoolDomain $school) => (object) [
                'school' => $school,
                'students' => (int) ($students[$school->id] ?? 0),
                'contract' => $last = $contracts->get($school->id)?->last(),
                // a new version still to sign stands next to the one that holds
                'signed' => $last?->isSigned() ? $last : $contracts->get($school->id)?->last(fn ($contract) => $contract->isSigned()),
            ]),
            'checks' => $this->checks(),
            'actions' => Reach::keep(DB::table('privacy_actions'), 'privacy_actions.sid')->leftJoin('users', 'users.id', '=', 'privacy_actions.done_by')->where('action', '!=', 'clean')
                ->orderByDesc('privacy_actions.id')->limit(12)->get(['action', 'person', 'privacy_actions.created_at', 'users.name']),
        ]);
    }

    /** Who runs Zedville. */
    public function update(Request $request)
    {
        $data = $request->validate([
            'kind' => 'required|in:person,company',
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'country' => ['required', Rule::in(array_keys(__('legal.countries', [], 'en')))],
            'tax_id' => 'nullable|required_if:kind,company|string|max:60',
            'registry' => 'nullable|required_if:kind,company|string|max:255',
            'signer_name' => 'nullable|required_if:kind,company|string|max:255',
            'signer_position' => 'nullable|required_if:kind,company|string|max:255',
        ], ['required_if' => 'A company or an association needs its :attribute.'],
            ['tax_id' => 'tax number', 'registry' => 'registration', 'signer_name' => 'signer (the name)', 'signer_position' => 'signer (the position)']);
        if ($data['kind'] === 'person') {
            $data = ['registry' => null, 'signer_name' => null, 'signer_position' => null] + $data;
        }
        LegalDetail::current()->fill($data + ['updated_by' => Auth::id()])->save();

        return redirect()->route('admin.privacy')->with('success', 'The details are in the legal pages and in the contract. Now you can send it to the schools.');
    }

    /** The link of a school's contract, to send it: the first one, or the one of a new version. */
    public function contract(SchoolDomain $school)
    {
        abort_unless(LegalDetail::current()->isComplete(), 422);
        SchoolContract::ofSchool($school);

        return redirect()->to(route('admin.privacy') . '#school-' . $school->id)->with('success', 'The link for ' . $school->school_name . ' is ready: copy the message and send it to whoever signs for the school.');
    }

    /** The School Admin's way to the same: the school's contract, the letter for the families and the sheet for its records. */
    public function own(Request $request)
    {
        abort_unless($request->user()->isSchoolAdmin() && ($school = SchoolDomain::find($request->user()->sid)), 404);

        return redirect()->to(SchoolContract::ofSchool($school)->link('contract', ['lang' => app()->getLocale()]));
    }

    /**
     * What has to be right before real students come in.
     *
     * @return array<int, array{0: ?bool, 1: string, 2: string}> [right, wrong or worth knowing (null); what; why]
     */
    private function checks(): array
    {
        $sender = MailSender::connected();
        $cleaned = DB::table('privacy_actions')->where('action', 'clean')->value('created_at');
        $complete = LegalDetail::current()->isComplete();

        return [
            [$complete, 'Who runs Zedville', $complete ? 'It is in the legal notice and in the contracts.' : 'Not needed while you test with invented students. Before real ones, write it below: a company, an association or a person.'],
            [request()->isSecure() && !config('app.debug'), 'The website', request()->isSecure() && !config('app.debug') ? 'It is encrypted, and its errors show nothing.'
                : (app()->environment('local') ? 'This is your own computer: it is only for tests. Look at this list on zedville.com.' : 'It has to open with https, with APP_DEBUG=false in its .env.')],
            [$cleaned !== null && now()->diffInHours($cleaned) < 49, 'The cleaning of every night', $cleaned ? 'What is no longer needed was last deleted on ' . \Carbon\Carbon::parse($cleaned)->format('j F Y, H:i') . '.'
                : 'It hasn\'t run yet. It runs by itself at 3:00, with the task that Hostinger starts every minute.'],
            [$sender?->isPersonal() ? null : true, 'E-mails', match (true) {
                !$sender => 'No mailbox is connected: a student who forgets the password asks the tutor. That is fine.',
                $sender->isPersonal() => $sender->address . ' is a personal Gmail, and Google gives no contract for its data. From it, Zedville only writes to test schools; at a school with a contract, the student asks the tutor. For those too, connect a mailbox of your own domain in E-mails.',
                default => $sender->address . ' is connected. ' . Legal::subprocessors()[count(Legal::subprocessors()) - 1]['name'] . ' is in the contract.',
            }],
        ];
    }
}
