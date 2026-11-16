@extends('layouts.profile')

@section('title', __('pisa_receipts.title'))

{{-- FinHero Task 20: receipts and invoices (App\Services\Finhero\Pisa\ReceiptsAndInvoices), the questions (finhero/_quiz). --}}
@section('content')
    @include('finhero._quiz')
@endsection
