@extends('layouts.profile')

@section('title', __('pisa_excess.title'))

{{-- FinHero Task 26: insurance and the excess (App\Services\Finhero\Pisa\InsuranceExcess), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
