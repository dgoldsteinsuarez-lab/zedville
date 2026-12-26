{{-- A school's year and its holidays (App\Http\Controllers\Admin\SchoolCalendarController). Expects $school (SchoolDomain);
     $holidaysOnly where the year is in a table of its own (School year and holidays). Also in Automation. --}}
@php
    use App\Services\SchoolCalendar;
    use App\Support\SchoolYear;

    $own = \App\Models\SchoolMonthSetting::where('school_id', $school->id)->first();
    $month = fn ($n) => date('F', mktime(0, 0, 0, (int) $n, 1));
    $start = SchoolYear::startMonth(null, $school->id);
    $year = SchoolYear::startOfYear($start, now());
    $length = SchoolCalendar::monthsInYear(null, $school->id);
    $next = $year->copy()->addYear();
    // this school year's, and the next one's as soon as there are some or it is about to begin
    $holidays = SchoolCalendar::holidays($school->id, $year, $next->copy()->addYear()->subDay());
    $years = collect([$year, $next])->filter(fn ($one, $i) => $i === 0 || now()->diffInDays($one) < 90 || $holidays->contains(fn ($h) => $h->end_date->gte($one)));
    $failed = (string) old('calendar_school') === (string) $school->id;
    $holidaysOnly = $holidaysOnly ?? false;
