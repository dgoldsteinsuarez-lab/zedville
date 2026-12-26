{{-- Something to try in an article of the Wellbeing Room. $a = App\Support\Wellbeing::article; its words are $w.
     The page's script (well-being-room) moves them; what a slider says is written here, value by value. --}}
@php $w = $a['words']; @endphp
<p class="wr-ask">{{ $w['ask'] }}</p>
@switch($a['tool'])
    @case('turn')
        <div class="wr-turn">
            @foreach ($a['options'] as $option)
                <button type="button" class="wr-flip" aria-pressed="false">
                    <span class="wr-front">{{ $w[$option] }}</span>
                    <span class="wr-back" aria-hidden="true">{{ $w[$option . '_says'] }}</span>
                </button>
            @endforeach
        </div>
        @break

    @case('choose')
        <div class="wr-choose">
            @foreach ($a['options'] as $option)
                <button type="button" class="wr-option" data-says="{{ $option }}" data-right="{{ $option === $a['right'] ? 1 : 0 }}" aria-pressed="false">{{ $w[$option] }}</button>
            @endforeach
        </div>
        <div class="wr-says" role="status">
            @foreach ($a['options'] as $option)<p data-answer="{{ $option }}" hidden>{{ $w[$option . '_says'] }}</p>@endforeach
        </div>
        @break

    @case('say')
        <div class="wr-choose wr-say">
            @foreach ($a['options'] as $option)
                <button type="button" class="wr-option" data-right="1" aria-pressed="false">{{ $w[$option] }}</button>
            @endforeach
        </div>
        <div class="wr-says" role="status"><p data-answer="any" hidden>{{ $w['result'] }}</p></div>
        @break

    @case('slide')
        @php
            // each value of the slider: [what it says on the slider, what comes out of it]
            $comma = fn (float $n) => app()->getLocale() === 'en' ? (string) $n : str_replace('.', ',', (string) $n);
            $clock = fn (float $hour) => sprintf('%d:%02d', floor(fmod($hour + 24, 24)), round(fmod($hour + 24, 1) * 60));
            [$steps, $start] = match ($a['key']) {
                'games' => [array_map(fn ($n) => [zeds($n, 0), zeds($n * 52, 0)], range(0, 20)), 3],
                'sleep' => [array_map(fn ($n) => [$clock($n), $clock($n - 10) . ' – ' . $clock($n - 8)], range(5.5, 10, .25)), 6],
                'screens' => [array_map(fn ($n) => [$comma($n) . "\u{00A0}h", __('wellbeing.items.screens.days', ['n' => (int) round($n * 365 / 24)])], range(0, 10, .5)), 6],
            };
        @endphp
        <div class="wr-slide" data-steps="{{ json_encode($steps, JSON_UNESCAPED_UNICODE) }}">
            <output class="wr-value">{{ $steps[$start][0] }}</output>
            <input type="range" min="0" max="{{ count($steps) - 1 }}" value="{{ $start }}" step="1" aria-label="{{ \App\Support\Hybrid::plain($w['ask']) }}" aria-valuetext="{{ \App\Support\Hybrid::plain($steps[$start][0]) }}">
            <p class="wr-result"><span>{{ $w['result'] }}</span> <b>{{ $steps[$start][1] }}</b></p>
        </div>
        @break

    @case('breathe')
        <div class="wr-breathe" data-in="{{ \App\Support\Hybrid::plain($w['in']) }}" data-out="{{ \App\Support\Hybrid::plain($w['out']) }}" data-start="{{ \App\Support\Hybrid::plain($w['start']) }}">
            <button type="button" class="wr-circle"><span class="wr-ring" aria-hidden="true"></span><span class="wr-word">{{ $w['start'] }}</span><span class="wr-count" aria-hidden="true"></span></button>
            <span class="wr-time" aria-hidden="true">0:00</span>
        </div>
        @break

    @case('fill')
        <div class="wr-fill" data-text="{{ \App\Support\Hybrid::plain(__('wellbeing.items.move.result', ['n' => '#n'])) }}" data-done="{{ \App\Support\Hybrid::plain($w['done']) }}">
            <div class="wr-chips">
                @foreach (\App\Support\Wellbeing::FILL as $option => $minutes)
                    <button type="button" class="wr-chip" data-minutes="{{ $minutes }}" aria-pressed="false">{{ $w[$option] }} <b>{{ $minutes }}</b></button>
                @endforeach
            </div>
            <div class="wr-hour"><i></i></div>
            <p class="wr-result" role="status">{{ __('wellbeing.items.move.result', ['n' => 0]) }}</p>
        </div>
        @break
@endswitch
