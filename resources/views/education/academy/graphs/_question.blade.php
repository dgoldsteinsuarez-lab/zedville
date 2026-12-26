{{-- A question about the graphs (App\Support\Graphs::question): one graph and four options, or a situation and the two
     graphs to choose from. The page puts the marking in .zq-verdict. Expects $question. --}}
@php $long = \App\Support\Hybrid::on() || mb_strlen(strip_tags($question['ask'])) > 70; @endphp
@if ($question['kind'] === 'pair')
    <div class="zq-ask is-pair">
        <span class="st-kicker">{{ $question['ask'] }}</span>
        <h2 @class(['st-h', 'is-long' => \App\Support\Hybrid::on()])>{{ $question['says'] }}</h2>
        <div class="zq-two">
            @foreach ($question['plots'] as $i => $plot)
                <button type="button" class="zq-graph" data-choice="{{ $i }}">{!! $plot->svg(false, __('graphs.graph') . ' ' . ($i + 1)) !!}<span data-name></span></button>
            @endforeach
        </div>
        <div class="zq-verdict" role="status"></div>
    </div>
@else
    <div class="zq-ask">
        <div class="zq-graph zq-look">{!! $question['plots'][0]->svg(false, __('graphs.graph')) !!}</div>
        <div>
            {{-- the names of the curves carry their small letters --}}
            <h2 @class(['st-h', 'is-long' => $long])>{!! $question['ask'] !!}</h2>
            <div class="st-choices st-choices--list">
                @foreach ($question['options'] as $i => $option)<button type="button" class="st-choice" data-choice="{{ $i }}"><span>{!! $option !!}</span></button>@endforeach
            </div>
            <div class="zq-verdict" role="status"></div>
        </div>
    </div>
@endif
