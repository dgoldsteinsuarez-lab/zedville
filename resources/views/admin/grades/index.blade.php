@extends('layouts.admin')

@section('title', 'Grades')

@section('title_actions')<a href="#new" class="btn btn-primary">+ Add a Grade</a>@endsection

@section('content')
<div class="container-fluid">
    <details class="zv-how"><summary>How it works</summary>
        <p>A grade (for example "Grade 8") has a level and a language, and its classes ("8A", "8B") have them too. Add the grade with <strong>+ Add a Grade</strong>, then press
            <strong>+ Add Class</strong> on it to add its classes: each one starts in the grade's language and can be given another one.</p>
        <p>Each class has its own students and its own tutor: say which in <a href="{{ url('admin/staff') }}">{{ \App\Support\AdminMap::name('staff') }}</a>.</p>
    </details>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card mb-3">
        <div class="card-header"><strong>All Grades</strong></div>
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Name &amp; Level</th><th>Classes</th><th>Language</th><th class="text-nowrap">Starts in</th><th></th></tr></thead>
                <tbody>
                @forelse ($grades as $g)
                    <tr>
                        <td>
                            <form method="POST" action="{{ url('admin/grades/' . $g->id) }}" class="d-flex gap-2 align-items-center">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $g->name }}" class="form-control form-control-sm" style="max-width:200px">
                                <select name="grade_level_id" class="form-control form-control-sm" style="max-width:160px">
                                    <option value="">Unassigned</option>
                                    @foreach ($levels as $level)
                                        <option value="{{ $level->id }}" @selected($g->grade_level_id == $level->id)>{{ $level->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                        </td>
                        <td>
                            <a href="{{ url('admin/grades/' . $g->id . '/general-information') }}">
                                {{ $g->classes->count() }} {{ \Illuminate\Support\Str::plural('class', $g->classes->count()) }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ url('admin/grades/' . $g->id . '/general-information') }}#grade-language" title="Change the language for this Grade">
                                {{ config('zedville.languages')[$g->default_language ?? 'en'] ?? strtoupper($g->default_language ?? 'en') }}
                            </a>
                            <span class="zv-tag">{{ ($g->language_mode ?? 'free') === 'locked' ? 'Only this language' : 'Students can switch' }}</span>
                            @if ($badge = \App\Support\LanguageLevel::badge($g->default_language, $g->language_level))
                                <span class="zv-tag zv-tag--blue">{{ $badge }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ url('admin/grades/' . $g->id . '/general-information') }}#start-month" title="Change when this Grade starts">
                                @if ($g->start_month)
                                    {{ date('F', mktime(0, 0, 0, $g->start_month, 1)) }}
                                @else
                                    <span class="text-muted">School's{{ $schoolStart ? ' (' . date('F', mktime(0, 0, 0, $schoolStart, 1)) . ')' : '' }}</span>
                                @endif
                            </a>
                        </td>
                        <td><div class="zv-row-do">
                            <a href="{{ url('admin/grades/' . $g->id . '/general-information') }}" class="btn btn-sm btn-primary text-nowrap">Open</a>
                            <a href="{{ url('admin/grades/' . $g->id . '/general-information') }}#add-class" class="btn btn-sm btn-outline-primary text-nowrap">+ Add Class</a>
                            <form method="POST" action="{{ url('admin/grades/' . $g->id) }}" onsubmit="return confirm('Delete this Grade? Its Classes must be empty/reassigned first.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted p-3">No Grades yet: add the first one below.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <details class="zv-fold is-new" id="new" @if ($grades->isEmpty() || $errors->any()) open @endif>
        <summary><strong>+ Add a Grade</strong> <span class="zv-fold-say">its name, its level and its language; then you add its classes</span></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ url('admin/grades') }}" class="row g-3">
                @csrf
                <div class="col-md-2">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Grade 8">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Level</label>
                    <select name="grade_level_id" class="form-control">
                        <option value="">Unassigned</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected(old('grade_level_id') == $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="newGradeLanguage">Language</label>
                    <select name="default_language" id="newGradeLanguage" class="form-control">
                        @foreach (config('zedville.languages') as $code => $languageName)
                            <option value="{{ $code }}" @selected(old('default_language', 'en') === $code)>{{ $languageName }}</option>
                        @endforeach
                    </select>
                    <select name="language_mode" class="form-control mt-1" aria-label="Can students change the language?">
                        <option value="free">Students can switch</option>
                        <option value="locked" @selected(old('language_mode') === 'locked')>Only this language</option>
                    </select>
                </div>
                {{-- Daniel, 2026-10-31: "where can I add a grade with a language for A2/B1
                     level or hybrid here?" - right when the Grade is added, like the language. --}}
                <div class="col-md-3">
                    @include('admin.partials.language-level', ['id' => 'newGradeLanguageLevel', 'languageId' => 'newGradeLanguage',
                        'language' => old('default_language', 'en'), 'level' => old('language_level', 'standard')])
                </div>
                {{-- Daniel, 2026-10-31: a Grade can start in a different month from the school. --}}
                <div class="col-md-3">
                    <label class="form-label" for="newGradeStartMonth">Starts in</label>
                    <select name="start_month" id="newGradeStartMonth" class="form-control">
                        <option value="">As the school{{ $schoolStart ? ' (' . date('F', mktime(0, 0, 0, $schoolStart, 1)) . ')' : '' }}</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected((int) old('start_month') === $i)>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                        @endfor
                    </select>
                    <div class="form-text">Month 1 of its questions.</div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add Grade</button>
                </div>
            </form>
        </div>
    </details>

    {{-- The new school year (App\Services\GradePromotion, 2026-11-15): each grade keeps its classes, students and
         money and gets next year's name and level - changeable, as the Junior takes two school years. --}}
    @if (count($promotion))
    <details class="zv-fold" id="move-up">
        <summary><strong>Move up a year (new school year)</strong> <span class="zv-fold-say">once a year: each grade gets next year's name and level</span></summary>
        <div class="zv-fold-in">
            <p class="text-muted">
                At the start of the new school year, tick the grades that move up and check next year's name and level.
                Classes, students and their money stay. Afterwards: assign the Monthly Donation again, check the
                Intermediate start month in Intermediate setup, and add a grade for the new students. Badges start again by themselves.
            </p>
            <form method="POST" action="{{ route('admin.grades.promote') }}" onsubmit="return confirm('Move the ticked grades up a year?')">
                @csrf
                <table class="table align-middle">
                    <thead><tr><th>Move</th><th>This year</th><th>Next year's name</th><th>Next year's level</th></tr></thead>
                    <tbody>
                    @foreach ($promotion as ['grade' => $g, 'name' => $nextName, 'level_id' => $nextLevel])
                        <tr>
                            <td><input type="checkbox" class="form-check-input" name="grades[{{ $g->id }}][move]" value="1" @checked($nextLevel) aria-label="Move {{ $g->name }}"></td>
                            <td>{{ $g->name }} <span class="text-muted">· {{ optional($g->level)->name ?? 'No level' }}</span></td>
                            <td><input type="text" class="form-control form-control-sm" name="grades[{{ $g->id }}][name]" value="{{ $nextName }}" maxlength="255"></td>
                            <td>
                                <select class="form-select form-select-sm" name="grades[{{ $g->id }}][level_id]">
                                    @foreach ($levels as $level)
                                        <option value="{{ $level->id }}" @selected((int) $level->id === (int) ($nextLevel ?? $g->grade_level_id))>{{ $level->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <button type="submit" class="btn btn-primary">Move up a year</button>
            </form>
        </div>
    </details>
    @endif

    @if (auth()->user()->isSuperAdmin())
    {{-- Managing a level writes to AdminDashboardController::addGradeLevel()/
         updateGradeLevel()/deleteGradeLevel(), all Super-Admin-only (levels
         are a shared, global set - a School Admin assigns one to their own
         Grade above, but doesn't rename/add/remove the set itself). Gated
         here to match - the old copy of this card (moved from the Classes
         screen) wasn't, and would 403 silently for a School Admin on submit. --}}
    <details class="zv-fold" id="levels">
        <summary><strong>Grade levels</strong> <span class="zv-fold-say">{{ $levels->pluck('name')->implode(', ') }}: the same for every school</span></summary>
        <div class="zv-fold-in">
            <p>Each grade has one of these levels, and with it its activities. They hardly ever change: a new name is seen by every school.</p>
            <form action="{{ url('admin/grade-level/add') }}" method="post" class="d-flex gap-2 mab-15">
                @csrf
                <input class="form-control w-300px" type="text" name="name" placeholder="New level, e.g. Rookie" required maxlength="100">
                <button type="submit" class="themeBtn text-white">Add level</button>
            </form>
            @forelse ($levels as $level)
                <form action="{{ url('admin/grade-level/edit', $level->id) }}" method="post" class="d-flex gap-2 mab-10 align-items-center">
                    @csrf @method('PUT')
                    <input class="form-control w-300px" type="text" name="name" value="{{ $level->name }}" required maxlength="100">
                    <button type="submit" class="themeBtnGray theme-text-dark">Rename</button>
                    <button type="submit" form="del-level-{{ $level->id }}" class="secondaryBtn theme-text-mute"
                        onclick="return confirm('Remove this level? Grades using it become unassigned.')">Remove</button>
                </form>
                <form id="del-level-{{ $level->id }}" action="{{ url('admin/grade-level/delete', $level->id) }}" method="post">@csrf @method('DELETE')</form>
            @empty
                <p class="text-muted mb-0">No levels yet.</p>
            @endforelse
        </div>
    </details>
    @endif

</div>
@endsection
