{{-- The language and the level of the Language School's conversations: $to(lang, level) gives each one's address --}}
<div class="zt-choice">
    <nav class="st-tabs" aria-label="{{ __('talks.language') }}">
        @foreach ($languages as $code => $name)<a @class(['st-tab', 'is-on' => $code === $lang]) href="{{ $to($code, $asked) }}" lang="{{ $code }}" @if ($code === $lang) aria-current="true" @endif>{{ $name }}</a>@endforeach
    </nav>
    <nav class="st-tabs" aria-label="{{ __('talks.level') }}">
        @foreach (\App\Support\Talks::LEVELS as $one)<a @class(['st-tab', 'is-on' => $one === $level]) href="{{ $to($lang, $one) }}" @if ($one === $level) aria-current="true" @endif>{{ __('talks.levels.' . $one) }}</a>@endforeach
    </nav>
</div>
@once
<style>
    .zt-choice { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px 16px; } .zt-choice .st-tab { padding: 8px 16px; }
    @media (max-width: 760px) { .zt-choice { gap: 6px; } .zt-choice .st-tab { padding: 7px 11px; font-size: 14px; } }
</style>
@endonce
