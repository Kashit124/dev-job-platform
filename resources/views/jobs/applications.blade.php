@extends('layout')

@section('content')
    <h2>My Applications</h2>
    <table>
        <tr><th>Job</th><th>Company</th><th>Location</th><th>Applied On</th></tr>
        @forelse ($applications as $a)
            <tr>
                <td><a href="{{ route('jobs.show', $a->jobPost) }}">{{ $a->jobPost->title }}</a></td>
                <td>{{ $a->jobPost->company }}</td>
                <td>{{ $a->jobPost->location }}</td>
                <td>{{ $a->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">You have not applied for any job yet.</td></tr>
        @endforelse
    </table>
@endsection
