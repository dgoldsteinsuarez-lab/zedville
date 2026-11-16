@extends('layouts.profile')

@section('title', __('pisa_pay.title'))

{{-- FinHero Task 22: gross and net pay (App\Services\Finhero\Pisa\GrossAndNet), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
