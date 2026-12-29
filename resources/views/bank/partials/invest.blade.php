{{-- The investments in the bank's overview (App\Services\Investments), from the Intermediate and while the school wants them:
     what they are worth - or the practice basket, or how to begin - and the piece of news that moves the prices now. --}}
@php
    $inNow = \App\Support\MarketNews::now($user);
    $inReal = \App\Services\Investments::portfolio($user);
    $inBasket = $inReal['places'] ? $inReal : \App\Services\Investments::portfolio($user, true);
@endphp
<section class="zb-card" style="margin-top:16px" aria-labelledby="zb-invest">
    <div class="zb-grid zb-grid--2" style="align-items:center">
        <div>
            <h2 id="zb-invest">{{ __($inReal['places'] ? 'invest.worth' : ($inBasket['places'] ? 'invest.practice' : 'invest.tab')) }}</h2>
            @if ($inBasket['places'])
                <div class="zb-amount">{{ zeds($inBasket['value']) }}</div>
                <p class="zb-muted" style="margin:0 0 12px">{{ $inReal['places'] ? __('invest.since', ['change' => \App\Support\Money::said($inReal['gain'], true)]) : __('invest.practice_say', ['amount' => \App\Support\Money::said(\App\Services\Investments::PRACTICE)]) }}</p>
            @else
                <p class="zb-muted" style="margin:0 0 12px">{{ __('invest.card_none') }}</p>
            @endif
            <a href="{{ route('invest.index') }}" class="themeBtn" style="display:inline-block">{{ __('invest.card_link') }}</a>
        </div>
        <a class="zb-news" href="{{ route('invest.news') }}">
            <img src="{{ $inNow->picture }}" alt="" width="1280" height="720" loading="lazy">
            <span><small>{{ __($inNow->pace === 'quarter' ? 'invest.news_quarter' : 'invest.news_month') }}</small><b>{{ __("invest.stories.{$inNow->story}.title") }}</b></span>
        </a>
    </div>
</section>
<style>
    .zb-news { display: flex; align-items: center; gap: 16px; padding: 10px 16px 10px 10px; border: 1px solid #D2DDDB; border-radius: 18px; color: #0F2A22; transition: border-color .15s; } .zb-news:hover { border-color: #00A47D; }
    .zb-news img { width: 168px; height: auto; aspect-ratio: 16 / 9; border-radius: 12px; object-fit: cover; background: #E9F3F0; flex: none; } .zb-news small { display: block; margin-bottom: 3px; font-size: 13px; font-weight: 700; color: #5E7069; } .zb-news b { font: 800 18px/1.25 "Manrope", "Open Sans", sans-serif; }
    @media (max-width: 760px) { .zb-news img { width: 104px; } .zb-news b { font-size: 16px; } }
</style>
