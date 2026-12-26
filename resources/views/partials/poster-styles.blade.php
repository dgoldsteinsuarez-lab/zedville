{{-- The posters of the poster room (<x-poster>), for the student's room and for Admin. Everything inside a poster is
     measured in hundredths of its width (cqw), so it is the same poster at any size. --}}
@include('partials.fonts', ['of' => ['archivo-black', 'bebas-neue', 'dm-serif-display', 'fredoka']])
<style>
    {{-- the Ƶ, which these typefaces don't have (see partials/icons) --}}
    @foreach (['Archivo Black' => '400', 'Bebas Neue' => '400', 'DM Serif Display' => '400', 'Fredoka' => '600'] as $family => $weight)
        @@font-face { font-family: "{{ $family }}"; font-style: normal; font-weight: {{ $weight }}; font-display: swap; src: url("{{ asset('asset/front/fonts/zed-sign.woff2') }}") format("woff2"); unicode-range: U+1B5; }
    @endforeach
    .zp { position: relative; display: block; width: 100%; aspect-ratio: 7 / 10; overflow: hidden; container-type: inline-size; background: var(--zp-colour, #EDE6D8); }
    .zp img { position: absolute; inset: 0; width: 100%; height: 100%; max-width: none; object-fit: cover; }
    .zp img:not([src]) { visibility: hidden; }
    .zp-words { position: absolute; left: 8cqw; right: 8cqw; top: 7.5cqw; height: calc(var(--zp-room) * 1cqw); display: grid; place-items: center; text-align: center; text-wrap: balance; font-size: calc(var(--zp-size) * 1cqw); color: #14232E; }
    .zp--below .zp-words { top: auto; bottom: 7.5cqw; }
    .zp--light .zp-words { color: #fff; }
    .zp-words b { font-weight: inherit; }
    .zp--dark b { background: linear-gradient(transparent 58%, rgba(255, 255, 255, .72) 58%, rgba(255, 255, 255, .72) 94%, transparent 94%); }
    .zp--light b { color: #FFE27A; }
    .zp--serif .zp-words { font-family: "DM Serif Display", Georgia, serif; font-weight: 400; line-height: 1.1; }
    .zp--round .zp-words { font-family: "Fredoka", "Trebuchet MS", sans-serif; font-weight: 600; line-height: 1.14; }
    .zp--caps .zp-words { font-family: "Bebas Neue", Impact, sans-serif; font-weight: 400; line-height: 1.04; text-transform: uppercase; }
    .zp--black .zp-words { font-family: "Archivo Black", Arial, sans-serif; font-weight: 400; line-height: 1.12; letter-spacing: -.01em; }
</style>
