@extends('layouts.profile')

@section('title', __('pisa_passes.title'))

{{-- FinHero Task 32: which is cheaper, the second half (App\Services\Finhero\Pisa\ComparePasses), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
