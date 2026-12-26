@extends('layouts.admin')

@section('title', 'Add to the Wellbeing Room')

@section('content')
@include('admin.wellbeing._form', ['heading' => 'Add to the Wellbeing Room', 'action' => route('admin.wellbeing.store')])
@endsection
