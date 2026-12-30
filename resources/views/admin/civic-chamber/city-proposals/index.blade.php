@extends('layouts.admin')

@section('title', 'City quote')

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @include('admin.partials.which-schools')
    <div class="card">
        <div class="card-body p-0">
            @include('admin.partials.city-quotes', ['quotes' => $proposals->getCollection(), 'withGrade' => true, 'schools' => $schools])
        </div>
    </div>
    {{ $proposals->links() }}
</div>
@endsection
