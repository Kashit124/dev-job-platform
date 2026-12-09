<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use Illuminate\Http\Request;

// Pages for DEVELOPERS: browse jobs, apply, see applications
class JobController extends Controller
{
    // Jobs that match the developer's post (or all jobs with ?all=1)
    public function index(Request $request)
    {
        $user = $request->user();
        $showAll = $request->boolean('all');

        $jobs = JobPost::with('recruiter')
            ->when(! $showAll, fn ($q) => $q->where('post', $user->post))
            ->latest()
            ->get();

        $appliedIds = $user->applications()->pluck('job_post_id')->all();

        return view('jobs.index', compact('jobs', 'showAll', 'appliedIds'));
    }

    public function show(Request $request, JobPost $jobPost)
    {
        $applied = $request->user()->applications()->where('job_post_id', $jobPost->id)->exists();

        return view('jobs.show', ['job' => $jobPost, 'applied' => $applied]);
    }

    public function apply(Request $request, JobPost $jobPost)
    {
        Application::firstOrCreate([
            'job_post_id' => $jobPost->id,
            'user_id'     => $request->user()->id,
        ]);

        return redirect()->route('applications.index')->with('success', 'Applied successfully.');
    }

    public function applications(Request $request)
    {
        $applications = $request->user()->applications()->with('jobPost.recruiter')->latest()->get();

        return view('jobs.applications', compact('applications'));
    }
}
