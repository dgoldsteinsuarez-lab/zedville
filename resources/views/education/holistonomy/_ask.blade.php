{{-- A question of «What do you give up?»: whoever gets it wrong reads why, that option goes away and they try again; the right one
     is explained too. Expects $ask, a key of App\Support\Cost::ASKS; $pictures, [option => icon], if they have one. --}}
@php [$options, $right] = \App\Support\Cost::ASKS[$ask]; @endphp
<div class="zu-ask" role="group" aria-labelledby="zu-{{ $ask }}">
    <p class="zp-asks" id="zu-{{ $ask }}">{!! $game['texts']["asks.$ask.q"] !!}</p>
    <div class="zp-picks">@foreach ($options as $option)<button type="button" class="st-choice" x-show="!right('{{ $ask }}') || '{{ $option }}' === '{{ $right }}'" :class="{ 'is-right': took('{{ $ask }}', '{{ $option }}') && '{{ $option }}' === '{{ $right }}', 'is-out': took('{{ $ask }}', '{{ $option }}') && '{{ $option }}' !== '{{ $right }}' }" :disabled="right('{{ $ask }}') || took('{{ $ask }}', '{{ $option }}')" @click="answer('{{ $ask }}', '{{ $option }}')">
        @isset ($pictures[$option])<img src="{{ $game['icons'][$pictures[$option]] }}" alt="">@endisset<span x-html="put('asks.{{ $ask }}.a.{{ $option }}')"></span>
    </button>@endforeach</div>
    <div role="status"><template x-if="last('{{ $ask }}')"><p class="st-answer zu-why" :class="{ 'is-no': !right('{{ $ask }}') }" x-html="put('asks.{{ $ask }}.say.' + last('{{ $ask }}'))"></p></template></div>
</div>
