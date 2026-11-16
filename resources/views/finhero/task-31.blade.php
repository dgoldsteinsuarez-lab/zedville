@extends('layouts.profile')

@section('title', __('pisa_jars.title'))

{{-- FinHero Task 31: the 50/30/20 rule, made easy, the Junior's (App\Services\Finhero\Pisa\EasyBudgetRule), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
