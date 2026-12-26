@extends('layouts.admin')

@section('title', 'Change ' . $post->title)

@section('content')
@include('admin.wellbeing._form', ['heading' => 'Change “' . $post->title . '”', 'action' => route('admin.wellbeing.update', $post->id)])
@endsection
