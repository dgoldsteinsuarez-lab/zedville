{{-- A Super Admin with their schools: on the Owner's Dashboard and, with what can be changed ($change), on the page Super Admins.
     $admin as App\Services\AdminHome::superAdmins() gives it. --}}
@php
    $count = $admin->schools->count();
    [$shown, $rest] = $count > 15 ? [$admin->schools->take(12), $admin->schools->slice(12)] : [$admin->schools, collect()];
    $visit = $admin->loginTime ? 'last visit ' . \Carbon\Carbon::parse($admin->loginTime)->format('j F Y, H:i') : 'hasn\'t logged in yet';
@endphp
<article class="zvo-card" id="admin-{{ $admin->id }}">
    <div class="zvo-top">
        <div>
            <h3>{{ $admin->name }}</h3>
            <p>{{ $admin->email }} · {{ $visit }}</p>
        </div>
        <form method="POST" action="{{ route('admin.super-admins.enter', $admin->id) }}">
            @csrf
            <button type="submit" class="btn btn-primary" title="See what {{ $admin->name }} sees and do what they do">Enter their account</button>
        </form>
    </div>
    @if ($count)
        <p class="zvo-many">{{ $count }} {{ \Illuminate\Support\Str::plural('school', $count) }} · {{ number_format($admin->students) }} {{ \Illuminate\Support\Str::plural('student', $admin->students) }}</p>
        <ul class="zvo-schools">
            @foreach ($shown as $school)
                <li><a href="{{ url('admin/dashboard') . '?school=' . $school->id }}" title="Open this school">{{ $school->school_name }}</a></li>
            @endforeach
        </ul>
        @if ($rest->isNotEmpty())
            <details class="zvo-rest">
                <summary>{{ $rest->count() }} more schools</summary>
                <ul class="zvo-schools">
                    @foreach ($rest as $school)
                        <li><a href="{{ url('admin/dashboard') . '?school=' . $school->id }}" title="Open this school">{{ $school->school_name }}</a></li>
                    @endforeach
                </ul>
            </details>
        @endif
    @else
        <p class="zvo-many"><span class="zvd-no">No school yet.</span> <a href="{{ route('admin.super-admins.index') }}#schools">Choose their schools</a></p>
    @endif

    @if ($change ?? false)
        <p class="zvo-note">{{ $admin->promised_at ? 'Promised to keep the students\' data secret on ' . $admin->promised_at->format('j F Y') . '.' : 'The first time they log in, they promise to keep the students\' data secret.' }}</p>
        <details class="zvo-change" @if (old('admin') == $admin->id) open @endif>
            <summary>Change</summary>
            <div>
                <form method="POST" action="{{ route('admin.super-admins.update', $admin->id) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="admin" value="{{ $admin->id }}">
                    <label>Name <input type="text" name="name" class="form-control" value="{{ $admin->name }}" required maxlength="255"></label>
                    <label>E-mail <input type="email" name="email" class="form-control" value="{{ $admin->email }}" required maxlength="255"></label>
                    <button type="submit" class="btn btn-outline-primary">Save</button>
                </form>
                <form method="POST" action="{{ route('admin.super-admins.password', $admin->id) }}">
                    @csrf
                    <input type="hidden" name="admin" value="{{ $admin->id }}">
                    <label>New password <input type="text" name="password" class="form-control" minlength="8" maxlength="72" autocomplete="off" placeholder="Empty: Zedville makes one"></label>
                    <button type="submit" class="btn btn-outline-primary">Give a new password</button>
                    <small>Only you can change it. The old one stops working at once.</small>
                </form>
                <form method="POST" action="{{ route('admin.super-admins.destroy', $admin->id) }}"
                    onsubmit="return confirm(@js("Remove the account of {$admin->name}? It can't be undone." . ($count ? ' Their schools stay as they are, and you look after them.' : '')))">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Remove this Super Admin</button>
                    <small>{{ $count ? 'Their schools stay as they are, and you look after them.' : 'The account goes for good.' }}</small>
                </form>
            </div>
        </details>
    @endif
</article>
