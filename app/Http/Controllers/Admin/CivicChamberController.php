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
        return $query->seenBy(Auth::user());
    }

    /*
    |--------------------------------------------------------------------------
    | PETITION LIST
    |--------------------------------------------------------------------------
    */

    public function petitionIndex()
    {
        // the ones that wait for an answer first
        $petitions = $this->scopePetitionsToViewer(
            Petition::with('creator', 'grade', 'ofClass.grade')->withCount('signatures')
        )
        ->orderByRaw("status = 'pending' desc")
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
    | CITY NAME / QUOTE PROPOSALS (Admin Roles & Permissions doc §2.4/§3)
    |--------------------------------------------------------------------------
    | Scoped by Grade (never class, never whole-school) - changing the city
    | name/quote is always Grade-wide. A Tutor may approve for any Grade
    | they have at least one Class in, not just their own sid.
    */

    private function scopeCityProposalsToViewer($query)
    {
        return $query->seenBy(Auth::user());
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
