{{-- The city's charities as cards to pick from (the monthly donation): $list, $legend; Alpine's `npo` holds the choice. --}}
<fieldset class="zb-npos">
    <legend>{{ $legend }}</legend>
    @foreach ($list as $charity)
        <label class="zb-npo">
            <input type="radio" name="npo" value="{{ $charity->id }}" x-model="npo" required>
            @if ($picture = \App\Services\DonationService::picture($charity))
                <img src="{{ $picture }}" alt="" loading="lazy">
            @else
                <span class="zb-npo-pic" aria-hidden="true"></span>
            @endif
            @if (optional($donationCause)->id === $charity->id)<span class="zb-npo-cause">{{ __('bank_ui.donation_cause') }}</span>@endif
            <span class="zb-npo-text">
                <b>{{ $npoName($charity) }}</b>
                <span class="zb-num">{{ trim($charity->account_number) }}</span>
            </span>
        </label>
    @endforeach
</fieldset>
