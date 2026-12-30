@extends('layouts.admin')

@section('title', 'Petitions')

{{-- What the students ask for, the ones that wait for an answer first; one of them opens in petition/show. --}}
@section('content')
<div class="container-fluid">
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    @include('admin.partials.which-schools')
    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Petition</th><th>From</th><th>For</th><th></th><th>Signatures</th><th>Sent</th><th></th></tr></thead>
                <tbody>
                @forelse ($petitions as $petition)
                    <tr>
                        <td style="min-width: 260px"><strong>{{ $petition->title }}</strong><span class="zv-under">{{ Str::limit($petition->description, 80) }}</span></td>
                        <td>@include('admin.civic-chamber.petition.author', ['short' => true])</td>
                        <td>{{ ucfirst($petition->audience()) }}@if ($schools->count() > 1)<span class="zv-under">{{ $schools->get((int) $petition->sid) }}</span>@endif</td>
                        <td>@include('admin.civic-chamber.petition.state')</td>
                        <td>{{ $petition->signatures_count }}</td>
                        <td class="text-nowrap">{{ $petition->created_at->format('j M Y') }}</td>
                        <td><div class="zv-row-do">
                            <a href="{{ url('admin/petition/show/' . $petition->id) }}" @class(['btn btn-sm text-nowrap', $petition->status === 'pending' ? 'btn-primary' : 'btn-outline-primary'])>Open</a>
                            @if (auth()->user()->isSuperAdmin() || auth()->user()->isTutor())
                                <form method="POST" action="{{ url('admin/petition/delete/' . $petition->id) }}" onsubmit="return confirm('Delete this petition?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted p-3">No petitions yet. The students write them in the Civic Chamber, at City Hall.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $petitions->links() }}</div>
</div>
@endsection
