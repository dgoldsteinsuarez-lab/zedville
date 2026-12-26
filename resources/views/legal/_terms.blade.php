@foreach ($sections as $id => $section)<section><h2 id="{{ $id }}">{{ $section[0] }}</h2>@include('legal._blocks', ['blocks' => array_slice($section, 1)])</section>@endforeach
