{{-- A student's closet: the page of its own (closet/index) and the Closet tab of the profile. Expects $wardrobe
     (App\Services\Wardrobe::page) and maybe $tab, true inside the profile. In the drawing (images/closet/scene.webp), what the student has
     bought in the shops and lasts, each thing in its place: tapping it says when it was bought, what it cost, its useful life, its depreciation
     per year and its value today. Above, always in sight, the terms of economics: durable goods, non-durable goods, depreciation. In what is
     left free, four things of the shops, faded: the ones of the month's question, «which one costs the least per year?»; once
     answered, each one opens the shop where it is sold. On the wall, the poster they like best. For a tutor who looks at a student's closet
     there is no question: the list of the things. --}}
@php
    ['owner' => $owner, 'things' => $things, 'examples' => $examples, 'pages' => $pages, 'poster' => $poster, 'visit' => $visit] = $wardrobe;
    $answered = $visit && in_array('end', $visit->now, true);
    $t = fn ($key, $with = []) => __('closet.' . $key, $with);
    // a word or two beside a number, or in the little frame: in a hybrid class, only in the language to learn
    $only = fn ($key, $with = []) => \App\Support\Hybrid::without(fn () => __('closet.' . $key, $with));
    $short = fn ($amount) => \App\Support\Money::short($amount);
    $title = $visit ? $t('my_closet') : $t('of', ['name' => $owner->display_name]);
