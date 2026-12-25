<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Petition;
use App\Models\PetitionSignature;
use Illuminate\Support\Facades\DB;

/** Petitions and the city's name and quote; the referendums are in ReferendumController. */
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
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isSchoolAdmin()) {
            return $query->where('sid', $user->sid);
        }

        if ($user->isTutor()) {
            $classIds = $user->tutoredClasses()->pluck('classes.id');
            return $query->whereIn('class_id', $classIds);
        }

        // Unknown/other role reaching this point (shouldn't happen given the
        // route middleware) — show nothing rather than everything.
        return $query->whereRaw('1 = 0');
    }

    /*
    |--------------------------------------------------------------------------
    | PETITION LIST
    |--------------------------------------------------------------------------
    */

    public function petitionIndex()
    {
        $petitions = $this->scopePetitionsToViewer(
            Petition::with('signatures', 'creator')
        )
        ->latest()
        ->paginate(15);

        return view(
            'admin.civic-chamber.petition.index',
            compact('petitions')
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
            Petition::with('signatures', 'creator')
        )->findOrFail($id);

        return view(
            'admin.civic-chamber.petition.show',
            compact('petition')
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
            'Petition Approved Successfully'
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
            'Petition Rejected Successfully'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | CLOSE PETITION
    |--------------------------------------------------------------------------
    */

    public function petitionClose($id)
    {

        $petition = $this->scopePetitionsToViewer(Petition::with('signatures'))->findOrFail($id);

        $petition->update([

            'status' => 'closed',

        ]);

        return back()->with(
            'success',
            'Petition Closed Successfully'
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
            'Tutor Feedback Updated Successfully'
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
            'Petition Deleted Successfully'
        );

    }
        /*
    |--------------------------------------------------------------------------
    | CITY NAME / QUOTE PROPOSALS (Admin Roles & Permissions doc §2.4/§3)
    |--------------------------------------------------------------------------
    | Scoped by Grade (never class, never whole-school) - changing the city
    | name/quote is always Grade-wide. A Tutor may approve for any Grade
    | they have at least one Class in, not just their own sid.
    */

    private function scopeCityProposalsToViewer($query)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isSchoolAdmin()) {
            return $query->where('sid', $user->sid);
        }

        if ($user->isTutor()) {
            $gradeIds = $user->tutoredClasses()->pluck('classes.grade_id')->filter()->unique();
            return $query->whereIn('grade_id', $gradeIds);
        }

        return $query->whereRaw('1 = 0');
    }

    public function cityProposalsIndex()
    {
        $proposals = $this->scopeCityProposalsToViewer(
            \App\Models\CityProposal::with(['proposer:id,name,nickname', 'grade:id,name'])->orderByDesc('id')
        )->paginate(20);

        return view('admin.civic-chamber.city-proposals.index', compact('proposals'));
    }

    public function cityProposalApprove($id)
    {
        $proposal = $this->scopeCityProposalsToViewer(\App\Models\CityProposal::query())->findOrFail($id);

        $proposal->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Proposal approved - it is now live in City Hall.');
    }

    public function cityProposalReject($id)
    {
        $proposal = $this->scopeCityProposalsToViewer(\App\Models\CityProposal::query())->findOrFail($id);

        $proposal->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Proposal rejected.');
    }
}
