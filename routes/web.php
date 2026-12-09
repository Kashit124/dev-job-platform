<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\RecruiterJobController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Home: go to dashboard if logged in, else login page
Route::get('/', function () {
    return Auth::check() ? redirect(Auth::user()->homeRoute()) : redirect()->route('login');
});

// Login / Sign up (only for guests)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Developer pages
Route::middleware(['auth', 'role:developer'])->group(function () {
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{jobPost}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{jobPost}/apply', [JobController::class, 'apply'])->name('jobs.apply');
    Route::get('/applications', [JobController::class, 'applications'])->name('applications.index');
});

// Recruiter pages
Route::middleware(['auth', 'role:recruiter'])->group(function () {
    Route::resource('my-jobs', RecruiterJobController::class)
        ->parameters(['my-jobs' => 'jobPost'])
        ->except('show');
    Route::get('/my-jobs/{jobPost}/applicants', [RecruiterJobController::class, 'applicants'])
        ->name('my-jobs.applicants');
});
