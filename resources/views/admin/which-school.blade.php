@extends('layouts.admin')

@section('title', $page->name)

{{-- Before a page with classes or students, when there are many schools: which one (App\Http\Middleware\WhichSchool). Choosing it
     opens the page. $page, $schools, $every: whether it can be done in all of them at once. --}}
@section('content')
<div class="zvd"><section class="zvd-card zv-which">
    <h2>In which school?</h2>
    <p>{{ $schools->isEmpty() ? 'This page is about the classes of a school, and there is none yet.' : 'You stay in it until you choose another one, at the top of the screen.' }}
        @if ($every && $schools->isNotEmpty())Is it for all of them? <a href="{{ request()->fullUrlWithQuery(['schools' => 'every']) }}">Show the classes of all your schools together</a>@endif</p>
    <form method="POST" action="{{ url('admin/school') }}">
        @csrf
        <input type="hidden" name="then" value="{{ request()->path() . (request()->getQueryString() ? '?' . request()->getQueryString() : '') }}">
        @include('admin.partials.choose-school')
    </form>
    @if ($schools->isEmpty())
        <a class="btn btn-primary" href="{{ route('admin.school-forms.index') }}">+ A new school</a>
    @endif
</section></div>
@endsection
