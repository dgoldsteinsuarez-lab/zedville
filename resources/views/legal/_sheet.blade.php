<section><h2>{{ $text['record']['title'] }}</h2>@include('legal._rows', ['rows' => $text['record']['rows']])</section>
<section><h2>{{ $text['risks']['title'] }}</h2>@include('legal._blocks', ['blocks' => [$text['risks']['rows']]])</section>
@foreach (['assessment', 'school'] as $part)<section><h2>{{ $text[$part][0] }}</h2>@include('legal._blocks', ['blocks' => array_slice($text[$part], 1)])</section>@endforeach