@endphp
@once
<style>
    .zsc { border: 1px solid #DDE5E1; border-radius: 12px; padding: 14px 18px 16px; scroll-margin-top: 80px; } .zsc ~ .zsc { margin-top: 12px; }
    .zsc-row { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 12px; } .zsc-row + .zsc-row, .zsc-row + .zsc-add { margin-top: 12px; }
    .zsc h3 { margin: 0 0 10px; font-size: 17px; font-weight: 700; } .zsc b.zsc-what { flex: 0 0 150px; font-size: 14px; line-height: 1.4; }
    .zsc select { width: auto; min-width: 140px; } .zsc-row form { display: contents; }
    .zsc-day { display: inline-flex; align-items: center; gap: 8px; padding: 5px 6px 5px 12px; border-radius: 99px; background: #E3F1FB; color: #12395C; font-size: 14px; line-height: 1.4; }
    .zsc-day.is-over { background: #EEF1F0; color: #4C5F58; } .zsc-day.is-own { padding-right: 12px; background: #FFF3DC; color: #6B3D00; }
    .zsc-day button { width: 24px; height: 24px; border: 0; border-radius: 50%; background: rgba(255, 255, 255, .7); color: inherit; font-size: 16px; line-height: 1; } .zsc-day button:hover { background: #fff; }
    .zsc-add { padding: 12px 14px; border-radius: 10px; background: #F5F8F7; display: flex; flex-wrap: wrap; align-items: end; gap: 10px 12px; } .zsc-add[hidden] { display: none; }
    .zsc-add label { display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600; } .zsc-add input { width: auto; } .zsc-add input[type=text] { width: 210px; }
    .zsc-note { margin: 0 0 10px; padding: 9px 14px; border-radius: 10px; background: #FFF3DC; color: #6B3D00; font-size: 14px; line-height: 1.5; } .zsc-note.is-done { background: #DFF5EC; color: #075E45; }
</style>
<datalist id="zsc-names">@foreach (['Christmas', 'New Year', 'Winter holidays', 'Carnival', 'Spring holidays', 'Easter', 'Pentecost', 'Autumn holidays', 'Eid al-Fitr', 'Eid al-Adha', 'Lunar New Year', 'Diwali', 'Mid-term break'] as $name)<option value="{{ $name }}">@endforeach</datalist>
@endonce
<section class="zsc" id="school-{{ $school->id }}">
    <h3>{{ $school->school_name }}</h3>
    @if ((string) session('calendar_school') === (string) $school->id)
        <p class="zsc-note is-done">{{ session('calendar_saved') }}</p>
        @if (session('calendar_kept'))<p class="zsc-note">{{ session('calendar_kept') }}</p>@endif
    @endif
    @if (!$own?->start_month && !$holidaysOnly)
        <p class="zsc-note"><strong>Its school year is missing.</strong> Until you choose it, Zedville counts it from {{ $month($start) }} to {{ $month(SchoolYear::endMonth(null, $school->id)) }}: that is what decides which month of the questions the students get, when the final exam comes and when a plan ends.</p>
    @elseif (!$own?->end_month && !$holidaysOnly)
        <p class="zsc-note"><strong>Its last month is missing.</strong> Until you choose it, Zedville counts its year to {{ $month(SchoolYear::endMonth(null, $school->id)) }}, without holidays between school years: the final exam and the end of a plan would be then.</p>
    @endif
    @unless ($holidaysOnly)
    <div class="zsc-row">
        <b class="zsc-what">School year</b>
        <form method="POST" action="{{ route('admin.school-calendar.update', $school) }}">
            @csrf @method('PUT')
            <span>from</span>
            <select class="form-select form-select-sm" name="start_month" aria-label="First month of the school year" required>
                @unless ($own?->start_month)<option value="">Choose…</option>@endunless
                @for ($i = 1; $i <= 12; $i++)<option value="{{ $i }}" @selected((int) $own?->start_month === $i)>{{ $month($i) }}</option>@endfor
            </select>
            <span>to</span>
            <select class="form-select form-select-sm" name="end_month" aria-label="Last month of the school year, the final exam’s" required>
                @unless ($own?->end_month)<option value="">Choose…</option>@endunless
                @for ($i = 1; $i <= 12; $i++)<option value="{{ $i }}" @selected((int) $own?->end_month === $i)>{{ $month($i) }}</option>@endfor
            </select>
            <button class="btn btn-sm {{ $own?->start_month && $own?->end_month ? 'btn-outline-primary' : 'btn-primary' }}">Save</button>
        </form>
    </div>
    @endunless
    @foreach ($years as $i => $from)
        @php
            $to = $from->copy()->addYear()->subDay();
            $list = $holidays->filter(fn ($h) => $h->start_date->lte($to) && $h->end_date->gte($from) && ($i === 0 || $h->start_date->gte($from)));
        @endphp
        <div class="zsc-row">
            <b class="zsc-what">Holidays {{ SchoolYear::label($start, $from->month, $from->year) }}</b>
            @forelse ($list as $holiday)
                <span @class(['zsc-day', 'is-over' => $holiday->end_date->isPast()])><span><strong>{{ $holiday->name }}</strong> {{ \App\Http\Controllers\Admin\SchoolCalendarController::days($holiday->start_date, $holiday->end_date) }}</span>
                    <form method="POST" action="{{ route('admin.school-calendar.holidays.destroy', $holiday) }}" onsubmit="return confirm(@js($holiday->name . ' is no longer holidays: the activities and the fines of those days are as in any other. Take it out?'))">@csrf @method('DELETE')<button aria-label="Take out {{ $holiday->name }}" title="Take out">×</button></form></span>
            @empty
                <span class="text-muted">None yet.</span>
            @endforelse
            @if ($length < 12)
                <span class="zsc-day is-own" title="After its last month: nobody has to put them"><span><strong>Between school years</strong> {{ $month($from->copy()->addMonths($length)->month) }}{{ $length < 11 ? ' – ' . $month($from->copy()->addMonths(11)->month) : '' }}, by itself</span></span>
            @endif
            @if ($loop->first)<button type="button" class="btn btn-sm btn-outline-primary" data-zsc-open="{{ $school->id }}">+ Add holidays</button>@endif
        </div>
    @endforeach
    <form method="POST" action="{{ route('admin.school-calendar.holidays.store', $school) }}" class="zsc-add" data-zsc-add="{{ $school->id }}" @unless ($failed) hidden @endunless>
        @csrf
        <input type="hidden" name="calendar_school" value="{{ $school->id }}">
        <div><label for="zsc-name-{{ $school->id }}">Name</label><input class="form-control form-control-sm" type="text" id="zsc-name-{{ $school->id }}" name="name" list="zsc-names" maxlength="80" value="{{ $failed ? old('name') : '' }}" required></div>
        <div><label for="zsc-first-{{ $school->id }}">First day without class</label><input class="form-control form-control-sm" type="date" id="zsc-first-{{ $school->id }}" name="start_date" value="{{ $failed ? old('start_date') : '' }}" required></div>
        <div><label for="zsc-last-{{ $school->id }}">Last day without class</label><input class="form-control form-control-sm" type="date" id="zsc-last-{{ $school->id }}" name="end_date" value="{{ $failed ? old('end_date') : '' }}" required></div>
        <button class="btn btn-sm btn-primary">Add</button>
        @if ($failed && $errors->any())<p class="w-100 mb-0 text-danger">{{ $errors->first() }}</p>@endif
    </form>
</section>
@once
<script>
    document.addEventListener('click', function (e) {
        const open = e.target.closest('[data-zsc-open]');
        if (!open) return;
        const form = document.querySelector('[data-zsc-add="' + open.dataset.zscOpen + '"]');
        form.hidden = !form.hidden;
        if (!form.hidden) form.querySelector('[name="name"]').focus();
    });
    // the last day begins on the first one's
    document.addEventListener('change', function (e) {
        if (!e.target.matches('[data-zsc-add] [name="start_date"]')) return;
        const last = e.target.form.elements.end_date;
        last.min = e.target.value;
        if (!last.value) last.value = e.target.value;
    });
</script>
@endonce
