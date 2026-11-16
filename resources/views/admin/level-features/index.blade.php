@extends('layouts.admin')

@section('title', 'Level features')

{{-- Admin > level > Level features (LevelFeaturesController; App\Support\LevelFeatures): Daniel, 2026-11-09,
     a lighter Intermediate with nothing deleted - each part can be switched on again for a level. --}}
@section('content')
    <div class="adminHeading">
        <h1 class="d-flex align-items-center gap-2 theme-text-dark fw-500 fs-16 mab-20">Level features @include('admin.partials.level-badge')</h1>
    </div>
    <p class="text-muted mab-15">
        What students of {{ $level->name }} have. The heavier parts of real life start in the Advance; the Intermediate keeps
        saving, prices, emergencies, frauds and its youth tax. The same for every school.
        @unless ($canEdit) Only a Super Admin can change it. @endunless
    </p>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="themeCard card card-custom mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.level-features.update') }}">
                @csrf
                @foreach (\App\Support\LevelFeatures::FEATURES as $key => [$defaultLevels, $label])
                    <div class="form-check form-switch mab-10">
                        <input class="form-check-input" type="checkbox" role="switch" id="feature-{{ $key }}" name="on[]" value="{{ $key }}"
                               @checked($features[$key]) @disabled(!$canEdit)>
                        <label class="form-check-label" for="feature-{{ $key }}">
                            {{ $label }}
                            @if ($features[$key] !== \App\Support\LevelFeatures::default($key, (int) $level->sort_order))
                                <span class="badge bg-warning text-dark">changed from the default</span>
                            @endif
                        </label>
                    </div>
                @endforeach
                @if ($canEdit)
                    <button type="submit" class="btn btn-primary btn-sm">Save for {{ $level->name }}</button>
                @endif
            </form>
        </div>
    </div>
@endsection
