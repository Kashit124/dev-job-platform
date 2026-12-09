@extends('layout')

@section('content')
    <h2>Post a Job</h2>
    <form method="POST" action="{{ route('my-jobs.store') }}">
        @csrf
        @include('recruiter.form')
    </form>
@endsection
