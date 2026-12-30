{{-- An icon of the Admin's menu: a white drawing on the colour of its page (App\Support\AdminMap), or the initials of a level.
     Expects $icon and $colour. --}}
@php
    $drawings = [
        'home' => 'M4 11.5 12 5l8 6.5V19a1 1 0 0 1-1 1h-4.5v-5h-5v5H5a1 1 0 0 1-1-1z',
        'calendar' => 'M5 6.5h14a1 1 0 0 1 1 1V19a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7.5a1 1 0 0 1 1-1zM4 11h16M8.5 4v4M15.5 4v4',
        'help' => 'M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17zM9.6 9.8a2.5 2.5 0 1 1 3.5 2.3c-.8.4-1.1.9-1.1 1.6M12 16.6v.1',
        'settings' => 'M4 7.5h9M18 7.5h2M4 16.5h2M11 16.5h9M15.5 10a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM8.5 19a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
        'sun' => 'M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M18.4 5.6 17 7M7 17l-1.4 1.4',
        'cap' => 'M12 5.5 3 10l9 4.5 9-4.5zM7 12.2V16c0 1.1 2.2 2.4 5 2.4s5-1.3 5-2.4v-3.8M21 10v5',
        'board' => 'M4 5h16v10.5H4zM12 15.5v4M8.5 19.5h7M8 9h8M8 12h5',
        'people' => 'M9 11.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3.5 19c0-3 2.4-5 5.5-5s5.5 2 5.5 5M16 11a2.5 2.5 0 1 0 0-5M17 14.3c2.1.4 3.5 2 3.5 4.2',
        'shield' => 'M12 3.5 5 6v5.5c0 4.3 2.9 7.5 7 9 4.1-1.5 7-4.7 7-9V6zM9 12l2.2 2.2 4-4.2',
        'add' => 'M10 11.5a3.2 3.2 0 1 0 0-6.4 3.2 3.2 0 0 0 0 6.4zM4 19.5c0-3.2 2.6-5.3 6-5.3 1 0 2 .2 2.8.5M17.5 13.5v6M14.5 16.5h6',
        'students' => 'M12 11.5a3.6 3.6 0 1 0 0-7.2 3.6 3.6 0 0 0 0 7.2zM5 20c0-3.6 3-6 7-6s7 2.4 7 6',
        'zed' => 'M7 5.5h10L7 18.5h10M8.3 12h7.4',
        'marks' => 'M7 3.5h7l4 4V20a.5.5 0 0 1-.5.5H7a.5.5 0 0 1-.5-.5V4a.5.5 0 0 1 .5-.5zM13.8 3.7V8H18M9.5 14l1.9 1.8 3.4-3.7',
        'clock' => 'M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17zM12 7.5V12l3 2',
        'graph' => 'M4.5 4.5v15h15M8 15.5l3.5-4 3 2.2L19 8',
        'away' => 'M5 8.5h14a1 1 0 0 1 1 1V18a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9.5a1 1 0 0 1 1-1zM9 8.5V6a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2.5M4 13h16',
        'undo' => 'M8.5 5 4.5 9l4 4M5 9h9a5.5 5.5 0 0 1 0 11h-3.5',
        'school' => 'M3.5 20h17M5.5 20v-9.3L12 6.5l6.5 4.2V20M10 20v-5h4v5M12 6.5V3h3.5v2H12',
        'bank' => 'M4 9.5 12 5l8 4.5zM6.5 10v7M10.2 10v7M13.8 10v7M17.5 10v7M5 17h14M4 20h16',
        'hall' => 'M4.5 12.5h15V20h-15zM8.5 12.5v-8h7v8M10.4 8.2l1.3 1.2L14 7M9.5 16h5',
        'layers' => 'm12 4-8 4.2 8 4.2 8-4.2zM4 12.2l8 4.2 8-4.2M4 16.2l8 4.2 8-4.2',
        'city' => 'M3 20h18M4.5 20V9.5H10M10 20V4.5h6V20M16 11h3.5v9M7 13h.1M7 16.5h.1M13 8.5h.1M13 12h.1M13 15.5h.1',
        'mail' => 'M4 6h16v12H4zM4.5 6.5 12 13l7.5-6.5',
        'fine' => 'M12 4 3.5 19.5h17zM12 10v4.5M12 17v.1',
    ];
@endphp
<span class="zvm-ico" style="background: {{ $colour ?? '#475569' }}" aria-hidden="true">@isset($drawings[$icon])<svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $drawings[$icon] }}"/></svg>@else{{ $icon }}@endisset</span>
