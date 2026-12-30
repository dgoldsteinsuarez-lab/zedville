@extends('layouts.admin')

@section('title', 'Email Templates')

@section('content')
@section('title_actions')
    <a href="{{ url('admin/email-campaigns') }}" class="btn btn-outline-primary">Campaigns</a>
    <a href="{{ url('admin/email-templates/create') }}" class="btn btn-primary">New template</a>
@endsection
<details class="zv-how"><summary>How it works</summary>
    <p>A <strong>template</strong> is the e-mail itself: its subject and its text. Make one here, then go to
        <a href="{{ url('admin/email-campaigns/create') }}">Campaigns</a> to send it to students. Several campaigns can use the same
        template: for example, the same "Welcome" for different schools on different dates.</p>
</details>

<div class="row">
    <div class="col-12">
        <div class="themeCard card card-custom card-stretch gutter-b">
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>School</th>
                            <th>Linked Event</th>
                            <th>Languages</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($templates as $template)
                            <tr>
                                <td>{{ $template->name }}</td>
                                <td>{{ $template->subject }}</td>
                                <td>{{ optional($template->school)->school_name ?? 'All schools' }}</td>
                                <td>{{ $template->trigger_event ?? '—' }}</td>
                                <td>
                                    <span class="badge bg-secondary">EN</span>
                                    @foreach (array_keys($template->versions()) as $locale)
                                        <span class="badge bg-success">{{ strtoupper($locale) }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    <a href="{{ url('admin/email-templates/' . $template->id . '/edit') }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No templates yet - create your first one.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
