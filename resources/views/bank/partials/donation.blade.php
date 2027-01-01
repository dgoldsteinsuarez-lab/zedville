{{-- The monthly donation (App\Services\DonationService; Daniel, 2026-11-08: "tienen que aprender a
     hacerlo en el banco"): the student picks one of the city's charities - all of them here, with
     picture and account number (2026-12-22: "the Bank is not giving me the Info to easy choose") -
     then a standing order of 4-6% of the salary, every month from the first date to the end of the
     school year, checked in words before it's set. The charity goes to the student's beneficiaries.
     It can't be cancelled, only moved to another charity. The next school year it's set up again,
     last year's charity and amount filled in to keep or change. --}}
@php
    [$donMin, $donMax] = $donationRange;
    $npoName = fn ($npo) => ct('activities', $npo->name);
    $digits = fn ($n) => preg_replace('/\D/', '', (string) $n);
    $others = $donation ? $charities->reject(fn ($c) => $digits($c->account_number) === $digits($donation->account_number))->values() : $charities;
    $yearEnd = $date(\App\Services\DonationService::yearEnd(now(), auth()->user()));
    $lastCharity = $lastDonation ? $charities->first(fn ($c) => $digits($c->account_number) === $digits($lastDonation->account_number)) : null;
@endphp
<style>
    .zb-npos { display: grid; gap: 12px; grid-template-columns: repeat(auto-fill, minmax(155px, 1fr)); margin: 0 0 16px; padding: 0; border: 0; min-width: 0; }
    .zb-npos legend { padding: 0; margin-bottom: 10px; font: 800 17px/1.3 "Manrope", sans-serif; color: #0F2A22; }
    .zb-npo { position: relative; display: flex; flex-direction: column; overflow: hidden; border: 2px solid #D2DDDB; border-radius: 14px; background: #fff; cursor: pointer; }
    .zb-npo:hover { border-color: #00A47D; }
    .zb-npo input { position: absolute; opacity: 0; pointer-events: none; }
    .zb-npo:has(input:checked) { border-color: #00A47D; background: #F0FBF7; box-shadow: 0 0 0 3px rgba(0, 164, 125, .2); }
    .zb-npo:has(input:focus-visible) { outline: 3px solid #0F2A22; outline-offset: 2px; }
    .zb-npo:has(input:checked)::after { content: "✓"; position: absolute; top: 8px; right: 8px; width: 28px; height: 28px; display: grid; place-items: center;
        border-radius: 99px; background: #00A47D; color: #fff; font-weight: 800; }
    .zb-npo img, .zb-npo-pic { width: 100%; height: 96px; object-fit: cover; background: #E2F6EF; }
    .zb-npo-cause { padding: 6px 12px; background: #FFF7ED; color: #B45309; font: 800 13px/1.3 "Manrope", sans-serif; }
    .zb-npo-text { display: block; padding: 10px 12px 12px; }
    .zb-npo-text b { display: block; overflow-wrap: anywhere; hyphens: auto; font: 800 15px/1.3 "Manrope", sans-serif; color: #0F2A22; margin-bottom: 2px; }
</style>
@if ($donation)
    <section class="zb-card" aria-labelledby="zb-don" style="margin-bottom:16px">
        <h2 id="zb-don"><span aria-hidden="true">🔒</span> {{ __('bank_ui.donation_yours') }}</h2>
        <div class="zb-check">
            <p><b>{{ $donation->targetLabel($bankAccount) }}</b> · {{ zeds($donation->amount) }} · {{ __('bank_ui.freq_monthly') }}</p>
            <p class="zb-small">{{ __('bank_ui.next_run', ['date' => $date($donation->next_run_at)]) }}</p>
            @if ($donation->end_date)
                <p class="zb-small">{{ __('bank_ui.donation_until', ['date' => $date($donation->end_date)]) }}</p>
            @endif
            @if ($donation->failure === 'insufficient_balance')
                <p class="zb-warn">{{ __('bank_ui.last_failed') }}</p>
            @endif
        </div>
        <p class="zb-help" style="margin:0">{{ __('bank_ui.donation_lock') }}</p>
    </section>
    <form method="POST" action="{{ route('bank.donation_change') }}" class="zb-card" x-data="{ npo: '' }">
        @csrf
        @if ($invited = \App\Services\DonationService::invitation(auth()->user()))
            <div class="zb-check" style="display:flex;gap:10px 16px;flex-wrap:wrap;align-items:center;justify-content:space-between">
                <p style="margin:0">{{ __('bank_ui.donation_invite', ['name' => $npoName($invited)]) }}</p>
                <button type="submit" name="keep" value="1" class="whiteBtn">{{ __('bank_ui.donation_keep', ['name' => $donation->targetLabel($bankAccount)]) }}</button>
            </div>
        @endif
        @include('bank.partials.charity-cards', ['list' => $others, 'legend' => __('bank_ui.donation_move_to')])
        <button type="submit" class="themeBtn" x-bind:disabled="!npo">{{ __('bank_ui.donation_change') }}</button>
    </form>
@else
    <form x-ref="don" method="POST" class="zb-card" action="{{ route('bank.donation_store') }}" x-data="zbDonation()" @submit="busy = true">
        @csrf
        <div x-show="step === 'form'">
            @if ($lastDonation)
                <p class="zb-check">{{ __('bank_ui.donation_last', ['name' => $lastDonation->targetLabel($bankAccount), 'amount' => zeds($lastDonation->amount)]) }}</p>
            @endif
            @include('bank.partials.charity-cards', ['list' => $charities, 'legend' => __('bank_ui.donation_charity')])
            <div class="zb-row2" style="max-width:640px;grid-template-columns:repeat(auto-fit, minmax(140px, 1fr))">
                <div class="zb-field">
                    <label for="zb-don-amount">{{ __('bank_ui.amount') }} (Ƶ)</label>
                    <input id="zb-don-amount" name="amount" type="number" step="1" min="{{ $donMin }}" max="{{ $donMax }}" class="form-control" x-model="amount" required>
                    <p class="zb-help">{{ __('bank_ui.donation_range', ['min' => zeds($donMin), 'max' => zeds($donMax)]) }}</p>
                </div>
                <div class="zb-field">
                    <label for="zb-don-start">{{ __('bank_ui.first_date') }}</label>
                    <input id="zb-don-start" type="date" name="start_date" class="form-control" x-model="start" min="{{ now()->toDateString() }}" required>
                    <p class="zb-help">{{ __('bank_ui.donation_every', ['date' => $yearEnd]) }}</p>
                </div>
            </div>
            <button type="button" class="themeBtn" @click="check()">{{ __('bank_ui.review') }} →</button>
        </div>
        <div x-show="step === 'check'" x-cloak>
            <div class="zb-check">
                <p x-text="summary()"></p>
                <p class="zb-small">{{ __('bank_ui.account_number') }}{{ colon() }} <b class="zb-num" x-text="(npos[npo] || {}).number"></b></p>
                <p class="zb-small" x-text="startText()"></p>
                <p class="zb-small">{{ __('bank_ui.donation_lock') }}</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <button type="button" class="whiteBtn" @click="step = 'form'">← {{ __('bank_ui.change') }}</button>
                <button type="submit" class="themeBtn" x-ref="confirm" x-bind:disabled="busy">{{ __('bank_ui.donation_set') }}</button>
            </div>
        </div>
    </form>
@endif

<script>
    function zbDonation() {
        const npos = @js($charities->mapWithKeys(fn ($c) => [$c->id => ['name' => $npoName($c), 'number' => trim($c->account_number)]]));
        const locale = @js(app()->getLocale() === 'en' ? 'en-GB' : app()->getLocale());
        const money = @js(\App\Support\Money::style());
        return {
            step: 'form', busy: false, npos,
            fmt(n) {
                const v = Math.round((Number(n) || 0) * 100) / 100;
                const [whole, cents] = Math.abs(v).toFixed(2).split('.');
                const s = whole.replace(/\B(?=(\d{3})+(?!\d))/g, money.thou) + (cents === '00' ? '' : money.dec + cents);
                return money.before ? 'Ƶ ' + s : s + ' Ƶ';
            },
            // last school year's charity and amount, to keep or change
            npo: @js((string) old('npo', optional($lastCharity)->id ?? '')),
            amount: @js(old('amount', $lastDonation ? round($lastDonation->amount) : '')),
            start: @js(old('start_date', now()->toDateString())),
            summary() {
                return zvSay(@js(\App\Support\Hybrid::forScript('bank_ui.summary_donate')), { amount: this.fmt(this.amount), name: (npos[this.npo] || {}).name || '' });
            },
            startText() {
                if (!this.start) return '';
                const say = (language) => new Date(this.start + 'T12:00:00').toLocaleDateString(language, { day: 'numeric', month: 'long', year: 'numeric' }).replace(/^1 (?=\p{L}{3})/u, language === 'fr' ? '1er ' : '1 ');
                return zvSay(@js(\App\Support\Hybrid::forScript('bank_ui.donation_first')), { date: { own: say(locale), en: say('en-GB') } });
            },
            check() {
                if (!this.$refs.don.reportValidity()) return;
                this.step = 'check';
                this.$nextTick(() => this.$refs.confirm.focus());
            },
        };
    }
</script>
