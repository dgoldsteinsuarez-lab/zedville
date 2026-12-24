{{-- The 3D icons in place of the computer's own emojis, on every page (see the script). --}}
{{-- The site's two typefaces have no Ƶ, so the browser took it from any other font: this is Manrope's own Z
     with its bar (public/asset/front/fonts, OFL), given to both of them for that one letter. The weights are
     written as Google writes them, or the browser would use this one for the whole text. --}}
<style>
    @foreach (['Manrope' => '200 800', 'Open Sans' => '300 800'] as $family => $weights)
        @@font-face { font-family: "{{ $family }}"; font-style: normal; font-weight: {{ $weights }}; font-display: swap; src: url("{{ asset('asset/front/fonts/zed-sign.woff2') }}") format("woff2"); unicode-range: U+1B5; }
    @endforeach
    .zi { display: inline-block; width: 1.25em; height: 1.25em; max-width: none; vertical-align: -.26em; object-fit: contain; flex: none; border: 0; margin: 0; padding: 0; background: none; border-radius: 0; box-shadow: none; }
</style>
<script src="{{ asset('asset/front/js/zed-icons.js') }}?v={{ filemtime(public_path('asset/front/js/zed-icons.js')) }}" data-base="{{ asset('images/icons') }}"></script>
