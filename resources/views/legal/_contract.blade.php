{{-- The contract for schools: what it says in short, the text - once signed, exactly the one that was accepted - and where to sign. --}}
<style>
    .lg-sec { margin: 30px 0 -20px !important; font-size: 14px; font-weight: 800; letter-spacing: .06em; color: #5E7069; } .lg-doc .lg-a, .lg-doc .lg-n { display: grid; grid-template-columns: 34px minmax(0, 1fr); } .lg-doc .lg-n { margin-left: 34px; }
    .lg-annex { padding-top: 24px; border-top: 2px solid #E3E9E6; }
    .lg-sign { margin-top: 34px; padding: 22px 24px 24px; border: 2px solid #00805F; border-radius: 20px; background: #F6FBF9; scroll-margin-top: 14px; } .lg-sign h2 { margin: 0 0 4px !important; }
    .lg-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 20px; margin: 16px 0; } .lg-fields label { display: block; margin-bottom: 5px; font-size: 15px; font-weight: 700; line-height: 1.35; } .lg-fields label i { font-style: normal; font-weight: 500; color: #5E7069; } .lg-fields small { display: block; margin-top: 5px; font-size: 14px; line-height: 1.4; color: #4C5F58; }
    .lg-fields input { width: 100%; height: 46px; padding: 0 14px; font: inherit; color: inherit; border: 1.5px solid #C9D5D0; border-radius: 12px; background: #fff; } .lg-fields input[aria-invalid] { border-color: #C2412D; }
    .lg-bad { margin: 5px 0 0 !important; font-size: 14px; font-weight: 700; color: #A1341F; }
    .lg-ok { display: flex; gap: 12px; align-items: flex-start; margin: 0 0 6px; font-weight: 700; cursor: pointer; } .lg-ok input { flex: none; width: 22px; height: 22px; margin: 3px 0 0; accent-color: #00805F; }
    @media (max-width: 700px) { .lg-fields { grid-template-columns: minmax(0, 1fr); } .lg-sign { padding: 16px; } .lg-doc .lg-n { margin-left: 14px; } }
    @media print { .lg-doc .lg-a, .lg-doc .lg-n { grid-template-columns: 9mm 1fr; } .lg-doc .lg-n { margin-left: 9mm; } .lg-sec { font-size: 9pt; } }
</style>
<section class="lg-short lg-noprint"><h2>{{ $text['short']['title'] }}</h2><ul>@foreach ($text['short']['items'] as $i => $item)<li><span aria-hidden="true">{{ ['🏫', '🔒', '🤝', '📣', '🧹'][$i] }}</span>{{ $h($item) }}</li>@endforeach</ul><p>{{ $text['short']['note'] }}</p></section>
@if ($contract?->isSigned())
    {!! $contract->document !!}
@else
    @include('legal._contract_text')
    @if ($contract?->canBeSigned())
        <form method="post" action="{{ route('legal.school.sign', $contract->token) }}" class="lg-sign lg-noprint" id="sign" novalidate>
            <input type="hidden" name="lang" value="{{ $language }}">
            <h2>{{ __('legal.sign.title') }}</h2>
            <p>{{ __('legal.sign.lead') }}</p>
            <div class="lg-fields">
                @foreach (['school_name' => 'organization', 'school_address' => 'street-address', 'signer_name' => 'name', 'signer_position' => 'organization-title', 'signer_email' => 'email', 'dpo' => 'off'] as $field => $fill)
                    <div>
                        <label for="f-{{ $field }}">{{ __("legal.sign.$field") }}@if ($field === 'dpo') <i>({{ __('legal.sign.optional') }})</i>@endif</label>
                        <input id="f-{{ $field }}" name="{{ $field }}" type="{{ $field === 'signer_email' ? 'email' : 'text' }}" maxlength="255" autocomplete="{{ $fill }}" value="{{ old($field, $contract->suggested($field)) }}" @if (in_array($field, ['school_address', 'signer_position'], true)) placeholder="{{ __("legal.sign.{$field}_example") }}" @endif @error($field) aria-invalid="true" aria-describedby="e-{{ $field }}" @enderror>
                        @error($field)<p class="lg-bad" id="e-{{ $field }}">{{ $message }}</p>@enderror
                        @if ($field === 'dpo')<small>{{ __('legal.sign.dpo_help') }}</small>@endif
                    </div>
                @endforeach
            </div>
            <label class="lg-ok"><input type="checkbox" name="accept" value="1" @checked(old('accept'))> <span>{!! str_replace('<a ', '<a target="_blank" rel="noopener" ', $h(__('legal.sign.accept'))) !!}</span></label>
            @error('accept')<p class="lg-bad">{{ $message }}</p>@enderror
            <button class="lg-btn" style="margin-top: 12px">{{ __('legal.sign.button') }}</button>
        </form>
        @if ($errors->any())<script>document.getElementById('sign').scrollIntoView(); (document.querySelector('.lg-sign [aria-invalid]') || document.querySelector('.lg-ok input')).focus({ preventScroll: true });</script>@endif
    @endif
@endif
