<section class="lg-short"><h2>{{ $text['short']['title'] }}</h2><ul>@foreach ($text['short']['items'] as $i => $item)<li><span aria-hidden="true">{{ ['🏫', '📝', '🙅', '👀', '🚫', '🔎'][$i] }}</span>{{ $h($item) }}</li>@endforeach</ul></section>
@php if (!\App\Models\LegalDetail::current()->isComplete()) $sections['who'][2] = $text['testing']; @endphp
@include('legal._terms')
