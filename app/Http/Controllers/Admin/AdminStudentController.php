<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PersonalDataController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Mascot;
use App\Models\SchoolDomain;
use App\Services\PersonalData;
use App\Helpers\MailboxScheduler;
class AdminStudentController extends Controller
{
    public function index(Request $request)
    {
        /*$students = User::with(['gradeRelation', 'mascotRelation'])
        ->where('role', 4) // role = 4 means student
        ->get();*/
        $query = User::with(['gradeRelation.grade.level', 'gradeRelation.tutors:users.id,users.name,users.nickname', 'mascotRelation'])
            ->where('role', 4); // role = 4 means student

        // ✅ Apply SID filter (only if selected)
        if (session()->has('selected_school')) {
            $query->where('sid', session('selected_school'));
        }
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('citizenId', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Filter by Class (Bank Admin Functions doc: "Filter by Class").
        // `users.grade` holds the student's Class id (SchoolClass), not a
        // curriculum Grade - see the SchoolClass/Grade split note elsewhere.
        if ($request->filled('class_id')) {
            $query->where('grade', $request->class_id);
        }

        //$students = $query->get();
        // Grade level first, then class, then name (students without a class last).
        $students = $query
            ->orderBy('name')
            ->get()
            ->sortBy(fn ($st) => [
                optional(optional(optional($st->gradeRelation)->grade)->level)->name ?? 'zzz',
                optional($st->gradeRelation)->name ?? 'zzz',
            ])->values();
        $sid = session('selected_school');

        $grades = $sid
            ? SchoolClass::where('sid', $sid)->get()
            : SchoolClass::all();

        $mascots = $sid
            ? Mascot::where(fn ($q) => $q->where('sid', $sid)->orWhereNull('sid'))->get() // shared mascots have no sid
            : Mascot::all();
        $schools = DB::table('school_domains')
            ->orderBy('id', 'asc')
            ->get();
        return view('admin.student.index', compact('students', 'grades', 'mascots', 'schools'));
    }
    /** One student the admin looks after: any for the Super Admin, only their own school's for a School Admin. */
    private function student($id): User
    {
        abort_unless(Auth::user()->canManageStudent($id), 403);

        return User::where('role', 4)->findOrFail($id);
    }

    public function details($id)
    {
        $student = $this->student($id)->load(['gradeRelation', 'mascotRelation', 'avatarRelation', 'schoolRelation']);

        // a School Admin sees neither the other schools nor their classes
        $own = Auth::user()->isSuperAdmin() ? null : (string) $student->sid;
        $grades = SchoolClass::when($own !== null, fn ($q) => $q->where('sid', $own))->get();
        $mascots = Mascot::all();
        $schools = DB::table('school_domains')
            ->when($own !== null, fn ($q) => $q->where('id', $own))
            ->orderBy('id', 'asc')
            ->get();

        // Bank Admin Functions doc, Screen 2: balance, transaction history,
        // and salary list shown on the same page as the rest of the
        // student's details, instead of three disconnected admin tools.
        $entries = \App\Models\Transaction1::where('user_id', $student->id)->orderByDesc('id')->limit(100)->get();
        $balance = $entries->first()->balance ?? 0;
        $salaryBonuses = \App\Models\SalaryBonus::where('student_id', $student->id)->latest()->get();

        return view('admin.student.details', compact('student', 'grades', 'mascots', 'schools', 'entries', 'balance', 'salaryBonuses'));
    }

    /** One page with everything Zedville keeps about the student, for a family that asks. In the student's language. */
    public function data(Request $request, $id, PersonalData $data)
    {
        $student = $this->student($id);
        $data->note('shown', $student->id, $student->sid, $request->user());

        return PersonalDataController::page($request, $student, false, \App\Support\StudentLanguage::of($student)['language']);
    }

    /** For good, with everything that is theirs. The Citizen ID typed by hand, so that nobody does it by mistake. */
    public function destroy(Request $request, $id, PersonalData $data)
    {
        $student = $this->student($id);
        $request->validate(['confirm' => ['required', 'string']]);
        if (strcasecmp(trim($request->confirm), (string) $student->citizenId) !== 0) {
            return redirect(url('admin/student/details/' . $student->id) . '#privacy')
                ->withErrors(['confirm' => "This isn't the Citizen ID of {$student->name}. Nothing has been deleted."]);
        }
        $data->delete($student, $request->user());

        return redirect('admin/student')->with('success', "{$student->name} has been deleted, with everything that was theirs.");
    }

    public function update_details(Request $request, $id)
    {
        $student = $this->student($id);
        // Only the Super Admin moves a student to another school, and the class must be of that school. The
        // e-mail and the Citizen ID are read-only in the form.
        $school = Auth::user()->isSuperAdmin() && $request->filled('school') ? $request->school : $student->sid;
        $request->validate([
            'fullName' => ['required', 'string', 'max:255'],
            'school' => ['nullable', 'exists:school_domains,id'],
            'grade' => ['nullable', Rule::exists('classes', 'id')->where('sid', (string) $school)],
        ], ['grade.exists' => "This class isn't in the student's school."]);

        $student->sid = $school;
        $student->name = $request->fullName;
        $student->grade = $request->grade;
        $student->mascot = $request->mascot;
        $student->address = $request->address;
        $student->save();
        return redirect('admin/student/details/' . $student->id)->with('success', 'Student details updated successfully.');

    }
    /**
     * Set a new password for an existing student. Needed because
     * add_student()'s password field had no `name` attribute at all
     * until 2026-10-19 - every student added before that fix ended up
     * with an unknown/empty password and no way to log in. See bugs.md.
     */
    public function reset_password(Request $request, $id)
    {
        $student = $this->student($id);

        $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ]);

