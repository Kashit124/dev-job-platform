@extends('layout')

@section('content')
    <h2>{{ $job->title }}</h2>
    <table>
        <tr><th>Post</th><td>{{ $job->post }}</td></tr>
        <tr><th>Company</th><td>{{ $job->company }}</td></tr>
        <tr><th>Location</th><td>{{ $job->location }}</td></tr>
        <tr><th>Salary</th><td>{{ $job->salary ?: '-' }}</td></tr>
        <tr><th>Posted By</th><td>{{ $job->recruiter->name }} ({{ $job->recruiter->email }})</td></tr>
        <tr><th>Description</th><td>{!! nl2br(e($job->description)) !!}</td></tr>
    </table>

    <p>
        @if ($applied)
            You have already applied for this job.
        @else
            <form method="POST" action="{{ route('jobs.apply', $job) }}">
                @csrf
                <button type="submit">Apply Now</button>
            </form>
        @endif
    </p>
    <p><a href="{{ route('jobs.index') }}">Back</a></p>
@endsection
