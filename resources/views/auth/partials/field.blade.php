{{-- One field of a new account: what to write and, if it went wrong, why. $name, $label, $value, $autocomplete, and
     optionally $type, $hint, $placeholder and $more (other attributes, written in the page itself). --}}
<div>
    <label>
        <span class="lf-label">{{ $label }}</span>
        <input class="lf-input" type="{{ $type ?? 'text' }}" name="{{ $name }}" {!! $more ?? '' !!} value="{{ $value }}" required autocomplete="{{ $autocomplete }}" @isset($placeholder) placeholder="{{ $placeholder }}" @endisset @error($name) aria-invalid="true" @enderror>
    </label>
    @error($name)<p class="lf-bad" role="alert">{{ $message }}</p>
    @else @isset($hint)<p class="lf-hint">{{ $hint }}</p>@endisset
    @enderror
</div>
