@extends('layouts.profile')

@section('title', __('pisa_goals.title'))

{{-- FinHero Task 25: a savings goal (App\Services\Finhero\Pisa\SavingsGoal), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
