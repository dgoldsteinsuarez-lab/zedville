<?php

namespace App\Http\Controllers;

use App\Models\SchoolContract;
use App\Support\Hybrid;
use App\Support\Legal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/**
 * The legal pages: the legal notice, the privacy policy, the terms, and the contract with schools with what goes with it.
 * A school sees the last ones with its own details behind its private link, and signs there without an account
 * (App\Models\SchoolContract). The texts are in lang/<language>/legal.php, and App\Support\Legal keeps them true.
 */
class LegalController extends Controller
{
    public function show(Request $request, string $page)
    {
        return $this->page($page, Legal::language($request));
    }

    public function school(Request $request, string $token, string $page)
    {
        $contract = SchoolContract::where('token', $token)->firstOrFail();

        // it names a school and whoever signs for it: out of the search engines and of the browser's memory
        return $this->page($page, Legal::language($request, $contract->language), $contract)
            ->header('X-Robots-Tag', 'noindex, nofollow')->header('Cache-Control', 'no-store, private');
    }

    public function sign(Request $request, string $token)
    {
        $contract = SchoolContract::where('token', $token)->firstOrFail();
        $language = Legal::language($request, $contract->language);
        if ($contract->canBeSigned()) {
            $missing = __('legal.sign.errors.missing', [], $language);
            $party = $request->validate([
                'school_name' => 'required|string|max:255', 'school_address' => 'required|string|max:255',
                'signer_name' => 'required|string|max:255', 'signer_position' => 'required|string|max:255',
                'signer_email' => 'required|email|max:255', 'dpo' => 'nullable|string|max:255', 'accept' => 'accepted',
            ], ['required' => $missing, 'string' => $missing, 'max' => $missing, 'email' => __('legal.sign.errors.email', [], $language),
                'accepted' => __('legal.sign.errors.accept', [], $language)]);
            $contract->sign($party, $language);
        }

        return redirect()->to(Legal::url('contract', $language, $contract));
    }

    private function page(string $page, string $language, ?SchoolContract $contract = null)
    {
        App::setLocale($language);

        return Hybrid::without(fn () => response()->view('legal.page', [
            'page' => $page, 'language' => $language, 'contract' => $contract, 'facts' => Legal::facts($language, $contract),
        ]));
    }
}
