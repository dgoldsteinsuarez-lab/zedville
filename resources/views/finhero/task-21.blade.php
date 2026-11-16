@extends('layouts.profile')

@section('title', __('pisa_sales.title'))

{{-- FinHero Task 21: sales and discounts (App\Services\Finhero\Pisa\Discounts), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
