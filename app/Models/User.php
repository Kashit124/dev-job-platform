<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role', 'post'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function isDeveloper(): bool
    {
        return $this->role === 'developer';
    }

    public function isRecruiter(): bool
    {
        return $this->role === 'recruiter';
    }

    // Jobs posted by this user (recruiter)
    public function jobPosts()
    {
        return $this->hasMany(JobPost::class);
    }

    // Applications sent by this user (developer)
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // Where to go after login
    public function homeRoute(): string
    {
        return $this->isRecruiter() ? route('my-jobs.index') : route('jobs.index');
    }
}
