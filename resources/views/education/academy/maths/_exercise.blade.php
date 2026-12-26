{{-- An exercise (App\Support\Maths::exercise): on the left what the student looks at, on the right the question and
     where to answer - a number, two words or the things in the picture. The page puts the marking in .zm-verdict.
     Expects $exercise and $lesson. --}}
@php $unit = in_array($exercise['unit'], ['months', 'weeks', 'years'], true) ? __('maths.w.' . $exercise['unit']) : $exercise['unit']; @endphp
<form class="zm-exercise" data-n="{{ $exercise['n'] }}" data-set="{{ $exercise['set'] }}" autocomplete="off" novalidate>
    <div class="zm-look">
        <div class="zm-scene">@foreach ($exercise['scene'] as $draw) @include('education.academy.maths._draw') @endforeach</div>
        <div class="zm-under">@if ($lesson === 'pisa')<span class="st-kicker">{{ __('maths.pisa_level', ['n' => $exercise['n']]) }}</span>@endif<button type="button" class="zm-skip" data-learn>{{ __('maths.again') }}</button></div>
    </div>
    <div class="zm-ask">
        @php $question = __('maths.ask.' . $exercise['ask'], $exercise['with']); @endphp
        <h2 @class(['st-h', 'is-long' => \App\Support\Hybrid::on() || mb_strlen($question) > 90])>{{ $question }}</h2>
        <div class="zm-reply">
            @if ($exercise['choices'])
                <div class="zm-choices">@foreach ($exercise['choices'] as $choice => $says)<button type="button" class="st-choice" data-choice="{{ $choice }}">{{ __('maths.w.' . $says) }}</button>@endforeach</div>
            @elseif (!$exercise['choose'])
                <label class="zm-input"><input name="answer" type="text" inputmode="decimal" maxlength="20" aria-label="{{ __('maths.answer') }}" placeholder="?">@if ($unit !== '')<span>{{ $unit }}</span>@endif</label>
                <button class="st-btn">{{ __('maths.check') }}</button>
            @endif
        </div>
        <div class="zm-verdict" role="status"></div>
    </div>
</form>
