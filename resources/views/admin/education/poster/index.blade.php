@extends('layouts.admin')

@section('title', 'Poster room')

{{-- Admin > City and shops > Poster room (Admin\RoomPosterController). Daniel, 2026-12-25: "Puedes ponerlas en ADMIN,
     incluso hacer unas 50 que se van cambiando poco a poco cada mes". --}}
@section('content')
@include('partials.poster-styles')
@php
    $month = now()->startOfMonth();
    // "Dec 2026 – Mar 2027": the next time a poster hangs without a break
    $period = function (string $key) use ($calendar) {
        $months = $calendar[$key] ?? [];
        if (!$months) {
            return null;
        }
        $last = $first = $months[0];
        foreach (array_slice($months, 1) as $next) {
            if (!$last->copy()->addMonth()->isSameMonth($next)) {
                break;
            }
            $last = $next;
        }
        $from = $first->isSameYear($last) ? $first->format('M') : $first->format('M Y');

        return $first->isSameMonth($last) ? $first->format('M Y') : $from . ' – ' . $last->format('M Y');
    };
@endphp
<style>
    .zpa { max-width: 1240px; } .zpa h3 { font-size: 19px; font-weight: 700; margin: 0 0 4px; } .zpa-text { max-width: 88ch; line-height: 1.55; font-size: 15px; }
    .zpa-block { background: #fff; border: 1px solid #DCE6E2; border-radius: 14px; padding: 20px 22px; margin-bottom: 20px; }
    .zpa-row { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 14px; }
    .zpa-row > div { width: 104px; } .zpa .zp { border-radius: 5px; box-shadow: 0 2px 8px rgba(30, 40, 35, .22); }
    .zpa-small { font-size: 13px; line-height: 1.35; margin-top: 6px; }
    .zpa-tag { display: inline-block; margin-top: 6px; padding: 1px 9px; border-radius: 99px; font-size: 12.5px; font-weight: 700; background: #FFE0E0; color: #A3171C; }
    .zpa-two { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 22px; }
    .zpa-tools { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin: 14px 0 16px; }
    .zpa-chip { padding: 6px 14px; border-radius: 99px; border: 1px solid #C4D3CD; background: #fff; font-size: 14px; font-weight: 600; color: #25463C; }
    .zpa-chip[aria-pressed=true] { background: #016950; border-color: #016950; color: #fff; }
    .zpa-all { display: grid; grid-template-columns: repeat(auto-fill, minmax(168px, 1fr)); gap: 22px 18px; }
    .zpa-card[hidden] { display: none; } .zpa-card .zpa-by { font-weight: 700; font-size: 14.5px; line-height: 1.3; margin-top: 9px; }
    .zpa-card.is-off .zp { filter: grayscale(1); opacity: .45; }
    .zpa-card button { margin-top: 8px; }
    .zpa-own { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 18px; margin-top: 16px; }
    .zpa-own img { width: 100%; height: 190px; object-fit: contain; background: #F2F5F4; border-radius: 8px; } .zpa-own .is-off img { opacity: .45; }
</style>
<div class="container-fluid zpa">
    <p class="zpa-text">The room is behind the open door of the Educational Finance Department. Thirteen posters hang there, the same for every school. On the first day of each month four new ones come and the four oldest go: you don't have to do anything.</p>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <section class="zpa-block">
        <h3>On the wall in {{ $month->format('F Y') }}</h3>
        <div class="zpa-row">
            @foreach ($now as $key)
                <div><x-poster :poster="$catalogue[$key]" />@if (in_array($key, $new, true))<span class="zpa-tag">New</span>@endif</div>
            @endforeach
        </div>
        @if ($posters->where('active', true)->isNotEmpty())
            <p class="zpa-small text-muted mb-0">Your own pictures (below) take the first places, instead of the first posters of this row.</p>
        @endif
    </section>

    <section class="zpa-block zpa-two">
        <div>
            <h3>They come in {{ $month->copy()->addMonth()->format('F') }}</h3>
            <div class="zpa-row">@foreach ($coming as $key)<div><x-poster :poster="$catalogue[$key]" /></div>@endforeach</div>
        </div>
        <div>
            <h3>They go at the end of {{ $month->format('F') }}</h3>
            <div class="zpa-row">@foreach ($going as $key)<div><x-poster :poster="$catalogue[$key]" /></div>@endforeach</div>
        </div>
    </section>

    <section class="zpa-block">
        <h3>Your own pictures</h3>
        <p class="text-muted zpa-text mb-3">A drawing contest, a school project, an announcement… They take the first places of the wall until you take them down. An upright picture fits best.</p>
        <form action="{{ route('admin.admin.education.storePoster') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4"><label class="form-label" for="poster-name">Title</label><input id="poster-name" class="form-control" name="poster_name" maxlength="255" required value="{{ old('poster_name') }}"></div>
            <div class="col-md-3"><label class="form-label" for="poster-school">For</label>
                <select id="poster-school" class="form-select" name="sid"><option value="">Every school</option>@foreach ($schools as $id => $name)<option value="{{ $id }}" @selected((string) old('sid', session('selected_school')) === (string) $id)>{{ $name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label" for="poster-picture">Picture (JPG, PNG or WebP, up to 10 MB)</label><input id="poster-picture" type="file" class="form-control" name="poster_image" accept="image/jpeg,image/png,image/webp" required></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Hang it</button></div>
        </form>
        @php [$hanging, $down] = $posters->partition('active'); @endphp
        @if ($hanging->isNotEmpty())
            <div class="zpa-own">@foreach ($hanging as $poster)@include('admin.education.poster._picture')@endforeach</div>
        @endif
        @if ($down->isNotEmpty())
            <details class="mt-3">
                <summary class="fw-bold">Taken down ({{ $down->count() }})</summary>
                <div class="zpa-own">@foreach ($down as $poster)@include('admin.education.poster._picture')@endforeach</div>
            </details>
        @endif
    </section>

    <details class="zv-fold" id="all" @if (request()->has('lang')) open @endif>
        <summary><strong>All of Zedville's posters: {{ $catalogue->count() }}</strong> <span class="zv-fold-say">when each one hangs, and to take one down</span></summary>
        <div class="zv-fold-in">
        <p class="text-muted zpa-text mb-0">If you don't want one, take it down and the next one takes its place. Students see each poster in their own language, with who said it and what it means.</p>
        <div class="zpa-tools">
            <button type="button" class="zpa-chip" data-kind="" aria-pressed="true">All</button>
            @foreach (\App\Support\Posters::KINDS as $kind => $name)
                <button type="button" class="zpa-chip" data-kind="{{ $kind }}" aria-pressed="false">{{ $name }} ({{ $catalogue->where('kind', $kind)->count() }})</button>
            @endforeach
            <form method="GET" action="#all" class="ms-auto d-flex align-items-center gap-2">
                <label for="poster-language" class="form-label mb-0">See them in</label>
                <select id="poster-language" name="lang" class="form-select form-select-sm" style="width: auto" onchange="this.form.submit()">@foreach ($languages as $code => $name)<option value="{{ $code }}" @selected($code === $language)>{{ $name }}</option>@endforeach</select>
            </form>
        </div>
        <div class="zpa-all">
            @foreach ($catalogue as $key => $poster)
                @php $hangs = !in_array($key, $off, true); @endphp
                <div class="zpa-card {{ $hangs ? '' : 'is-off' }}" data-kind="{{ $poster['kind'] }}">
                    <x-poster :poster="$poster" />
                    <div class="zpa-by">{{ $poster['by'] }}</div>
                    <div class="zpa-small text-muted mt-1">{{ $poster['mean'] }}</div>
                    <div class="zpa-small">{{ $hangs ? 'On the wall: ' . ($period($key) ?? '—') : 'Taken down' }}</div>
                    <form action="{{ route('admin.admin.education.switchPoster') }}" method="POST">
                        @csrf
                        <input type="hidden" name="key" value="{{ $key }}"><input type="hidden" name="on" value="{{ $hangs ? 0 : 1 }}">
                        <button type="submit" class="btn btn-sm {{ $hangs ? 'btn-outline-secondary' : 'btn-primary' }}">{{ $hangs ? 'Take down' : 'Hang it again' }}</button>
                    </form>
                </div>
            @endforeach
        </div>
        </div>
    </details>
</div>
@endsection
@push('scripts')
<script>
    document.querySelectorAll('.zpa-chip').forEach((chip) => chip.addEventListener('click', () => {
        document.querySelectorAll('.zpa-chip').forEach((other) => other.setAttribute('aria-pressed', other === chip));
        document.querySelectorAll('.zpa-card').forEach((card) => { card.hidden = chip.dataset.kind !== '' && card.dataset.kind !== chip.dataset.kind; });
    }));
</script>
@endpush
