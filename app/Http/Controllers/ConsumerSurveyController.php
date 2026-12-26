<?php

namespace App\Http\Controllers;

use App\Models\Avatar;
use App\Models\BankAccount;
use App\Models\ConsumerSurvey;
use App\Models\Mascot;
use App\Models\NotificationPreference;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Services\BalanceService;
use App\Services\LedgerService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * The monthly consumer profile survey: the form page and the submit
 * handler that posts a month's groceries/lunch/transport/activities/
 * restaurants as real ledger debits. Extracted out of ProfileController
 * (planning.md Phase 3 #4) - fully self-contained.
 */
class ConsumerSurveyController extends Controller
{
    public function consumerProfileSurvey(): View
    {
        $user = Auth::user();

        $avatar = Avatar::where('status', 1)->get();
        $mascots = Mascot::where('status', 1)->get();
        $grades = SchoolClass::where('status', 1)->get();

        // Get latest consumer survey
        $Consumersurvey = ConsumerSurvey::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->first();

        // Fix for groceries format (string or array)
        $groceriesRaw = $Consumersurvey->groceries ?? '[]';

        $groceryItems = is_array($groceriesRaw)
            ? $groceriesRaw
            : json_decode($groceriesRaw, true);

        $itemNames = collect($groceryItems)->pluck('name')->implode(', ');

        $selectedAvatar = $avatar->firstWhere('id', $user->avatar);
        $hasBankAccount = BankAccount::where('student_id', $user->id)->exists();

        // Settings > Notifications tab: existing prefs, defaulting to
        // enabled for any category the user hasn't touched yet.
        $savedPrefs = NotificationPreference::where('user_id', $user->id)
            ->pluck('enabled', 'category');
        $notificationPreferences = collect(NotificationPreference::CATEGORIES)
            ->mapWithKeys(fn ($category) => [$category => $savedPrefs->get($category, true)]);

        // The page includes the profile form, which shows the student's own
        // street address - same lookup as ProfileController::edit(). Without
        // it the page crashed (Undefined variable $myAddress).
        $myAddress = $user->isStudent()
            ? \App\Services\AddressService::assignForStudent($user)?->load('street')
            : null;

        return view('profile.consumer-profile-survey', [
            'user' => $user,
            'mascots' => $mascots,
            'avatar' => $avatar,
            'selectedAvatar' => $selectedAvatar,
            'grades' => $grades,
            'itemNames' => $itemNames,
            'hasBankAccount' => $hasBankAccount,
            'notificationPreferences' => $notificationPreferences,
            'myAddress' => $myAddress,
        ]);
    }

    public function storesurvey(Request $request)
    {
        $userId = Auth::id();
        $user = Auth::user();

        /* ============================
           1️⃣ Once per calendar month (Daniel, 2026-10-23: the survey is the
           only way to change diet, and only once a month). The first answered
           survey applies this month; a later one applies from next month.
        ============================ */
        if (ConsumerSurvey::doneThisMonth($userId)) {
            return response()->json([
                'status' => false,
                'message' => __('surveys.once_per_month', ['date' => now()->startOfMonth()->addMonth()->translatedFormat('j F')]),
            ], 422);
        }

        // The amounts come from the page: a negative one (lunch -450) let the
        // groceries through without money and took the balance below zero.
        $request->validate([
            'diet' => ['required', \Illuminate\Validation\Rule::in(array_keys(trans('surveys.diets', [], 'en')))],
            'groceries' => ['nullable', 'array'],
            'groceries.*.total_price' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'lunch' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'transport' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'activities' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'restaurants' => ['nullable', 'numeric', 'min:0', 'max:100000'],
        ]);

        $month = ConsumerSurvey::targetMonthFor($userId);
        $surveyMonth = $month->format('M-Y');
        // Next month's profile isn't paid now - charging this month for next
        // month's habits would charge the student twice this month.
        $chargeNow = $month->isSameMonth(now());

        /* ============================
           2️⃣ What this month's profile costs
        ============================ */
        $groceryTotal = collect(is_array($request->groceries) ? $request->groceries : [])->sum(fn ($item) => (float) ($item['total_price'] ?? 0));
        $totalRequired = $groceryTotal + (float) ($request->lunch ?? 0) + (float) ($request->transport ?? 0)
            + (float) ($request->activities ?? 0) + (float) ($request->restaurants ?? 0);

        /* ============================
           3️⃣ Begin DB Transaction
        ============================ */
        DB::beginTransaction();

        try {

            /* ============================
               4️⃣ Without the money yet, nothing is paid and the survey is saved all the
               same: it's a survey (Daniel, 2026-12-22: "when finished, the red sentence
               should not come as it's just the survey"). The month's bills charge it once
               there is money (BankController::chargeMonthlyShopping). Locked, so no other
               spending gets in between.
            ============================ */
            $waiting = $chargeNow && BalanceService::lockedBalance($userId) < round($totalRequired, 2);
            $chargeNow = $chargeNow && !$waiting;

            /* ============================
               6️⃣ Store survey
            ============================ */
            $survey = ConsumerSurvey::updateOrCreate([
                'user_id' => $userId,
                'survey_month' => $surveyMonth,
            ], [
                'sid' => $user->sid,
                'diet' => $request->diet,
                'groceries' => $request->groceries,
                'basket_cost' => $request->basketCost,
                'lunch' => $request->lunch,
                'transport' => $request->transport,
                'activities' => $request->activities,
                'restaurants' => $request->restaurants,
                'total_cost' => $request->totalCost,
            ]);

            /* ============================
               7️⃣ Prepare transaction data
            ============================ */
            $bankAccount = BankAccount::where('student_id', $userId)->first();
            $now = Carbon::now();

            /* ============================
            8️⃣ Store GROCERIES (SINGLE ENTRY)
            ============================ */
            if ($chargeNow && $groceryTotal > 0) {
                LedgerService::post(
                    $userId,
                    'debit',
                    'Needs',
                    (float) $groceryTotal,
                    'Grocery – ' . ucfirst($request->diet),
                    [
                        'sid' => $user->sid,
                        'bank_account_id' => $bankAccount->id ?? null,
                        'transaction_date' => $now,
                    ]
                );
            }

            /* ============================
               9️⃣ Store OTHER expenses
            ============================ */
            $otherExpenses = $survey->bankLines([
                'lunch' => (float) ($request->lunch ?? 0), 'transport' => (float) ($request->transport ?? 0),
                'activities' => (float) ($request->activities ?? 0), 'restaurants' => (float) ($request->restaurants ?? 0),
            ]);

            foreach ($otherExpenses as [$description, , $amount, $category]) {

                if ($chargeNow && $amount > 0) {
                    LedgerService::post(
                        $userId,
                        'debit',
                        $category,
                        (float) $amount,
                        $description,
                        [
                            'sid' => $user->sid,
                            'bank_account_id' => $bankAccount->id ?? null,
                            'transaction_date' => $now,
                        ]
                    );
                }
            }

            /* ============================
               🔟 Commit
            ============================ */
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => $chargeNow || $waiting
                    ? __('surveys.stored', ['month' => $month->translatedFormat('F Y')])
                    : __('surveys.stored_next', ['month' => $month->translatedFormat('F Y')]),
                'data' => $survey,
                // The student's consumer type for the survey's last screen.
                'profile' => ($profile = $survey->profile()) + ['html' => view('surveys._month', ['month' => $profile['month']])->render()],
                'starts_next_month' => !$chargeNow && !$waiting,
                // paid when the salary comes in, not now
                'waiting' => $waiting,
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => __('surveys.failed'),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
