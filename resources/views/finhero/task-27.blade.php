@extends('layouts.profile')

@section('title', __('pisa_loanterm.title'))

{{-- FinHero Task 27: a loan's length and its interest (App\Services\Finhero\Pisa\LoanTerms), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
