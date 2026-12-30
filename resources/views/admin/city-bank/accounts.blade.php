@extends('layouts.admin')

@section('title', 'Accounts')

@section('content')
{{-- One row for each student: who, which class, the numbers a student may ask for, and what is in each account. --}}
@if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<form method="GET" action="{{ url('admin/accounts') }}" class="zv-filters">
    <input type="search" class="form-control" name="search" value="{{ request('search') }}" placeholder="Name, e-mail or account number" aria-label="Name, e-mail or account number">
    <button type="submit" class="btn btn-outline-primary">Search</button>
    <span class="zv-filters-say">{{ $accounts->total() }} {{ $accounts->total() === 1 ? 'account' : 'accounts' }}@if (request()->filled('search')) · <a href="{{ url('admin/accounts') }}">see them all</a>@endif</span>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle zv-table">
            <thead>
                <tr><th>Student</th><th>Class</th><th>Account and card</th><th class="text-end">Current account</th><th class="text-end">Emergency Fund</th><th class="text-end">Money Market</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($accounts as $account)
                    @php $student = $students[$account->student_id] ?? null; @endphp
                    <tr>
                        <td><span class="zv-who">{{ $account->student_name }}</span><span class="zv-under">{{ $account->student_email }}</span></td>
                        <td>{{ $student?->gradeRelation?->full_name ?? 'No class yet' }}@unless (session('selected_school'))<span class="zv-under">{{ $student?->schoolRelation?->school_name }}</span>@endunless</td>
                        <td class="text-nowrap">{{ $account->primary_savings_account_number }}<span class="zv-under">{{ $account->card_number ? 'Card ' . trim(chunk_split($account->card_number, 4, ' ')) : 'No card yet' }}</span></td>
                        <td class="text-end text-nowrap"><strong>Ƶ {{ number_format((float) $account->current_balance, 2) }}</strong></td>
                        {{-- the savings accounts' balances, when open (bank review, 2026-10-29) --}}
                        <td class="text-end text-nowrap">{{ $account->is_open_emergency_account ? 'Ƶ ' . number_format((float) $account->emergency_fund_account_amount, 2) : 'not open' }}</td>
                        <td class="text-end text-nowrap">{{ $account->is_open_money_market_account ? 'Ƶ ' . number_format((float) $account->money_market_account_amount, 2) : 'not open' }}</td>
                        <td><div class="zv-row-do">@if ($student)<a href="{{ url('admin/student/details/' . $student->id) }}#bank" class="btn btn-sm btn-outline-primary">Movements</a>@endif</div></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">{{ request()->filled('search') ? 'No account with that.' : 'No accounts yet: each student opens theirs in the first steps.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($accounts->hasPages())
    <div class="d-flex justify-content-end align-items-center gap-2 mt-3">
        <a href="{{ $accounts->previousPageUrl() ?? '#' }}" @class(['btn btn-outline-secondary', 'disabled' => $accounts->onFirstPage()])>Previous</a>
        <span>Page {{ $accounts->currentPage() }} of {{ $accounts->lastPage() }}</span>
        <a href="{{ $accounts->nextPageUrl() ?? '#' }}" @class(['btn btn-outline-secondary', 'disabled' => !$accounts->hasMorePages()])>Next</a>
    </div>
@endif
@endsection
