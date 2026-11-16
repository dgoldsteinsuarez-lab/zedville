@extends('layouts.profile')

@section('title', __('finhero.library.all_title'))

{{-- Every level's Library (FinheroStudentController::libraryIndex; Daniel, 2026-11-09: "la librería también es
     diferente para los niveles ... y todas se pueden ver"): the student's own level first; a module assigned to their
     class earns points, any other is practice. --}}
@section('content')
<div class="zli">
    <h1 class="zli-title">{{ __('finhero.library.all_title') }}</h1>
    <p class="zli-intro">{{ __('finhero.library.all_intro') }}</p>

    @forelse ($shelves as $shelf)
        <section class="zli-shelf" aria-labelledby="zli-{{ $loop->index }}">
            <h2 id="zli-{{ $loop->index }}">
                {{ $shelf['level'] ? __('finhero.library.levels.' . $shelf['level']->name) : __('finhero.library.every_level') }}
                @if ($shelf['own'])<span class="zli-own">{{ __('finhero.library.your_level') }}</span>@endif
            </h2>
            <ul class="zli-list">
                @foreach ($shelf['modules'] as ['module' => $module, 'assigned' => $assigned])
                    <li>
                        <a class="zli-module" href="{{ route('library.page', str_replace('_', '-', $module->module_key)) }}">
                            <span class="zli-icon" aria-hidden="true">{!! \App\Support\ModuleIcon::html($module->icon) !!}</span>
                            <span class="zli-name">{{ ct('library', $module->title) }}</span>
                            <span class="zli-tag {{ $assigned ? 'is-assigned' : '' }}">{{ __($assigned ? 'finhero.library.assigned' : 'finhero.library.practice_tag') }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @empty
        <p>{{ __('finhero.library.none') }}</p>
    @endforelse
</div>

<style>
    .zli { max-width: 820px; margin: 0 auto; padding: 8px 4px 24px; color: #0F2A22; }
    .zli-title { font: 800 26px/1.25 "Manrope", sans-serif; margin: 0 0 8px; }
    .zli-intro { margin: 0 0 18px; font-size: 16px; color: #3F524B; max-width: 65ch; }
    .zli-shelf { background: #fff; border: 1px solid #D2DDDB; border-radius: 16px; padding: 16px 18px; margin-bottom: 16px; }
    .zli-shelf h2 { font: 800 18px/1.3 "Manrope", sans-serif; margin: 0 0 10px; display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .zli-own { font-size: 13px; font-weight: 700; background: #00A47D; color: #fff; border-radius: 999px; padding: 2px 10px; }
    .zli-list { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 8px; }
    .zli-module { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border: 1px solid #D2DDDB; border-radius: 12px; color: inherit; text-decoration: none; min-height: 52px; }
    .zli-module:hover, .zli-module:focus-visible { border-color: #00A47D; background: #F0FBF7; }
    .zli-icon { font-size: 22px; flex: none; }
    .zli-name { flex: 1; min-width: 0; font-weight: 700; font-size: 15px; }
    .zli-tag { flex: none; font-size: 12px; font-weight: 700; color: #5E7069; background: #F1F4F3; border-radius: 999px; padding: 2px 8px; }
    .zli-tag.is-assigned { color: #016950; background: #E3F5EE; }
</style>
@endsection
