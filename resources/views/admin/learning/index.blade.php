@extends('layouts.admin')

@php
    $intro = [
        'games' => 'Games about how the economy is connected. They are in the city, at the globe, for every student of the level; give one to a class and it is also on its calendar and in Education, with a last day.',
        'talks' => 'Short illustrated conversations about money, at the shop, at the bank and on the phone: two people talk and the student decides three times what happens. They are in the School for every student, in the four languages, in simple words (A2) and at native level: each student begins with the language and the level of their class, and can change both.',
        'city' => 'Four short visits to parts of Zedville that students may not have seen: they open in the place itself and mark themselves when the student does there what it is for. Every month they are new: four other things to compare in the closet, four new posters, another street. They are best as Optional activities; the student also finds them beside the city map.',
        'news' => 'Three invented newspapers: one close to each of the two parties of the country, and a neutral one. “Is there a bias?”: does a short story lean to one side, and with which trick? “Who wrote it?”: which newspaper does it come from? Both parties are treated alike. “Elections in Zedland” is for a class’s second year: two campaigns, a pay slip with each party, a debate and a vote. The vote is secret, also for the tutor; the class’s result comes out after the last day, with five votes or more.',
        'invest' => 'The bank’s Invest tab, from the Intermediate level on: six invented companies and gold; the student writes how many zeds go to each. City Hall gives a prize for diversifying, not for winning: money in five places or more and no more than 40% in any. “Your first investment” comes first; “Market news” is new every quarter in the Intermediate level and every month in the Advance levels. Nobody needs savings for them: whoever can’t invest yet does it with 100 pretend zeds. A school without investments (Schools and classes > Schools) doesn’t have the tab.',
        'pisa' => 'The PISA practice by topic: each round has three things to know and two cases like the ones in PISA, about 12 minutes in all. A student finishes it by handing in both cases, with any mark. Give first what it says under “Teach first”, so that nothing is asked that the class hasn’t seen.',
    ];
@endphp
@section('title', \App\Support\AdminMap::name($section))

@section('content')
{{-- Several activities given at once to one class or more (Admin\LearningActivityController): tick the activities,
     the classes and the days. In Economics the topics go in the syllabus order, and each says which classes have
     done it already and which one comes next. --}}
