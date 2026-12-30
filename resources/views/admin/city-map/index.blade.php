@extends('layouts.admin')

@section('title', 'City Map')

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-3">
            <strong>Streets</strong>
            <a href="{{ route('admin.city-map.streets') }}" class="btn btn-sm btn-primary">Open the streets</a>
        </div>
        <div class="card-body">
            <p class="mb-0">Each street has the name of an economist. The students read who it was when they press the street on their map: here you can change the name and the text.</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><strong>Where the students live</strong></div>
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Grade</th><th>School</th><th></th></tr></thead>
                <tbody>
                    @forelse ($grades as $grade)
                        <tr>
                            <td>{{ $grade->name }}</td>
                            <td>{{ $schools->get($grade->sid, 'Every school') }}</td>
                            <td class="text-end"><a href="{{ route('admin.city-map.addresses', $grade->id) }}" class="btn btn-sm btn-outline-primary">See the addresses</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted p-3">No grades yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- the students' map is drawn by Zedville (education/city/index) since it has its districts: no page shows this picture --}}
    <details class="zv-how" @if ($errors->any()) open @endif>
        <summary>A picture of the map</summary>
        <div>
            <p>You don’t need one: Zedville draws the map that the students see. A picture that you upload is kept here, but no page of the students shows it.</p>
            @if ($setting->image)
                <img src="{{ asset('uploads/city/' . $setting->image) }}" alt="The picture that is kept" class="img-fluid mb-3 rounded border" style="max-height: 320px;">
            @endif
            <form method="POST" action="{{ route('admin.city-map.upload') }}" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
                @csrf
                <input type="file" name="image" accept="image/*" class="form-control w-auto" aria-label="Picture" required>
                <button type="submit" class="btn btn-outline-primary">Upload</button>
            </form>
        </div>
    </details>
</div>
@endsection
