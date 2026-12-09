<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    // Available developer posts
    public const POSTS = [
        'Frontend Developer',
        'Backend Developer',
        'Full Stack Developer',
        'Mobile App Developer',
        'DevOps Engineer',
        'UI/UX Designer',
    ];

    protected $fillable = ['user_id', 'title', 'post', 'company', 'location', 'salary', 'description'];

    public function recruiter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