@endphp
@include('partials.story')
@include('partials.poster-styles')
<div @class(['wd st', 'is-hybrid' => \App\Support\Hybrid::on()]) id="wd">
    <header class="wd-top">
        @unless ($tab ?? false)<a class="st-btn st-btn--soft" href="{{ $visit ? route('education.city') : url()->previous() }}">← {{ $visit ? __('messages.nav_city') : __('layout.back') }}</a>@endunless
        @if ($tab ?? false)<h2>{{ $title }}</h2>@else<h1>{{ $title }}</h1>@endif
        @if ($things->count())<span class="wd-count">{{ trans_choice('closet.count', $things->count(), ['n' => $things->count()]) }}</span>@endif
        @if ($visit)@include('partials.city-visit', ['visit' => 'closet', 'visitState' => $visit])@endif
    </header>
    <dl class="wd-terms">
        @foreach (['durable' => ['1768295354_0.webp', '1768126113_1.webp'], 'non_durable' => ['🍎', '🧼'], 'depreciation' => []] as $term => $icons)
            <div>
                <span class="wd-pic" aria-hidden="true">@forelse ($icons as $icon)@if (str_ends_with($icon, '.webp'))<img src="{{ asset('images/closet/things/' . $icon) }}" alt="">@else<x-icon3d :e="$icon" />@endif @empty<i></i><i></i><i></i><i></i>@endforelse</span>
                <dt>{{ $t($term) }}</dt>
                <dd>{{ $t($term . '_what') }}</dd>
            </div>
        @endforeach
    </dl>
    <div class="wd-in">
        <div class="wd-room">
            <div class="wd-scene">
                @foreach ($pages as $number => $page)
                    <div class="wd-page" @if ($number) hidden @endif>
                        @foreach ($page as [$thing, [$left, $top, $width, $height]])
                            @if ($thing->example ?? false)
                                <span class="wd-thing wd-thing--{{ $thing->place }} is-example" data-id="{{ $thing->id }}" aria-hidden="true" style="left:{{ $left }}%;top:{{ $top }}%;width:{{ $width }}%;height:{{ $height }}%;--s:{{ $thing->size }}"><img src="{{ $thing->picture }}" alt=""><i>{{ $short($thing->price) }}</i></span>
                            @else
                                <button type="button" class="wd-thing wd-thing--{{ $thing->place }}" data-id="{{ $thing->id }}" aria-expanded="false" aria-label="{{ $thing->name }}" style="left:{{ $left }}%;top:{{ $top }}%;width:{{ $width }}%;height:{{ $height }}%;--s:{{ $thing->size }}"><img src="{{ $thing->picture }}" alt="">@if ($thing->qty > 1)<i>×{{ $thing->qty }}</i>@endif</button>
                            @endif
                        @endforeach
                    </div>
                @endforeach
                @if ($visit)
                    <a class="wd-frame" href="{{ \App\Support\CityVisits::url('city-posters') }}" title="{{ $t($poster ? 'frame_yours' : 'frame') }}">
                        @if ($poster)<x-poster :poster="$poster" />@else<span>{{ $only('frame') }}</span>@endif
                    </a>
                @elseif ($poster)
                    <span class="wd-frame"><x-poster :poster="$poster" /></span>
                @endif
                @if ($things->isEmpty())<p class="wd-empty">{{ $t($visit ? 'empty' : 'empty_of') }}</p>@endif
                @if (count($pages) > 1)<button type="button" class="st-btn wd-next">{{ $t('next_page') }} <span>1/{{ count($pages) }}</span></button>@endif
                <div class="wd-bubble" role="status" hidden><button type="button" class="wd-x" aria-label="{{ $t('close') }}">✕</button><div></div></div>
            </div>
        </div>
        @foreach ($things as $thing)
            <template id="wd-more-{{ $thing->id }}">
                <b>{{ $thing->name }}@if ($thing->bought->gt(now()->subDays(7))) <i>{{ $t('new') }}</i>@endif</b>
                <dl>
                    <div><dt>{{ $t('bought') }}</dt><dd>{{ $thing->bought->locale(app()->getLocale())->shortDate() }}</dd></div>
                    {{-- what a present cost isn't said --}}
                    @unless ($thing->from)<div><dt>{{ $t('price') }}</dt><dd>{{ $short($thing->price) }}</dd></div>@endunless
                    <div><dt>{{ $t('lasts') }}</dt><dd>{{ $t('years', ['n' => $thing->years]) }}</dd></div>
                    @unless ($thing->from)<div class="is-key"><dt>{{ $t('per_year_label') }}</dt><dd>−{{ $short($thing->year) }}</dd></div>
                    <div><dt>{{ $t('worth') }}</dt><dd>{{ $only('about', ['price' => $short(round($thing->worth))]) }}</dd></div>@endunless
                </dl>
                @if ($thing->from)<p>🎁 {{ $t('present', ['name' => $thing->from]) }}</p>@endif
            </template>
        @endforeach
        @if ($visit)
            <section @class(['wd-side wd-ask', 'is-answered' => $answered]) aria-labelledby="wd-ask">
                <h2 id="wd-ask">{{ $t('ask') }}</h2>
                <p class="wd-how">{{ $t('how') }}</p>
                <p class="wd-says" role="status"><b data-says="right" hidden>{{ $t('right') }}</b><b data-says="wrong" hidden>{{ $t('wrong') }}</b> <span>{{ $t('idea') }}</span></p>
                <div class="wd-cards">
                    @foreach ($examples as $thing)
                        <a @class(['wd-card', 'is-best' => $answered && $thing->best]) href="{{ $thing->shop }}" data-id="{{ $thing->id }}" @if ($thing->best) data-best @endif @unless ($answered) role="button" @endunless>
                            <img src="{{ $thing->picture }}" alt="">
                            <b>{{ $thing->name }}</b>
                            <span class="wd-before"><strong>{{ $short($thing->price) }}</strong> <span>{{ $only('card', ['n' => $thing->years]) }}</span></span>
                            <span class="wd-after"><span>{{ $only('sum', ['price' => $short($thing->price), 'n' => $thing->years]) }}</span> <strong>{{ $only('per_year', ['price' => $short($thing->year)]) }}</strong></span>
                            @if ($things->contains('id', $thing->id))<i>{{ $t('have') }}</i>@endif
                        </a>
                    @endforeach
                </div>
                <p class="wd-want">{{ $t('want') }}</p>
            </section>
        @else
            <section class="wd-side">
                <h2>{{ $t('durable') }}</h2>
                <ul class="wd-list">
                    @foreach ($things as $thing)<li><img src="{{ $thing->picture }}" alt=""><span><b>{{ $thing->name }}@if ($thing->qty > 1) ×{{ $thing->qty }}@endif</b> {{ $thing->bought->locale(app()->getLocale())->shortDate() }} · {{ $thing->from ? $t('present', ['name' => $thing->from]) : $short($thing->price) }}</span></li>@endforeach
                </ul>
            </section>
        @endif
    </div>
</div>
<style>
    .wd.st { max-width: none; container: wd / inline-size; color: #33443E; font-size: 15px; line-height: 1.4; }
    .wd-top { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 14px; min-height: 40px; margin-bottom: 12px; } .wd-top .st-btn { padding: 7px 16px; font-size: 15px; }
    .st .wd-top h1, .st .wd-top h2 { margin: 0; font: 800 25px/1.2 "Manrope", "Open Sans", Inter, sans-serif; letter-spacing: -.01em; color: #0F2A22; text-transform: none; }
    .wd-count { padding: 4px 14px; border-radius: 99px; background: #E2F6EF; color: #016950; font: 700 14px/1.4 "Manrope", "Open Sans", Inter, sans-serif; }
    /* the terms of economics */
    .st .wd-terms { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin: 0 0 12px; }
    .wd-terms > div { display: grid; grid-template-columns: auto minmax(0, 1fr); column-gap: 12px; align-content: center; padding: 8px 14px; border: 1px solid #D9E4E0; border-radius: 18px; background: #fff; }
    .wd-pic { grid-row: 1 / 3; align-self: center; display: flex; align-items: flex-end; width: 68px; height: 44px; } .wd .wd-pic img { width: 34px; height: 34px; object-fit: contain; } .wd .wd-pic img + img { margin-left: 2px; width: 30px; height: 30px; }
    .wd-pic i { flex: 1; margin-right: 4px; border-radius: 4px 4px 0 0; background: #00A47D; } .wd-pic i:nth-child(1) { height: 100%; } .wd-pic i:nth-child(2) { height: 72%; opacity: .8; } .wd-pic i:nth-child(3) { height: 45%; opacity: .6; } .wd-pic i:nth-child(4) { height: 20%; opacity: .45; }
    .st .wd-terms dt { margin: 0; font: 800 15.5px/1.25 "Manrope", "Open Sans", Inter, sans-serif; color: #0F2A22; } .st .wd-terms dd { margin: 0; text-wrap: pretty; font-size: 13.5px; line-height: 1.35; }

    .wd-in { --w: min(100cqw - 352px, (100svh - 258px) * 16 / 9); display: grid; grid-template-columns: var(--w) minmax(330px, 480px); gap: 20px; align-items: start; justify-content: center; }
    .wd-room { overflow-x: auto; overscroll-behavior-x: contain; border-radius: 26px; scrollbar-width: none; } .wd-room::-webkit-scrollbar { display: none; }
    .wd-scene { position: relative; aspect-ratio: 16 / 9; overflow: hidden; border-radius: 26px; background: #CDE9E6 url("{{ asset('images/closet/scene.webp') }}") center / cover; }
    .wd-page[hidden] { display: none; }

    .wd-thing { position: absolute; padding: 0; border: 0; background: none; border-radius: 14px; }
    .wd .wd-thing img { position: absolute; left: 50%; bottom: 0; width: calc(100% * var(--s)); height: calc(100% * var(--s)); max-width: none; object-fit: contain; object-position: 50% 100%; translate: -50% 0; transform-origin: 50% 100%; filter: drop-shadow(0 5px 4px rgba(70, 40, 10, .28)); transition: transform .3s cubic-bezier(.3, 1.7, .5, 1); }
    .wd .wd-thing--hang img { top: 0; bottom: auto; object-position: 50% 0; transform-origin: 50% -8%; }
    button.wd-thing { cursor: pointer; } button.wd-thing:hover img, button.wd-thing[aria-expanded="true"] img { transform: scale(1.09); } button.wd-thing--hang:hover img, button.wd-thing--hang[aria-expanded="true"] img { transform: rotate(-5deg) scale(1.03); }
    .wd-thing > i { position: absolute; right: 0; top: 0; min-width: 26px; padding: 2px 7px; border-radius: 99px; background: #0F2A22; color: #fff; font: 800 13px/1.5 "Manrope", "Open Sans", Inter, sans-serif; text-align: center; }
    .wd-thing.is-example { cursor: pointer; } .wd .is-example img { opacity: .42; filter: grayscale(.55); } .wd .is-example:hover img { opacity: .7; }
    .is-example > i { right: 50%; top: auto; bottom: 8%; translate: 50% 0; background: #fff; color: #33443E; border: 1px solid #D3BFA4; white-space: nowrap; } .wd-thing--hang.is-example > i { bottom: 26%; }

    .wd-frame { position: absolute; left: 83.8%; top: 15.6%; width: 10.5%; height: 26.4%; display: grid; place-items: center; overflow: hidden; } .wd-frame > span { text-align: center; } .wd-frame .zp { height: 100%; aspect-ratio: auto; } a.wd-frame:hover { filter: brightness(1.05); }
    .wd-frame > span:not(.zp) { max-width: 100%; padding: 4px; hyphens: auto; overflow-wrap: anywhere; color: #6B4300; font: 700 clamp(12px, 1.12cqw, 17px)/1.25 "Manrope", "Open Sans", Inter, sans-serif; } a.wd-frame:hover > span:not(.zp) { text-decoration: underline; }
    .wd .wd-empty { position: absolute; left: 50%; bottom: 3%; translate: -50% 0; width: max-content; max-width: 58%; margin: 0; padding: 9px 20px; border-radius: 18px; background: rgba(255, 255, 255, .95); color: #0F2A22; font: 700 15px/1.35 "Manrope", "Open Sans", Inter, sans-serif; text-align: center; text-wrap: balance; box-shadow: 0 10px 24px -14px rgba(60, 35, 5, .7); }
    .wd .wd-next { position: absolute; left: 50%; bottom: 2.4%; translate: -50% 0; padding: 8px 18px; font-size: 15px; } .wd-next span { opacity: .8; }

    .wd-bubble { position: absolute; z-index: 5; width: 268px; padding: 14px 16px 13px; border-radius: 20px; background: #fff; box-shadow: 0 24px 48px -18px rgba(30, 20, 5, .65), 0 0 0 1px rgba(15, 42, 34, .08); animation: wd-in .25s cubic-bezier(.3, 1.4, .5, 1); } .wd-bubble[hidden] { display: none; }
    @keyframes wd-in { from { opacity: 0; transform: scale(.9); } }
    .wd-bubble b { display: block; padding-right: 26px; font: 800 17px/1.25 "Manrope", "Open Sans", Inter, sans-serif; color: #0F2A22; } .wd-bubble b i { padding: 1px 9px; border-radius: 99px; background: #FFE3A3; color: #6B4300; font: 700 12.5px/1.5 "Manrope", "Open Sans", Inter, sans-serif; }
    .wd-bubble dl { margin: 8px 0 0; } .wd-bubble dl div { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; padding: 4px 0; } .wd-bubble dt { font-weight: 400; font-size: 14px; color: #44564F; } .wd-bubble dd { margin: 0; font-weight: 700; font-size: 14.5px; color: #0F2A22; text-align: right; }
    .wd-bubble dl .is-key { margin-top: 4px; padding: 6px 10px; border-radius: 12px; background: #E2F6EF; } .wd-bubble .is-key dt { color: #016950; font-weight: 700; } .wd-bubble .is-key dd { color: #016950; font-size: 16px; font-weight: 800; } .st .wd-bubble p { margin: 8px 0 0; font-size: 14px; }
    .wd-x { position: absolute; right: 9px; top: 9px; width: 30px; height: 30px; border: 0; border-radius: 99px; background: #E9F1EE; color: #016950; font: 800 14px/1 "Manrope", "Open Sans", Inter, sans-serif; cursor: pointer; }

    .wd-ask { container: wd-ask / inline-size; }
    .wd-side { padding: 15px 17px 13px; border: 1px solid #D9E4E0; border-radius: 26px; background: linear-gradient(170deg, #F3FAFF, #F2FBF6); }
    .st .wd-side h2 { margin: 0; font: 800 20px/1.2 "Manrope", "Open Sans", Inter, sans-serif; color: #0F2A22; text-transform: none; text-wrap: balance; } .st .wd-side p { margin: 5px 0 0; }
    .wd-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 11px 0 8px; }
    .wd-card { position: relative; display: flex; flex-direction: column; align-items: center; gap: 2px; min-width: 0; padding: 8px 7px 8px; border: 2px solid #DCE8E4; border-radius: 18px; background: #fff; color: #33443E; text-align: center; font-size: 13.5px; line-height: 1.3; transition: transform .15s, border-color .15s; } .wd-card:hover, .wd-card:focus-visible { transform: translateY(-3px); border-color: #00A47D; color: #33443E; }
    .wd-card > img { width: 56px; height: 56px; object-fit: contain; } .is-hybrid .wd-card > img { width: 46px; height: 46px; } .wd-card > b { font: 800 14.5px/1.2 "Manrope", "Open Sans", Inter, sans-serif; color: #0F2A22; } .wd-card > span { display: block; } .wd-card strong { display: block; font: 800 17px/1.25 "Manrope", "Open Sans", Inter, sans-serif; color: #0F2A22; }
    .wd-card > b { min-width: 0; overflow-wrap: break-word; hyphens: auto; }
    .wd-card > i { position: absolute; right: 8px; top: -8px; padding: 1px 9px; border-radius: 99px; background: #E2F6EF; color: #016950; font: 700 12px/1.5 "Manrope", "Open Sans", Inter, sans-serif; }
    .wd-ask .wd-after, .wd-ask .wd-says, .wd-ask .wd-want, .wd-ask.is-answered .wd-before, .wd-ask.is-answered .wd-how { display: none; } .wd-ask.is-answered .wd-after, .wd-ask.is-answered .wd-says, .wd-ask.is-answered .wd-want { display: block; }
    .wd-card.is-best { border-color: #00A47D; background: #EAF9F3; } .wd-card.is-best strong { color: #016950; } .wd-card.is-best::before { content: "✓"; position: absolute; left: -7px; top: -7px; display: grid; place-items: center; width: 27px; height: 27px; border-radius: 99px; background: #00A47D; color: #fff; font: 800 15px/1 "Manrope", "Open Sans", Inter, sans-serif; }
    .wd-card.is-picked:not(.is-best) { border-color: #F2B8A2; background: #FFF6F2; } .wd-card.is-called { animation: wd-called .7s ease 2; } @keyframes wd-called { 50% { border-color: #F2B844; transform: scale(1.05); } }
    .wd-says b { color: #016950; } .wd-says b[data-says="wrong"] { color: #9A3412; } .st .wd-side .wd-want { font-weight: 700; color: #0F2A22; }
    .st .wd-list { display: grid; gap: 7px; max-height: calc(100svh - 370px); min-height: 200px; margin: 12px 0 10px; padding: 0; overflow-y: auto; list-style: none; } .wd-list li { display: flex; align-items: center; gap: 10px; font-size: 14px; line-height: 1.35; } .wd-list img { width: 40px; height: 40px; object-fit: contain; flex: none; } .wd-list b { display: block; color: #0F2A22; }

    /* beside the drawing, each card has its picture on the left */
    @container wd (min-width: 981px) {
        .wd-ask .wd-card { display: grid; grid-template-columns: 58px minmax(0, 1fr); align-content: center; column-gap: 8px; min-height: 96px; text-align: left; }
        .wd-ask .wd-card > img { grid-row: 1 / 4; align-self: center; width: 58px; height: 58px; } .wd-card > b, .wd-card > span { grid-column: 2; }
    }
    /* in a tall window that panel is narrow: the last line of each card takes its whole width */
    @container wd (min-width: 981px) { @container wd-ask (max-width: 340px) {
        .wd-ask .wd-card { grid-template-columns: 38px minmax(0, 1fr); column-gap: 7px; padding: 8px 7px; } .wd-ask .wd-card > img { grid-row: 1 / 3; width: 38px; height: 38px; } .wd-card > b { font-size: 13.5px; }
        .wd-ask:not(.is-answered) .wd-before, .wd-ask.is-answered .wd-after { display: contents; } .wd-before > strong, .wd-after > span { grid-column: 2; } .wd-before > span, .wd-after > strong { grid-column: 1 / 3; }
    } }
    /* narrower: the question below, and on a phone the drawing slides sideways */
    @container wd (max-width: 980px) { .st .wd-terms { gap: 8px; } .wd-terms > div { padding: 8px 10px; } .wd-in { grid-template-columns: minmax(0, 1fr); } .wd-cards { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @container wd (max-width: 620px) { .st .wd-terms { grid-template-columns: 1fr; } .wd-scene { width: 660px; } .wd-cards { grid-template-columns: 1fr 1fr; } .wd-side { padding: 16px 14px; } }
    @media (prefers-reduced-motion: reduce) { .wd-bubble, .wd-card.is-called { animation: none; } .wd .wd-thing img { transition: none; } }
</style>
<script>
    (function () {
        const wd = document.getElementById('wd'), room = wd.querySelector('.wd-room'), scene = wd.querySelector('.wd-scene'), bubble = wd.querySelector('.wd-bubble');
        // on a phone, the middle of the drawing first
        const centre = () => { room.scrollLeft = (scene.offsetWidth - room.clientWidth) / 2; };
        centre();
        let open = null;
        const close = () => { bubble.hidden = true; if (open) open.setAttribute('aria-expanded', 'false'); open = null; };
        const show = (thing) => {
            close();
            open = thing;
            thing.setAttribute('aria-expanded', 'true');
            bubble.lastElementChild.replaceChildren(document.getElementById('wd-more-' + thing.dataset.id).content.cloneNode(true));
            bubble.hidden = false;
            // beside the thing, always inside what can be seen of the drawing
            const left = room.scrollLeft + 8, right = room.scrollLeft + room.clientWidth - bubble.offsetWidth - 8;
            const beside = thing.offsetLeft + thing.offsetWidth + 8, before = thing.offsetLeft - bubble.offsetWidth - 8;
            bubble.style.left = Math.max(left, Math.min(right, beside <= right || before < left ? beside : before)) + 'px';
            bubble.style.top = Math.max(8, Math.min(scene.offsetHeight - bubble.offsetHeight - 8, thing.offsetTop + thing.offsetHeight / 2 - bubble.offsetHeight / 2)) + 'px';
        };
        wd.addEventListener('click', (e) => {
            const thing = e.target.closest('.wd-thing');
            if (thing && thing.classList.contains('is-example')) {
                // one of the four of the question: which card it is
                const card = wd.querySelector('.wd-card[data-id="' + thing.dataset.id + '"]');
                card.classList.remove('is-called'); void card.offsetWidth; card.classList.add('is-called');
                card.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }
            if (thing && thing !== open && !thing.classList.contains('is-example')) return show(thing);
            if (!e.target.closest('.wd-bubble') || e.target.closest('.wd-x')) close();
        });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });

        const next = wd.querySelector('.wd-next'), pages = [...wd.querySelectorAll('.wd-page')];
        next?.addEventListener('click', () => {
            const now = (pages.findIndex((page) => !page.hidden) + 1) % pages.length;
            pages.forEach((page, i) => { page.hidden = i !== now; });
            next.querySelector('span').textContent = (now + 1) + '/' + pages.length;
        });

        const ask = wd.querySelector('.wd-ask');
        ask?.addEventListener('click', (e) => {
            const card = e.target.closest('.wd-card');
            // once it is answered, each card is what it says: the way to the shop
            if (!card || ask.classList.contains('is-answered')) return;
            e.preventDefault();
            const best = ask.querySelector('[data-best]');
            ask.classList.add('is-answered');
            best.classList.add('is-best');
            card.classList.add('is-picked');
            ask.querySelector('[data-says="' + (card === best ? 'right' : 'wrong') + '"]').hidden = false;
            ask.querySelectorAll('.wd-card').forEach((one) => one.removeAttribute('role'));
            zvVisit('closet', { choice: Number(card.dataset.id) });
        });
    })();
</script>
