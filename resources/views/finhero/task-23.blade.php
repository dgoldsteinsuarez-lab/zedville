@extends('layouts.profile')

@section('title', __('pisa_contracts.title'))

{{-- FinHero Task 23: contracts and safe giving (App\Services\Finhero\Pisa\ContractsAndGiving), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
