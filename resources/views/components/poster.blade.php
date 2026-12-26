{{-- One poster of the poster room: the picture and, over its free part, the words (App\Support\Posters::get, or a
     picture an admin uploaded: no words). Its styles are in partials/poster-styles. 'attr' = where the picture's address
     goes: src, or data-… for the ones a page loads later. --}}
@props(['poster', 'picture' => 'small', 'attr' => 'src'])
@if ($poster['key'] ?? null)
    <span {{ $attributes->class(['zp', 'zp--' . $poster['font'], 'zp--' . $poster['ink'], 'zp--below' => $poster['below']]) }}
          style="--zp-colour: {{ $poster['colour'] }}; --zp-size: {{ $poster['size'] }}; --zp-room: {{ $poster['room'] }}">
        <img {{ $attr }}="{{ $poster[$picture] }}" alt="">
        <span class="zp-words"><span>{!! $poster['html'] !!}</span></span>
    </span>
@else
    <span {{ $attributes->class(['zp', 'zp--own']) }}><img {{ $attr }}="{{ $poster[$picture] }}" alt=""></span>
@endif
