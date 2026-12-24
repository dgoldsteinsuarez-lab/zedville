{{-- One Library module in the Library's lists (finhero/library-index), as the cover of a book (Daniel, 2026-12-23:
     "make visuals looks better"): its picture on a colour of its own, then its month, whether it is done, earns
     points (assigned to the class) or is practice, and its name. --}}
@php ['module' => $module, 'assigned' => $assigned, 'done' => $done] = $row; @endphp
<a class="zli-module {{ $done ? 'is-done' : '' }}" href="{{ route('library.page', str_replace('_', '-', $module->module_key)) }}">
    <span class="zli-cover" data-c="{{ (int) $module->id % 8 }}" aria-hidden="true">
        <span class="zli-icon">{!! \App\Support\ModuleIcon::html($module->icon) !!}</span>
    </span>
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
