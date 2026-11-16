<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TaxReturn;
use App\Models\Transaction1;
use App\Services\YouthTax;
use App\Support\Level;
use App\Support\SchoolYear;
use Illuminate\Http\Request;

/**
 * The Tax Office (Hacienda, Finanzamt, Centre des impôts), from the Junior
 * (Daniel, 2026-11-09: "Hacienda informativa, confirmado"): what taxes pay
 * for and the two kinds of taxes for every level; in the Intermediate also the
 * student's youth tax - what was withheld, when the automatic tax return
 * comes and what it gave back (App\Services\YouthTax). Its picture
 * (public/images/tax-office/scene.*) shows when there is one.
 */
class TaxOfficeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $youth = YouthTax::on($user);
        $now = now();

        return view('education.tax-office.index', [
            'youth' => $youth,
            // before the Intermediate: what is coming
            'later' => !$youth && Level::order($user) < Level::INTERMEDIATE,
            'thisMonth' => $youth ? (float) Transaction1::where('user_id', $user->id)->where('description', YouthTax::LINE)
                ->whereYear('transaction_date', $now->year)->whereMonth('transaction_date', $now->month)->sum('amount') : 0.0,
            'figures' => $youth ? YouthTax::figures($user->id) : null,
            'taxMonth' => SchoolYear::monthName(SchoolYear::taxMonthFor($user)),
            'lastReturn' => TaxReturn::where('user_id', $user->id)->latest('filed_at')->first(),
            'image' => collect(['webp', 'png', 'jpg'])->map(fn ($ext) => 'images/tax-office/scene.' . $ext)
                ->first(fn ($path) => is_file(public_path($path))),
        ]);
    }
}