<style>
    .zl { max-width: 1240px; } 
    .zl-bar { position: sticky; top: 66px; z-index: 20; display: flex; flex-wrap: wrap; gap: 14px 22px; align-items: flex-end; padding: 14px 18px; margin-bottom: 20px; border: 1px solid #CFDAD6; border-radius: 16px; background: #fff; box-shadow: 0 12px 26px -20px rgba(15, 42, 34, .6); }
    .zl-bar > div { min-width: 0; } .zl-bar > .zl-who { flex: 1 0 100%; } .zl-bar .form-label { margin-bottom: 4px; font-weight: 700; font-size: 14px; } .zl-bar input[type=date] { width: 160px; }
    .zl-classes { display: flex; flex-wrap: wrap; gap: 6px; } .zl-pick { position: relative; } .zl-pick input { position: absolute; opacity: 0; } .zl-pick span { display: inline-block; padding: 6px 14px; border: 1px solid #B9C9C3; border-radius: 99px; background: #fff; cursor: pointer; font-size: 15px; } .zl-pick input:checked + span { background: #016950; border-color: #016950; color: #fff; } .zl-pick input:focus-visible + span { outline: 3px solid #7DD3B8; }
    .zl-go { margin-left: auto; display: flex; align-items: center; gap: 14px; } .zl-go p { margin: 0; font-size: 14px; text-align: right; line-height: 1.35; }
    .zl-jump { display: flex; flex-wrap: wrap; gap: 6px 18px; margin-bottom: 16px; font-size: 15px; font-weight: 600; } .zl-unit, .zl-topic { scroll-margin-top: 250px; }
    .zl-unit { margin: 26px 0 8px; font-size: 20px; } .zl-topic { padding: 14px 0; border-top: 1px solid #DCE5E1; } .zl-topic > h3 { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin: 0 0 10px; font-size: 17px; font-weight: 700; } .zl-topic.is-next { background: linear-gradient(90deg, #FFF6DD, transparent 70%); border-radius: 12px; padding: 14px 12px; }
    .bodyContent details.zl-row { scroll-margin-top: 250px; } .zl-row h3 { display: inline; margin: 0; font-size: 16px; line-height: 1.4; font-weight: 650; } .zl-row.is-next { border-color: #F2B844; background: #FFFBF0; } .zl-row .zl-ticked { background: #016950; color: #fff; font-weight: 700; } .zl-row .zl-items { margin-top: 12px; }
    .zl-items { display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 12px; }
    .zl-item { position: relative; display: flex; gap: 12px; align-items: flex-start; padding: 12px 14px; border: 2px solid #DCE5E1; border-radius: 16px; background: #fff; cursor: pointer; margin: 0; } .zl-item:hover { border-color: #8FBFAF; } .zl-item:has(input:checked) { border-color: #016950; background: #F0FAF6; }
    .zl-item input { width: 20px; height: 20px; margin: 3px 0 0; flex: none; accent-color: #016950; } .zl-item img { width: 58px; height: 58px; object-fit: contain; flex: none; } .zl-item b { display: block; font-size: 16px; line-height: 1.3; } .zl-item p { margin: 2px 0 6px; font-size: 14px; line-height: 1.4; color: #42514C; }
    .zl-tags { display: flex; flex-wrap: wrap; gap: 5px; align-items: center; } .zl-tag { font-style: normal; padding: 1px 9px; border-radius: 99px; font-size: 13px; line-height: 1.55; background: #ECF1EF; color: #33443E; } .zl-now { background: #C9F0E1; color: #04503C; } .zl-soon { background: #DCEEFB; color: #12507F; } .zl-hl { background: #EDE7FB; color: #4C2A92; font-weight: 700; } .zl-next { background: #F2B844; color: #3D2A00; font-weight: 700; }
    .zl-graphs { background: #E0ECFF; color: #1E3A8A; } .zl-game { background: #DFF5EC; color: #075E45; } .zl-maths { background: #FFF1DC; color: #8A4B06; } .zl-task { background: #E0ECFF; color: #1E3A8A; } .zl-library { background: #EDE7FB; color: #4C2A92; } .zl-talk { background: #E3F1FB; color: #12507F; } .zl-city { background: #E4F5D9; color: #2F5D0E; } .zl-pisa { background: #FFE8EE; color: #9B1C47; } .zl-invest { background: #FFF0CF; color: #6B4300; }
    @media (max-width: 991px) { .zl-bar { position: static; } .zl-go { margin-left: 0; width: 100%; justify-content: space-between; } .zl-items { grid-template-columns: 1fr; } }
</style>
@php
    $kinds = \App\Http\Controllers\Admin\LearningActivityController::KINDS;
    // the topic after the last one that a class has had
    $next = null;
    if ($section === 'economics' && $had->isNotEmpty()) {
        $last = $groups->keys()->filter(fn ($i) => $groups[$i]['items']->contains(fn ($item) => $had->has($item['code']) && $item['kind'] === 'graphs'))->last();
        $next = $last === null ? null : $groups->keys()->first(fn ($i) => $i > $last && $groups[$i]['items']->isNotEmpty());
    }
@endphp
<div class="container-fluid zl">
    <p>{{ $section === 'economics' ? 'Open the topic you are teaching, tick what you want' : 'Tick what you want' }}, choose the class and the days, and press <strong>Give</strong>: it appears on the calendar of the class and in Education.</p>
    @isset ($intro[$section])<details class="zv-how"><summary>How it works</summary><p>{{ $intro[$section] }}</p></details>@endisset
    @if ($section === 'economics' || $current->isNotEmpty())
        <p class="zl-jump">
            @if ($section === 'economics')
                @foreach (\App\Support\IbEconomics::UNITS as $number => $unit)<a href="#unit-{{ $number }}">{{ $number }}. {{ $unit }}</a>@endforeach
            @endif
            @if ($current->isNotEmpty())<a href="#now">What the classes have now ({{ $current->count() }})</a>@endif
        </p>
    @endif

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach (array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    @if ($classes->isEmpty() && !\App\Support\AdminLevel::id()) {{-- of one level: layouts/partials/admin-title says it --}}
        <div class="alert alert-info">There are no classes for this yet.{{ $section === 'economics' ? ' Economics is for the Advance and the Advance Economist.' : '' }}</div>
    @endif

    <form method="POST" action="{{ route('admin.learning.store', $section) }}" id="zl-give">
        @csrf
        @if ($classes->isNotEmpty())
        <div class="zl-bar">
            <div class="zl-who">
                <span class="form-label d-block">{{ $classes->count() > 1 ? 'Classes' : 'Class' }}</span>
                <div class="zl-classes">
                    @foreach ($classes as $class)
                        <label class="zl-pick"><input type="checkbox" name="classes[]" value="{{ $class->id }}" @checked(old('classes') ? in_array($class->id, (array) old('classes')) : $classes->count() === 1)><span>{{ $class->label }}</span></label>
                    @endforeach
                </div>
            </div>
            <div><label class="form-label" for="zl-first">First day</label><input class="form-control" type="date" id="zl-first" name="first" min="{{ now()->toDateString() }}" value="{{ old('first', \App\Support\GiveDates::first()) }}" required></div>
            <div><label class="form-label" for="zl-last">Last day</label><input class="form-control" type="date" id="zl-last" name="last" min="{{ now()->toDateString() }}" value="{{ old('last', \App\Support\GiveDates::last()) }}" required></div>
            <div>
                <span class="form-label d-block">For the students</span>
                <div class="zl-classes">
                    <label class="zl-pick" title="Whoever hasn't done it by the last day pays the fine for Required activities"><input type="radio" name="position" value="required" @checked(old('position', $section === 'city' ? 'optional' : 'required') === 'required')><span>Required</span></label>
                    <label class="zl-pick"><input type="radio" name="position" value="optional" @checked(old('position', $section === 'city' ? 'optional' : 'required') === 'optional')><span>Optional</span></label>
                </div>
            </div>
            <div class="zl-go"><p id="zl-count" aria-live="polite">Tick the activities you want.</p><button class="btn btn-primary" disabled>Give</button></div>
        </div>
        @include('admin.partials.class-months-box')
        @endif

        @foreach ($groups as $i => $group)
            @if (($group['unit'] ?? null) && ($i === 0 || $groups[$i - 1]['unit'] !== $group['unit']))<h2 class="zl-unit" id="unit-{{ (int) $group['title'] }}">{{ $group['unit'] }}</h2>@endif
            {{-- in Economics each topic is a row that opens, with what is in it and who has it already: the course at a glance
                 (2026-12-30: open, its 31 topics were ten screens). The one that comes next is open, or the first one. --}}
            @if (($group['unit'] ?? null) && $group['items']->isNotEmpty())
            @php $has = $group['items']->flatMap(fn ($item) => $had->get($item['code'], collect())->pluck('classId'))->unique()->map(fn ($id) => $classes->firstWhere('id', $id)->short); @endphp
            <details @class(['zv-fold zl-row', 'is-next' => $i === $next]) id="{{ $i === $next ? 'next' : 'topic-' . strtr(strtok($group['title'], ' '), '.', '-') }}" @if ($i === ($next ?? 0) || $group['items']->pluck('code')->intersect((array) old('activities'))->isNotEmpty()) open @endif>
                <summary><h3>{{ $group['title'] }}</h3> @if ($group['hl'] ?? false)<span class="zl-tag zl-hl">HL only</span>@endif @if ($i === $next)<span class="zl-tag zl-next">Comes next</span>@endif @if ($has->isNotEmpty())<span class="zl-tag zl-now">Given to {{ $has->implode(', ') }}</span>@endif <span class="zl-tag zl-ticked" hidden></span>
                    <span class="zv-fold-say">{{ $group['items']->count() }} {{ \Illuminate\Support\Str::plural('activity', $group['items']->count()) }} · {{ $group['items']->sum('minutes') }} min</span></summary>
                <div class="zv-fold-in">
            @else
            <section @class(['zl-topic' => $group['title'], 'mt-4' => $group['title'] && !($group['unit'] ?? null)])>
                @if ($group['title'])<h3>{{ $group['title'] }} @if ($group['hl'] ?? false)<span class="zl-tag zl-hl">HL only</span>@endif</h3>@endif
            @endif
                @if ($group['note'])<p @class(['text-muted', $group['items']->isEmpty() ? 'mb-0' : 'mb-2'])>{{ $group['note'] }}</p>@endif
                <div class="zl-items">
                    @foreach ($group['items'] as $item)
                        <label class="zl-item">
                            <input type="checkbox" name="activities[]" value="{{ $item['code'] }}" data-minutes="{{ $item['minutes'] }}" @checked(in_array($item['code'], (array) old('activities')))>
                            @if ($item['picture'])<img src="{{ $item['picture'] }}" alt="">@endif
                            <span>
                                <b>{{ $item['name'] }}</b>
                                @if ($item['what'])<p>{{ $item['what'] }}</p>@endif
                                @if ($item['before'] ?? null)<p><strong>Teach first:</strong> {{ implode(', ', $item['before']) }}</p>@endif
                                <span class="zl-tags" data-gives="{{ $item['code'] }}">
                                    @if ($section === 'economics')<i class="zl-tag zl-{{ $item['kind'] }}">{{ $kinds[$item['kind']] }}</i>@endif
                                    @if ($item['levels'] ?? null)<i class="zl-tag zl-pisa">PISA level {{ implode(' and ', array_unique($item['levels'])) }}</i>@endif
                                    <i class="zl-tag">{{ $item['minutes'] }} min</i>
                                    @if ($item['hl'])<i class="zl-tag zl-hl">HL</i>@endif
                                    @foreach ($had->get($item['code'], collect()) as $event)
                                        <i class="zl-tag zl-{{ $event->state }}" title="{{ $event->start->format('j M') }} – {{ $event->last->format('j M Y') }}">{{ $classes->firstWhere('id', $event->classId)->short }}: {{ $event->state === 'soon' ? 'from ' . $event->start->format('j M') : $event->done . ' of ' . $event->of . ' done' }}</i>
                                    @endforeach
                                    @if ($item['url'])<a href="{{ $item['url'] }}" target="_blank" rel="noopener" onclick="event.stopPropagation()" style="font-size:14px">Try it</a>@endif
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
            {!! ($group['unit'] ?? null) && $group['items']->isNotEmpty() ? '</div></details>' : '</section>' !!}
        @endforeach
    </form>

    {{-- the next pieces of news, for whoever plans the months (App\Support\Market) --}}
    @foreach ($coming as $pace => $stories)
        <h2 class="zl-unit">{{ $pace === 'quarter' ? 'The news of the next quarters, in the Intermediate level' : 'The news of the next months, in the Advance levels' }}</h2>
        <p class="text-muted zl-intro mb-2">They come by themselves. A student sees each one from its day on, and never the next ones.</p>
        <div class="table-responsive card"><table class="table align-middle mb-0">
            <thead><tr><th>From</th><th>What happens</th><th>The economy</th><th>Up most</th><th>Down most</th></tr></thead>
            <tbody>
                @foreach ($stories as $i => $one)
                    <tr><td class="text-nowrap">{{ $one->from->format('j M Y') }} @if (!$i)<span class="zl-tag zl-now">Now</span>@endif</td><td><strong>{{ $one->title }}</strong></td><td>{{ $one->situation }}</td><td>{{ $one->up }}</td><td>{{ $one->down }}</td></tr>
                @endforeach
            </tbody>
        </table></div>
    @endforeach

    @if ($elections->isNotEmpty())
        <h2 class="zl-unit">Elections</h2>
        <ul class="list-group mb-3">@foreach ($elections as $classId => $election)<li class="list-group-item">{{ $classes->firstWhere('id', $classId)->label }} · @include('admin.partials.election')</li>@endforeach</ul>
    @endif
    @if ($current->isNotEmpty())
        <h2 class="zl-unit" id="now">What the classes have now</h2>
        <div class="table-responsive card"><table class="table align-middle mb-0">
            <thead><tr><th>Class</th><th>Activity</th><th></th><th>Days</th><th>Done</th><th></th></tr></thead>
            <tbody>
                @foreach ($current as $event)
                    <tr>
                        <td><strong>{{ $classes->firstWhere('id', $event->classId)->label }}</strong></td>
                        <td>{{ $items[$event->code]['name'] }}</td>
                        <td>{{ ucfirst($event->position) }}</td>
                        <td>{{ $event->start->format('j M') }} – {{ $event->last->format('j M') }}</td>
                        <td>{{ $event->done }} of {{ $event->of }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.learning.destroy', $section) }}" onsubmit="return confirm('Take it off this class’s calendar?')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="class" value="{{ $event->classId }}"><input type="hidden" name="activity" value="{{ $event->code }}">
                                <button class="btn btn-sm btn-outline-danger">Take off</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    @endif
</div>
<script>
    (function () {
        const form = document.getElementById('zl-give'), text = document.getElementById('zl-count'), button = form.querySelector('.zl-go button');
        const boxes = [...form.querySelectorAll('[name="activities[]"]')];
        if (!button) return;
        const paint = () => {
            const codes = new Map(boxes.filter(box => box.checked).map(box => [box.value, +box.dataset.minutes])), classes = form.querySelectorAll('[name="classes[]"]:checked').length;
            const minutes = [...codes.values()].reduce((all, one) => all + one, 0);
            text.textContent = codes.size ? codes.size + (codes.size === 1 ? ' activity' : ' activities') + ', about ' + minutes + ' minutes' + (classes ? '' : '. Choose a class.') : 'Tick the activities you want.';
            button.disabled = !codes.size || !classes;
            // how many are ticked in each topic, also in the closed ones
            form.querySelectorAll('.zl-row').forEach(row => { const some = row.querySelectorAll('[name="activities[]"]:checked').length, mark = row.querySelector('.zl-ticked'); mark.hidden = !some; mark.textContent = some + ' ticked'; });
        };
        // an activity can be in two topics: it is ticked in both
        form.addEventListener('change', (event) => { if (event.target.name === 'activities[]') boxes.filter(box => box.value === event.target.value).forEach(box => { box.checked = event.target.checked; }); paint(); });
        form.querySelector('#zl-first').addEventListener('change', (event) => { const last = form.querySelector('#zl-last'); last.min = event.target.value; if (last.value < event.target.value) last.value = event.target.value; });
        paint();
    })();
</script>
@endsection
