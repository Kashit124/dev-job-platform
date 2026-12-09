<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Pages for RECRUITERS: add / edit / delete own jobs and see applicants
class RecruiterJobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = $request->user()->jobPosts()->withCount('applications')->latest()->get();

        return view('recruiter.index', compact('jobs'));
    }

    public function create()
    {
        return view('recruiter.create', ['posts' => JobPost::POSTS]);
    }

    public function store(Request $request)
    {
        $request->user()->jobPosts()->create($this->validated($request));

        return redirect()->route('my-jobs.index')->with('success', 'Job posted.');
    }

    public function edit(Request $request, JobPost $jobPost)
    {
        $this->checkOwner($request, $jobPost);

        return view('recruiter.edit', ['job' => $jobPost, 'posts' => JobPost::POSTS]);
    }

    public function update(Request $request, JobPost $jobPost)
    {
        $this->checkOwner($request, $jobPost);
        $jobPost->update($this->validated($request));

        return redirect()->route('my-jobs.index')->with('success', 'Job updated.');
    }

    public function destroy(Request $request, JobPost $jobPost)
    {
        $this->checkOwner($request, $jobPost);
        $jobPost->delete();

        return redirect()->route('my-jobs.index')->with('success', 'Job deleted.');
    }

    // Developers who applied to this job
    public function applicants(Request $request, JobPost $jobPost)
    {
        $this->checkOwner($request, $jobPost);
        $applications = $jobPost->applications()->with('developer')->latest()->get();

        return view('recruiter.applicants', ['job' => $jobPost, 'applications' => $applications]);
    }

    private function checkOwner(Request $request, JobPost $jobPost): void
    {
        abort_unless($jobPost->user_id === $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'post'        => ['required', Rule::in(JobPost::POSTS)],
            'company'     => ['required', 'string', 'max:100'],
            'location'    => ['required', 'string', 'max:100'],
            'salary'      => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string'],
        ]);
    }
}
