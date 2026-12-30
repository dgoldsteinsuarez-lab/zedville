@extends('layouts.admin')

@section('title', 'Calendar')
@section('own_title', '1')

{{-- The Admin calendar (Daniel, 2026-11-10: "Apply the new calendar in Admin as well"): the
     students' month, week and day (calendar/index.blade.php, option A) with every class of the
     school. An activity given to several classes is one entry with a dot in each class's colour;
     the class buttons above are the colours' key and show one class only. Adding, seeing,
     changing and deleting work as before (/api/admin/calendar-events), with the last day the
     students see - the calendar stores the day after it. An activity another Admin screen puts on
     the calendar keeps its name and class here: its screen finds it by them. The data come from
     App\Support\AdminCalendar. --}}

@push('styles')
@include('calendar._styles')
<style>
[x-cloak] { display: none !important; }
.zvcal-sr { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
.zvcal--admin { margin-bottom: -50px; } /* the month ends where the screen does (fit() below) */
.zvcal--admin .zvcal-legend { min-height: 20px; }
.zvcal-freelink { color: var(--zc-req); font-weight: 700; }
.zvcal-coming { padding: 0; border: 0; background: none; color: var(--zc-req); font: inherit; font-weight: 700; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }
.zvcal-notice { margin-left: 12px; color: var(--zc-req); font-weight: 700; }

/* the classes: their colours' key, and which to show */
.zvcal-chips { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; flex: none; }
.zvcal-chipbtn { height: 32px; padding: 0 12px; border-radius: 99px; border: 1px solid var(--zc-line); background: #fff; color: var(--zc-ink); font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
.zvcal-chipbtn:hover { background: var(--zc-head); }
.zvcal-chipbtn[aria-pressed="true"] { background: var(--zc-ink); border-color: var(--zc-ink); color: #fff; }
.zvcal-dot { width: 10px; height: 10px; border-radius: 99px; flex: none; display: inline-block; }
.zvcal-chipbtn .zvcal-dot { box-shadow: 0 0 0 1.5px #fff; }
.zvcal-addbtn { height: 44px; padding: 0 18px; border: 0; border-radius: 10px; background: var(--zc-opt); color: #fff; font-weight: 700; font-size: 14px; cursor: pointer; white-space: nowrap; }
.zvcal-addbtn:hover { background: var(--zc-req); }
.zvcal-addbtn:disabled { opacity: .6; cursor: default; }

/* month: a + on each day adds an activity that starts on it */
.zvcal-add { flex: none; width: 22px; height: 22px; padding: 0; border-radius: 6px; border: 1px solid var(--zc-line); background: #fff; color: var(--zc-req); font-size: 15px; font-weight: 800; line-height: 1; display: grid; place-items: center; cursor: pointer; opacity: 0; }
.zvcal-cell:hover .zvcal-add, .zvcal-add:focus-visible { opacity: 1; }
@media (hover: none) { .zvcal-add { opacity: 1; } }
/* buttons here, links in the students' one: the Admin theme's button line height cuts the letters' tails */
.zvcal--admin button.zvcal-pill, .zvcal--admin button.zvcal-wbar { border: 0; width: 100%; text-align: left; cursor: pointer; line-height: 1.4; }
.zvcal-dots { display: inline-flex; align-items: center; gap: 2px; flex: none; }
.zvcal-pill .zvcal-dot, .zvcal-wbar .zvcal-dot { width: 8px; height: 8px; box-shadow: 0 0 0 1.5px #fff; }
.zvcal-dots b { font-size: 11px; font-weight: 800; margin-left: 1px; }

/* day */
.zvcal--admin .zvcal-open { grid-row: span 3; }
.zvcal--admin button.zvcal-open { border: 0; cursor: pointer; }
.zvcal-classes { display: flex; flex-wrap: wrap; gap: 6px; min-width: 0; }
.zvcal-classchip { display: inline-flex; align-items: center; gap: 6px; padding: 2px 9px; border-radius: 99px; background: var(--zc-head); font-size: 12px; font-weight: 600; color: #33443E; }
.zvcal-dayside .zvcal-addbtn { flex: none; width: 100%; }
.zvcal--admin button.zvcal-soon { width: 100%; text-align: left; background: #fff; color: inherit; cursor: pointer; }
.zvcal--admin button.zvcal-soon:hover { background: var(--zc-head); }

/* the window of an activity, and adding or changing one */
.zvcal-modal { position: fixed; inset: 0; z-index: 2000; background: rgba(15, 42, 34, .45); display: flex; align-items: center; justify-content: center; padding: 16px; }
.zvcal-box { width: 100%; max-width: 540px; max-height: calc(100vh - 32px); overflow-y: auto; box-sizing: border-box; background: #fff; border-radius: 14px; box-shadow: 0 24px 60px rgba(0, 0, 0, .22); padding: 20px 22px; color: var(--zc-ink); font-family: Manrope, system-ui, sans-serif; }
.zvcal-box-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 8px; }
.zvcal-box h3 { margin: 0; font-size: 19px; font-weight: 800; line-height: 1.3; }
.zvcal-close { flex: none; width: 36px; height: 36px; border: 0; border-radius: 8px; background: var(--zc-head); color: var(--zc-ink); font-size: 22px; line-height: 1; cursor: pointer; }
.zvcal-facts { margin: 14px 0; display: grid; grid-template-columns: auto minmax(0, 1fr); align-items: baseline; gap: 6px 16px; font-size: 14px; }
.zvcal-facts > div { display: contents; }
.zvcal-facts dt { color: var(--zc-muted); font-weight: 600; }
.zvcal-facts dd { margin: 0; overflow-wrap: anywhere; }
.zvcal-box h4 { margin: 16px 0 4px; font-size: 14px; font-weight: 800; }
.zvcal-classrow { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-top: 1px solid var(--zc-line-soft); font-size: 14px; }
.zvcal-classname { flex: 1; min-width: 0; font-weight: 600; }
.zvcal-small { height: 36px; padding: 0 14px; border-radius: 8px; border: 1px solid var(--zc-line); background: #fff; color: var(--zc-req); font-size: 13px; font-weight: 700; cursor: pointer; }
.zvcal-small:hover { background: var(--zc-head); }
.zvcal-small.is-danger { color: #B42318; border-color: #F5C2C2; }
.zvcal-small.is-danger:hover { background: #FDECEC; }
.zvcal-confirm { margin: 0 0 8px; padding: 10px 12px; border-radius: 10px; background: #FDECEC; font-size: 13px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.zvcal-confirm p { margin: 0; flex-basis: 100%; }
.zvcal-confirm input { width: 110px; height: 36px; box-sizing: border-box; padding: 0 10px; border: 1px solid #F5C2C2; border-radius: 8px; font: inherit; font-size: 14px; }
.zvcal-confirm .zvcal-small.is-danger { background: #B42318; border-color: #B42318; color: #fff; }
.zvcal-notebox { margin: 10px 0; padding: 10px 12px; border-radius: 10px; background: var(--zc-today-bg); color: #7C2D12; font-size: 13px; line-height: 1.45; }
.zvcal-form label, .zvcal-form .zvcal-label { display: block; margin: 12px 0 4px; font-size: 13px; font-weight: 700; color: var(--zc-ink); }
.zvcal-form input[type="text"], .zvcal-form input[type="date"], .zvcal-form select, .zvcal-form textarea { width: 100%; height: 42px; box-sizing: border-box; padding: 0 12px; border: 1px solid var(--zc-line); border-radius: 10px; background: #fff; color: var(--zc-ink); font: inherit; font-size: 14px; }
.zvcal-form input[readonly], .zvcal-form select:disabled { background: var(--zc-head); color: var(--zc-muted); }
.zvcal-form textarea { height: auto; padding: 10px 12px; }
.zvcal-two { display: grid; grid-template-columns: 1fr 1fr; gap: 0 12px; }
.zvcal-radios { display: flex; gap: 18px; }
.zvcal-form .zvcal-radios label { display: inline-flex; align-items: center; gap: 6px; margin: 0; font-weight: 600; font-size: 14px; }
.zvcal-error { margin: 10px 0 0; color: #B42318; font-size: 13px; font-weight: 600; }
.zvcal-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 18px; }
.zvcal-screens { display: flex; flex-wrap: wrap; gap: 8px; }
.zvcal-box.is-wide { max-width: 680px; }
.zvcal-part h4 { margin: 14px 0 6px; }
.zvcal-actions.is-apart { justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid var(--zc-line-soft); }
.zvcal-whatfor { font-size: 14px; font-weight: 600; }
.zvcal-screens a { display: inline-flex; align-items: center; text-decoration: none; }
@media (max-width: 760px) {
    /* a phone: the days' activities as dots, as the students' one; adding from the button above */
    .zvcal--admin button.zvcal-pill { width: 10px; }
    .zvcal-add { display: none; }
    .zvcal-two { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="zvcal zvcal--admin" x-data="zvAdminCalendar(window.zvAdminCalendarConfig)" @keydown.escape.window="escape()">
    <h1 class="zvcal-sr">Calendar</h1>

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
        <div class="zvcal-nav">
            <div class="zvcal-views" role="group" aria-label="View">
                @foreach (['month', 'week', 'day'] as $name)
                    <button type="button" @click="setView('{{ $name }}')" :aria-pressed="view === '{{ $name }}' ? 'true' : 'false'">{{ __('calendar.' . $name) }}</button>
                @endforeach
            </div>
            <button type="button" class="zvcal-addbtn" @click="openAdd()">+ Add {{ auth()->user()->isSuperAdmin() ? 'activity' : 'notice' }}</button>
        </div>
    </div>

    <div class="zvcal-chips" role="group" aria-label="Classes">
        <button type="button" class="zvcal-chipbtn" @click="setClass('all')" :aria-pressed="cls === 'all' ? 'true' : 'false'">All classes</button>
        @foreach ($calendar['classes'] as $class)
            <button type="button" class="zvcal-chipbtn" @click="setClass({{ $class['id'] }})" :aria-pressed="cls === {{ $class['id'] }} ? 'true' : 'false'">
                <i class="zvcal-dot" style="background: {{ $class['color'] }}" aria-hidden="true"></i>{{ $class['name'] }}
            </button>
        @endforeach
    </div>

    <div class="zvcal-legend">
        <span><i class="zvcal-key is-req"></i>{{ __('calendar.required_one') }}</span>
        <span><i class="zvcal-key is-opt"></i>{{ __('calendar.optional_one') }}</span>
        <span><i class="zvcal-key is-today"></i>{{ __('calendar.today') }}</span>
        @if ($calendar['holidays'])<span><i class="zvcal-key is-free"></i>Holidays</span>@endif
        @if (!auth()->user()->isTutor() && session('selected_school'))<a href="{{ route('admin.school-month-settings') }}" class="zvcal-freelink">{{ $calendar['holidays'] ? 'Change the holidays' : '+ Put the school’s holidays' }}</a>@endif
        {{-- the calendar has the Automation's activities from the first day of each month: of the months to come, they are seen here (2026-12-30) --}}
        <button type="button" class="zvcal-coming" x-show="coming().length" x-cloak @click="openMonths()" x-text="say(T.coming, { month: monthName, classes: comingNames() })"></button>
        <span class="zvcal-hint" x-show="view === 'month'">{{ __('calendar.hint_month') }}, as the students see it</span>
        <span class="zvcal-hint" x-show="view === 'week'" x-cloak>{{ __('calendar.hint_week') }}</span>
        <span class="zvcal-notice" role="status" aria-live="polite" x-text="notice"></span>
    </div>

    {{-- Month: each activity on its last day, as the students see it --}}
    <div class="zvcal-frame" x-show="view === 'month'" x-cloak x-ref="monthFrame">
        <div class="zvcal-names">
            <template x-for="name in weekNames" :key="name"><div x-text="name"></div></template>
        </div>
        <template x-for="week in monthWeeks" :key="week.key">
            <div class="zvcal-row">
                <template x-for="day in week.days" :key="day.date">
                    <div class="zvcal-cell" :class="{ 'is-out': day.out, 'is-today': day.today, 'is-free': day.free && !day.out }">
                        <div class="zvcal-top">
                            <span class="zvcal-freename" x-show="day.freeName" x-text="day.freeName" :title="day.freeName"></span>
                            <button type="button" class="zvcal-add" @click="openAdd(day.date)" :aria-label="say(T.add_on, { date: dayLabel(day.date) })" :title="say(T.add_on, { date: dayLabel(day.date) })">+</button>
                            <button type="button" class="zvcal-more" x-show="day.more" @click="openDay(day.date)" x-text="say(T.more, { count: day.more })"></button>
                            <button type="button" class="zvcal-num" @click="openDay(day.date)" :aria-label="dayLabel(day.date)">
                                <span class="zvcal-n" x-text="day.num"></span>
                            </button>
                        </div>
                        <template x-for="group in day.shown" :key="group.key">
                            <button type="button" class="zvcal-pill" :class="group.required ? 'is-req' : 'is-opt'" :title="tip(group)" :aria-label="tip(group)" @click="openDetails(group)">
                                <span class="zvcal-dots" aria-hidden="true">
                                    <template x-for="row in group.rows.slice(0, 3)" :key="row.id"><i class="zvcal-dot" :style="'background: ' + row.color"></i></template>
                                    <b x-show="group.rows.length > 3" x-text="'+' + (group.rows.length - 3)"></b>
                                </span>
                                <span x-text="group.title"></span>
                            </button>
                        </template>
                    </div>
                </template>
            </div>
        </template>
    </div>

    {{-- Week: one bar per activity across the days it runs, and what starts or ends each day --}}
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
                    <button type="button" class="zvcal-wbar" :class="bar.group.required ? 'is-req' : 'is-opt'" :title="tip(bar.group)" :aria-label="tip(bar.group)" @click="openDetails(bar.group)">
                        <span class="zvcal-dots" aria-hidden="true">
                            <template x-for="row in bar.group.rows.slice(0, 3)" :key="row.id"><i class="zvcal-dot" :style="'background: ' + row.color"></i></template>
                            <b x-show="bar.group.rows.length > 3" x-text="'+' + (bar.group.rows.length - 3)"></b>
                        </span>
                        <span class="zvcal-wbar-title" x-text="bar.group.title"></span>
                        <span class="zvcal-wbar-tail" x-text="bar.tail"></span>
                    </button>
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

    {{-- Day: what runs that day, for which classes, and what comes next --}}
    <div class="zvcal-dayview" x-show="view === 'day'" x-cloak>
        <div class="zvcal-daymain">
            <p class="zvcal-freeday" x-show="dayFree" x-text="dayFree"></p>
            <h3 class="zvcal-sub">On this day <span x-text="'· ' + dayRunning.length"></span></h3>
            <template x-for="group in dayRunning" :key="group.key">
                <div class="zvcal-card">
                    <div class="zvcal-card-top">
                        <span class="zvcal-card-title" x-text="group.title" :title="group.title"></span>
                        <span class="zvcal-chip" :class="group.required ? 'is-req' : 'is-opt'" x-text="group.required ? T.required_one : T.optional_one"></span>
                    </div>
                    <button type="button" class="zvcal-open" @click="openDetails(group)">Details</button>
                    <div class="zvcal-classes">
                        <template x-for="row in group.rows" :key="row.id">
                            <span class="zvcal-classchip"><i class="zvcal-dot" :style="'background: ' + row.color" aria-hidden="true"></i><span x-text="row.class || T.no_class"></span></span>
                        </template>
                    </div>
                    <div class="zvcal-card-time">
                        <div class="zvcal-track" aria-hidden="true"><div :style="'width: ' + group.used + '%'"></div></div>
                        <strong x-text="group.left"></strong>
                        <span class="zvcal-last" x-text="group.lastText"></span>
                    </div>
                </div>
            </template>
            <p class="zvcal-empty" x-show="!dayRunning.length">No activity on this day.</p>
        </div>

        {{-- a div, not an aside: the layouts may style asides --}}
        <div class="zvcal-dayside">
            <button type="button" class="zvcal-addbtn" @click="openAdd(cursor)">+ Add {{ auth()->user()->isSuperAdmin() ? 'an activity' : 'a notice' }} on this day</button>
            <h3 class="zvcal-sub">{{ __('calendar.coming_up') }}</h3>
            <template x-for="group in daySoon" :key="group.key">
                <button type="button" class="zvcal-soon" @click="openDetails(group)">
                    <div class="zvcal-soon-title" x-text="group.title"></div>
                    <div class="zvcal-soon-when" x-text="group.when"></div>
                </button>
            </template>
            <p class="zvcal-empty" x-show="!daySoon.length">{{ __('calendar.nothing_soon') }}</p>
        </div>
    </div>

    {{-- An activity: its days, where it comes from, and each class's to change or delete --}}
    <div class="zvcal-modal" x-show="showDetails" x-cloak @click.self="closeDetails()">
        <div class="zvcal-box" role="dialog" aria-modal="true" aria-labelledby="zvcal-details-title">
            <div class="zvcal-box-head">
                <h3 id="zvcal-details-title" x-text="details.title"></h3>
                <button type="button" class="zvcal-close" @click="closeDetails()" aria-label="Close" x-ref="detailsClose">&times;</button>
            </div>
            <span class="zvcal-chip" :class="details.required ? 'is-req' : 'is-opt'" x-text="details.notice ? T.notice : (details.required ? T.required_one : T.optional_one)"></span>
            <dl class="zvcal-facts">
                <div><dt>First day</dt><dd x-text="longDate(details.start)"></dd></div>
                <div><dt>{{ __('calendar.last_day') }}</dt><dd x-text="longDate(details.last) + ' · ' + daysText(details)"></dd></div>
                <div x-show="details.source !== 'calendar'"><dt>Given in</dt><dd>
                    <template x-if="details.page[1]"><a :href="details.page[1]" x-text="details.page[0]"></a></template>
                    <template x-if="!details.page[1]"><span x-text="details.page[0]"></span></template>
                </dd></div>
                <div x-show="details.description"><dt>Description</dt><dd x-text="details.description"></dd></div>
            </dl>
            <p class="zvcal-notebox" x-show="details.source !== 'calendar' && anyMine(details)" x-text="details.source === 'referendum' ? T.referendum_note : T.source_note"></p>
            <p class="zvcal-notebox" x-show="details.grade" x-text="say(anyMine(details) ? T.grade_note : T.grade_not_yours, { grade: details.grade })"></p>
            <p class="zvcal-notebox" x-show="details.notice" x-text="T.notice_note"></p>
            <h4>Classes</h4>
            <template x-for="row in details.rows" :key="row.id">
                <div>
                    <div class="zvcal-classrow">
                        <i class="zvcal-dot" :style="'background: ' + row.color" aria-hidden="true"></i>
                        <span class="zvcal-classname" x-text="row.class || T.no_class"></span>
                        <button type="button" class="zvcal-small" x-show="row.can" @click="openEdit(row)" :aria-label="'Edit: ' + (row.class || T.no_class)">Edit</button>
                        <button type="button" class="zvcal-small is-danger" x-show="row.can" @click="askRemove(row)" :aria-label="'Delete: ' + (row.class || T.no_class)">Delete</button>
                    </div>
                    <form class="zvcal-confirm" x-show="removeId === row.id" @submit.prevent="remove(row)">
                        <p x-text="say(row.grade ? T.type_code_grade : T.type_code, { code: removeCode, name: row.class || T.no_class, grade: row.grade })"></p>
                        <input type="text" inputmode="numeric" autocomplete="off" x-model="typed" aria-label="Code"
                               x-effect="if (removeId === row.id) $nextTick(() => $el.focus())">
                        <button type="submit" class="zvcal-small is-danger" :disabled="busy">Delete</button>
                        <button type="button" class="zvcal-small" @click="removeId = null; error = ''">Cancel</button>
                    </form>
                </div>
            </template>
            <p class="zvcal-error" x-show="error" x-text="error" role="alert"></p>
        </div>
    </div>

    {{-- «+ Add activity»: an activity is given on its own page, so the page and the calendar always say the same
         (CalendarSync, 2026-11-15); here, only a notice. The pages are the ones of the class's level, in the parts of the
         menu (AdminMap::toGive), and open with the class and the day already chosen (2026-12-30) --}}
    <div class="zvcal-modal" x-show="showChooser" x-cloak @click.self="showChooser = false">
        <div class="zvcal-box is-wide" role="dialog" aria-modal="true" aria-labelledby="zvcal-choose-title">
            <div class="zvcal-box-head">
                <h3 id="zvcal-choose-title" x-text="T.choose_title"></h3>
                <button type="button" class="zvcal-close" @click="showChooser = false" aria-label="Close">&times;</button>
            </div>
            <div class="zvcal-form">
                <label for="zvcal-c-class">For which class?</label>
                <select id="zvcal-c-class" x-model.number="chooser.class_id" x-ref="chooserClass">
                    <option value="">Choose a class</option>
                    @foreach ($calendar['classes'] as $class)
                        <option value="{{ $class['id'] }}">{{ $class['label'] }}</option>
                    @endforeach
                </select>
            </div>
            {{-- what it has already, with what the Automation will give it (Daniel, 2026-12-30) --}}
            <div class="zv-has" x-ref="chooserHas" data-class-months="{{ route('admin.class-months') }}" hidden></div>
            <p class="zvcal-notebox" x-show="chosen() && !parts().length">The grade of this class has no level yet, so there is nothing to give it. Choose the level in <a href="{{ url('admin/grades') }}">{{ \App\Support\AdminMap::name('grades') }}</a>.</p>
            <div x-show="parts().length">
                <template x-for="part in parts()" :key="part[0]">
                    <div class="zvcal-part">
                        <h4 x-text="part[0]"></h4>
                        <div class="zvcal-screens">
                            <template x-for="page in part[1]" :key="page[0]">
                                <a class="zvcal-small" :href="pageUrl(page[1])" :title="page[2]" x-text="page[0]"></a>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
            <div class="zvcal-actions is-apart">
                <a class="zvcal-whatfor" x-show="parts().length" :href="levelUrl()">What is each one for?</a>
                <button type="button" class="zvcal-small" @click="openNotice()" x-text="T.notice_button"></button>
            </div>
        </div>
    </div>

    {{-- What the Automation gives in the month being looked at, which isn't on the calendar yet --}}
    <div class="zvcal-modal" x-show="showMonths" x-cloak @click.self="showMonths = false">
        <div class="zvcal-box is-wide" role="dialog" aria-modal="true" aria-label="Month by month">
            <div class="zvcal-box-head">
                <h3>Month by month</h3>
                <button type="button" class="zvcal-close" @click="showMonths = false" aria-label="Close" x-ref="monthsClose">&times;</button>
            </div>
            <div class="zv-has" x-ref="monthsHas" data-class-months="{{ route('admin.class-months') }}" hidden></div>
        </div>
    </div>

    {{-- A notice, or changing an activity's days --}}
    <div class="zvcal-modal" x-show="showForm" x-cloak @click.self="closeForm()">
        <form class="zvcal-box zvcal-form" role="dialog" aria-modal="true" aria-labelledby="zvcal-form-title" @submit.prevent="save()" novalidate>
            <div class="zvcal-box-head">
                <h3 id="zvcal-form-title" x-text="form.locked ? 'Change activity' : (form.id ? 'Change notice' : 'Add a notice')"></h3>
                <button type="button" class="zvcal-close" @click="closeForm()" aria-label="Close">&times;</button>
            </div>
            <p class="zvcal-notebox" x-show="form.locked" x-text="T.locked_note"></p>
            <p class="zvcal-notebox" x-show="form.grade" x-text="say(T.grade_note, { grade: form.grade })"></p>
            <p class="zvcal-notebox" x-show="!form.locked" x-text="T.notice_note"></p>

            <label for="zvcal-f-title">Title</label>
            <input id="zvcal-f-title" type="text" maxlength="255" x-model="form.title" :readonly="form.locked" x-ref="formTitle">

            <label for="zvcal-f-class">Class</label>
            <select id="zvcal-f-class" x-model.number="form.class_id" :disabled="form.locked">
                <option value="">Choose a class</option>
                @foreach ($calendar['classes'] as $class)
                    <option value="{{ $class['id'] }}">{{ $class['label'] }}</option>
                @endforeach
            </select>

            <span class="zvcal-label" x-show="form.locked">For the students</span>
            <div class="zvcal-radios" x-show="form.locked">
                <label><input type="radio" name="zvcal-f-position" value="required" x-model="form.position"> {{ __('calendar.required_one') }}</label>
                <label><input type="radio" name="zvcal-f-position" value="optional" x-model="form.position"> {{ __('calendar.optional_one') }}</label>
            </div>

            <div class="zvcal-two">
                <div>
                    <label for="zvcal-f-start">First day</label>
                    <input id="zvcal-f-start" type="date" x-model="form.start">
                </div>
                <div>
                    <label for="zvcal-f-last">{{ __('calendar.last_day') }}</label>
                    <input id="zvcal-f-last" type="date" x-model="form.last" :min="form.start">
                </div>
            </div>

            <label for="zvcal-f-description">Description</label>
            <textarea id="zvcal-f-description" rows="3" x-model="form.description"></textarea>

            <p class="zvcal-error" x-show="error" x-text="error" role="alert"></p>
            <div class="zvcal-actions">
                <button type="button" class="zvcal-small" @click="closeForm()">Cancel</button>
                <button type="submit" class="zvcal-addbtn" :disabled="busy" x-text="busy ? 'Saving…' : 'Save'"></button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@php
    // the students' words where they are the same (Admin isn't translated: English)
    $texts = __('calendar');
    $texts['days_left'] = str_replace('99', ':count', trans_choice('efd.days_left', 99));
    $texts['last_day_today'] = __('efd.last_day');
    $texts = [
        'add_on' => auth()->user()->isSuperAdmin() ? 'Add an activity starting :date' : 'Add a notice for :date',
        'no_class' => 'No class',
        'one_day' => '1 day',
        'n_days' => ':count days',
        'type_code' => 'To delete it for :name, type :code',
        'source_note' => 'You can change its days here, and whether it is Required. If you delete it, the class doesn\'t have it any more.',
        'referendum_note' => 'It is a referendum of the class: you can change its days here, and whether it is Required. If you delete it, it only leaves the calendar: the class can still vote.',
        'locked_note' => 'Here you change its days and whether it is Required. Its name and its class stay as they are.',
        'grade_note' => 'It is set for every class of :grade: changing or deleting it reaches them all.',
        'grade_not_yours' => 'It is set for every class of :grade, and not all of them are yours: here you can only see it.',
        'type_code_grade' => 'To delete it for every class of :grade, type :code',
        'notice' => 'Notice',
        'notice_note' => 'A notice shows on the class calendar, but it is not an activity: nobody completes it, and it never counts for badges or fines.',
        'choose_title' => 'What do you want to add?',
        'coming' => 'In :month the Automation gives more to :classes: see it',
        'some_classes' => ':count classes',
        'notice_button' => 'Only a notice, not an activity',
        'need_title' => 'Write a title.',
        'need_class' => 'Choose a class.',
        'need_days' => 'Choose the first and the last day.',
        'last_before_first' => 'The last day can\'t be before the first one.',
        'not_saved' => 'It could not be saved. Try again.',
        'not_deleted' => 'It could not be deleted. Try again.',
        'wrong_code' => 'That isn\'t the code.',
        'added' => 'Notice added.',
        'saved' => 'Activity changed.',
        'deleted' => 'Activity deleted.',
    ] + $texts;
@endphp
<script>
window.zvAdminCalendarConfig = {{ \Illuminate\Support\Js::from($calendar + [
    'texts' => $texts,
    'api' => url('/api/admin/calendar-events'),
    'reload' => route('admin.calendar.activities'),
    // what a class of each level can be given, as the menu has it: the Super Admin's; for a School Admin or a tutor, «+ Add»
    // is a notice straight away (2026-12-22)
    'give' => (object) (auth()->user()->isSuperAdmin() ? \App\Support\AdminMap::toGive(auth()->user()) : []),
    'level' => url('admin/levels'),
    // from the Dashboard or the page of a level: the calendar of one class, or straight to «+ Add activity»
    'open' => ['class' => (int) request('class'), 'add' => request()->boolean('add')],
]) }};

function zvAdminCalendar(config) {
    const DAY = 86400000;
    // dates are 'YYYY-MM-DD', worked out at midnight UTC so no clock change moves them
    const parse = (s) => { const [y, m, d] = s.split('-').map(Number); return new Date(Date.UTC(y, m - 1, d)); };
    const iso = (d) => d.toISOString().slice(0, 10);
    const add = (d, n) => new Date(d.getTime() + n * DAY);
    const between = (a, b) => Math.round((parse(b) - parse(a)) / DAY);
    const fmt = (d, options) => new Intl.DateTimeFormat(config.locale, Object.assign({ timeZone: 'UTC' }, options)).format(typeof d === 'string' ? parse(d) : d);
    const capital = (s) => s.charAt(0).toLocaleUpperCase(config.locale) + s.slice(1);
    const csrf = () => document.querySelector('meta[name="csrf-token"]').content;
    const T = config.texts;
    // the windows keep an activity in them even while closed, so nothing they show is ever missing
    const blank = () => ({ id: null, title: '', stored: '', locked: false, source: 'calendar', page: ['', null], class_id: '', position: 'required',
        notice: false, grade: null, required: true, start: config.today, last: config.today, description: '', rows: [] });

    return {
        T,
        view: 'month',
        today: config.today,
        cursor: config.today,
        rows: config.activities,
        classes: config.classes,
        cls: 'all',
        height: 600,
        frame: 0,
        narrow: false,
        details: blank(),
        showDetails: false,
        form: blank(),
        showForm: false,
        // «+ Add activity»: the class, then what its level has (or a notice)
        showChooser: false,
        chooser: { date: null, class_id: '' },
        // what the class has already, month by month (public/asset/admin/js/zv-admin.js)
        lookAt(box, ids, date) { window.zvClassMonths(box, ids.length ? 'class=' + ids.join(',') : '', (date || this.cursor).slice(0, 7)); },
        // the Automation puts each month on the calendar on its first day: the classes that will get something in the month on the screen
        showMonths: false,
        coming() {
            const month = this.cursor.slice(0, 7);
            if (month <= this.today.slice(0, 7)) return [];
            return this.classes.filter((c) => (this.cls === 'all' || c.id === this.cls) && c.from && c.from <= month && month <= c.until);
        },
        comingNames() { const some = this.coming(); return some.length > 3 ? this.say(T.some_classes, { count: some.length }) : some.map((c) => c.name).join(', '); },
        get monthName() { return capital(fmt(this.cursor, { month: 'long' })); },
        openMonths() {
            this.showMonths = true;
            this.lookAt(this.$refs.monthsHas, this.coming().map((c) => c.id));
            this.$nextTick(() => this.$refs.monthsClose.focus());
        },
        chosen() { return this.classes.find((c) => c.id === Number(this.chooser.class_id)) || null; },
        parts() { const cls = this.chosen(); return (cls && config.give[cls.level]) || []; },
        // the page opens with the class and the day already chosen (public/asset/admin/js/zv-admin.js, App\Support\GiveDates)
        pageUrl(url) {
            return url + (url.includes('?') ? '&' : '?') + 'class=' + this.chooser.class_id + (this.chooser.date > config.today ? '&from=' + this.chooser.date : '');
        },
        levelUrl() { return config.level + '/' + (this.chosen() ? this.chosen().level : ''); },
        removeId: null,
        removeCode: '',
        typed: '',
        busy: false,
        error: '',
        notice: '',
        noticeTimer: null,

        init() {
            try {
                const view = localStorage.getItem('zvcal.admin.view');
                if (['month', 'week', 'day'].includes(view)) this.view = view;
                const cls = Number(localStorage.getItem('zvcal.admin.class'));
                if (this.classes.some((c) => c.id === cls)) this.cls = cls;
            } catch (e) {}
            if (this.classes.some((c) => c.id === config.open.class)) this.cls = config.open.class;
            this.$nextTick(() => { this.fit(); if (config.open.add) this.openAdd(); });
            window.addEventListener('resize', () => this.fit());
            this.$watch('chooser', (now) => { if (this.showChooser) this.lookAt(this.$refs.chooserHas, now.class_id ? [now.class_id] : [], now.date); });
        },
        // the whole calendar on the screen, without scrolling, as the students' one
        fit() {
            this.height = Math.max(520, window.innerHeight - this.$root.getBoundingClientRect().top - 24);
            this.$root.style.height = this.height + 'px';
            this.narrow = window.innerWidth <= 760;
            this.$nextTick(() => { if (this.$refs.monthFrame.clientHeight) this.frame = this.$refs.monthFrame.clientHeight; });
        },
        say(text, values) {
            return Object.keys(values).reduce((t, k) => t.split(':' + k).join(values[k]), text);
        },
        setView(view) {
            this.view = view;
            try { localStorage.setItem('zvcal.admin.view', view); } catch (e) {}
            this.$nextTick(() => this.fit());
        },
        setClass(id) {
            this.cls = id;
            try { localStorage.setItem('zvcal.admin.class', String(id)); } catch (e) {}
        },
        move(step) {
            const c = parse(this.cursor);
            this.cursor = this.view === 'month'
                ? iso(new Date(Date.UTC(c.getUTCFullYear(), c.getUTCMonth() + step, 1)))
                : iso(add(c, step * (this.view === 'week' ? 7 : 1)));
        },
        goToday() { this.cursor = this.today; },
        openDay(date) { this.cursor = date; this.setView('day'); },
        dayLabel(date) { return capital(fmt(date, { weekday: 'long', day: 'numeric', month: 'long' })); },
        longDate(date) { return capital(fmt(date, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })); },
        daysText(group) {
            const days = between(group.start, group.last) + 1;
            return days === 1 ? T.one_day : this.say(T.n_days, { count: days });
        },
        tip(group) { return group.title + ' · ' + group.rows.map((r) => r.class || T.no_class).join(', '); },
        colorOf(id) { const c = this.classes.find((c) => c.id === Number(id)); return c ? c.color : '#6b7280'; },

        // an activity given to several classes on the same days is one entry, with its classes
        get groups() {
            const rows = this.cls === 'all' ? this.rows : this.rows.filter((r) => r.class_id === this.cls);
            const groups = new Map();
            rows.forEach((r) => {
                const key = [r.stored, r.start, r.last, r.required ? 1 : 0].join('|');
                if (!groups.has(key)) {
                    groups.set(key, { key, title: r.title, stored: r.stored, source: r.source, page: r.page, required: r.required, notice: r.notice, grade: r.grade,
                        start: r.start, last: r.last, description: r.description, rows: [] });
                }
                groups.get(key).rows.push(r);
            });
            const byName = (a, b) => String(a.class || '').localeCompare(String(b.class || ''), undefined, { numeric: true });
            return [...groups.values()].map((g) => Object.assign(g, { rows: g.rows.sort(byName) }));
        },

        get heading() {
            if (this.view === 'month') return capital(fmt(this.cursor, { month: 'long', year: 'numeric' }));
            if (this.view === 'day') return this.longDate(this.cursor);
            const f = new Intl.DateTimeFormat(config.locale, { timeZone: 'UTC', day: 'numeric', month: 'long', year: 'numeric' });
            const from = this.weekStart, to = add(this.weekStart, 6);
            return f.formatRange ? f.formatRange(from, to) : f.format(from) + ' – ' + f.format(to);
        },

        // weeks start on Monday, as in Spanish, French and German schools
        // the school's holidays a day is in (App\Support\StudentCalendar::holidays)
        free(date) { return config.holidays.find((h) => h.start <= date && date <= h.last) || null; },
        get dayFree() {
            const free = this.free(this.cursor);
            return free ? this.say(T.holidays_until, { name: free.name, date: fmt(free.last, { day: 'numeric', month: 'long' }) }) : '';
        },
        get weekNames() {
            const monday = parse('2026-11-02');
            return [0, 1, 2, 3, 4, 5, 6].map((i) => fmt(add(monday, i), { weekday: 'short' }));
        },
        get monthWeeks() {
            const groups = this.groups;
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
                    // the other months' days only show their number, as in the students' one
                    days.push({ date, num: day.getUTCDate(), out, today: date === this.today, free,
                        freeName: free && !out && (free.start === date || i === 0 || day.getUTCDate() === 1) ? free.name : '',
                        due: out ? [] : groups.filter((g) => g.last === date) });
                }
                weeks.push({ key: days[0].date, days });
            } while (day.getUTCMonth() === month);

            // as many 20px pills as fit under the day's number; the rest behind "+N" beside it
            const rows = (this.frame || this.height - 190) - 28;
            const fits = this.narrow ? Infinity : Math.max(0, Math.floor((rows / weeks.length - 1 - 36) / 23));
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
            const groups = this.groups;
            return [0, 1, 2, 3, 4, 5, 6].map((i) => {
                const d = add(this.weekStart, i);
                const date = iso(d);
                return { date, name: fmt(d, { weekday: 'short' }), num: d.getUTCDate(), today: date === this.today, free: this.free(date), notes: this.notes(groups, date) };
            });
        },
        get weekBars() {
            const first = iso(this.weekStart), last = iso(add(this.weekStart, 6));
            return this.groups
                .filter((g) => g.start <= last && g.last >= first)
                .sort((a, b) => a.start.localeCompare(b.start) || a.last.localeCompare(b.last) || a.title.localeCompare(b.title))
                .map((g, n) => {
                    const from = g.start < first ? 0 : between(first, g.start);
                    const to = g.last > last ? 6 : between(first, g.last);
                    return {
                        key: g.key, group: g, row: n + 1, col: (from + 1) + ' / ' + (to + 2),
                        tail: g.last > last
                            ? this.say(T.until, { date: fmt(g.last, { day: 'numeric', month: 'short' }) })
                            : fmt(g.last, { weekday: 'short', day: 'numeric' }),
                    };
                });
        },
        notes(groups, date) {
            const notes = [];
            const free = this.free(date);
            if (free) notes.push({ key: 'free', head: free.name, text: T.no_class });
            const starting = groups.filter((g) => g.start === date);
            if (starting.length) notes.push({ key: 'new', head: T.new, text: starting.map((g) => g.title).join(', ') });
            const ending = groups.filter((g) => g.last === date);
            if (ending.length) notes.push({ key: 'last', head: T.last_day, text: ending.map((g) => g.title).join(', ') });
            return notes;
        },

        get dayRunning() {
            const date = this.cursor;
            return this.groups
                .filter((g) => g.start <= date && date <= g.last)
                .sort((a, b) => a.last.localeCompare(b.last) || a.title.localeCompare(b.title))
                .map((g) => {
                    // the days left, that day included, as on the students' board (App\Support\Deadline)
                    const left = between(date, g.last) + 1;
                    return Object.assign({}, g, {
                        used: Math.round(100 * between(g.start, date) / (between(g.start, g.last) + 1)),
                        left: left === 1
                            ? (date === this.today ? T.last_day_today : T.last_day)
                            : this.say(T.days_left, { count: left }),
                        lastText: this.say(T.last_day_on, { date: fmt(g.last, { day: 'numeric', month: 'short' }) }),
                    });
                });
        },
        get daySoon() {
            return this.groups
                .filter((g) => g.start > this.cursor)
                .sort((a, b) => a.start.localeCompare(b.start) || a.title.localeCompare(b.title))
                .slice(0, 4)
                .map((g) => Object.assign({}, g, {
                    when: this.say(T.starts_on, { date: fmt(g.start, { day: 'numeric', month: 'long' }) }) + ' · '
                        + (g.required ? T.required_one : T.optional_one) + ' · ' + g.rows.map((r) => r.class || T.no_class).join(', '),
                }));
        },

        escape() {
            if (this.showForm) this.closeForm();
            else if (this.showDetails) this.closeDetails();
            else this.showChooser = false;
        },
        anyMine(group) { return group.rows.some((row) => row.can); },
        openDetails(group) {
            this.details = group;
            this.removeId = null;
            this.error = '';
            this.showDetails = true;
            this.$nextTick(() => this.$refs.detailsClose.focus());
        },
        closeDetails() { this.showDetails = false; this.removeId = null; this.error = ''; },
        // «+ Add activity»: activities are given on their own page, so both always say the same
        // (App\Services\CalendarSync); the calendar only adds notices
        openAdd(date) {
            this.closeDetails();
            this.chooser = { date: date || this.cursor, class_id: this.cls !== 'all' ? this.cls : (this.classes.length === 1 ? this.classes[0].id : '') };
            if (!Object.keys(config.give).length) return this.openNotice();
            this.showChooser = true;
            this.lookAt(this.$refs.chooserHas, this.chooser.class_id ? [this.chooser.class_id] : [], this.chooser.date);
            this.$nextTick(() => this.$refs.chooserClass.focus());
        },
        // a notice: from the day chosen (or the one on screen) to the end of its month
        openNotice() {
            const first = this.chooser.date || this.cursor;
            const d = parse(first);
            this.showChooser = false;
            this.form = Object.assign(blank(), { class_id: this.chooser.class_id, start: first, notice: true,
                last: iso(new Date(Date.UTC(d.getUTCFullYear(), d.getUTCMonth() + 1, 0))) });
            this.showForm = true;
            this.$nextTick(() => this.$refs.formTitle.focus());
        },
        openEdit(row) {
            this.closeDetails();
            this.form = Object.assign(blank(), { id: row.id, title: row.source === 'calendar' ? row.stored : row.title, stored: row.stored,
                locked: row.source !== 'calendar', source: row.source, class_id: row.class_id || '', notice: row.notice, grade: row.grade,
                position: row.required ? 'required' : 'optional', start: row.start, last: row.last, description: row.description || '' });
            this.showForm = true;
            this.$nextTick(() => this.$refs.formTitle.focus());
        },
        closeForm() { this.showForm = false; this.error = ''; },
        save() {
            const f = this.form;
            if (!f.locked && !f.title.trim()) { this.error = T.need_title; return; }
            if (!f.class_id) { this.error = T.need_class; return; }
            if (!f.start || !f.last) { this.error = T.need_days; return; }
            if (f.last < f.start) { this.error = T.last_before_first; return; }

            const color = this.colorOf(f.class_id);
            this.busy = true;
            this.error = '';
            fetch(f.id ? config.api + '/' + f.id : config.api, {
                method: f.id ? 'PUT' : 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
                body: JSON.stringify({
                    title: f.locked ? f.stored : f.title.trim(),
                    activitys: null,
                    activityType: null,
                    class: String(f.class_id),
                    position: f.position,
                    repeat_activity: false,
                    start: f.start,
                    // the calendar keeps the day after the last one
                    end: iso(add(parse(f.last), 1)),
                    description: f.description,
                    backgroundColor: color,
                    borderColor: color,
                }),
            })
                .then((r) => { if (!r.ok) throw new Error(r.status); return this.reload(); })
                .then(() => { this.closeForm(); this.flash(f.id ? T.saved : T.added); })
                .catch(() => { this.error = T.not_saved; })
                .finally(() => { this.busy = false; });
        },
        // deleting asks for a code, as it always did
        askRemove(row) {
            this.error = '';
            this.typed = '';
            this.removeCode = String(Math.floor(1000 + Math.random() * 9000));
            this.removeId = row.id;
        },
        remove(row) {
            if (this.typed.trim() !== this.removeCode) { this.error = T.wrong_code; return; }
            this.busy = true;
            this.error = '';
            fetch(config.api + '/' + row.id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() } })
                .then((r) => { if (!r.ok) throw new Error(r.status); return this.reload(); })
                .then(() => { this.closeDetails(); this.flash(T.deleted); })
                .catch(() => { this.error = T.not_deleted; })
                .finally(() => { this.busy = false; });
        },
        reload() {
            return fetch(config.reload, { headers: { 'Accept': 'application/json' } })
                .then((r) => (r.ok ? r.json() : Promise.reject(r)))
                .then((rows) => { this.rows = rows; });
        },
        flash(text) {
            this.notice = text;
            clearTimeout(this.noticeTimer);
            this.noticeTimer = setTimeout(() => { this.notice = ''; }, 4000);
        },
    };
}
</script>
{{-- the Admin layout doesn't load Alpine; the students' layout loads this same one --}}
<script defer src="{{ asset('libs/alpine/alpine-3.17.6.min.js') }}"></script>
@endpush
