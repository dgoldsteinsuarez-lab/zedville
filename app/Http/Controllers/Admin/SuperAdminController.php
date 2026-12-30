<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\WhichSchool;
use App\Models\EmailCampaign;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Models\User;
use App\Services\AdminHome;
use App\Services\PersonalData;
use App\Support\AdminLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * The Super Admins, each with their schools: only the Owner's page (Daniel, 2026-12-30: "can I have, for example, 5 different
 * superadmin, and each admin would handle about 20 school … only I can change the password of the superadmin … I should be able to
 * enter their superadmin and do the same that they do"). What a Super Admin sees and changes is limited by App\Support\Reach.
 * Entering an account isn't «View as» (ImpersonateController): the Owner works in it, and what they do there stays done; when they
 * went in and out is in impersonation_logs.
 */
class SuperAdminController extends Controller
{
    /** In the session while the Owner is in a Super Admin's account: whose account to go back to. */
    public const OWNER = 'owner_id';

    /** As for everybody else: at least 8 characters. Empty, Zedville makes one. */
    private const PASSWORD = ['nullable', 'string', 'min:8', 'max:72'];

    public function index()
    {
        return view('admin.super-admins.index', [
            'admins' => AdminHome::superAdmins(),
            'schools' => SchoolDomain::inOrder(SchoolDomain::with('superAdmin:id,name')->get()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => self::PASSWORD,
            // a school that somebody already looks after changes hands in the list below, not here
            'schools' => ['nullable', 'array'],
            'schools.*' => ['integer', Rule::exists('school_domains', 'id')->whereNull('super_admin_id')],
        ]);
        $password = ($data['password'] ?? null) ?: User::temporaryPassword();
        $admin = DB::transaction(function () use ($data, $password) {
            $admin = User::create([
                'name' => trim($data['name']), 'nickname' => Str::limit(Str::before(trim($data['name']), ' '), 30, ''), 'email' => Str::lower($data['email']),
                // they can't change it themself, so nothing asks them to
                'password' => Hash::make($password), 'must_change_password' => false,
                'role' => User::ROLE_SUPER_ADMIN, 'sid' => null,
            ]);
            SchoolDomain::whereIn('id', $data['schools'] ?? [])->update(['super_admin_id' => $admin->id]);

            return $admin;
        });

        return $this->tell($admin, $password, $admin->name . ' is a Super Admin now.');
    }

    /** Their name and their e-mail. */
    public function update(Request $request, $superAdmin): RedirectResponse
    {
        $admin = $this->find($superAdmin);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
        ]);
        $admin->update(['name' => trim($data['name']), 'email' => Str::lower($data['email'])]);

        return redirect()->to(route('admin.super-admins.index') . '#admin-' . $admin->id)->with('success', 'Saved.');
    }

    /** A new password: written by the Owner, or made by Zedville. Whoever is still in with the old one has to log in again. */
    public function password(Request $request, $superAdmin): RedirectResponse
    {
        $admin = $this->find($superAdmin);
        $password = ($request->validate(['password' => self::PASSWORD])['password'] ?? null) ?: User::temporaryPassword();
        $admin->forceFill([
            'password' => Hash::make($password), 'remember_token' => Str::random(60),
            'must_change_password' => false, 'password_changed_at' => now(),
        ])->save();

        return $this->tell($admin, $password, $admin->name . ' has a new password.');
    }

    /** Who looks after each school: school => a Super Admin, or empty for the Owner. */
    public function schools(Request $request): RedirectResponse
    {
        $of = $request->validate([
            'of' => ['required', 'array'],
            'of.*' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', (string) User::ROLE_SUPER_ADMIN)],
        ])['of'];
        $changed = 0;
        foreach (SchoolDomain::whereIn('id', array_keys($of))->get() as $school) {
            $school->super_admin_id = $of[$school->id] ? (int) $of[$school->id] : null;
            $changed += $school->isDirty() ? 1 : 0;
            $school->save();
        }

        return redirect()->to(route('admin.super-admins.index') . '#schools')
            ->with('success', $changed ? $changed . ' ' . Str::plural('school', $changed) . ' changed hands.' : 'Nothing had changed.');
    }

    /** The Owner goes into a Super Admin's account, as if they had logged in with it. */
    public function enter(Request $request, $superAdmin): RedirectResponse
    {
        $admin = $this->find($superAdmin);
        $owner = $request->user();
        DB::table('impersonation_logs')->insert([
            'impersonator_id' => $owner->id, 'impersonated_id' => $admin->id, 'started_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        session()->forget(['selected_school', WhichSchool::EVERY, AdminLevel::SESSION]);
        session([self::OWNER => $owner->id]);
        Auth::login($admin);

        return redirect()->route('admin.dashboard');
    }

    /** Back to the Owner's own account. The role of the account being left isn't the Owner's, so this is outside role:owner. */
    public function leave(): RedirectResponse
    {
        $owner = User::anywhere()->find((int) session(self::OWNER));
        abort_unless((bool) $owner?->isOwner(), 403);
        DB::table('impersonation_logs')->where('impersonator_id', $owner->id)->whereNull('ended_at')->update(['ended_at' => now(), 'updated_at' => now()]);
        session()->forget([self::OWNER, 'impersonator_id', 'selected_school', WhichSchool::EVERY, AdminLevel::SESSION]);
        Auth::login($owner);

        return redirect()->route('admin.dashboard');
    }

    /** What a Super Admin promises the first time they log in (Middleware\WithinReach), and nobody else. */
    public function promise(Request $request)
    {
        return $request->user()->isLimited() && !$request->user()->promised_at ? view('admin.promise') : redirect()->route('admin.dashboard');
    }

    public function promised(Request $request): RedirectResponse
    {
        // only they can promise it: not the Owner in their account
        if ($request->user()->isLimited() && !$request->user()->promised_at && !session()->has(self::OWNER)) {
            $request->user()->forceFill(['promised_at' => now()])->save();
        }

        return redirect()->route('admin.dashboard');
    }

    /** The account goes; their schools, with everything in them, come back to the Owner. */
    public function destroy(Request $request, PersonalData $data, $superAdmin): RedirectResponse
    {
        $admin = $this->find($superAdmin);
        $schools = $admin->schools()->count();
        DB::transaction(function () use ($admin, $request, $data) {
            SchoolDomain::where('super_admin_id', $admin->id)->update(['super_admin_id' => null]);
            // a form somebody still has to answer, or a school still to be made from one
            SchoolForm::where('created_by', $admin->id)->update(['created_by' => $request->user()->id]);
            // what they left for later would go to nobody (EmailCampaign::resolveRecipientIds)
            EmailCampaign::where('created_by', $admin->id)->where('status', 'scheduled')->update(['status' => 'cancelled']);
            $data->delete($admin, $request->user());
        });

        return redirect()->route('admin.super-admins.index')->with('success', $admin->name . ' isn\'t a Super Admin any more.'
            . ($schools ? ' You look after ' . ($schools === 1 ? 'their school' : 'their ' . $schools . ' schools') . ' now.' : ''));
    }

    private function find($id): User
    {
        return User::where('role', User::ROLE_SUPER_ADMIN)->findOrFail((int) $id);
    }

    /** The page again, with the password: this time only, as it isn't kept anywhere it can be read. */
    private function tell(User $admin, string $password, string $said): RedirectResponse
    {
        return redirect()->route('admin.super-admins.index')->with(['success' => $said, 'super_admin_password' => ['id' => $admin->id, 'password' => $password]]);
    }
}
