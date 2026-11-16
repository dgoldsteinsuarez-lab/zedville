@extends('layouts.profile')

@section('title', __('pisa_bands.title'))

{{-- FinHero Task 28: income tax in bands (App\Services\Finhero\Pisa\TaxBands), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
