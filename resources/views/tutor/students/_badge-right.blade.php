{{-- Putting a month's badge right (App\Services\BadgeCorrection), for the school admin and the super admin. Expects $student,
     $badgeMonths and $type. --}}
@if ((session('badge')[0] ?? null) === $type)<div class="alert alert-success m-3 mb-0">{{ session('badge')[1] }}</div>@endif
<details class="zv-fold m-3" id="right-{{ $type }}">
    <summary><strong>Put a badge right</strong> <span class="zv-fold-say">an activity given late, or another mistake</span></summary>
    <div class="zv-fold-in">
        <form method="POST" action="{{ route('admin.badges.correct', $student->id) }}" class="row g-2 align-items-end">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <div class="col-sm-4"><label class="form-label" for="right-month-{{ $type }}">Month</label>
                <select class="form-select" name="month" id="right-month-{{ $type }}">@foreach ($badgeMonths as $one)<option value="{{ $one->format('Y-m') }}">{{ $one->format('M Y') }}</option>@endforeach</select></div>
            <div class="col-sm-5"><label class="form-label" for="right-badge-{{ $type }}">Badge</label>
                <select class="form-select" name="badge" id="right-badge-{{ $type }}"><option value="">Count it again</option>@foreach (\App\Services\BadgeCorrection::levels($type) as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
            <div class="col-sm-3"><button type="submit" class="btn btn-primary w-100">Save</button></div>
        </form>
        <div class="form-text">«Count it again» looks at everything the student has done until now. A badge you choose yourself stays as it is until you count the month again.</div>
    </div>
</details>
