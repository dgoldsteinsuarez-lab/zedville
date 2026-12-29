{{-- The end of an activity of the Kiosk: what to ask of any piece of news. $index: its place after the stories; $asks: the tricks whose
     question is shown. An activity of the class goes on to the Dashboard. --}}
<section class="zy-end" x-show="at === {{ $index }}" x-cloak>
    <template x-if="at === {{ $index }}"><div id="zy-now" class="zy-side" tabindex="-1">
        <h2 class="st-h">{{ __('kiosk.end') }}</h2>
        <p class="st-p">{{ __('kiosk.end_ask') }}</p>
        <ul class="zy-asks">
            @foreach ($asks as $ask)<li><b>{{ __("kiosk.tricks.$ask.ask") }}</b><span>{{ __("kiosk.tricks.$ask.name") }}</span></li>@endforeach
        </ul>
        <p class="st-note">{{ __('kiosk.end_note') }}</p>
        <div class="zg-buttons"><a class="st-btn" href="{{ $state->position ? route('dashboard') : route('kiosk.index') }}">{{ __('kiosk.finish') }}</a></div>
    </div></template>
</section>
