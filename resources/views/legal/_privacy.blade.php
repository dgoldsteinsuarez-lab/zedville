<section class="lg-short"><h2>{{ $text['short']['title'] }}</h2><ul>@foreach ($text['short']['items'] as $i => $item)<li><span aria-hidden="true">{{ ['🏫', '📝', '🙅', '👀', '🚫', '🔎'][$i] }}</span>{{ $h($item) }}</li>@endforeach</ul></section>
@include('legal._terms')
