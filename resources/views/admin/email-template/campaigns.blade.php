@extends('layouts.admin')

@section('title', 'Email Campaigns')

@section('content')
@section('title_actions')
    <a href="{{ url('admin/email-templates') }}" class="btn btn-outline-primary">Templates</a>
    <a href="{{ url('admin/email-campaigns/create') }}" class="btn btn-primary">New campaign</a>
@endsection
<details class="zv-how"><summary>How it works</summary>
    <p>A <strong>campaign</strong> sends a <a href="{{ url('admin/email-templates') }}">template</a> to a group of
        students: you choose who receives it (all students, one school, one grade, or hand-picked students) and when (right
        away, on a fixed date, some days into a school's first month, or every month on a set day). On its day it
        sends itself: there is nothing to remember or to press.</p>
</details>

<div class="row">
    <div class="col-12">
        <div class="themeCard card card-custom card-stretch gutter-b">
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Template</th>
                            <th>Recipients</th>
                            <th>Schedule</th>
                            <th>Status</th>
                            <th>Last run</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($campaigns as $campaign)
                            <tr>
                                <td>{{ $campaign->name }}</td>
                                <td>{{ optional($campaign->template)->name ?? '—' }}</td>
                                <td>
                                    @switch($campaign->scope_type)
                                        @case('all') All students @break
                                        @case('school') One school @break
                                        @case('grade') One grade @break
                                        @case('selected') {{ count($campaign->selected_user_ids ?? []) }} selected @break
                                    @endswitch
                                </td>
                                <td>
                                    @switch($campaign->trigger_type)
                                        @case('immediate') Sent immediately @break
                                        @case('fixed_date') {{ optional($campaign->fixed_date)->format('M j, Y') }} @break
                                        @case('relative_to_school_start') {{ $campaign->relative_days_offset }} day(s) into school start @break
                                        @case('recurring_monthly_day') Monthly on day {{ $campaign->recurring_day_of_month }} @break
                                    @endswitch
                                </td>
                                <td>
                                    <span class="badge bg-{{ $campaign->status === 'sent' ? 'success' : ($campaign->status === 'cancelled' ? 'secondary' : 'info') }}">
                                        {{ ucfirst($campaign->status) }}
                                    </span>
                                </td>
                                <td>{{ optional($campaign->last_run_at)->format('M j, Y H:i') ?? '—' }}</td>
                                <td>
                                    @if ($campaign->status === 'scheduled')
                                        <form action="{{ url('admin/email-campaigns/' . $campaign->id . '/cancel') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No campaigns yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
