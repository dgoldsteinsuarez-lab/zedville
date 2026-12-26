{{-- A password with its eye to see it, what it needs and, if it went wrong, why. $name, $label, $autocomplete, and
     optionally $placeholder, $hint, $focus and $off (not asked for now: neither required nor sent). --}}
<div>
    <label>
        <span class="lf-label">{{ $label }}</span>
        <span class="lf-pw">
            <input class="lf-input" type="password" name="{{ $name }}" required autocomplete="{{ $autocomplete }}" @isset($placeholder) placeholder="{{ $placeholder }}" @endisset @if ($autocomplete === 'new-password') minlength="8" @endif @if ($focus ?? false) autofocus @endif @if ($off ?? false) disabled @endif>
            <button type="button" class="lf-eye" data-toggle-pw data-show="{{ __('login.show_password') }}" data-hide="{{ __('login.hide_password') }}" aria-label="{{ __('login.show_password') }}">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
        </span>
    </label>
    @isset($hint)<p class="lf-hint">{{ $hint }}</p>@endisset
</div>
