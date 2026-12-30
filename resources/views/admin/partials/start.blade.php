{{-- The Admin in three points, for whoever opens it for the first time (Daniel, 2026-12-30: «para una persona que empieza»). On the
     Dashboard until it is closed ($closable), and always at the top of Help. --}}
@php
    $points = [
        'owner' => [
            ['The schools', 'Choose one at the top of the screen, whoever looks after it. From then on you see its classes and its students.'],
            ['The Super Admins', 'Each one looks after the schools you give them, and sees only those. What is the same for every school, only you change.'],
            ['The search box', 'You don\'t know where something is? Write it at the top in your own words: «holidays», «new student», or the name of a school.'],
        ],
        'super' => [
            ['Your schools', 'Choose one at the top of the screen. From then on you see its classes and its students.'],
            ['The menu', 'First the schools and their students; then what a class can be given, level by level.'],
            ['The search box', 'You don\'t know where something is? Write it at the top in your own words: «holidays», «new student», «fine».'],
        ],
        'school' => [
            ['Your school', 'The Dashboard says, step by step, what your school still needs. When everything has its tick, it is ready.'],
            ['The menu', 'Above, what you set up once: the school year, the classes, the tutors. Below, your students.'],
            ['The search box', 'You don\'t know where something is? Write it at the top in your own words: «holidays», «new student», «password».'],
        ],
        'tutor' => [
            ['Your classes', '«My students» shows each student: their last visit, what they did this month and how they feel.'],
            ['Your own account', '«Student view», at the top, is your account in the city: there you can try what your students do.'],
            ['The search box', 'You don\'t know where something is? Write it at the top in your own words: «more time», «mood», «fine».'],
        ],
    ][\App\Support\AdminMap::role(auth()->user())];
@endphp
<section class="zvd-start" id="adminStart" aria-label="The Admin in three points">
    <h2>{{ ($closable ?? false) ? 'New here? The Admin in three points' : 'The Admin in three points' }}</h2>
    <ol>
        @foreach ($points as [$name, $text])
            <li><b>{{ $name }}</b>{{ $text }}</li>
        @endforeach
    </ol>
    @if ($closable ?? false)
        <button type="button" class="zvd-close" id="adminStartClose">Got it, close this</button>
        <script>
            (() => {
                const box = document.getElementById('adminStart');
                try { if (localStorage.getItem('zvAdminStart') === 'seen') box.remove(); } catch (e) {}
                document.getElementById('adminStartClose')?.addEventListener('click', () => { try { localStorage.setItem('zvAdminStart', 'seen'); } catch (e) {} box.remove(); });
            })();
        </script>
    @endif
</section>
