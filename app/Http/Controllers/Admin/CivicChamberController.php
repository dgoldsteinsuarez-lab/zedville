<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Reach;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Petition;
use App\Models\PetitionSignature;
use App\Models\SchoolDomain;
use Illuminate\Support\Facades\DB;

/** Petitions and the city's quote; the referendums are in ReferendumController. */
class CivicChamberController extends Controller
{
    /**
     * Petitions have no school/class scoping enforced elsewhere, so every
     * query that lists or shows them must go through this. Super Admin sees
     * everything; School Admin is scoped to their own school; Tutor is
     * scoped to only the classes they're actually assigned to (via
     * User::tutoredClasses(), the same source used by the Tutor's student
     * list).
     */
    private function scopePetitionsToViewer($query)
    {
        return $query->seenBy(Auth::user());
    }

    /**
     * A list of theirs, as the rest of the Admin: with a school open, only its own. Those of every school come when they are asked
     * for (?all=1: from the bell, which counts them all), each with its school.
     *
     * @return array{0: mixed, 1: array<string, mixed>} the query, and what admin/partials/which-schools and the list show
     */
    private function ofTheSchoolOpen($query, Request $request): array
    {
        $user = Auth::user();
        $open = $user->isSuperAdmin() ? session('selected_school') : null;
        $all = $open && $request->boolean('all');

        return [$open && !$all ? (clone $query)->where('sid', $open) : clone $query, [
            'all' => $all,
            'elsewhere' => $open && !$all ? Reach::waiting(clone $query, $user)->where('status', 'pending')->where('sid', '!=', $open)->count() : 0,
            'schools' => $user->isSuperAdmin() && (!$open || $all) ? SchoolDomain::pluck('school_name', 'id') : collect(),
        ]];
    }

    /*
    |--------------------------------------------------------------------------
    | PETITION LIST
    |--------------------------------------------------------------------------
    */

    public function petitionIndex(Request $request)
    {
        [$query, $which] = $this->ofTheSchoolOpen($this->scopePetitionsToViewer(Petition::query()), $request);
        // the ones that wait for an answer first
        $petitions = $query->with('creator', 'grade', 'ofClass.grade')->withCount('signatures')
            ->orderByRaw("status = 'pending' desc")
            ->latest()
            ->paginate(15)->withQueryString();

        return view(
            'admin.civic-chamber.petition.index',
            compact('petitions') + $which
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PETITION DETAILS
    |--------------------------------------------------------------------------
    */

    public function petitionShow($id)
    {
        $petition = $this->scopePetitionsToViewer(
            Petition::with('creator', 'grade', 'ofClass.grade')->withCount('signatures')
        )->findOrFail($id);

        return view(
            'admin.civic-chamber.petition.show',
            compact('petition') + ['answers' => Auth::user()->isSuperAdmin() || Auth::user()->isTutor()]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE PETITION
    |--------------------------------------------------------------------------
    */

    public function petitionApprove(Request $request, $id)
    {

        $petition = $this->scopePetitionsToViewer(Petition::with('signatures'))->findOrFail($id);

        $petition->update([

            'status' => 'approved',

            'tutor_feedback' => $request->tutor_feedback,

        ]);

        return back()->with(
            'success',
            'Approved: the class can read it and sign it.'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | REJECT PETITION
    |--------------------------------------------------------------------------
    */

    public function petitionReject(Request $request, $id)
    {

        $petition = $this->scopePetitionsToViewer(Petition::with('signatures'))->findOrFail($id);

        $petition->update([

            'status' => 'rejected',

            'tutor_feedback' => $request->tutor_feedback,

        ]);

        return back()->with(
            'success',
            'Rejected: only its author sees it, with your answer.'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | CLOSE PETITION
    |--------------------------------------------------------------------------
    */

    public function petitionClose(Request $request, $id)
    {

        $petition = $this->scopePetitionsToViewer(Petition::with('signatures'))->findOrFail($id);

        $petition->update([

            'status' => 'closed',

            'tutor_feedback' => $request->input('tutor_feedback', $petition->tutor_feedback),

        ]);

        return back()->with(
            'success',
            'Closed: it is among the past petitions, with your answer.'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE TUTOR FEEDBACK
    |--------------------------------------------------------------------------
    */

    public function petitionFeedback(Request $request, $id)
    {

        $request->validate([

            'tutor_feedback' => 'required',

        ]);

        $petition = $this->scopePetitionsToViewer(Petition::with('signatures'))->findOrFail($id);

        $petition->update([

            'tutor_feedback' => $request->tutor_feedback,

        ]);

        return back()->with(
            'success',
            'Answer saved.'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | DELETE PETITION
    |--------------------------------------------------------------------------
    */

    public function petitionDestroy($id)
    {

        $petition = $this->scopePetitionsToViewer(Petition::with('signatures'))->findOrFail($id);

        PetitionSignature::where('petition_id', $id)->delete();

        $petition->delete();

        return back()->with(
            'success',
            'Petition deleted.'
        );

    }
        /*
    |--------------------------------------------------------------------------
    | THE CITY'S QUOTE (App\Models\CityProposal)
    |--------------------------------------------------------------------------
    | One for each Grade, never of a class or of the whole school. A Tutor
    | answers for any Grade they have at least one Class in.
    */

    private function scopeCityProposalsToViewer($query)
    {
        return $query->seenBy(Auth::user());
    }

    public function cityProposalsIndex(Request $request)
    {
        [$query, $which] = $this->ofTheSchoolOpen($this->scopeCityProposalsToViewer(\App\Models\CityProposal::query()), $request);
        $proposals = $query->with(['proposer:id,name,nickname', 'grade:id,name'])->orderByRaw("status = 'pending' desc")->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('admin.civic-chamber.city-proposals.index', compact('proposals') + $which);
    }

    public function cityProposalApprove($id)
    {
        $proposal = $this->scopeCityProposalsToViewer(\App\Models\CityProposal::query())->findOrFail($id);

        $proposal->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'The students of ' . ($proposal->grade->name ?? 'this grade') . ' now read it on their Dashboard, on the City Map and in City Hall.');
    }

    public function cityProposalReject($id)
    {
        $proposal = $this->scopeCityProposalsToViewer(\App\Models\CityProposal::query())->findOrFail($id);
        // the one its Grade reads now can be taken away too
        $wasShown = $proposal->status === 'approved';

        $proposal->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', $wasShown ? 'Taken away: the students read the quote before it, or Zedville\'s own.' : 'Rejected. The student can propose another one.');
    }
}
