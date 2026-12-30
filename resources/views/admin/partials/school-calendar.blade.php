{{-- A school's year and its holidays (App\Http\Controllers\Admin\SchoolCalendarController). Expects $school (SchoolDomain);
     $holidaysOnly where the year is in a table of its own (School year and holidays, a Grade's page), and $forGrade for what a
     Grade's students have. Also in Automation. Each holiday is a line whose name, days and who has them - the whole school, a
     grade or a class - are changed where they are, and the last line adds another (Daniel, 2026-12-29: "holidays should be in
     the same page to manage each, improve how to manage"). --}}
@php
    use App\Services\SchoolCalendar;
    use App\Support\SchoolYear;

    $forGrade ??= null;
    $own = \App\Models\SchoolMonthSetting::where('school_id', $school->id)->first();
    $month = fn ($n) => date('F', mktime(0, 0, 0, (int) $n, 1));
    $start = SchoolYear::startMonth($forGrade, $school->id);
    $year = SchoolYear::startOfYear($start, now());
    $length = SchoolCalendar::monthsInYear($forGrade, $school->id);
    // this school year's and the next one's
    $holidays = SchoolCalendar::holidays($school->id, $year, $year->copy()->addYears(2)->subDay(), $forGrade);
    $grades = $forGrade ? collect([$forGrade->loadMissing('classes')]) : \App\Support\ClassLabel::inOrder(\App\Models\Grade::with('classes')->where('sid', $school->id)->get());
    $failed = (string) old('calendar_school') === (string) $school->id;
    $failedLine = $failed ? (string) old('calendar_line') : null;
    $holidaysOnly = $holidaysOnly ?? false;
@endphp
@once
<style>
    .zsc { border: 1px solid #DDE5E1; border-radius: 12px; padding: 14px 18px 16px; scroll-margin-top: 80px; } .zsc ~ .zsc { margin-top: 12px; }
    .zsc h3 { margin: 0 0 10px; font-size: 17px; font-weight: 700; }
    .zsc-row { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 12px; margin-bottom: 14px; } .zsc-row form { display: contents; } .zsc-row select { width: auto; min-width: 140px; }
    .zsc b.zsc-what { flex: 0 0 110px; font-size: 14px; line-height: 1.4; }
    .zsc-line { display: grid; grid-template-columns: minmax(150px, 1.3fr) 150px 150px minmax(140px, 1fr) 150px; gap: 6px 10px; align-items: center; padding: 6px 0; border-top: 1px solid #E9EFEC; }
    .zsc-line.is-head { padding: 0 0 4px; border: 0; font-size: 13px; font-weight: 600; color: #44564F; } .zsc-line.is-over { opacity: .65; }
    .zsc-line.is-new { margin-top: 8px; padding: 10px 12px; border: 0; border-radius: 10px; background: #F1F8F5; }
    .zsc-line .form-select, .zsc-line .form-control { width: 100%; min-width: 0; } .zsc-do { display: flex; gap: 6px; align-items: center; }
    .zsc-line:not(.is-new):not(.is-changed) .zsc-save { display: none; }
    .zsc-line label { display: none; } .zsc-error { grid-column: 1 / -1; margin: 0; font-size: 14px; }
    .zsc-by-itself { margin: 0 0 10px; font-size: 14px; line-height: 1.5; color: #44564F; }
    .zsc-note { margin: 0 0 10px; padding: 9px 14px; border-radius: 10px; background: #FFF3DC; color: #6B3D00; font-size: 14px; line-height: 1.5; } .zsc-note.is-done { background: #DFF5EC; color: #075E45; }
    @media (max-width: 900px) { .zsc-line { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 10px 0; } .zsc-line.is-head { display: none; } .zsc-line label { display: block; margin: 0 0 2px; font-size: 13px; font-weight: 600; } .zsc-do { align-self: end; } }
    @media (max-width: 480px) { .zsc { padding: 12px 12px 14px; } .zsc-line { grid-template-columns: minmax(0, 1fr); } }
</style>
<datalist id="zsc-names">@foreach (['Winter holidays', 'Carnival', 'Spring holidays', 'Easter', 'Pentecost', 'Summer holidays', 'Autumn holidays', 'Eid al-Fitr', 'Eid al-Adha', 'Lunar New Year', 'Diwali', 'Mid-term break'] as $name)<option value="{{ $name }}">@endforeach</datalist>
@endonce
<section class="zsc" id="school-{{ $school->id }}">
    <h3>{{ $forGrade ? 'Holidays of ' . $forGrade->name : $school->school_name }}</h3>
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
    @if ($length < 12)
        <p class="zsc-by-itself"><strong>{{ $month($year->copy()->addMonths($length)->month) }}{{ $length < 11 ? ' – ' . $month($year->copy()->addMonths(11)->month) : '' }}, by itself:</strong> there is no class after the last month of the school year, {{ $month($year->copy()->addMonths($length - 1)->month) }}, until the next one begins. You don’t have to add it.</p>
    @endif
    <div class="zsc-line is-head" aria-hidden="true"><span>Holidays</span><span>First day without class</span><span>Last day without class</span><span>Who has them</span><span></span></div>
    @foreach ($holidays->concat([null]) as $holiday)
        @php
            $id = $holiday ? $holiday->id : 'new-' . $school->id;
            $wrong = $failed && $failedLine === (string) ($holiday->id ?? '');
            $value = fn (string $key, $saved) => $wrong ? old($key) : $saved;
            $whose = $value('whose', !$holiday ? '' : ($holiday->class_id ? 'class-' . $holiday->class_id : ($holiday->grade_id ? 'grade-' . $holiday->grade_id : '')));
        @endphp
        <form method="POST" action="{{ $holiday ? route('admin.school-calendar.holidays.change', $holiday) : route('admin.school-calendar.holidays.store', $school) }}" @class(['zsc-line', 'is-new' => !$holiday, 'is-over' => $holiday?->end_date->isPast(), 'is-changed' => $wrong])>
            @csrf @if ($holiday) @method('PUT') @endif
            <input type="hidden" name="calendar_school" value="{{ $school->id }}"><input type="hidden" name="calendar_line" value="{{ $holiday?->id }}">
            <div><label for="zsc-name-{{ $id }}">Name</label><input class="form-control form-control-sm" type="text" id="zsc-name-{{ $id }}" name="name" aria-label="Name" list="zsc-names" maxlength="80" placeholder="{{ $holiday ? '' : 'Add holidays: their name' }}" value="{{ $value('name', $holiday?->name) }}" required></div>
            <div><label for="zsc-first-{{ $id }}">First day</label><input class="form-control form-control-sm" type="date" id="zsc-first-{{ $id }}" name="start_date" aria-label="First day without class" value="{{ $value('start_date', $holiday?->start_date->toDateString()) }}" required></div>
            <div><label for="zsc-last-{{ $id }}">Last day</label><input class="form-control form-control-sm" type="date" id="zsc-last-{{ $id }}" name="end_date" aria-label="Last day without class" value="{{ $value('end_date', $holiday?->end_date->toDateString()) }}" required></div>
            <div><label for="zsc-whose-{{ $id }}">Who has them</label><select class="form-select form-select-sm" id="zsc-whose-{{ $id }}" name="whose" aria-label="Who has them">
                <option value="">Whole school</option>
                @foreach ($grades as $one)
                    <option value="grade-{{ $one->id }}" @selected($whose === 'grade-' . $one->id)>{{ $one->name }}{{ $one->classes->count() > 1 ? ', all its classes' : '' }}</option>
                    @if ($one->classes->count() > 1)@foreach ($one->classes->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE) as $class)<option value="class-{{ $class->id }}" @selected($whose === 'class-' . $class->id)>{{ $one->name }} · {{ $class->name }}</option>@endforeach @endif
                @endforeach
            </select></div>
            <div class="zsc-do">
                @if ($holiday)
                    <button class="btn btn-sm btn-primary zsc-save">Save</button>
                    <button class="btn btn-sm btn-outline-danger" form="zsc-out-{{ $holiday->id }}" aria-label="Take out {{ $holiday->name }}">Take out</button>
                @else
                    <button class="btn btn-sm btn-primary">+ Add</button>
                @endif
            </div>
            @if ($wrong && $errors->any())<p class="zsc-error text-danger">{{ $errors->first() }}</p>@endif
        </form>
        @if ($holiday)<form method="POST" id="zsc-out-{{ $holiday->id }}" action="{{ route('admin.school-calendar.holidays.destroy', $holiday) }}" onsubmit="return confirm(@js($holiday->name . ' is no longer holidays: the activities and the fines of those days are as in any other. Take it out?'))">@csrf @method('DELETE')</form>@endif
    @endforeach
</section>
@once
<script>
    document.addEventListener('input', function (e) {
        const line = e.target.closest('.zsc-line');
        if (!line) return;
        line.classList.add('is-changed');
        // the last day begins on the first one's
        if (e.target.name !== 'start_date') return;
        const last = line.elements.end_date;
        last.min = e.target.value;
        if (!last.value) last.value = e.target.value;
    });
</script>
@endonce
