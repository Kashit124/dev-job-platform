# Developer Job Platform (Laravel Mini Project)

A simple platform with two roles:
- **Developer** - signs up with a post (e.g. Backend Developer), sees jobs for that post, and applies.
- **Recruiter** - posts jobs (add / edit / delete) and sees which developers applied.

Login uses email + password. New users can sign up and choose their role.

## Requirements
- PHP 8.2 or higher (with pdo_mysql enabled)
- Composer
- MySQL (XAMPP / WAMP / MySQL server)

## Quick Setup
1. Start MySQL (e.g. XAMPP Control Panel -> Start MySQL).
2. Open a terminal inside this project folder.
3. Run the setup script:
   - Windows: `setup.bat`
   - Linux / Mac: `./setup.sh`
4. Open http://127.0.0.1:8000

## Manual Setup
```
composer install
copy .env.example .env        (Linux/Mac: cp .env.example .env)
php artisan key:generate
php artisan migrate           (type "yes" if it asks to create the database)
php artisan serve
```

## Optional demo data
Run `php artisan db:seed` to add 2 demo users and 2 jobs (password for both: `password`):
- recruiter@example.com
- developer@example.com (post: Backend Developer)

Or skip this and just use the Sign Up page.

## Database settings
Edit `.env` if needed:
```
DB_DATABASE=dev_job_platform
DB_USERNAME=root
DB_PASSWORD=
```

## How it works
| Who | Page | URL |
|-----|------|-----|
| Everyone | Login / Sign Up | /login, /register |
| Developer | Jobs for my post (or all jobs) | /jobs |
| Developer | Job details + Apply | /jobs/{id} |
| Developer | My applications | /applications |
| Recruiter | My jobs (list, edit, delete) | /my-jobs |
| Recruiter | Post a job | /my-jobs/create |
| Recruiter | Applicants of a job | /my-jobs/{id}/applicants |

Each role can only open its own pages (others get a 403 error).

## Posts list
Edit `JobPost::POSTS` in `app/Models/JobPost.php` to add or remove posts.

## Main files
- `app/Http/Controllers/AuthController.php` - login, sign up, logout
- `app/Http/Controllers/JobController.php` - developer side
- `app/Http/Controllers/RecruiterJobController.php` - recruiter side
- `app/Http/Middleware/RoleMiddleware.php` - role check
- `app/Models/` - User, JobPost, Application
- `routes/web.php` - all routes
- `resources/views/` - all pages
