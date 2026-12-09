@extends('layout')

@section('content')
    <h2>Edit Job</h2>
    <form method="POST" action="{{ route('my-jobs.update', $job) }}">
        @csrf
        @method('PUT')
        @include('recruiter.form')
    </form>
@endsection
