@extends('layout')

@section('content')
    @if ($showAll)
        <h2>All Jobs</h2>
        <p><a href="{{ route('jobs.index') }}">Show only jobs for my post ({{ auth()->user()->post }})</a></p>
    @else
        <h2>Jobs for {{ auth()->user()->post }}</h2>
        <p><a href="{{ route('jobs.index', ['all' => 1]) }}">Show all jobs</a></p>
    @endif

    <table>
        <tr><th>Title</th><th>Post</th><th>Company</th><th>Location</th><th>Salary</th><th>Action</th></tr>
        @forelse ($jobs as $job)
            <tr>
                <td>{{ $job->title }}</td>
                <td>{{ $job->post }}</td>
                <td>{{ $job->company }}</td>
                <td>{{ $job->location }}</td>
                <td>{{ $job->salary ?: '-' }}</td>
                <td>
                    <a href="{{ route('jobs.show', $job) }}">View</a>
                    @if (in_array($job->id, $appliedIds)) | Applied @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No jobs available.</td></tr>
        @endforelse
    </table>
@endsection
