@extends('layouts.admin')

@section('title', 'City Map Streets')

@section('content')
<div class="container-fluid">
    <h1 class="zv-title">Streets</h1>
    <p class="zv-what mb-3">Each street has the name of an economist. The students read who it was when they press it on their map.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Street</th><th>Who it is named after</th><th></th></tr></thead>
                <tbody>
                    @foreach ($streets as $street)
                        <tr>
                            <td class="text-nowrap"><strong>{{ $street->name }}</strong></td>
                            <td>{{ \Illuminate\Support\Str::limit($street->bio, 120) }}</td>
                            <td><a href="{{ route('admin.city-map.streets.edit', $street->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