        $student->password = Hash::make($request->password);
        $student->save();

        return redirect('admin/student/details/' . $student->id)->with('success', 'Password updated.');
    }

    public function add_student(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            // The password input had no `name` attribute at all until now,
            // so this was never actually required or hashed - every
            // admin-created student ended up with an unknown/empty
            // password (bugs.md, 2026-10-19).
            'password' => ['required', 'string', 'min:8'],
        ]);
        $email = $request->email;
        $emailDomain = substr(strrchr($email, "@"), 1); // Gets everything after '@'
        // The address decides the school, as when a student registers (2026-12-22: the form's "Schools" list was
        // ignored whenever a school was selected at the top, and nothing checked that the class was that school's).
        $school = SchoolDomain::where('school_domain', $emailDomain)->first();
        $viewer = Auth::user();
        if (!$school || (!$viewer->isSuperAdmin() && (int) $school->id !== (int) $viewer->sid)) {
            return redirect()->back()
                ->withErrors(['email' => $school ? 'This address belongs to another school.' : "No school has the domain @{$emailDomain}. Add it first in School Domain."])
                ->withInput();
        }
        if ($request->grade && !SchoolClass::where('id', $request->grade)->where('sid', (string) $school->id)->exists()) {
            return redirect()->back()
                ->withErrors(['grade' => "This class isn't in {$school->school_name}, the school of @{$emailDomain}."])
                ->withInput();
        }
        $cityzenId = User::nextCitizenId();
        $user = User::create([
            'sid' => $school->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'citizenId' => $cityzenId, // Generate a unique citizen ID
            'role' => 4,
            'avatar' => random_int(1, 9),
            // The form's Class dropdown (name="grade") was never actually
            // saved - found while building the self-service account-claim
            // flow, which needs this set to verify a student's class code
            // on claim.
            'grade' => $request->grade ?: null,
        ]);
        MailboxScheduler::scheduleForEvent('registration', $user->id);
        return redirect('admin/student')->with('success', "{$user->name} added to {$school->school_name}. Give the student the class code and this password: they finish the account in Register.");
    }
}