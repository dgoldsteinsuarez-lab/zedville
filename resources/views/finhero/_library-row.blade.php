{{-- One Library module in the Library's lists (finhero/library-index): its month and whether it is done, earns
     points (assigned to the class) or is practice, over its name. --}}
@php ['module' => $module, 'assigned' => $assigned, 'done' => $done] = $row; @endphp
<a class="zli-module {{ $done ? 'is-done' : '' }}" href="{{ route('library.page', str_replace('_', '-', $module->module_key)) }}">
    <span class="zli-icon" aria-hidden="true">{!! \App\Support\ModuleIcon::html($module->icon) !!}</span>
    <span class="zli-text">
        <span class="zli-meta">
            <span class="zli-month">{{ __('finhero.library.month', ['n' => min(10, max(1, (int) $module->sort_order))]) }}</span>
            @if ($done)
                <span class="zli-tag is-done">✓ {{ __('finhero.library.done_tag') }}</span>
            @else
                <span class="zli-tag {{ $assigned ? 'is-assigned' : '' }}">{{ __($assigned ? 'finhero.library.assigned' : 'finhero.library.practice_tag') }}</span>
            @endif
        </span>
        <span class="zli-name">{{ ct('library', $module->title) }}</span>
    </span>
</a>
