{{-- A topic's graphs, small, in one or two rows: a tap opens one bigger with its name and what there is to see in it
     (the page's window). Expects $graphs (App\Support\Graphs::graphs). --}}
@php $few = count($graphs) <= 5; @endphp
<div class="zq-head"><p class="st-p">{{ __('graphs.bigger') }}</p><button type="button" class="st-btn" data-practise>{{ __('graphs.practise') }}</button></div>
<div @class(['zq-all', 'is-few' => $few]) style="--n: {{ $few ? count($graphs) : (int) ceil(count($graphs) / 2) }}">
    @foreach ($graphs as $id => $graph)
        @php $name = __('graphs.g.' . $id . '.name'); @endphp
        <button type="button" class="zq-one" data-open="{{ $loop->index }}">{!! $graph['draw']()->svg(true) !!}<span>{{ \App\Support\Hybrid::side($name, 'target') }}</span>
            <template><h2 class="st-h">{{ $name }}</h2>@unless (\App\Support\Hybrid::on())<p class="st-p">{{ __('graphs.g.' . $id . '.why') }}</p>@endunless</template></button>
    @endforeach
</div>
