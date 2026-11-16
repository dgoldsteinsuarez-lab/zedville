@extends('layouts.profile')

@section('title', __('pisa_statement.title'))

{{-- FinHero Task 24: reading a bank statement (App\Services\Finhero\Pisa\ReadTheStatement), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
