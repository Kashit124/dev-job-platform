<?php

namespace Database\Seeders;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Seeder;

// OPTIONAL demo data. Run with: php artisan db:seed
// Demo logins (password for both: password)
//   recruiter@example.com  /  developer@example.com
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $recruiter = User::firstOrCreate(['email' => 'recruiter@example.com'], [
            'name' => 'Demo Recruiter', 'password' => 'password', 'role' => 'recruiter',
        ]);

        User::firstOrCreate(['email' => 'developer@example.com'], [
            'name' => 'Demo Developer', 'password' => 'password', 'role' => 'developer', 'post' => 'Backend Developer',
        ]);

        if ($recruiter->jobPosts()->count() === 0) {
            $recruiter->jobPosts()->createMany([
                ['title' => 'Laravel Developer', 'post' => 'Backend Developer', 'company' => 'ABC Tech',
                 'location' => 'Ahmedabad', 'salary' => '4-6 LPA', 'description' => 'Build and maintain Laravel APIs.'],
                ['title' => 'React Developer', 'post' => 'Frontend Developer', 'company' => 'XYZ Soft',
                 'location' => 'Remote', 'salary' => '5-8 LPA', 'description' => 'Build user interfaces using React.'],
            ]);
        }
    }
}
