{{-- The Intermediate and after (App\Services\SaverService; Daniel, 2026-11-04: "los 20% de ahorro no
     es regla fija, él deberá ajustarlo cada mes si lo necesita"): what the student has saved month by
     month (2026-12-29: "¿cómo comprobar si está ahorrando o cuánto ... si ya no se aplica la regla?"),
     this month's in Ƶ, everything saved so far, and the share of the salary that goes to their
     Emergency Fund on payday, which they change when they need to. --}}
@php
    $pct = fn ($n) => ($n < 0 ? '−' : '') . \App\Support\Money::percent(abs($n) / 100);
    $saved = end($savedMonths) ?: ['amount' => 0, 'percent' => 0];
@endphp
<section class="zb-card" style="margin-top:16px" aria-labelledby="zb-saver">
    <h2 id="zb-saver">{{ __('bank_ui.saver_title') }}</h2>
    <div class="zb-saver">
        @if ($savedMonths)
            @include('partials.saved-months', ['months' => $savedMonths, 'share' => $fundPercent])
        @endif
        <div>
            <div class="zb-label" style="margin:0">{{ __('bank_ui.saver_this') }}</div>
            <div class="zb-amount">{{ zeds($saved['amount']) }}</div>
            {{-- once Zed Directo is open (App\Services\ZedDirecto), what goes there is saved too --}}
            <p class="zb-muted" style="margin:0">{{ __(\App\Services\ZedDirecto::open($user) ? 'bank_ui.saver_saved_zd' : 'bank_ui.saver_saved', ['percent' => $pct($saved['percent'])]) }}</p>
            <p class="zb-muted" style="margin:6px 0 0">{{ __('bank_ui.saver_total', ['amount' => \App\Support\Money::said(\App\Services\SavingsLedger::total($bankAccount))]) }}</p>
            @if (($invested = \App\Services\Investments::worth($user->id)) > 0)
                <p class="zb-muted" style="margin:0">{{ __('invest.saver', ['amount' => \App\Support\Money::said($invested)]) }}</p>
            @endif
            {{-- from the Advance, a month of play is several months for saved money (App\Support\Level::turnMonths) --}}
            @if (($turn = \App\Support\Level::turnMonths($user)) > 1)
                <p class="zb-small" style="margin:6px 0 0">{{ __('bank_ui.turn_note', ['level' => optional(optional(optional($user->gradeRelation)->grade)->level)->name, 'months' => $turn]) }}</p>
            @endif
            <form method="POST" action="{{ route('bank.fund_percent') }}" style="margin-top:14px">
                @csrf
                <div class="zb-field" style="margin:0">
                    <label for="zb-fund-percent">{{ __('bank_ui.saver_share') }}</label>
                    <div class="zb-saver-share">
                        <select id="zb-fund-percent" name="percent" class="form-control">
                            @foreach (\App\Services\SaverService::OPTIONS as $option)
                                <option value="{{ $option }}" @selected((int) round($fundPercent) === $option)>{{ $pct($option) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="whiteBtn">{{ __('bank_ui.saver_save') }}</button>
                    </div>
                    <p class="zb-help">{{ __('bank_ui.saver_share_help') }}</p>
                </div>
            </form>
        </div>
    </div>
</section>
<style>
    .zb-saver { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 18px 34px; align-items: center; } .zb-saver .zsm { --tall: 230px; }
    .zb-saver-share { display: flex; gap: 10px; } .zb-saver-share select { flex: 1; } .zb-saver-share button { flex: none; }
    @media (max-width: 760px) { .zb-saver { grid-template-columns: minmax(0, 1fr); } }
</style>
