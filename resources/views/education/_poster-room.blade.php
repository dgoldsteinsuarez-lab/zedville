{{-- The poster room behind the door of the department (Daniel, 2026-12-25): a wall with thirteen frames; $wall = what
     hangs in them (App\Services\PosterWall). A poster opens big, with who said it and what it means in other words;
     a hybrid class is only informed: the English sentence instead of the explanation. The student says which one they like
     best, and it hangs beside their closet too: one of the visits to the city (App\Support\CityVisits), that opens this page
     with ?room=posters.
     asset/front/js/efd.js opens and closes it (#doorModal), and gives the points for coming in. --}}
@php
    $hybrid = \App\Support\Hybrid::on();
    $language = app()->getLocale();
    $favourite = \App\Services\Wardrobe::poster(auth()->user())['ref'] ?? null;
    // the thirteen openings of the wall (images/poster-room/wall.webp was drawn at 2816 × 1536), in the order in which
    // the places are used: the big ones first, and never two neighbours one after the other
    $frames = [
        [822, 665, 264, 426], [1904, 255, 258, 419], [1173, 446, 269, 378], [1854, 786, 245, 359], [500, 673, 247, 338],
        [1206, 954, 205, 315], [1546, 104, 214, 270], [895, 246, 189, 304], [1558, 548, 192, 271], [625, 307, 200, 276],
        [1167, 98, 190, 254], [1543, 976, 162, 255], [2138, 775, 142, 206],
    ];
    $percent = fn (int $value, int $of) => round($value / $of * 100, 3) . '%';
@endphp
@push('styles')
    @include('partials.poster-styles')
    <style>
        .pr { position: fixed; inset: 0; z-index: 50; display: flex; flex-direction: column; overflow: hidden; background: #E4D9C6; color: #1F2E2A; font-family: Manrope, sans-serif; }
        .pr.hidden { display: none; }
        .pr-bar { position: relative; z-index: 5; display: flex; flex-wrap: wrap; align-items: center; gap: 8px 16px; padding: 12px 72px 12px 16px; }
        .pr-title { font: 400 27px/1.1 "DM Serif Display", Georgia, serif; }
        .pr-hint { font-size: 15px; line-height: 1.4; }
        .pr .lib-close { z-index: 6; }
        /* the picture covers the room, but never so big that a frame falls outside: they are between 3 and 86 % of its
           height and between 17 and 82 % of its width */
        .pr-room { position: relative; flex: 1; min-height: 0; container-type: size; }
        .pr-wall { --w: min(max(100cqw, 183.3cqh), 213cqh, 148cqw); position: absolute; left: 50%; top: clamp(100cqh - var(--w) * .54545, 50cqh - var(--w) * .2427, 0px); width: var(--w); aspect-ratio: 2816 / 1536; transform: translateX(-50%); }
        .pr-wall > img { position: absolute; inset: 0; width: 100%; height: 100%; max-width: none; z-index: 2; pointer-events: none; }
        .pr-frame { position: absolute; z-index: 1; overflow: hidden; container-type: size; background: #F4EEE2; }
        .pr-frame .zp { position: absolute; left: 50%; top: 50%; width: max(100cqw, 70cqh); transform: translate(-50%, -50%); }
        .pr-open { position: absolute; z-index: 3; cursor: zoom-in; border-radius: 2px; transition: background-color .2s; }
        .pr-open:hover { background: rgba(255, 255, 255, .12); }
        .pr-open:focus-visible { outline: 3px solid #016950; outline-offset: 3px; }
        .pr-new { position: absolute; top: -9px; right: -11px; padding: 2px 9px; border-radius: 99px; background: #E5484D; color: #fff; font-size: 12.5px; font-weight: 800; line-height: 1.35; transform: rotate(6deg); box-shadow: 0 2px 6px rgba(0, 0, 0, .25); }
        /* the student's favourite */
        .pr-heart { position: absolute; bottom: -11px; right: -11px; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 99px; background: #fff; color: #D6334A; font-size: 21px; line-height: 1; box-shadow: 0 3px 9px rgba(0, 0, 0, .35); } .pr-heart[hidden] { display: none; }
        .pr-love { margin-top: 24px; }
        .pr-love button { display: inline-flex; align-items: center; gap: 9px; padding: 11px 22px; border-radius: 99px; background: #fff; color: #0F2A22; font-size: 16.5px; font-weight: 800; transition: transform .15s; } .pr-love button:hover { transform: scale(1.03); } .pr-love button:focus-visible { outline: 3px solid #8FE0C4; outline-offset: 3px; }
        .pr-love button i { color: #D6334A; font-style: normal; font-size: 21px; line-height: 1; } .pr-love button[aria-pressed="true"] { background: #FFE3E7; cursor: default; }
        .pr-love p { margin-top: 9px; font-size: 15.5px; line-height: 1.45; color: #E4EDEA; } .pr-love p a { color: #8FE0C4; font-weight: 700; text-decoration: underline; } .pr-name .zv-visit { margin-top: 8px; }
        /* a poster under the mouse comes closer */
        .pr-peek { position: fixed; z-index: 60; pointer-events: none; border-radius: 4px; overflow: hidden; box-shadow: 0 18px 44px rgba(24, 16, 6, .45); transition: left .22s ease-out, top .22s ease-out, width .22s ease-out; }
        /* one poster, big */
        .pr-big { position: fixed; inset: 0; z-index: 99999; display: grid; place-items: center; background: rgba(18, 28, 26, .97); color: #fff; font-family: Manrope, sans-serif; }
        .pr-big.hidden { display: none; }
        .pr-back { position: absolute; left: 16px; top: 14px; z-index: 2; }
        .pr-slide { display: grid; grid-template-columns: auto minmax(0, 390px); gap: clamp(28px, 4vw, 60px); align-items: center; max-width: 94vw; padding-top: var(--top, 0px); }
        .pr-slide[hidden] { display: none; }
        .pr-slide .zp { width: min(calc((100vh - 48px - var(--top, 0px)) * .7), 46vw); border-radius: 6px; box-shadow: 0 20px 60px rgba(0, 0, 0, .5); }
        .pr-slide .zp--own { width: auto; aspect-ratio: auto; background: none; container-type: normal; }
        .pr-slide .zp--own img { position: static; width: auto; height: auto; max-width: 52vw; max-height: calc(100vh - 48px - var(--top, 0px)); object-fit: contain; }
        .pr-by { font: 400 clamp(26px, 2.5vw, 36px)/1.12 "DM Serif Display", Georgia, serif; color: #fff; }
        .pr-who { margin-top: 6px; font-size: 16px; line-height: 1.45; color: #C6D6D0; }
        .pr-label { margin-top: 22px; font-size: 13px; font-weight: 800; color: #8FE0C4; }
        .pr-mean { margin-top: 3px; font-size: clamp(18px, 1.45vw, 21px); line-height: 1.45; text-wrap: pretty; }
        .pr-original { margin-top: 3px; font-size: 16.5px; line-height: 1.45; color: #E4EDEA; }
        .pr-turn { display: flex; align-items: center; gap: 14px; margin-top: 28px; font-size: 15px; font-weight: 700; }
        .pr-turn button { display: grid; place-items: center; width: 48px; height: 48px; border-radius: 50%; background: rgba(255, 255, 255, .14); transition: background-color .2s; }
        .pr-turn button:hover { background: rgba(255, 255, 255, .28); }
        .pr-turn button:focus-visible, .pr-back:focus-visible { outline: 3px solid #8FE0C4; outline-offset: 2px; }

        /* a small screen lying down: the poster starts under the back button (longer in a hybrid class) */
        @media (max-width: 1240px) { .pr-big { --top: 44px; } }
        @media (max-width: 1520px) { .pr-big.is-hybrid { --top: 44px; } }

        /* a wide screen: the wall fills it, and the title is on the free bricks on the right */
        @media (min-aspect-ratio: 17/10) and (min-width: 1000px) {
            .pr { --wall: min(max(100vw, 183.3vh), 213vh); }
            .pr-room { position: absolute; inset: 0; }
            .pr-bar { position: absolute; inset: 0; display: block; padding: 0; pointer-events: none; }
            .pr-bar > * { pointer-events: auto; }
            .pr-bar .zvBackBtn { position: absolute; left: 16px; top: 14px; }
            .pr-name { position: absolute; left: calc(50% + var(--wall) * .302); top: 68px; width: min(var(--wall) * .18, 50vw - var(--wall) * .302 - 14px); }
            .pr-title { font-size: clamp(27px, 2.35vw, 40px); }
            .pr-hint { margin-top: 8px; font-size: clamp(15px, 1.15vw, 18px); }
        }

        /* a phone or a tablet held upright: the posters one beside the other */
        @media (max-width: 760px), (max-aspect-ratio: 11/10) {
            .pr { overflow: auto; }
            .pr-room { flex: none; container-type: normal; }
            .pr-wall { position: static; width: auto; transform: none; aspect-ratio: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(158px, 1fr)); gap: 16px; padding: 4px 16px 28px; }
            .pr-wall > img { display: none; }
            .pr-place { position: relative; aspect-ratio: 7 / 10; padding: 0; }
            .pr-frame { position: absolute; inset: 0 !important; width: auto !important; height: auto !important; border: 5px solid #fff; box-shadow: 0 3px 12px rgba(60, 40, 15, .28); }
            .pr-open { inset: 0 !important; width: auto !important; height: auto !important; }
            .pr-new { right: -7px; }
            .pr-big { place-items: start center; overflow: auto; }
            .pr-slide { grid-template-columns: minmax(0, 1fr); gap: 16px; justify-items: center; width: 100%; max-width: 480px; padding: 64px 20px 24px; }
            .pr-slide .zp { width: min(100%, calc(56vh * .7)); }
            .pr-slide .zp--own { width: auto; }
            .pr-slide .zp--own img { max-width: 100%; max-height: 56vh; }
            .pr-info { width: 100%; }
            .pr-label, .pr-love { margin-top: 12px; }
            .pr-turn { margin-top: 14px; justify-content: space-between; }
        }
        @media (prefers-reduced-motion: reduce) { .pr-peek { transition: none; } }
    </style>
@endpush

<div id="doorModal" class="pr hidden">
    <div class="pr-bar">
        <button type="button" onclick="closeDoorModal()" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 text-sm font-semibold">
            <span aria-hidden="true">&larr;</span> {{ __('efd.library.back_to_department') }}
        </button>
        <div class="pr-name">
            <h2 class="pr-title">{{ __('posters.title') }}</h2>
            <p class="pr-hint">{{ __('posters.hint') }}</p>
            @include('partials.city-visit', ['visit' => 'posters'])
        </div>
    </div>
    <button type="button" onclick="closeDoorModal()" class="lib-close" title="{{ __('efd.library.close') }}" aria-label="{{ __('efd.library.close') }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M17 7L7 17M7 7l10 10" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
    </button>
    <div class="pr-room">
        <div class="pr-wall">
            @foreach ($wall as $place => $poster)
                @php
                    [$x, $y, $width, $height] = $frames[$place];
                    $box = 'left:' . $percent($x, 2816) . ';top:' . $percent($y, 1536) . ';width:' . $percent($width, 2816) . ';height:' . $percent($height, 1536);
                @endphp
                <div class="pr-place">
                    <div class="pr-frame" style="{{ $box }}"><x-poster :poster="$poster" attr="data-src" /></div>
                    <button type="button" class="pr-open" style="{{ $box }}" data-poster="{{ $loop->index }}" aria-label="{{ $poster['text'] }}{{ ($poster['by'] ?? '') ? ' — ' . $poster['by'] : '' }}">
                        @if ($poster['new'])<span class="pr-new">{{ __('posters.new') }}</span>@endif
                        <span class="pr-heart" title="{{ __('posters.chosen') }}" @if ($poster['ref'] !== $favourite) hidden @endif>♥</span>
                    </button>
                </div>
            @endforeach
            <img data-src="{{ asset('images/poster-room/wall.webp') }}" alt="">
        </div>
    </div>
</div>

<div id="posterBig" class="pr-big {{ $hybrid ? 'is-hybrid' : '' }} hidden" role="dialog" aria-modal="true" aria-label="{{ __('posters.title') }}">
    <button type="button" class="zvBackBtn pr-back inline-flex items-center gap-2 py-2 px-4 text-sm font-semibold">
        <span aria-hidden="true">&larr;</span> {{ __('efd.back_to_posters') }}
    </button>
    @foreach ($wall as $poster)
        <article class="pr-slide" hidden>
            <x-poster :poster="$poster" picture="picture" attr="data-big" />
            <div class="pr-info">
                @if ($poster['key'])
                    <h3 class="pr-by">{{ $poster['by'] }}</h3>
                    @if ($poster['who'])<p class="pr-who">{{ $poster['who'] }}</p>@endif
                    @if ($hybrid)
                        <p class="pr-mean" lang="en">{{ $poster['english'] }}</p>
                    @else
                        <p class="pr-label">{{ __('posters.mean') }}</p>
                        <p class="pr-mean">{{ $poster['mean'] }}</p>
                    @endif
                    @if ($poster['original'] && !($hybrid && $poster['original']['lang'] === 'en'))
                        <p class="pr-label">{{ __('posters.original') }}</p>
                        <p class="pr-original" lang="{{ $poster['original']['lang'] }}" dir="auto">{{ $poster['original']['text'] }}</p>
                    @endif
                @else
                    <h3 class="pr-by">{{ $poster['text'] }}</h3>
                    <p class="pr-who">{{ __('posters.school') }}</p>
                @endif
                @php $loved = $poster['ref'] === $favourite; @endphp
                <div class="pr-love" data-ref="{{ $poster['ref'] }}">
                    <button type="button" aria-pressed="{{ $loved ? 'true' : 'false' }}"><i aria-hidden="true">♥</i> <span data-loved="no" @if ($loved) hidden @endif>{{ __('posters.choose') }}</span><span data-loved="yes" @unless ($loved) hidden @endunless>{{ __('posters.chosen') }}</span></button>
                    <p @unless ($loved) hidden @endunless>{{ __('posters.chosen_where') }} <a href="{{ route('closet.index') }}">{{ __('closet.see') }}</a></p>
                </div>
                <div class="pr-turn">
                    <button type="button" data-turn="-1" aria-label="{{ __('posters.prev') }}"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    <span>{{ __('posters.count', ['n' => $loop->iteration, 'total' => $loop->count]) }}</span>
                    <button type="button" data-turn="1" aria-label="{{ __('posters.next') }}"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                </div>
            </div>
        </article>
    @endforeach
</div>

@push('scripts')
    <script>
        (function () {
            const room = document.getElementById('doorModal');
            const big = document.getElementById('posterBig');
            const doors = [...room.querySelectorAll('.pr-open')];
            const slides = [...big.querySelectorAll('.pr-slide')];
            let now = -1;

            // the big one
            function show(n) {
                const turned = now >= 0;
                now = (n + slides.length) % slides.length;
                slides.forEach((slide, i) => { slide.hidden = i !== now; });
                // its picture and the next one's
                [now, (now + 1) % slides.length].forEach((i) => slides[i].querySelectorAll('img[data-big]').forEach((img) => {
                    img.src = img.dataset.big;
                    img.removeAttribute('data-big');
                }));
                big.classList.remove('hidden');
                if (!turned) big.querySelector('.pr-back').focus({ preventScroll: true });
            }
            function hide() {
                big.classList.add('hidden');
                if (now >= 0) doors[now].focus({ preventScroll: true });
                now = -1;
            }
            big.querySelector('.pr-back').addEventListener('click', hide);
            // the one the student likes best: only one
            async function love(ref) {
                if (!await zvVisit('posters', { choice: ref })) return;
                slides.forEach((slide, i) => {
                    const box = slide.querySelector('.pr-love'), chosen = box.dataset.ref === ref;
                    box.querySelector('button').setAttribute('aria-pressed', chosen);
                    box.querySelector('[data-loved="no"]').hidden = chosen;
                    box.querySelector('[data-loved="yes"]').hidden = !chosen;
                    box.querySelector('p').hidden = !chosen;
                    doors[i].querySelector('.pr-heart').hidden = !chosen;
                });
            }
            big.addEventListener('click', (e) => {
                const turn = e.target.closest('[data-turn]'), heart = e.target.closest('.pr-love button');
                if (heart) {
                    if (heart.getAttribute('aria-pressed') !== 'true') love(heart.parentElement.dataset.ref);
                } else if (turn) {
                    show(now + Number(turn.dataset.turn));
                    slides[now].querySelector(`[data-turn="${turn.dataset.turn}"]`).focus({ preventScroll: true });
                } else if (e.target === big) {
                    hide();
                }
            });
            let from = null;
            big.addEventListener('touchstart', (e) => { from = e.touches[0]; }, { passive: true });
            big.addEventListener('touchend', (e) => {
                const to = e.changedTouches[0];
                if (from && Math.abs(to.clientX - from.clientX) > 50 && Math.abs(to.clientX - from.clientX) > 1.5 * Math.abs(to.clientY - from.clientY)) {
                    show(now + (to.clientX < from.clientX ? 1 : -1));
                }
                from = null;
            });
            document.addEventListener('keydown', (e) => {
                if (!big.classList.contains('hidden')) {
                    if (e.key === 'Escape') hide();
                    if (e.key === 'ArrowRight') show(now + 1);
                    if (e.key === 'ArrowLeft') show(now - 1);
                } else if (e.key === 'Escape' && !room.classList.contains('hidden')) {
                    closeDoorModal();
                }
            });

            // the one under the mouse comes closer
            let peek = null, waiting = 0;
            function leave() {
                clearTimeout(waiting);
                if (peek) peek.remove();
                peek = null;
            }
            doors.forEach((door, i) => {
                door.addEventListener('click', () => { leave(); show(i); });
                door.addEventListener('pointerleave', leave);
                door.addEventListener('pointerenter', (e) => {
                    if (e.pointerType !== 'mouse') return;
                    waiting = setTimeout(() => {
                        const at = door.getBoundingClientRect();
                        const width = Math.min(300, innerHeight * .6), height = width / .7;
                        if (at.width > width * .8) return;
                        peek = document.createElement('div');
                        peek.className = 'pr-peek';
                        peek.append(door.previousElementSibling.querySelector('.zp').cloneNode(true));
                        Object.assign(peek.style, { left: at.left + 'px', top: at.top + 'px', width: at.width + 'px' });
                        document.body.append(peek);
                        peek.getBoundingClientRect();
                        Object.assign(peek.style, {
                            width: width + 'px',
                            left: Math.max(8, Math.min(innerWidth - width - 8, at.left + at.width / 2 - width / 2)) + 'px',
                            top: Math.max(8, Math.min(innerHeight - height - 8, at.top + at.height / 2 - height / 2)) + 'px',
                        });
                    }, 140);
                });
            });

            // «My favourite poster», from the city or the class's activities, comes straight in here
            if (new URLSearchParams(location.search).get('room') === 'posters') window.addEventListener('load', () => openDoorModal());
        })();
    </script>
@endpush
