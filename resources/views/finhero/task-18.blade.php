@extends('layouts.profile')

@section('title', __('tax.kinds.title'))

{{-- FinHero Task 18: the two kinds of taxes (App\Services\Finhero\Tax\DirectOrIndirect), the words and questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
