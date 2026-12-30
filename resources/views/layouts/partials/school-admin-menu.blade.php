{{-- The School Admin's menu (Daniel, 2026-12-22: "Debe ser lo más fácil posible para él, solo lo que
     él puede cambiar"): their school, its bonuses, the exams and the calendar - flat, no groups. The
     activities, the shops and what every school shares are the Super Admin's; the school months and
     how the tutors and the students see Zedville are on the Dashboard. --}}
@php
    $schoolMenu = [
        ['Dashboard', 'admin/dashboard', ['admin/dashboard'], '#3B82F6', '<path d="M5 11l7-6 7 6v8h-5v-5h-4v5H5z"/>'],
        ['Grades', 'admin/grades', ['admin/grades*'], '#8B5CF6', '<path d="M12 5l8 4-8 4-8-4zM7 12v4c2.5 2 7.5 2 10 0v-4"/>'],
        ['Classes', 'admin/grade', ['admin/grade'], '#6366F1', '<rect x="5" y="6" width="14" height="10" rx="1.5"/><path d="M9 19h6M12 16v3"/>'],
        ['Students', 'admin/student', ['admin/student*'], '#0EA5E9', '<circle cx="12" cy="9" r="3"/><path d="M6 19c.5-3.5 3-5 6-5s5.5 1.5 6 5"/>'],
        ['Register students', 'admin/register-students', ['admin/register-students*'], '#00805F', '<circle cx="10" cy="9" r="3"/><path d="M4.5 19c.5-3.5 2.6-5 5.5-5 1.400 0 2.700.4 3.700 1.200M17.500 13v6M14.500 16h6"/>'],
        ['Tutors and staff', 'admin/staff', ['admin/staff*'], '#14B8A6', '<circle cx="9" cy="9" r="2.5"/><circle cx="16" cy="10" r="2"/><path d="M4.5 18c.4-3 2.200-4.300 4.5-4.300s4.100 1.300 4.5 4.300M15 14.5c2.400-.3 4 .9 4.5 3.5"/>'],
        ['Salary bonuses', 'admin/salary-bonuses', ['admin/salary-bonuses*'], '#059669', '<path d="M8 7h8l-8 10h8M8 12h8"/>'],
        ['Exam results', 'admin/exam-results', ['admin/exam-results*'], '#DC2626', '<path d="M7 17v-5M12 17V8M17 17v-6"/>'],
        ['Calendar', 'admin/calendar', ['admin/calendar*'], '#EF4444', '<rect x="5" y="6.5" width="14" height="12" rx="1.5"/><path d="M5 10.5h14M9 4.5v3M15 4.5v3"/>'],
        // the school's contract, the letter for the families and the sheet for its records, in a page of their own
        ['Data protection', 'admin/data-protection', [], '#475569', '<path d="M12 4.5l6 2.2v5c0 4-2.6 6.6-6 8-3.4-1.4-6-4-6-8v-5z"/><path d="M9.5 12l2 2 3.2-3.7"/>'],
    ];
@endphp
@foreach ($schoolMenu as [$label, $path, $active, $colour, $icon])
    <li class="nav-item {{ $active && request()->is(...$active) ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-custom-class="sidebarTooltip" data-bs-placement="right" data-bs-title="{{ $label }}">
        <a class="nav-link" href="{{ url($path) }}" @if (!$active) target="_blank" rel="noopener" @endif>
            <span class="navIcon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" rx="5" fill="{{ $colour }}"/><g fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</g></svg>
            </span>
            <span class="navTxt">{{ $label }}</span>
        </a>
    </li>
@endforeach
