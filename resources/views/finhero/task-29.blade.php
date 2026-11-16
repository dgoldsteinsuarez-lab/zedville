@extends('layouts.profile')

@section('title', __('pisa_online.title'))

{{-- FinHero Task 29: shopping safely online (App\Services\Finhero\Pisa\ShopSafelyOnline), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
