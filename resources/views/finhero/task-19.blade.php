@extends('layouts.profile')

@section('title', __('pisa_prices.title'))

{{-- FinHero Task 19: which is cheaper (App\Services\Finhero\Pisa\ComparePrices), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
