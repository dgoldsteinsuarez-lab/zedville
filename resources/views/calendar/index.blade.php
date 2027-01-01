@extends('layouts.profile')

@section('title', __('calendar.title'))

{{-- a page of the menu: without the Back button, the month gets its height --}}
@section('no_page_back', true)

{{-- The student calendar, option A (Daniel, 2026-11-04: "Make option A for the
     calendar"): a month, a week and a day that fit on the screen - no hours,
     because an activity lasts whole days, and no scrolling up and down.
     Month: each activity on its last day. Week: one bar per activity across
     the days it runs. Day: what to do, what is done and what comes next.
     The data come from App\Support\StudentCalendar. --}}

@push('styles')
@include('calendar._styles')
@endpush

@section('content')
<div class="zvcal" x-data="zvCalendar(window.zvCalendarConfig)">
    <h1 class="sr-only">{{ __('calendar.title') }}</h1>

    <div class="zvcal-bar">
        <div class="zvcal-nav">
            <button type="button" class="zvcal-btn is-icon" @click="move(-1)" :aria-label="T.previous[view]" :title="T.previous[view]">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button type="button" class="zvcal-btn is-icon" @click="move(1)" :aria-label="T.next[view]" :title="T.next[view]">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <button type="button" class="zvcal-btn" @click="goToday()">{{ __('calendar.today') }}</button>
        </div>
        <h2 class="zvcal-heading" x-text="heading" aria-live="polite"></h2>
        <div class="zvcal-views" role="group" aria-label="{{ __('calendar.view') }}">
            @foreach (['month', 'week', 'day'] as $name)
                <button type="button" @click="setView('{{ $name }}')" :aria-pressed="view === '{{ $name }}' ? 'true' : 'false'">{{ __('calendar.' . $name) }}</button>
            @endforeach
        </div>
    </div>

    <div class="zvcal-legend">
        <span><i class="zvcal-key is-req"></i>{{ __('efd.required') }}</span>
        <span><i class="zvcal-key is-opt"></i>{{ __('efd.optional') }}</span>
        <span><i class="zvcal-key is-done"></i>{{ __('calendar.done') }}</span>
        <span><i class="zvcal-key is-today"></i>{{ __('calendar.today') }}</span>
        @if ($calendar['holidays'])<span><i class="zvcal-key is-free"></i>{{ __('calendar.holidays') }}</span>@endif
        {{-- hybrid classes: inform, don't explain (Daniel, 2026-10-30) --}}
        @unless ($hybrid)
            <span class="zvcal-hint" x-show="view === 'month'">{{ __('calendar.hint_month') }}</span>
            <span class="zvcal-hint" x-show="view === 'week'" x-cloak>{{ __('calendar.hint_week') }}</span>
        @endunless
    </div>

    {{-- Month: each activity on its last day --}}
    <div class="zvcal-frame" x-show="view === 'month'" x-cloak>
        <div class="zvcal-names">
            <template x-for="name in weekNames" :key="name"><div x-text="name"></div></template>
        </div>
        <template x-for="week in monthWeeks" :key="week.key">
            <div class="zvcal-row">
                <template x-for="day in week.days" :key="day.date">
                    <div class="zvcal-cell" :class="{ 'is-out': day.out, 'is-today': day.today, 'is-free': day.free && !day.out }">
                        <div class="zvcal-top">
                            <span class="zvcal-freename" x-show="day.freeName" x-text="day.freeName" :title="day.freeName"></span>
                            <button type="button" class="zvcal-more" x-show="day.more" @click="openDay(day.date)" x-text="say(T.more, { count: day.more })"></button>
                            <button type="button" class="zvcal-num" @click="openDay(day.date)" :aria-label="dayLabel(day.date) + (day.todo ? ', ' + say(T.to_do_count, { count: day.todo }) : '')">
                                <span class="zvcal-todo" x-show="day.todo" x-text="say(T.to_do_count, { count: day.todo })"></span>
                                <span class="zvcal-n" x-text="day.num"></span>
                            </button>
                        </div>
                        <template x-for="item in day.shown" :key="item.key">
                            <a class="zvcal-pill" :class="'is-' + kind(item)" :href="item.url || '#'" :title="item.title" @click="follow($event, item, day.date)">
                                <svg x-show="!item.done" width="9" height="9" viewBox="0 0 10 10" aria-hidden="true"><path d="M5 0L10 5L5 10L0 5Z" fill="currentColor"/></svg>
                                <svg x-show="item.done" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                <span x-text="item.title"></span>
                            </a>
                        </template>
                    </div>
                </template>
            </div>
        </template>
    </div>

    {{-- Week: one bar per activity across the days it runs, and what happens each day --}}
    <div class="zvcal-frame" x-show="view === 'week'" x-cloak>
        <div class="zvcal-weekhead">
            <template x-for="day in weekDays" :key="day.date">
                <button type="button" class="zvcal-wday" :class="{ 'is-today': day.today, 'is-free': day.free && !day.today }" @click="openDay(day.date)" :aria-label="dayLabel(day.date)">
                    <span class="zvcal-wname" x-text="day.name"></span>
                    <span class="zvcal-wnum" x-text="day.num"></span>
                </button>
            </template>
        </div>
        <div class="zvcal-bars">
            <template x-for="bar in weekBars" :key="bar.key">
                <div class="zvcal-barcell" :style="'grid-column: ' + bar.col + '; grid-row: ' + bar.row">
                    <a class="zvcal-wbar" :class="'is-' + kind(bar.item)" :href="bar.item.url || '#'" :title="bar.item.title" @click="follow($event, bar.item, bar.item.last)">
                        <svg x-show="bar.item.done" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                        <span class="zvcal-wbar-title" x-text="bar.item.title"></span>
                        <span class="zvcal-wbar-tail" x-text="bar.tail"></span>
                    </a>
                </div>
            </template>
            <p class="zvcal-empty" x-show="!weekBars.length">{{ __('calendar.nothing_week') }}</p>
        </div>
        <div class="zvcal-notes">
            <template x-for="day in weekDays" :key="'notes-' + day.date">
                <div class="zvcal-notecol" :class="{ 'is-empty': !day.notes.length, 'is-free': day.free }">
                    <div class="zvcal-notedate" x-text="dayLabel(day.date)"></div>
                    <template x-for="note in day.notes" :key="note.key">
                        <div class="zvcal-note"><strong x-text="note.head"></strong><br><span x-text="note.text"></span></div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    {{-- Day: what to do, what is done, what comes next --}}
    <div class="zvcal-dayview" x-show="view === 'day'" x-cloak>
        <div class="zvcal-daymain">
            <p class="zvcal-freeday" x-show="dayFree" x-text="dayFree"></p>
            <h3 class="zvcal-sub">{{ __('calendar.to_do') }} <span x-text="'· ' + dayTodo.length"></span></h3>
            <template x-for="item in dayTodo" :key="item.key">
                <div class="zvcal-card">
                    <div class="zvcal-card-top">
                        <span class="zvcal-card-title" x-text="item.title" :title="item.title"></span>
                        <span class="zvcal-chip" :class="item.required ? 'is-req' : 'is-opt'" x-text="item.required ? T.required_one : T.optional_one"></span>
                    </div>
                    <template x-if="item.url"><a class="zvcal-open" :href="item.url">{{ __('calendar.open') }}</a></template>
                    <div class="zvcal-card-time">
                        <div class="zvcal-track" aria-hidden="true"><div :style="'width: ' + item.used + '%'"></div></div>
                        <strong x-text="item.left"></strong>
                        <span class="zvcal-last" x-text="item.lastText"></span>
                    </div>
                </div>
            </template>
            <p class="zvcal-empty" x-show="!dayTodo.length">{{ __('calendar.nothing_day') }}</p>

            <h3 class="zvcal-sub" x-show="dayDone.length">{{ __('calendar.done') }} <span x-text="'· ' + dayDone.length"></span></h3>
            <template x-for="item in dayDone" :key="item.key">
                <div class="zvcal-doneline">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                    <span class="zvcal-done-title" x-text="item.title"></span>
                    <span class="zvcal-done-when" x-text="item.when"></span>
                </div>
            </template>
        </div>

        {{-- a div, not an aside: the layout styles every aside as its sidebar --}}
        <div class="zvcal-dayside">
            <h3 class="zvcal-sub">{{ __('calendar.coming_up') }}</h3>
            <template x-for="item in daySoon" :key="item.key">
                <div class="zvcal-soon">
                    <div class="zvcal-soon-title" x-text="item.title"></div>
                    <div class="zvcal-soon-when" x-text="item.when"></div>
                </div>
            </template>
            <p class="zvcal-empty" x-show="!daySoon.length">{{ __('calendar.nothing_soon') }}</p>
            @if ($fineAmount > 0)
                <div class="zvcal-fine">{{ __('efd.fine_note', ['amount' => zeds($fineAmount)]) }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $texts = \App\Support\Hybrid::forScript('calendar');
    // the same words as the Education department board; trans_choice always puts
    // the number in :count, so the plural is taken with 99 and given its :count back
    $texts['days_left'] = str_replace('99', ':count', trans_choice('efd.days_left', 99));
    $texts['last_day_today'] = __('efd.last_day');
@endphp
<script>
window.zvCalendarConfig = {{ \Illuminate\Support\Js::from($calendar + ['texts' => $texts]) }};

function zvCalendar(config) {
    const DAY = 86400000;
    // dates are 'YYYY-MM-DD', worked out at midnight UTC so no clock change moves them
    const parse = (s) => { const [y, m, d] = s.split('-').map(Number); return new Date(Date.UTC(y, m - 1, d)); };
    const iso = (d) => d.toISOString().slice(0, 10);
    const add = (d, n) => new Date(d.getTime() + n * DAY);
    const between = (a, b) => Math.round((parse(b) - parse(a)) / DAY);
    const language = config.locale === 'en' ? 'en-GB' : config.locale; // British dates, as in the texts: "31 December"
    const first = (text) => config.locale === 'fr' ? text.replace(/(?<!\d)1(?= \p{L}{3}| ?–)/gu, '1er') : text; // «1er février»
    const dated = (lang, d, options) => new Intl.DateTimeFormat(lang, Object.assign({ timeZone: 'UTC' }, options)).format(typeof d === 'string' ? parse(d) : d);
    const fmt = (d, options) => first(dated(language, d, options));
    const both = (d, options) => ({ own: fmt(d, options), en: dated('en-GB', d, options) }); // for a sentence, which may have its English (zvSay)
    const capital = (s) => s.charAt(0).toLocaleUpperCase(config.locale) + s.slice(1);
    const T = config.texts;

    return {
        T,
        view: 'month',
        today: config.today,
        cursor: config.today,
        items: config.activities.map((item, n) => Object.assign({ key: 'a' + n }, item)),
        height: 600,
        narrow: false,

        init() {
            try {
                const saved = localStorage.getItem('zvcal.view');
                if (['month', 'week', 'day'].includes(saved)) this.view = saved;
            } catch (e) {}
            this.$nextTick(() => this.fit());
            window.addEventListener('resize', () => this.fit());
        },
        // the whole calendar on the screen, without scrolling (Daniel: "you would not to scroll up and down all the time")
        fit() {
            this.height = Math.max(520, window.innerHeight - this.$root.getBoundingClientRect().top - 24);
            this.$root.style.height = this.height + 'px';
            this.narrow = window.innerWidth <= 760;
        },
        say(text, values) {
            return zvSay(text, values);
        },
        setView(view) {
            this.view = view;
            try { localStorage.setItem('zvcal.view', view); } catch (e) {}
        },
        move(step) {
            const c = parse(this.cursor);
            this.cursor = this.view === 'month'
                ? iso(new Date(Date.UTC(c.getUTCFullYear(), c.getUTCMonth() + step, 1)))
                : iso(add(c, step * (this.view === 'week' ? 7 : 1)));
        },
        goToday() { this.cursor = this.today; },
        openDay(date) { this.cursor = date; this.setView('day'); },
        // an activity without a page of its own opens its day
        follow(event, item, date) {
            if (!item.url) { event.preventDefault(); this.openDay(date); }
        },
        kind(item) { return item.done ? 'done' : (item.required ? 'req' : 'opt'); },
        running(date) { return this.items.filter((i) => i.start <= date && date <= i.last); },
        todo(date) { return this.running(date).filter((i) => !i.done); },
        // the school's holidays a day is in (App\Support\StudentCalendar::holidays)
        free(date) { return config.holidays.find((h) => h.start <= date && date <= h.last) || null; },
        dayLabel(date) { return capital(fmt(date, { weekday: 'long', day: 'numeric', month: 'long' })); },

        get heading() {
            if (this.view === 'month') return capital(fmt(this.cursor, { month: 'long', year: 'numeric' }));
            if (this.view === 'day') return capital(fmt(this.cursor, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }));
            const f = new Intl.DateTimeFormat(language, { timeZone: 'UTC', day: 'numeric', month: 'long', year: 'numeric' });
            const from = this.weekStart, to = add(this.weekStart, 6);
            return first(f.formatRange ? f.formatRange(from, to) : f.format(from) + ' – ' + f.format(to));
        },

        // weeks start on Monday, as in Spanish, French and German schools
        get weekNames() {
            const monday = parse('2026-11-02');
            return [0, 1, 2, 3, 4, 5, 6].map((i) => fmt(add(monday, i), { weekday: 'short' }));
        },
        get monthWeeks() {
            const c = parse(this.cursor);
            const month = c.getUTCMonth();
            let day = new Date(Date.UTC(c.getUTCFullYear(), month, 1));
            day = add(day, -((day.getUTCDay() + 6) % 7));
            const weeks = [];
            do {
                const days = [];
                for (let i = 0; i < 7; i++, day = add(day, 1)) {
                    const date = iso(day);
                    const out = day.getUTCMonth() !== month;
                    const free = this.free(date);
                    // the other months' days only show their number, as in the design
                    days.push({ date, num: day.getUTCDate(), out, today: date === this.today, free,
                        freeName: free && !out && (free.start === date || i === 0 || day.getUTCDate() === 1) ? free.name : '',
                        due: out ? [] : this.items.filter((item) => item.last === date), todo: date === this.today ? this.todo(date).length : 0 });
                }
                weeks.push({ key: days[0].date, days });
            } while (day.getUTCMonth() === month);

            // as many 20px pills as fit under the day's number; the rest behind "+N" beside it
            // (a phone shows them all, as dots)
            const row = (this.height - 116) / weeks.length - 1;
            const fits = this.narrow ? Infinity : Math.max(0, Math.floor((row - 36) / 23));
            weeks.forEach((week) => week.days.forEach((d) => {
                d.shown = d.due.slice(0, fits);
                d.more = d.due.length - d.shown.length;
            }));

            return weeks;
        },

        get weekStart() {
            const c = parse(this.cursor);
            return add(c, -((c.getUTCDay() + 6) % 7));
        },
        get weekDays() {
            return [0, 1, 2, 3, 4, 5, 6].map((i) => {
                const d = add(this.weekStart, i);
                const date = iso(d);
                return { date, name: fmt(d, { weekday: 'short' }), num: d.getUTCDate(), today: date === this.today, free: this.free(date), notes: this.notes(date) };
            });
        },
        get weekBars() {
            const first = iso(this.weekStart), last = iso(add(this.weekStart, 6));
            return this.items
                .filter((i) => i.start <= last && i.last >= first)
                .sort((a, b) => a.start.localeCompare(b.start) || a.last.localeCompare(b.last))
                .map((i, n) => {
                    const from = i.start < first ? 0 : between(first, i.start);
                    const to = i.last > last ? 6 : between(first, i.last);
                    return {
                        key: i.key, item: i, row: n + 1, col: (from + 1) + ' / ' + (to + 2),
                        tail: i.last > last
                            ? this.say(T.until, { date: both(i.last, { day: 'numeric', month: 'short' }) })
                            : fmt(i.last, { weekday: 'short', day: 'numeric' }),
                    };
                });
        },
        notes(date) {
            const notes = [];
            const free = this.free(date);
            if (free) notes.push({ key: 'free', head: free.name, text: T.no_class });
            const starting = this.items.filter((i) => i.start === date);
            if (starting.length) notes.push({ key: 'new', head: T.new, text: starting.map((i) => i.title).join(', ') });
            if (date === this.today) notes.push({ key: 'today', head: T.today, text: this.say(T.to_do_count, { count: this.todo(date).length }) });
            const ending = this.items.filter((i) => i.last === date);
            if (ending.length) notes.push({ key: 'last', head: T.last_day, text: ending.map((i) => i.title + (i.done ? ' (' + T.done_one + ')' : '')).join(', ') });
            return notes;
        },

        get dayFree() {
            const free = this.free(this.cursor);
            return free ? this.say(T.holidays_until, { name: free.name, date: both(free.last, { day: 'numeric', month: 'long' }) }) : '';
        },
        get dayTodo() {
            const date = this.cursor;
            return this.todo(date)
                .sort((a, b) => a.last.localeCompare(b.last))
                .map((i) => {
                    // the days left, that day included, as on the board (App\Support\Deadline)
                    const left = between(date, i.last) + 1;
                    return Object.assign({}, i, {
                        used: Math.round(100 * between(i.start, date) / (between(i.start, i.last) + 1)),
                        left: left === 1
                            ? (date === this.today ? T.last_day_today : T.last_day)
                            : this.say(T.days_left, { count: left }),
                        lastText: this.say(T.last_day_on, { date: both(i.last, { day: 'numeric', month: 'short' }) }),
                    });
                });
        },
        get dayDone() {
            return this.running(this.cursor)
                .filter((i) => i.done)
                .map((i) => Object.assign({}, i, {
                    when: !i.done_on ? '' : (i.done_on === this.today ? T.today_lc : fmt(i.done_on, { weekday: 'short', day: 'numeric', month: 'short' })),
                }));
        },
        get daySoon() {
            return this.items
                .filter((i) => i.start > this.cursor)
                .sort((a, b) => a.start.localeCompare(b.start))
                .slice(0, 4)
                .map((i) => Object.assign({}, i, {
                    when: this.say(T.starts_on, { date: both(i.start, { day: 'numeric', month: 'long' }) }) + ' · ' + (i.required ? T.required_one : T.optional_one),
                }));
        },
    };
}
</script>
@endpush
