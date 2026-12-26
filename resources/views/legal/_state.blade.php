{{-- On top of a school's contract: signed, with what is left to do, or still to sign. --}}
<style>
    .lg-state { display: flex; flex-wrap: wrap; gap: 6px 20px; align-items: center; margin: 0 0 16px; padding: 16px 22px; border-radius: 18px; background: #FFF0D6; color: #5E3700; } .lg-state.is-done { background: #DDF4E9; color: #074D38; } .lg-state b { display: block; font-size: 19px; line-height: 1.3; } .lg-state p { margin: 0; } .lg-state > div { flex: 1 1 340px; } .lg-state ol { margin: 6px 0 0; padding-left: 20px; } .lg-state li { margin-bottom: 4px; }
</style>
<div class="lg-state lg-noprint {{ $contract->isSigned() ? 'is-done' : '' }}">
    @if ($contract->isSigned())
        <div><b>✅ {{ __('legal.sign.signed') }}</b><p>{{ __('legal.sign.signed_by', ['name' => $contract->signer_name, 'position' => $contract->signer_position, 'date' => \App\Support\Legal::date($contract->accepted_at, $language)]) }}</p></div>
        <div><b style="font-size: 16px">{{ __('legal.sign.next') }}</b><ol>@foreach (__('legal.sign.next_items') as $item)<li>{{ $h($item) }}</li>@endforeach</ol></div>
    @else
        <div><b>✍️ {{ __('legal.sign.pending') }}</b><p>{{ __($contract->canBeSigned() ? 'legal.sign.lead' : 'legal.sign.not_yet') }}</p></div>
        @if ($contract->canBeSigned())<a class="lg-btn" href="#sign">{{ __('legal.sign.go') }}</a>@endif
    @endif
</div>
