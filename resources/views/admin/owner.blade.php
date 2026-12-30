@extends('layouts.admin')

@section('title', 'Dashboard')
@section('own_title', '1')

{{-- The Owner's first page, while no school is open (Daniel, 2026-12-30: "my Dashboard only shows the superadmin name and schools"):
     the Super Admins with their schools, and the schools that nobody else looks after. What waits for the Owner is in the bell, at
     the top of every page. $admins, $schools (App\Services\AdminHome). --}}
@section('content')
<div class="zvd">
    <h1 class="zv-title">Dashboard</h1>

    <section class="zvd-card" id="super-admins">
        <h2>Super Admins <a href="{{ route('admin.super-admins.index') }}#new" class="btn btn-sm btn-outline-primary zvo-add">+ Add a Super Admin</a></h2>
        @if ($admins->isEmpty())
            <p>There is none yet: you look after every school yourself. When they are many, share them out: each Super Admin sees only their own schools.</p>
        @else
            <div class="zvo-cards">
                @foreach ($admins as $admin)
                    @include('admin.super-admins.card', ['admin' => $admin])
                @endforeach
            </div>
        @endif
    </section>

    <section class="zvd-card" id="schools">
        <h2>{{ $admins->isEmpty() ? 'Schools' : 'Schools you look after yourself' }} <a href="{{ route('admin.school-forms.index') }}" class="btn btn-sm btn-outline-primary zvo-add">+ A new school</a></h2>
        @if ($schools->isEmpty())
            <p>{{ $admins->isEmpty() ? 'There is no school yet.' : 'None: every school has its Super Admin.' }}</p>
        @else
            @include('admin.partials.school-list')
        @endif
    </section>
</div>
@endsection
