@extends('layouts.profile')

@section('title', __('pisa_shares.title'))

{{-- FinHero Task 30: shares (App\Services\Finhero\Pisa\WhatIsAShare), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
