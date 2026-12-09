@extends('layout')

@section('content')
    <h2>My Posted Jobs</h2>
    <p><a href="{{ route('my-jobs.create') }}">+ Post a Job</a></p>

    <table>
        <tr><th>Title</th><th>Post</th><th>Company</th><th>Location</th><th>Applicants</th><th>Action</th></tr>
        @forelse ($jobs as $job)
            <tr>
                <td>{{ $job->title }}</td>
                <td>{{ $job->post }}</td>
                <td>{{ $job->company }}</td>
                <td>{{ $job->location }}</td>
                <td><a href="{{ route('my-jobs.applicants', $job) }}">{{ $job->applications_count }}</a></td>
                <td>
                    <a href="{{ route('my-jobs.edit', $job) }}">Edit</a> |
                    <form class="inline" method="POST" action="{{ route('my-jobs.destroy', $job) }}"
                          onsubmit="return confirm('Delete this job?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">You have not posted any job yet.</td></tr>
        @endforelse
    </table>
@endsection
