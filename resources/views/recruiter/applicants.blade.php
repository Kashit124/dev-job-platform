@extends('layout')

@section('content')
    <h2>Applicants for: {{ $job->title }}</h2>
    <table>
        <tr><th>Name</th><th>Email</th><th>Post</th><th>Applied On</th></tr>
        @forelse ($applications as $a)
            <tr>
                <td>{{ $a->developer->name }}</td>
                <td>{{ $a->developer->email }}</td>
                <td>{{ $a->developer->post }}</td>
                <td>{{ $a->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">No applicants yet.</td></tr>
        @endforelse
    </table>
    <p><a href="{{ route('my-jobs.index') }}">Back</a></p>
@endsection
