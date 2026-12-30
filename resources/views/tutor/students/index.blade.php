@extends('layouts.admin')

@section('title', 'My Students')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><h2 class="mb-0">My Students</h2><a href="{{ route('admin.registration.index') }}" class="btn btn-primary">Register students</a></div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @forelse ($levels as $levelName => $classes)
        <h4 class="mt-4 mb-3">{{ $levelName !== '' ? $levelName : 'Classes without a grade level' }}</h4>
        @foreach ($classes as $class)
        <div class="card mb-4" id="class-{{ $class->id }}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>{{ $class->name }}</strong>
                <span class="text-muted small">
                    @include('admin.partials.join-link', ['class' => $class, 'text' => 'Copy the sign-up link'])
                    Tutor{{ $class->tutors->count() > 1 ? 's' : '' }}:
                    {{ $class->tutors->pluck('display_name')->filter()->implode(', ') ?: 'None assigned' }}
                </span>
            </div>
            {{-- The class language starts as the Grade's choice; the Tutor can
                 change it for this class (Daniel, 2026-10-22). The Dashboard's
                 "Change" opens it (#language-{id}). --}}
            <details class="border-bottom px-3 py-2" id="language-{{ $class->id }}">
                <summary>
                    <strong>Language:</strong>
                    @include('tutor.partials.class-language', ['class' => $class])
                    <span class="btn btn-sm btn-outline-primary ms-2">Change</span>
                </summary>
                <form method="POST" action="{{ route('admin.tutor.class-language', $class->id) }}" class="pt-3" style="max-width: 520px">
                    @csrf
                    @method('PUT')
                    @include('admin.partials.language-fields', [
                        'settings' => ['language_mode' => $class->language_mode, 'default_language' => $class->default_language, 'language_level' => $class->language_level],
                        'idPrefix' => 'class' . $class->id,
                    ])
                    <button type="submit" class="btn btn-sm btn-primary mb-2">Save language for {{ $class->name }}</button>
                </form>
            </details>
            @if ($class->students->isNotEmpty())
                @include('tutor.partials.student-languages', ['class' => $class])
            @endif
            @if ($election = $elections->get($class->id))<p class="border-bottom px-3 py-2 mb-0">@include('admin.partials.election')</p>@endif
            @php $saves = \App\Support\Level::saverClass($class); @endphp
            <div class="card-body p-0">
                @if ($class->students->isEmpty())
                    <p class="text-muted p-3 mb-0">No students in this class yet. Send them the sign-up link: they make their own accounts, with their school e-mail.</p>
                @else
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Nickname</th>
                                <th>Name and e-mail</th>
                                <th>Last visit</th>
                                <th>This month</th>
                                <th>Balance</th>
                                @if ($saves)<th>Saved</th>@endif
                                <th>Engagement</th>
                                <th>FinHero</th>
                                <th>PISA practice</th>
                                @if ($seesMoods)<th>Mood</th>@endif
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($class->students as $student)
                                @php
                                    $s = $student->summary;
                                    $work = $s['work'];
                                    $visit = $student->loginTime ? \Carbon\Carbon::parse($student->loginTime) : null;
                                @endphp
                                <tr>
                                    <td>{{ $student->nickname }}</td>
                                    {{-- without a family name, the e-mail says who it is --}}
                                    <td>{{ $student->name }}<br><small class="text-muted">{{ $student->email }} &middot; {{ $student->citizenId }}</small></td>
                                    <td class="text-nowrap">{{ !$visit ? 'never' : ($visit->isToday() ? 'today' : ($visit->isYesterday() ? 'yesterday' : $visit->format('j M'))) }}</td>
                                    {{-- Required done of those given; the late ones in red (App\Services\StudentWork) --}}
                                    <td class="text-nowrap">
                                        @if ($work['required'])<strong style="color: {{ $work['required_done'] === $work['required'] ? '#075E45' : 'inherit' }}">{{ $work['required_done'] }} of {{ $work['required'] }}</strong> required @else — @endif
                                        @if ($work['late'])<br><small style="color: #8C1D18; font-weight: 700">{{ $work['late'] }} not done in time</small>@endif
                                        @if ($work['optional'])<br><small class="text-muted">{{ $work['optional_done'] }} of {{ $work['optional'] }} optional</small>@endif
                                    </td>
                                    <td class="text-nowrap">{{ number_format($s['balance'], 2) }} zeds</td>
                                    {{-- without a fixed 20%: whether they save, and how much (App\Services\SaverService) --}}
                                    @if ($saves)<td class="text-nowrap">@include('tutor.partials.saved', ['months' => $s['saved']])</td>@endif
                                    <td>
                                        <span class="badge" style="background:{{ $s['engagement_meta']['color'] }}; color:{{ $s['engagement_meta']['text'] }};">
                                            {{ $s['engagement_meta']['emoji'] }} {{ $s['engagement_meta']['label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge" style="background:{{ $s['finhero_meta']['color'] }}; color:{{ $s['finhero_meta']['text'] }};">
                                            {{ $s['finhero_meta']['emoji'] }} {{ $s['finhero_meta']['label_en'] }}
                                        </span>
                                    </td>
                                    <td>@if ($s['pisa']){{ $s['pisa']['right'] }}% right<br><small class="text-muted">{{ $s['pisa']['done'] }} done</small>@else—@endif</td>
                                    @if ($seesMoods)<td>@if ($s['mood']){{ \App\Services\CityMood::name($s['mood']) }}<br><small class="text-muted">{{ \Carbon\Carbon::parse($s['mood_logged_at'])->format('d M') }}</small>@else—@endif</td>@endif
                                    <td>
                                        <a href="{{ url('admin/my-students/' . $student->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
        @endforeach
    @empty
        <p class="text-muted">You haven't been assigned to any classes yet.</p>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
// "Change" next to a class's language on the Dashboard lands here: its form open
(function () {
    const language = /^#(student-)?languages?-/.test(location.hash) && document.getElementById(location.hash.slice(1));
    if (language) language.open = true;
})();
</script>
@endpush
