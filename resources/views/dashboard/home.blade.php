@extends('layouts.profile')

@section('title', __('dashboard.title'))

@section('content')
    @push('styles')
        <style>
            /* Scoped to .zvHome so nothing here leaks into the rest of the app. */
            /* Match the rest of the app: full-width, left-aligned content
               (layout <main> already provides px-8 / py-10). Overrides the
               max-w-5xl / mx-auto utilities on the wrapper without a HTML change. */
            .zvHome {
                color: #222;
                max-width: none !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            .zvHome .zv-card {
                background: #fff;
                border: 1px solid #D2DDDB;
                border-radius: 12px;
            }

            /* Daniel, 2026-10-30: the whole home page on one screen, no scrolling,
               no band that's mostly empty - the building links sit in the
               "Enter Zedville" box, the mailbox next to the greeting. */
            .zvHome .zv-homequote { margin-top: 6px; font-size: 15px; line-height: 1.4; color: #016950; }
            .zvHome .zv-homequote small { font-size: 13px; color: #3D6B5E; white-space: nowrap; }
            .zvHome .zv-quicklink {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 6px 12px;
                border-radius: 999px;
                background: #fff;
                border: 1px solid #B7E3D6;
                color: #014A38;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.2;
                white-space: nowrap;
            }

            .zvHome .zv-quicklink:hover {
                border-color: #00A47D;
                color: #016950;
            }

            /* on a phone, the mailbox's long line is cut instead of making the page wider than the screen */
            div:has(> .zv-main) {
                min-width: 0;
            }

            .zvHome .zv-mailchip {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                max-width: 100%;
                padding: 7px 8px 7px 14px;
                border-radius: 999px;
                background: #FFF9E9;
                border: 1px solid #FFE48D;
                color: #7A5B12;
                font-size: 13px;
            }

            .zvHome .zv-mailchip.is-new {
                font-weight: 600;
                border-color: #F2C94C;
            }

            .zvHome .zv-mailchip-open {
                flex-shrink: 0;
                padding: 3px 10px;
                border-radius: 999px;
                background: #fff;
                border: 1px solid #FFE48D;
                font-weight: 600;
            }

            .zvHome .zv-mailchip:hover .zv-mailchip-open {
                border-color: #E6D28C;
            }

            .zvHome .zv-section-label {
                font-size: 12px;
                font-weight: 700;
                letter-spacing: .06em;
                text-transform: uppercase;
                color: #5C5C5C;
                font-family: 'Manrope', sans-serif;
            }

            /* what is left to do: the Required ones in amber, the Optional ones in green, each under its own heading */
            .zvHome .zv-todo { padding: 5px 6px 3px 10px; border-left: 5px solid #F2A33A; border-radius: 10px; background: #FFF8EC; }
            .zvHome .zv-todo + .zv-todo { margin-top: 7px; }
            .zvHome .zv-todo--optional { border-color: #00A47D; background: #F0FBF7; }
            .zvHome .zv-todo h3 { display: flex; align-items: baseline; gap: 6px; margin: 0; padding: 0 8px; font: 800 14px/1.5 'Manrope', sans-serif; color: #7A3E00; text-transform: none; }
            .zvHome .zv-todo--optional h3 { color: #016950; }
            .zvHome .zv-todo h3 a { margin-left: auto; font-size: 12px; color: inherit; text-decoration: underline; }
            .zvHome .zv-todo li + li { border-top: 1px solid rgba(15, 42, 34, .07); }

            /* the three glass piggy banks (Daniel, 2026-12-25), one low band at the foot of the page */
            .zvHome .zv-pigs { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 20px; padding: 6px 20px; }
            .zvHome .zv-pigs-head { flex: 0 0 auto; }
            .zvHome .zv-pig { flex: 1 1 200px; display: flex; align-items: center; gap: 10px; min-width: 0; }
            .zvHome .zv-pig > img { width: 98px; height: 78px; flex: none; }
            .zvHome .zv-pig b { display: block; font: 800 22px/1.15 'Manrope', sans-serif; }
            .zvHome .zv-pig--saved b { color: #017A5C; }
            .zvHome .zv-pig--spent b { color: #B45309; }
            .zvHome .zv-pig--given b { color: #B0317A; }
            .zvHome .zv-pig p, .zvHome .zv-pigs-left p { font-size: 12px; line-height: 1.35; color: #4B5B56; }
            .zvHome .zv-pigs-left { flex: 0 1 auto; padding-left: 16px; border-left: 1px solid #E6ECEA; }
            .zvHome .zv-pigs-left b { font: 800 16px/1.3 'Manrope', sans-serif; color: #222; }
            /* a laptop's short screen: the piggy banks fit too, with several activities or in two languages */
            @media (min-width: 768px) and (max-height: 780px) {
                .zvHome.space-y-4 > * + * { margin-top: 10px; }
                .zvHome > section.grid { gap: 10px; }
                .zvHome .zv-card.py-4 { padding-top: 10px; padding-bottom: 10px; }
                .zvHome .zv-card .zv-section-label.mb-2 { margin-bottom: 4px; }
                .zvHome .zv-card .py-6 { padding-top: 4px; padding-bottom: 8px; }
                .zvHome > section.py-3 { padding-top: 8px; padding-bottom: 8px; }
                .zvHome .zv-pigs { padding-top: 4px; padding-bottom: 4px; }
                .zvHome .zv-pig > img { width: 83px; height: 66px; }
                .zvHome .zv-card li > a { padding-top: 3px; padding-bottom: 3px; }
            }
            @media (max-width: 767px) {
                .zvHome .zv-pigs { padding: 12px 20px; }
                .zvHome .zv-pigs-head, .zvHome .zv-pigs-left { flex: 1 1 100%; }
                .zvHome .zv-pigs-left { padding: 6px 0 0; border: 0; }
            }
        </style>
    @endpush

    <div class="zvHome max-w-5xl mx-auto space-y-4">

        {{-- Header, with the mailbox beside the greeting --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold whitespace-nowrap">{{ __('dashboard.welcome', ['name' => $studentName]) }}</h1>
                <p class="text-sm text-gray-500 mt-0.5">{{ __('dashboard.citizen_of_zedville') }} · {{ $className }}</p>
            </div>
            <a href="{{ $mailbox['url'] }}" class="zv-mailchip {{ !empty($mailbox['unread']) ? 'is-new' : '' }}">
                <span aria-hidden="true">✉️</span>
                <span class="truncate">
                    @if(!empty($mailbox['unread']))
                        {{ trans_choice('dashboard.mailbox_new_messages', $mailbox['unread'], ['count' => $mailbox['unread']]) }}@if(!empty($mailbox['latest'])) · {{ $mailbox['latest'] }}@endif
                    @else
                        {{ __('dashboard.mailbox_no_new') }}
                    @endif
                </span>
                <span class="zv-mailchip-open">{{ __('dashboard.open') }}</span>
            </a>
        </div>

        {{-- Enter Zedville, with the building quick links in the same box, and the quote of the city under them (Daniel, 2026-12-30) --}}
        <section aria-label="{{ __('dashboard.aria.city') }}" class="rounded-xl border border-[#B7E3D6] bg-[#EEF9F5] px-5 py-3">
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            <h2 class="text-lg font-bold text-[#014A38] lg:mr-auto">{{ __('dashboard.enter_zedville') }}</h2>
            <nav aria-label="{{ __('dashboard.aria.links') }}" class="flex flex-wrap gap-2 lg:justify-end">
                <a href="{{ url('education/city-mall') }}" class="zv-quicklink">🏬 {{ __('dashboard.city_mall') }}</a>
                <a href="{{ url('supermarket') }}" class="zv-quicklink">🛒 {{ __('dashboard.supermarket') }}</a>
                <a href="{{ route('bank.index') }}" class="zv-quicklink">🏦 {{ __('dashboard.bank') }}</a>
                <a href="{{ route('education.educational_finance_department') }}" class="zv-quicklink">🎓 {{ __('dashboard.education_finance_department') }}</a>
            </nav>
            <a href="{{ route('education.city') }}" class="themeBtn inline-flex items-center justify-center text-sm whitespace-nowrap self-start lg:self-auto">
                {{ __('dashboard.go_to_the_city') }}
            </a>
            </div>
            <x-city-quote :quote="$cityQuote" class="zv-homequote" />
        </section>

        {{-- Row 1: Activities | My bank --}}
        <section class="grid grid-cols-1 md:grid-cols-2 gap-4" aria-label="{{ __('dashboard.aria.tasks') }}">

            {{-- Activities to do: the Required ones and the Optional ones apart, each with its sign (Daniel, 2026-12-29) --}}
            <div class="zv-card px-5 py-4">
                <h2 class="zv-section-label mb-2">{{ __('dashboard.activities_to_do') }}</h2>
                @forelse ($activities as $kind => $list)
                    <section class="zv-todo zv-todo--{{ $kind }}" aria-labelledby="zv-todo-{{ $kind }}">
                        <h3 id="zv-todo-{{ $kind }}"><span aria-hidden="true">{{ $kind === 'required' ? '❗' : '⭐' }}</span> {{ __('dashboard.todo_' . $kind) }}@if ($list['more'])<a href="{{ route('education.calendar') }}">{{ __('dashboard.todo_more', ['n' => $list['more']]) }} &rsaquo;</a>@endif</h3>
                        <ul>
                        @foreach ($list['items'] as $a)
                            @php
                                $due = null;
                                if (!empty($a['date'])) {
                                    $d = \Carbon\Carbon::parse($a['date'])->startOfDay();
                                    $diff = now()->startOfDay()->diffInDays($d, false);
                                    if ($diff < 0) {
                                        $due = [__('dashboard.overdue'), 'text-red-600'];
                                    } elseif ($diff <= 3) {
                                        $due = [__('dashboard.due', ['day' => $d->locale(app()->getLocale())->isoFormat('ddd')]), 'text-red-600'];
                                    } else {
                                        $due = [$d->locale(app()->getLocale())->shortDay(), 'text-gray-500'];
                                    }
                                }
                            @endphp
                            <li>
                                {{-- Daniel, 2026-10-25: each activity opens its own page. --}}
                                <a @if(!empty($a['url'])) href="{{ $a['url'] }}" @endif
                                   class="flex items-center justify-between py-1.5 gap-3 rounded-md px-2 {{ !empty($a['url']) ? 'hover:bg-emerald-50 group cursor-pointer' : '' }}">
                                    <span class="text-sm {{ !empty($a['url']) ? 'group-hover:text-emerald-700' : '' }}">{{ $a['title'] }}</span>
                                    <span class="flex items-center gap-2">
                                        @if($due)
                                            <span class="text-xs font-medium whitespace-nowrap {{ $due[1] }}">{{ $due[0] }}</span>
                                        @endif
                                        @if(!empty($a['url']))
                                            <span class="text-gray-300 group-hover:text-emerald-600" aria-hidden="true">&rsaquo;</span>
                                        @endif
                                    </span>
                                </a>
                            </li>
                        @endforeach
                        </ul>
                    </section>
                @empty
                    <div class="text-center py-6">
                        <p class="text-sm font-medium text-gray-700">{{ __('dashboard.no_activities_right_now') }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ __('dashboard.no_activities_hint') }}</p>
                    </div>
                @endforelse
            </div>

            {{-- My bank: the statement row at the foot of the card, level with the
                 end of the activities list beside it; the amounts in the middle
                 of the room left above it --}}
            <div class="zv-card px-5 py-4 flex flex-col">
                <h2 class="zv-section-label mb-2">{{ __('dashboard.my_bank') }}</h2>

                @if(!empty($bank['has_account']))
                    <div class="flex-1 flex flex-col justify-center pb-3">
                    <div class="flex gap-8">
                        <div>
                            <p class="text-xs text-gray-500 mb-0.5">{{ __('bank_ui.current') }}</p>
                            <p class="text-2xl font-bold">{{ zeds($bank['balance']) }}</p>
                        </div>
                        @if($bank['ef_open'])
                            <div>
                                <p class="text-xs text-gray-500 mb-0.5">{{ __('bank_ui.emergency') }}</p>
                                <p class="text-2xl font-bold text-[#016950]">{{ zeds($bank['savings']) }}</p>
                            </div>
                        @endif
                    </div>

                    @if($bank['reserve_pct'] !== null)
                        @php $pct = round($bank['reserve_pct']); @endphp
                        <div class="mt-3">
                            <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-2 rounded-full bg-[#00A47D]" style="width: {{ $pct }}%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1.5">{{ __('dashboard.savings_goal_pct', ['pct' => $pct]) }}</p>
                        </div>
                    @endif
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2">
                        <label for="zv-statement-month" class="sr-only">{{ __('dashboard.choose_a_month') }}</label>
                        <select id="zv-statement-month"
                            class="flex-1 rounded-lg border border-[#D2DDDB] text-sm px-3 py-2 bg-white" style="min-width: 140px">
                            @foreach($months as $m)
                                @php
                                    $fromDate = \Carbon\Carbon::parse($m['value'])->startOfMonth()->toDateString();
                                    $toDate = \Carbon\Carbon::parse($m['value'])->endOfMonth()->toDateString();
                                @endphp
                                <option value="{{ $m['value'] }}" data-from="{{ $fromDate }}" data-to="{{ $toDate }}">{{ $m['label'] }}</option>
                            @endforeach
                        </select>
                        <a id="zv-view-statement" href="{{ route('bank.bank_statement_show') }}"
                            class="themeBtn text-sm whitespace-nowrap">
                            {{ __('dashboard.view_statement') }}
                        </a>
                    </div>
                @else
                    <div class="text-center py-6">
                        <p class="text-sm font-medium text-gray-700">{{ __('dashboard.no_bank_account_yet') }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ __('dashboard.no_bank_account_hint') }}</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Row 2: Badges | Mood --}}
        @php $asksMood = \App\Services\CityMood::asks(auth()->user()); @endphp
        <section class="grid grid-cols-1 {{ $asksMood ? 'md:grid-cols-2' : '' }} gap-4" aria-label="{{ __('dashboard.aria.badges') }}">

            {{-- My badges --}}
            <div class="zv-card px-5 py-4">
                <h2 class="zv-section-label mb-2">{{ __('dashboard.my_badges') }}</h2>
                @if(count($badges))
                    @include('profile.partials.badge-medals')
                    <div class="flex flex-wrap gap-x-6 gap-y-3">
                        @foreach($badges as $b)
                            <div class="flex items-start gap-3 flex-1 min-w-[14rem]">
                                <svg viewBox="0 0 120 130" aria-hidden="true"
                                    style="flex: none; width: 48px; height: 52px; filter: drop-shadow(0 3px 5px rgba(15, 42, 34, .18))"><use href="{{ $b['symbol'] }}"/></svg>
                                <div>
                                    <p class="text-sm font-semibold">{{ $b['name'] }}</p>
                                    @if (!empty($b['month']))<p class="text-xs font-semibold text-[#016950] mt-0.5" style="text-transform:capitalize">{{ $b['month'] }}</p>@endif
                                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ $b['message'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6">
                        <p class="text-sm font-medium text-gray-700">{{ __('dashboard.no_badges_yet') }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ __('dashboard.no_badges_hint') }}</p>
                    </div>
                @endif
            </div>

            {{-- Mood this month: the student's own, and the city's from 5 students (App\Services\CityMood) --}}
            @if ($asksMood)
            <div class="zv-card px-5 py-4">
                <h2 class="zv-section-label mb-2">{{ __('dashboard.mood_this_month') }}</h2>
                @if($mood)
                    <div class="flex items-center">
                        <div class="flex-1 flex items-center gap-3">
                            <x-mood-face :mood="$mood['my_mood']['mood']" :size="40" />
                            <div>
                                <p class="text-xs text-gray-500 mb-0.5">{{ __('dashboard.my_mood') }}</p>
                                <p class="text-lg font-bold leading-tight">{{ $mood['my_mood']['label'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $mood['my_mood']['detail'] }}</p>
                            </div>
                        </div>
                        <div class="flex-1 border-l border-gray-100 pl-6 flex items-center gap-3">
                            @if ($mood['city_mood'])
                                <x-mood-face :mood="$mood['city_mood']['mood']" :size="40" />
                            @endif
                            <div>
                                <p class="text-xs text-gray-500 mb-0.5">{{ __('dashboard.city_mood') }}</p>
                                @if ($mood['city_mood'])
                                    <p class="text-lg font-bold leading-tight">{{ $mood['city_mood']['label'] }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $mood['city_mood']['detail'] }}</p>
                                @else
                                    <p class="text-sm text-gray-500">{{ __('dashboard.city_mood_from') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-6">
                        @if (\App\Services\CityMood::hiddenFromViewer(auth()->user()))
                            <p class="text-sm text-gray-500">{{ __('mood.private') }}</p>
                        @else
                            <p class="text-sm font-medium text-gray-700">{{ __('dashboard.no_mood_logged') }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ __('dashboard.no_mood_hint') }}</p>
                        @endif
                    </div>
                @endif
            </div>
            @endif
        </section>

        {{-- My three piggy banks: what is saved, spent and given of the latest salary (App\Services\PiggyBanks) --}}
        @if ($pigs)
            <section class="zv-card zv-pigs" aria-labelledby="zv-pigs">
                <div class="zv-pigs-head">
                    <h2 id="zv-pigs" class="zv-section-label">{{ __('pigs.title') }}</h2>
                    <p class="text-xs text-gray-600 mt-0.5">{{ __('pigs.of', ['month' => $pigs['month']->locale(app()->getLocale())->isoFormat('MMMM')]) }}</p>
                    <a href="{{ route('bank.index') }}#pigs" class="inline-block mt-1 text-xs font-bold text-[#016950] hover:underline">{{ __('pigs.others') }} <span aria-hidden="true">&rsaquo;</span></a>
                </div>
                @foreach ($pigs['pigs'] as $pig => $p)
                    <div class="zv-pig zv-pig--{{ $pig }}">
                        <img src="{{ $p['image'] }}" alt="" width="98" height="78">
                        <div>
                            <p>{{ __('pigs.' . $pig) }}@if ($pig === 'saved' && $pigs['reached']) <span title="{{ __('pigs.reached') }}" aria-label="{{ __('pigs.reached') }}">✅</span>@endif</p>
                            <b>{{ \App\Services\PiggyBanks::pct($p['percent']) }}</b>
                            <p>{{ zeds(round($p['amount'])) }}</p>
                        </div>
                    </div>
                @endforeach
                @if ($pigs['left_percent'] > 0)
                    <div class="zv-pigs-left">
                        <p>{{ __('pigs.left') }}</p>
                        <b>{{ \App\Services\PiggyBanks::pct($pigs['left_percent']) }}</b>
                        <p>{{ zeds(round($pigs['left'])) }}</p>
                    </div>
                @endif
            </section>
        @endif

    </div>

    <script>
        (function () {
            var sel = document.getElementById('zv-statement-month');
            var btn = document.getElementById('zv-view-statement');
            if (!sel || !btn) return;
            var base = btn.getAttribute('href');
            function sync() {
                var opt = sel.options[sel.selectedIndex];
                var fromDate = opt ? opt.getAttribute('data-from') : '';
                var toDate = opt ? opt.getAttribute('data-to') : '';

                if (!fromDate || !toDate) {
                    var parts = sel.value.split('-');
                    if (parts.length === 2) {
                        var y = parseInt(parts[0], 10);
                        var m = parseInt(parts[1], 10);
                        var lastDay = new Date(y, m, 0).getDate();
                        var mm = m < 10 ? '0' + m : m;
                        var dd = lastDay < 10 ? '0' + lastDay : lastDay;
                        fromDate = y + '-' + mm + '-01';
                        toDate = y + '-' + mm + '-' + dd;
                    }
                }

                var glue = base.indexOf('?') === -1 ? '?' : '&';
                btn.setAttribute('href', base + glue + 'from_date=' + encodeURIComponent(fromDate) + '&to_date=' + encodeURIComponent(toDate));
            }
            sync();
            sel.addEventListener('change', sync);
        })();
    </script>
@endsection