{{-- The twelve months for a <select>. $chosen: the one selected (1-12) or null; $empty: the text of the first option, none without it. --}}
@isset($empty)<option value="">{{ $empty }}</option>@endisset
@for ($i = 1; $i <= 12; $i++)<option value="{{ $i }}" @selected((int) ($chosen ?? 0) === $i)>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>@endfor
