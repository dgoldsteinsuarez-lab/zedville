@extends('layouts.admin')

@section('title', 'City Map Addresses')

@section('content')
<div class="container-fluid">
    <div class="zv-head"><div>
        <h1 class="zv-title">Where {{ $grade->name }} lives</h1>
        <p class="zv-what">A student gets a house the first time they need an address.{{ $free ? ' ' . $free . ' houses are still free.' : '' }}</p>
    </div></div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th>Student</th><th>Street</th><th>Number</th></tr></thead>
                <tbody>
                    @forelse ($addresses as $address)
                        <tr>
                            <td>{{ $address->student->nickname ?: $address->student->name }}</td>
                            <td>{{ $address->street->name }}</td>
                            <td>{{ $address->house_number }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted p-3">Nobody has a house yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
